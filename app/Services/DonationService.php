<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\Donor;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Notifications\DonationThankYouNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class DonationService
{
    /**
     * Process donation after successful payment
     */
    public function processCompletedDonation(Donation $donation, bool $sendEmail = true): bool
    {
        // Increase execution time limit to prevent timeouts during post-payment processing
        set_time_limit(120);

        try {
            DB::beginTransaction();
            
            // Update donation status and processing timestamp
            $donation->update([
                'status' => 'completed',
                'processed_at' => now(),
            ]);
            
            // If donation is linked to a campaign, increment campaign current amount once (idempotent)
            if ($donation->campaign_id) {
                $paymentDetails = $donation->payment_details ?? [];
                $alreadyApplied = isset($paymentDetails['campaign_applied']) && $paymentDetails['campaign_applied'] === true;
                if (!$alreadyApplied) {
                    $campaign = \App\Models\Campaign::find($donation->campaign_id);
                    if ($campaign) {
                        $oldAmount = $campaign->current_amount;
                        $campaign->increment('current_amount', $donation->amount);
                        $newAmount = $campaign->fresh()->current_amount;
                        
                        $paymentDetails['campaign_applied'] = true;
                        $donation->update(['payment_details' => $paymentDetails]);
                        
                        Log::info('Campaign progress updated from donation', [
                            'campaign_id' => $donation->campaign_id,
                            'campaign_name' => $campaign->name,
                            'donation_id' => $donation->id,
                            'amount_added' => $donation->amount,
                            'old_campaign_amount' => $oldAmount,
                            'new_campaign_amount' => $newAmount,
                        ]);
                    } else {
                        Log::warning('Campaign not found for donation', [
                            'campaign_id' => $donation->campaign_id,
                            'donation_id' => $donation->id,
                        ]);
                    }
                } else {
                    Log::info('Campaign progress update skipped (already applied)', [
                        'campaign_id' => $donation->campaign_id,
                        'donation_id' => $donation->id,
                    ]);
                }
            } else {
                Log::info('Donation not linked to any campaign', [
                    'donation_id' => $donation->id,
                    'campaign_id' => $donation->campaign_id,
                ]);
            }

            // Update donor statistics
            $this->updateDonorStatistics($donation->donor, $donation->amount);
            
            // Send thank you email with receipt
            if ($sendEmail) {
                $this->sendDonationEmail($donation);
            }
            
            // Send admin alert
            $this->sendAdminAlertEmail($donation);
            
            // Log successful processing
            Log::info('Donation processed successfully after payment', [
                'donation_id' => $donation->id,
                'donor_id' => $donation->donor_id,
                'amount' => $donation->amount,
                'receipt_number' => $donation->receipt_number,
                'processed_at' => now(),
            ]);
            
            DB::commit();
            return true;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to process donation after payment', [
                'donation_id' => $donation->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return false;
        }
    }
    
    /**
     * Update donor statistics after successful donation
     */
    private function updateDonorStatistics(Donor $donor, float $amount): void
    {
        $donor->increment('donation_count');
        $donor->increment('total_donated', $amount);
        $donor->update(['last_donation_at' => now()]);
        
        Log::info('Donor statistics updated', [
            'donor_id' => $donor->id,
            'new_total_donated' => $donor->fresh()->total_donated,
            'new_donation_count' => $donor->fresh()->donation_count,
            'last_donation_at' => now(),
        ]);
    }
    
    /**
     * Send donation thank you email with PDF receipt
     */
    private function sendDonationEmail(Donation $donation): void
    {
        try {
            $donor = $donation->donor;
            
            Log::info('Sending donation thank you email', [
                'donation_id' => $donation->id,
                'donor_id' => $donor->id,
                'email' => $donor->email,
                'receipt_number' => $donation->receipt_number,
            ]);
            
            // Send via Laravel Mail facade synchronously (immediate send)
            Mail::to($donor->email)->send(new \App\Mail\DonationThankYou($donation, $donor));
            
            Log::info('Donation thank you email sent successfully', [
                'donation_id' => $donation->id,
                'donor_id' => $donor->id,
                'email' => $donor->email,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to send donation thank you email', [
                'donation_id' => $donation->id,
                'donor_id' => $donation->donor_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            // Don't fail the entire process if email fails
            // The donation is still valid even if email fails
        }
    }
    
    /**
     * Send email via Laravel Mail facade with PDF receipt attachment
     */
    private function sendEmailViaLaravel(Donation $donation, Donor $donor): void
    {
        // Generate PDF receipt
        $pdfContent = $this->generatePDFReceipt($donation, $donor);
        $receiptNumber = $donation->receipt_number;

        Mail::send('emails.donation-thank-you', [
            'donation' => $donation,
            'donor' => $donor,
        ], function ($message) use ($donor, $receiptNumber, $pdfContent) {
            $message->to($donor->email)
                    ->subject('Receipt & Thank You for Your Donation - #' . $receiptNumber)
                    /*->attachData($pdfContent, 'payment-advice-' . $receiptNumber . '.pdf', [
                        'mime' => 'application/pdf',
                    ])*/;
        });

        Log::info('Email sent successfully via Laravel Mailer', [
            'donation_id' => $donation->id,
            'donor_email' => $donor->email,
        ]);
    }
    
    /**
     * Generate PDF receipt for donation
     */
    private function generatePDFReceipt(Donation $donation, Donor $donor): string
    {
        try {
            $pdf = Pdf::loadView('emails.donation-receipt-pdf', [
                'donation' => $donation,
                'donor' => $donor,
            ]);
            $pdf->setPaper('A4', 'portrait');
            return $pdf->output();
        } catch (\Exception $e) {
            Log::warning('Failed to generate PDF receipt, using text fallback', [
                'donation_id' => $donation->id,
                'error' => $e->getMessage(),
            ]);
            
            // Fallback to text receipt
            return $this->generateTextReceipt($donation, $donor);
        }
    }
    
    /**
     * Generate text receipt as fallback
     */
    private function generateTextReceipt(Donation $donation, Donor $donor): string
    {
        $receipt = "PAYMENT ADVICE\n";
        $receipt .= "================\n\n";
        $receipt .= "Payment Advice Number: " . $donation->receipt_number . "\n";
        $receipt .= "Date: " . ($donation->processed_at ?? $donation->created_at)->format('F j, Y \a\t g:i A') . "\n";
        $receipt .= "Donor: " . $donor->first_name . " " . $donor->last_name . "\n";
        $receipt .= "Email: " . $donor->email . "\n";
        $receipt .= "Amount: RM " . number_format($donation->amount, 2) . "\n";
        $receipt .= "Payment Method: " . ucfirst($donation->payment_method) . "\n";
        $receipt .= "Status: " . ucfirst($donation->status) . "\n";
        $receipt .= "Payment Reference: " . ($donation->payment_reference ?? 'N/A') . "\n\n";
        $receipt .= "Thank you for your generous donation!\n";
        $receipt .= "Foundation Digital Platform\n";
        
        return $receipt;
    }
    
    /**
     * Create donation record with proper validation
     */
    public function createDonation(array $data): Donation
    {
        // Find or create donor
        $donor = $this->findOrCreateDonor($data);
        
        // Create donation record
        $donation = Donation::create([
            'donor_id' => $donor->id,
            'campaign_id' => $data['campaign_id'] ?? null,
            'amount' => $data['amount'],
            'fee_amount' => $data['fee_amount'] ?? 0,
            'total_amount' => $data['amount'],
            'type' => $data['type'] ?? 'one_time',
            'status' => 'pending_authorization',
            'payment_method' => $data['payment_method'] ?? 'kiplepay',
            'receipt_number' => Donation::generateReceiptNumber(),
            'fee_recovery' => $data['fee_recovery'] ?? false,
            'is_anonymous' => $data['is_anonymous'] ?? false,
            'donor_message' => $data['donor_message'] ?? null,
            'payment_details' => $data['payment_details'] ?? [],
        ]);
        
        Log::info('Donation record created', [
            'donation_id' => $donation->id,
            'donor_id' => $donor->id,
            'amount' => $donation->amount,
            'receipt_number' => $donation->receipt_number,
        ]);
        
        return $donation;
    }
    
    /**
     * Find or create donor record
     */
    private function findOrCreateDonor(array $data): Donor
    {
        $email = strtolower(trim($data['email']));
        $donor = Donor::where('email', $email)->first();
        
        if (!$donor) {
            $nameParts = explode(' ', $data['customer_name'], 2);
            $donor = Donor::create([
                'first_name' => $nameParts[0] ?? '',
                'last_name' => $nameParts[1] ?? '',
                'email' => $email,
                'phone' => $data['phone'] ?? null,
                'email_verified_at' => now(),
                'total_donated' => 0,
                'donation_count' => 0,
            ]);
            
            Log::info('New donor created', [
                'donor_id' => $donor->id,
                'email' => $donor->email,
                'name' => $donor->first_name . ' ' . $donor->last_name,
            ]);

            // Create User Account and Send Welcome Email
            $this->createDonorUserAccount($donor);
        }
        
        return $donor;
    }

    /**
     * Create user account for donor and send welcome email
     */
    private function createDonorUserAccount(Donor $donor): void
    {
        try {
            // Check if user already exists
            if (User::where('email', $donor->email)->exists()) {
                return;
            }

            $tempPassword = Str::random(10);
            $donorRole = Role::where('name', 'donor')->first();
            
            if (!$donorRole) {
                Log::error('Donor role not found, skipping user creation');
                return;
            }

            $user = User::create([
                'name' => $donor->full_name,
                'email' => $donor->email,
                'password' => Hash::make($tempPassword),
                'role_id' => $donorRole->id,
                'donor_id' => $donor->id,
                'is_active' => true,
                'needs_password_change' => true,
            ]);

            $donor->update(['user_id' => $user->id]);

            // Send Welcome Email
            $this->sendWelcomeEmail($user, $tempPassword);

            Log::info('Created user account for new donor', [
                'donor_id' => $donor->id,
                'user_id' => $user->id,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to create user account for donor', [
                'donor_id' => $donor->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Send welcome email to new donor
     */
    private function sendWelcomeEmail(User $user, string $tempPassword): void
    {
        try {
            Mail::to($user->email)->send(new \App\Mail\WelcomeNewUser($user, $tempPassword));
            Log::info('Welcome email sent to new donor', ['user_id' => $user->id]);
        } catch (\Exception $e) {
            Log::error('Failed to send welcome email', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send admin alert email for new donation
     */
    private function sendAdminAlertEmail(Donation $donation): void
    {
        try {
            // Determine Admin Email - using a placeholder or config
            $adminEmail = config('mail.admin_address', 'admin@ysrjohor.org.my');
            
            $campaignName = $donation->campaign ? $donation->campaign->title : 'General Donation';
            
            Mail::to($adminEmail)->send(new \App\Mail\NewDonationAdminAlert($donation));
            
            Log::info('Admin alert sent for donation', ['donation_id' => $donation->id]);
            
        } catch (\Exception $e) {
            Log::error('Failed to send admin alert email', [
                'donation_id' => $donation->id,
                'error' => $e->getMessage()
            ]);
        }
    }


}

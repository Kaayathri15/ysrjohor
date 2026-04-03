<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreDonationRequest;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\User;
use App\Models\Role;
use App\Notifications\DonationThankYouNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;

class DonationController extends Controller
{
    /**
     * Store a newly created donation in storage.
     */
    public function store(StoreDonationRequest $request)
    {
        // The request is already validated by StoreDonationRequest
        // Log security event for audit trail
        Log::info('Donation submission attempt', [
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'email' => $request->email,
            'amount' => $request->amount,
            'donation_type' => $request->donation_type,
            'payment_method' => $request->payment_method,
            'timestamp' => now(),
            'referer' => $request->header('referer'),
            'is_ajax' => $request->ajax(),
        ]);



        try {
            DB::beginTransaction();

            // Prevent duplicate submissions within a short window (idempotency)
            // Check for identical pending/completed donation from same email and amount in last 2 minutes
            $duplicate = Donation::where('amount', $request->amount)
                ->where('donation_type', $request->donation_type)
                ->where('status', '!=', 'failed')
                ->where('created_at', '>=', now()->subMinutes(2))
                ->whereHas('donor', function($q) use ($request) {
                    $q->where('email', strtolower(trim($request->email)));
                })
                ->first();

            if ($duplicate) {
                Log::warning('Blocked potential duplicate donation submission', [
                    'email' => $request->email,
                    'amount' => $request->amount,
                    'duplicate_id' => $duplicate->id,
                    'ip' => $request->ip()
                ]);
                
                DB::rollBack();
                
                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'We are already processing your donation. Please check your email for confirmation.',
                        'is_duplicate' => true
                    ]);
                }
                return redirect()->back()->with('info', 'We are already processing your donation.');
            }

            // Find or create donor
            $donor = $this->findOrCreateDonor($request);
            
            // Calculate fee if fee recovery is enabled and payment method has a fee
            $feeAmount = 0;
            $feeRecovery = $request->boolean('fee_recovery', false);
            
            Log::info('Donation fee calculation', [
                'fee_recovery' => $feeRecovery,
                'payment_code' => $request->payment_code ?? null,
                'base_amount' => $request->amount,
            ]);
            
            if ($feeRecovery && $request->has('payment_code') && !empty($request->payment_code)) {
                $paymentMethod = \App\Models\PaymentMethod::where('code', $request->payment_code)->first();
                if ($paymentMethod && $paymentMethod->fee_type && $paymentMethod->fee_amount) {
                    $donationAmount = floatval($request->amount);
                    
                    if ($paymentMethod->fee_type === 'percentage') {
                        $feeAmount = ($donationAmount * floatval($paymentMethod->fee_amount)) / 100;
                        $feeAmount = round($feeAmount, 4); // Match frontend precision (4 decimals)
                    } elseif ($paymentMethod->fee_type === 'fixed') {
                        $feeAmount = floatval($paymentMethod->fee_amount);
                    }
                    
                    Log::info('Fee calculated', [
                        'payment_method' => $paymentMethod->code,
                        'fee_type' => $paymentMethod->fee_type,
                        'fee_amount_config' => $paymentMethod->fee_amount,
                        'calculated_fee' => $feeAmount,
                        'donation_amount' => $donationAmount,
                    ]);
                }
            }
            
            // Create donation with donor_id
            $donation = new Donation();
            $donation->donor_id = $donor->id; // Ensure donor_id is not null
            $donation->amount = floatval($request->amount);
            $donation->fee_amount = round($feeAmount, 2);
            // Calculate total_amount with proper rounding to match frontend
            $donation->total_amount = $feeRecovery 
                ? round(floatval($request->amount) + $feeAmount, 2) 
                : floatval($request->amount);
            
            Log::info('Donation amounts set', [
                'amount' => $donation->amount,
                'fee_amount' => $donation->fee_amount,
                'total_amount' => $donation->total_amount,
                'fee_recovery' => $feeRecovery,
            ]);
            // Set type based on donation_type from request (recurring or one_time)
            $donation->type = $request->donation_type ?? 'one_time';
            $donation->donation_type = $request->donation_type;
            
            // Set initial status to pending_authorization (draft)
            // This prevents premature record creation in active lists and allows cron cleanup
            $donation->status = 'pending_authorization';
            
            $donation->payment_method = $request->payment_method;
            $donation->payment_reference = null;
            $donation->receipt_number = Donation::generateReceiptNumber();
            $donation->fee_recovery = $feeRecovery;
            $donation->is_anonymous = false;
            $donation->donor_message = $request->message;
            
            // Set recurring payment fields if this is a recurring donation
            if ($request->donation_type === 'recurring') {
                $frequency = $request->input('recurring_frequency', 'monthly');
                $startDate = $request->input('recurring_start_date') ? \Carbon\Carbon::parse($request->input('recurring_start_date')) : now()->addDay();
                $recurrenceTimes = (int) $request->input('recurrence_times', 0);
                
                $isPerpetual = $recurrenceTimes === 0;
                $endDate = null;
                
                if (!$isPerpetual) {
                    $monthsToAdd = 1;
                    if ($frequency === 'quarterly') $monthsToAdd = 3;
                    if ($frequency === 'yearly') $monthsToAdd = 12;
                    
                    // End date is start date + (times * frequency)
                    $endDate = $startDate->copy()->addMonths($monthsToAdd * $recurrenceTimes);
                }
                
                $donation->recurring_frequency = $frequency;
                $donation->recurring_start_date = $startDate;
                $donation->recurring_end_date = $endDate;
                $donation->recurring_installments = $recurrenceTimes > 0 ? $recurrenceTimes : null;
                $donation->recurring_status = 'pending_authorization';
                $donation->next_recurring_date = $startDate;
                
                $donation->recurring_details = [
                    'frequency' => $frequency,
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate ? $endDate->format('Y-m-d') : null,
                    'recurrence_times' => $recurrenceTimes,
                    'recurring_installments' => $recurrenceTimes > 0 ? $recurrenceTimes : null,
                    'perpetual' => $isPerpetual,
                    'donation_type' => 'recurring',
                    'created_at' => now()->toISOString(),
                ];
            }
            
            // Link to campaign if provided
            if ($request->campaign_id) {
                $donation->campaign_id = $request->campaign_id;
            } elseif ($request->campaign_slug) {
                $campaign = \App\Models\Campaign::where('slug', $request->campaign_slug)->first();
                if ($campaign) {
                    $donation->campaign_id = $campaign->id;
                }
            }
            
            // Handle payment slip upload for offline payments
            $paymentSlipPath = null;
            if ($request->payment_method === 'offline' && $request->hasFile('payment_slip')) {
                Log::info('Processing payment slip upload', [
                    'file_name' => $request->file('payment_slip')->getClientOriginalName(),
                    'file_size' => $request->file('payment_slip')->getSize(),
                    'mime_type' => $request->file('payment_slip')->getMimeType(),
                    'extension' => $request->file('payment_slip')->getClientOriginalExtension(),
                ]);
                
                $paymentSlipPath = $this->storePaymentSlip($request->file('payment_slip'), $donation->receipt_number);
                $donation->payment_slip_path = $paymentSlipPath;
            } elseif ($request->payment_method === 'offline') {
                Log::warning('Offline payment requested but no payment slip file found', [
                    'has_file' => $request->hasFile('payment_slip'),
                    'all_files' => $request->allFiles(),
                ]);
            }
            
            $donation->payment_details = [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'submitted_at' => now()->toISOString(),
                'campaign_id' => $donation->campaign_id,
                'campaign_slug' => $request->campaign_slug,
                'payment_slip_uploaded' => $paymentSlipPath ? true : false,
            ];
            $donation->save();
            
            DB::commit();
            
            // Log successful donation creation for audit trail
            Log::info('Donation created successfully', [
                'donation_id' => $donation->id,
                'donor_id' => $donation->donor_id,
                'campaign_id' => $donation->campaign_id,
                'amount' => $donation->amount,
                'donation_type' => $donation->donation_type,
                'email' => $donation->payment_details['email'],
                'donor_name' => $donor->full_name,
                'payment_method' => $donation->payment_method,
                'recurring_frequency' => $donation->recurring_frequency,
                'recurring_status' => $donation->recurring_status,
                'ip_address' => $request->ip(),
                'timestamp' => now(),
            ]);

            // Handle different payment methods
            switch ($request->payment_method) {
                case 'credit':
                    // For online payments, redirect to payment gateway
                    return $this->redirectToPaymentGateway($donation, $donor, $request);
                
                case 'test':
                    // Automatically complete test payments
                    $donation->update([
                        'status' => 'completed',
                        'processed_at' => now(),
                        'payment_reference' => 'TEST-' . \Illuminate\Support\Str::random(10),
                        'recurring_status' => ($donation->donation_type === 'recurring') ? 'active' : $donation->recurring_status
                    ]);
                    
                    \App\Models\Payment::create([
                        'donation_id' => $donation->id,
                        'reference' => $donation->payment_reference,
                        'amount' => $donation->total_amount,
                        'customer_name' => $donor->full_name,
                        'customer_email' => $donor->email,
                        'customer_phone' => $donor->phone,
                        'payment_method' => 'test',
                        'status' => 'completed',
                        'completed_at' => now(),
                        'payment_details' => $donation->payment_details,
                    ]);

                    return $this->processOfflineDonation($donation, $donor);
                    
                case 'offline':
                    // For offline donations, set status to pending (manual review needed)
                    // This moves it out of pending_authorization so it's visible to admin
                    $donation->update([
                        'status' => 'pending',
                        'recurring_status' => ($donation->donation_type === 'recurring') ? 'active' : $donation->recurring_status
                    ]);
                    
                    // Create a payment record for the transaction log (marked as pending)
                    \App\Models\Payment::create([
                        'donation_id' => $donation->id,
                        'reference' => 'OFF-' . time() . '-' . \Illuminate\Support\Str::random(6),
                        'amount' => $donation->total_amount,
                        'customer_name' => $donor->full_name,
                        'customer_email' => $donor->email,
                        'customer_phone' => $donor->phone,
                        'payment_method' => 'offline',
                        'status' => 'pending',
                        'payment_details' => $donation->payment_details,
                    ]);

                    return $this->processOfflineDonation($donation, $donor);
                    
                default:
                    // Default to offline processing
                    $donation->update([
                        'status' => 'pending',
                        'recurring_status' => ($donation->donation_type === 'recurring') ? 'active' : $donation->recurring_status
                    ]);

                    // Create a payment record for the transaction log (marked as pending)
                    \App\Models\Payment::create([
                        'donation_id' => $donation->id,
                        'reference' => 'OFF-' . time() . '-' . \Illuminate\Support\Str::random(6),
                        'amount' => $donation->total_amount,
                        'customer_name' => $donor->full_name,
                        'customer_email' => $donor->email,
                        'customer_phone' => $donor->phone,
                        'payment_method' => 'offline',
                        'status' => 'pending',
                        'payment_details' => $donation->payment_details,
                    ]);

                    return $this->processOfflineDonation($donation, $donor);
            }
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            // Log security event for failed attempts (don't expose sensitive error details)
            Log::warning('Donation creation failed', [
                'error_type' => get_class($e),
                'message' => $e->getMessage(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'email' => $request->email ?? 'unknown',
                'amount' => $request->amount ?? 'unknown',
                'timestamp' => now(),
                'error_code' => $e->getCode(),
            ]);
            
            // Return JSON response for AJAX requests, otherwise redirect with error
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'There was an error processing your donation. Please try again.'
                ], 500);
            } else {
                return redirect()->back()->with('error', 'There was an error processing your donation. Please try again.');
            }
        }
    }

    /**
     * Find existing donor by email or create a new one.
     */
    private function findOrCreateDonor(StoreDonationRequest $request): Donor
    {
        $email = strtolower(trim($request->email));
        
        // Try to find existing donor by email
        $donor = Donor::where('email', $email)->first();
        
        if ($donor) {
            // Update existing donor information if needed
            $this->updateDonorInfo($donor, $request);
            Log::info('Donation linked to existing donor', [
                'donor_id' => $donor->id,
                'email' => $email,
                'donor_name' => $donor->full_name,
            ]);
            return $donor;
        }
        
        // Create new donor profile
        $donor = Donor::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $email,
            'phone' => null, // Not provided in donation form
            'address' => null,
            'city' => null,
            'state' => null,
            'country' => null,
            'postal_code' => null,
            'date_of_birth' => null,
            'gender' => null,
            'occupation' => null,
            'company' => null,
            'notes' => $request->message,
            'is_anonymous' => false,
            'email_opt_in' => true, // Default to opt-in for donors
            'sms_opt_in' => false,
            'communication_preferences' => [],
            'total_donated' => 0,
            'donation_count' => 0,
            'last_donation_at' => null,
            'email_verified_at' => now(), // Auto-verify email for donation
        ]);
        
        // Create user account for the new donor if one doesn't exist
        $this->createUserAccountForDonor($donor, $request);
        
        Log::info('New donor profile created for donation', [
            'donor_id' => $donor->id,
            'email' => $email,
            'donor_name' => $donor->full_name,
        ]);
        
        return $donor;
    }

    /**
     * Update existing donor information if needed.
     */
    private function updateDonorInfo(Donor $donor, StoreDonationRequest $request): void
    {
        $updates = [];
        
        // Update name if different (in case donor changed name)
        if ($donor->first_name !== $request->first_name) {
            $updates['first_name'] = $request->first_name;
        }
        if ($donor->last_name !== $request->last_name) {
            $updates['last_name'] = $request->last_name;
        }
        
        // Add message to notes if provided
        if ($request->message && !empty(trim($request->message))) {
            $existingNotes = $donor->notes ?? '';
            $newNote = "Donation message: " . trim($request->message);
            $updates['notes'] = $existingNotes ? $existingNotes . "\n\n" . $newNote : $newNote;
        }
        
        if (!empty($updates)) {
            $donor->update($updates);
            Log::info('Donor information updated', [
                'donor_id' => $donor->id,
                'updates' => array_keys($updates),
            ]);
        }
    }

    /**
     * Create user account for new donor and send password reset link.
     */
    private function createUserAccountForDonor(Donor $donor, StoreDonationRequest $request): void
    {
        try {
            // Check if user already exists with this email
            $existingUser = User::where('email', $donor->email)->first();
            
            if ($existingUser) {
                // Link existing user to donor if not already linked
                if (!$existingUser->donor_id) {
                    $existingUser->donor_id = $donor->id;
                    $existingUser->save();
                }
                if (!$donor->user_id) {
                    $donor->user_id = $existingUser->id;
                    $donor->save();
                }
                
                Log::info('Linked existing user account to new donor', [
                    'user_id' => $existingUser->id,
                    'donor_id' => $donor->id,
                    'email' => $donor->email,
                ]);
                return;
            }
            
            // Get donor role
            $donorRole = Role::where('name', 'donor')->first();
            
            if (!$donorRole) {
                Log::warning('Donor role not found, cannot create user account', [
                    'donor_id' => $donor->id,
                    'email' => $donor->email,
                ]);
                return;
            }
            
            // Create new user account with temporary password
            $temporaryPassword = Str::random(16);
            $user = User::create([
                'name' => $donor->full_name,
                'email' => $donor->email,
                'password' => Hash::make($temporaryPassword),
                'role_id' => $donorRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
                'donor_id' => $donor->id,
            ]);
            
            // Link donor to user
            $donor->user_id = $user->id;
            $donor->save();
            
            // Send Welcome Email
            $this->sendWelcomeEmail($user, $temporaryPassword);
            
            Log::info('Created new user account for donor and sent welcome email', [
                'user_id' => $user->id,
                'donor_id' => $donor->id,
                'email' => $donor->email,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to create user account for donor', [
                'donor_id' => $donor->id,
                'email' => $donor->email,
                'error' => $e->getMessage(),
            ]);
            // Don't fail the donation if user creation fails
        }
    }
    
    /**
     * Send welcome email to new donor
     */
    private function sendWelcomeEmail(User $user, string $tempPassword): void
    {
        try {
            Mail::to($user->email)->send(new \App\Mail\WelcomeNewUser($user, $tempPassword));
            Log::info('Welcome email sent for new donor from controller', ['user_id' => $user->id]);
        } catch (\Exception $e) {
            Log::error('Failed to send welcome email', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send password reset link to new user.
     */
    private function sendPasswordResetLink(User $user): void
    {
        try {
            $status = Password::sendResetLink(['email' => $user->email]);
            
            if ($status === Password::RESET_LINK_SENT) {
                Log::info('Password reset link sent to new user', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                ]);
            } else {
                Log::warning('Failed to send password reset link', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'status' => $status,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error sending password reset link', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Update donor statistics after donation.
     */
    private function updateDonorStatistics(Donor $donor, float $amount): void
    {
        DB::transaction(function () use ($donor, $amount) {
            $donor->increment('donation_count');
            $donor->increment('total_donated', $amount);
            $donor->update(['last_donation_at' => now()]);
            
            Log::info('Donor statistics updated', [
                'donor_id' => $donor->id,
                'new_total_donated' => $donor->fresh()->total_donated,
                'new_donation_count' => $donor->fresh()->donation_count,
            ]);
        });
    }
    
    /**
     * Send donation thank you email via Laravel Mailer with PDF receipt.
     */
    private function sendDonationEmailViaLaravel(Donation $donation, Donor $donor): void
    {
        try {
            Mail::to($donor->email)->send(new \App\Mail\DonationThankYou($donation, $donor));

            Log::info('Email with PDF receipt sent successfully via Laravel Mailer', [
                'donor_email' => $donor->email,
                'donation_id' => $donation->id,
                'receipt_number' => $donation->receipt_number,
            ]);
        } catch (\Exception $e) {
            Log::error('Error sending donation email via Laravel Mailer', [
                'donor_email' => $donor->email,
                'donation_id' => $donation->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Redirect to payment gateway for online payments
     */
    private function redirectToPaymentGateway(Donation $donation, Donor $donor, Request $request)
    {
        try {
            // Generate unique reference for payment
            $reference = 'PAY_' . time() . '_' . \Illuminate\Support\Str::random(8);

            // Get payment code from request if available
            $paymentCode = $request->has('payment_code') && !empty($request->payment_code) 
                ? $request->payment_code 
                : 'kiplepay';
            
            // Create payment record (use total_amount if fee recovery is enabled)
            $paymentAmount = $donation->fee_recovery ? $donation->total_amount : $donation->amount;
            
            $payment = \App\Models\Payment::create([
                'reference' => $reference,
                'amount' => $paymentAmount,
                'customer_name' => $donor->full_name,
                'customer_email' => $donor->email,
                'customer_phone' => $donor->phone ?? '',
                'donation_id' => $donation->id,
                'status' => 'pending',
                'payment_method' => $paymentCode,
            ]);

            // Update donation with payment reference
            $donation->update(['payment_reference' => $reference]);

            // Store payment reference in session
            session(['payment_reference' => $reference]);

            // Prepare payment data for KiplePay (use total_amount if fee recovery is enabled)
            $paymentAmount = $donation->fee_recovery ? $donation->total_amount : $donation->amount;
            
            $paymentData = [
                'reference' => $reference,
                'amount' => $paymentAmount,
                'customer_name' => $donor->full_name,
                'email' => $donor->email,
                'phone' => $donor->phone ?? '',
                'country' => 'Malaysia',
                'date' => now()->format('d F Y'),
            ];

            // Add payment_code if provided in the request
            if ($request->has('payment_code') && !empty($request->payment_code)) {
                $paymentData['payment_code'] = $request->payment_code;
            }

            // Add recurring payment data if this is a recurring donation
            if ($donation->donation_type === 'recurring') {
                $paymentData['donation_type'] = 'recurring';
                $paymentData['recurring_frequency'] = $donation->recurring_frequency;
                $paymentData['recurring_start_date'] = $donation->recurring_start_date->format('Y-m-d');
                $paymentData['recurring_end_date'] = $donation->recurring_end_date ? $donation->recurring_end_date->format('Y-m-d') : null;
                $paymentData['recurring_installments'] = $donation->recurring_installments;
                $paymentData['recurring_perpetual'] = $donation->recurring_details['perpetual'] ?? ($donation->recurring_end_date === null);
                $paymentData['recurrence_times'] = $donation->recurring_details['recurrence_times'] ?? 0;
            }

            // Use KiplePay service to create payment request
            $kiplePayService = app(\App\Services\KiplePayService::class);

            // SPECIAL HANDLING FOR RECURRING DONATIONS
            if ($donation->donation_type === 'recurring') {
                $redirectUrl = $kiplePayService->initiateRecurringPayment($paymentData);
                
                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'redirect_url' => $redirectUrl
                    ]);
                }
                
                return redirect($redirectUrl);
            }

            $kiplePayData = $kiplePayService->createPaymentRequest($paymentData);

            Log::info('Redirecting to payment gateway', [
                'donation_id' => $donation->id,
                'payment_id' => $payment->id,
                'reference' => $reference,
                'amount' => $donation->amount,
            ]);

            // Handle AJAX request for online gateway redirect
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'redirect_html' => view('payment.redirect', [
                        'gatewayUrl' => $kiplePayService->getGatewayUrl(),
                        'paymentData' => $kiplePayData,
                    ])->render()
                ]);
            }

            // Return redirect view to payment gateway
            return view('payment.redirect', [
                'gatewayUrl' => $kiplePayService->getGatewayUrl(),
                'paymentData' => $kiplePayData,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to redirect to payment gateway', [
                'donation_id' => $donation->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'There was an error processing your payment. Please try again.'
            ], 500);
        }
    }


    /**
     * Process offline donation (no payment processing)
     */
    private function processOfflineDonation(Donation $donation, Donor $donor)
    {
        try {
            // Update donor statistics
            $this->updateDonorStatistics($donor, $donation->amount);

            // Note: Campaign progress is NOT updated for offline donations until status changes to 'completed'
            // This will be handled when admin manually verifies the payment and updates status

            // Send thank you email (don't fail the entire process if email fails)
            $emailSent = false;
            try {
                $this->sendDonationEmailViaLaravel($donation, $donor);
                $emailSent = true;
            } catch (\Exception $emailError) {
                Log::warning('Failed to send donation email, but continuing with donation processing', [
                    'donation_id' => $donation->id,
                    'donor_email' => $donor->email,
                    'email_error' => $emailError->getMessage(),
                ]);
            }

            // Check if this is a new user account
            $isNewUser = $donor->user_id && User::where('id', $donor->user_id)->where('created_at', '>=', now()->subMinutes(5))->exists();
            
            $message = 'Thank you for your offline donation!';
            
            // Add recurring donation information
            if ($donation->donation_type === 'recurring') {
                $message .= ' This is a recurring donation that will be processed monthly.';
            }
            
            // Add email status to message
            if ($emailSent) {
                $message .= ' A confirmation email with your receipt has been sent to ' . $donor->email . '.';
            } else {
                $message .= ' We will send you a confirmation email shortly.';
            }
            
            // Add payment slip information to the message
            if ($donation->payment_slip_path) {
                $message .= ' We have received your payment slip and will process your donation once payment is verified.';
            } else {
                $message .= ' We will contact you regarding payment arrangements.';
            }
            
            if ($isNewUser) {
                $message .= ' We\'ve also created an account for you - please check your email for a password reset link to access your donor dashboard.';
            }

            Log::info('Offline donation processed successfully', [
                'donation_id' => $donation->id,
                'donor_id' => $donor->id,
                'status' => $donation->status,
                'amount' => $donation->amount,
                'campaign_id' => $donation->campaign_id,
                'payment_slip_path' => $donation->payment_slip_path,
                'receipt_number' => $donation->receipt_number,
                'email_sent' => $emailSent,
                'campaign_update_status' => 'pending_verification',
            ]);

            return response()->json([
                'success' => true,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to process offline donation', [
                'donation_id' => $donation->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'There was an error processing your offline donation. Please try again.'
            ], 500);
        }
    }

    /**
     * Handle donation form login
     */
    public function login(Request $request)
    {
        // Validate login request
        $request->validate([
            'login_email' => 'required|email|max:255',
            'login_password' => 'required|string|min:8|max:255',
        ]);

        try {
            // Find user by email
            $user = User::where('email', $request->login_email)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'No account found with this email address.'
                ], 404);
            }

            // Check password
            if (!Hash::check($request->login_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid password. Please try again.'
                ], 401);
            }

            // Check if user is active
            if (!$user->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your account is inactive. Please contact support.'
                ], 403);
            }

            // Create Laravel session for the user
            Auth::login($user, true); // true = remember me

            // Find associated donor
            $donor = $user->donor;

            // Log successful login for donation with session info
            Log::info('Donation login successful with session created', [
                'user_id' => $user->id,
                'email' => $user->email,
                'session_id' => session()->getId(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Login successful! You are now logged in and can proceed with your donation.',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'first_name' => $user->name, // Use name as first_name for consistency
                    'last_name' => '', // Empty last_name since User model uses single name field
                    'email' => $user->email,
                    'phone' => $user->phone ?? ($donor->phone ?? ''),
                ],
                'session_created' => true,
                'csrf_token' => csrf_token() // Return new CSRF token after session regeneration
            ]);

        } catch (\Exception $e) {
            Log::error('Donation login failed', [
                'email' => $request->login_email,
                'error' => $e->getMessage(),
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred during login. Please try again.'
            ], 500);
        }
    }

    /**
     * Handle logout for donation form
     */
    public function logout(Request $request)
    {
        try {
            Log::info('Donation logout attempt', [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'session_id' => session()->getId(),
            ]);

            $user = Auth::user();
            
            if ($user) {
                Log::info('Donation logout successful', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'session_id' => session()->getId(),
                    'ip_address' => $request->ip(),
                ]);
                
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            } else {
                Log::info('Donation logout - no user found', [
                    'ip_address' => $request->ip(),
                    'session_id' => session()->getId(),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'You have been logged out successfully.',
                'csrf_token' => csrf_token() // Return new CSRF token after session regeneration
            ]);

        } catch (\Exception $e) {
            Log::error('Donation logout failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred during logout. Please try again.'
            ], 500);
        }
    }
    
    /**
     * Update campaign progress for a donation
     */
    private function updateCampaignProgress(Donation $donation): void
    {
        if (!$donation->campaign_id) {
            return;
        }

        try {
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
        } catch (\Exception $e) {
            Log::error('Failed to update campaign progress', [
                'donation_id' => $donation->id,
                'campaign_id' => $donation->campaign_id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Store payment slip file
     */
    private function storePaymentSlip($file, $receiptNumber)
    {
        try {
            // Create directory if it doesn't exist
            // Create directory name
            $directory = 'payment_slips/' . date('Y/m');
            
            // Generate unique filename
            $extension = $file->getClientOriginalExtension();
            $filename = 'payment_slip_' . $receiptNumber . '_' . time() . '.' . $extension;
            
            // Store the file using the public disk
            // checks if directory exists and creates it if not automatically
            $filePath = $file->storeAs($directory, $filename, 'public');
            
            Log::info('Payment slip stored successfully', [
                'receipt_number' => $receiptNumber,
                'file_path' => $filePath,
                'original_name' => $file->getClientOriginalName(),
                'file_extension' => $extension,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
            
            return $filePath;
            
        } catch (\Exception $e) {
            Log::error('Failed to store payment slip', [
                'receipt_number' => $receiptNumber,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            throw new \Exception('Failed to store payment slip. Please try again.');
        }
    }
}

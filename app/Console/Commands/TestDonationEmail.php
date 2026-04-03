<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Donation;
use App\Models\Donor;
use App\Notifications\DonationThankYouNotification;

class TestDonationEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:donation-email {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test donation thank you email with PDF receipt';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        // Find or create a test donor
        $donor = Donor::where('email', $email)->first();
        
        if (!$donor) {
            $donor = Donor::create([
                'first_name' => 'Test',
                'last_name' => 'Donor',
                'email' => $email,
                'email_verified_at' => now(),
            ]);
            $this->info('Created test donor: ' . $donor->full_name);
        } else {
            $this->info('Using existing donor: ' . $donor->full_name);
        }
        
        // Create a test donation
        $donation = Donation::create([
            'donor_id' => $donor->id,
            'amount' => 100.00,
            'fee_amount' => 0,
            'total_amount' => 100.00,
            'type' => 'one_time',
            'status' => 'completed',
            'payment_method' => 'test',
            'receipt_number' => Donation::generateReceiptNumber(),
            'fee_recovery' => false,
            'is_anonymous' => false,
            'donor_message' => 'This is a test donation message.',
            'payment_details' => [
                'first_name' => $donor->first_name,
                'last_name' => $donor->last_name,
                'email' => $donor->email,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Test Command',
                'submitted_at' => now()->toISOString(),
            ],
        ]);
        
        $this->info('Created test donation: ' . $donation->receipt_number);
        
        // Send the email
        try {
            $this->info('Sending donation thank you email...');
            $this->info('Mail driver: ' . config('mail.default'));
            
            $donor->notify(new DonationThankYouNotification($donation, $donor));
            $this->info('✅ Thank you email sent successfully to ' . $email);
            
            // Check if using log driver
            if (config('mail.default') === 'log') {
                $this->warn('⚠️  Using LOG driver - email was logged, not actually sent');
                $this->info('Check storage/logs/laravel.log for the email content');
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Failed to send email: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
            return 1;
        }
        
        return 0;
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DonationService;
use App\Models\Donation;
use App\Models\Donor;

class TestDonationProcessing extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:donation-processing {donation_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test donation processing functionality';

    /**
     * Execute the console command.
     */
    public function handle(DonationService $donationService)
    {
        $donationId = $this->argument('donation_id');
        
        if ($donationId) {
            $donation = Donation::find($donationId);
            if (!$donation) {
                $this->error("Donation with ID {$donationId} not found.");
                return 1;
            }
        } else {
            // Create a test donation
            $donor = Donor::first();
            if (!$donor) {
                $this->error('No donors found. Please create a donor first.');
                return 1;
            }
            
            $donation = Donation::create([
                'donor_id' => $donor->id,
                'amount' => 100.00,
                'fee_amount' => 0,
                'total_amount' => 100.00,
                'type' => 'one_time',
                'status' => 'pending',
                'payment_method' => 'kiplepay',
                'receipt_number' => Donation::generateReceiptNumber(),
                'fee_recovery' => false,
                'is_anonymous' => false,
                'payment_details' => [
                    'test' => true,
                    'created_at' => now()->toISOString(),
                ],
            ]);
            
            $this->info("Created test donation with ID: {$donation->id}");
        }
        
        $this->info("Testing donation processing for donation ID: {$donation->id}");
        
        // Test the processing
        $result = $donationService->processCompletedDonation($donation);
        
        if ($result) {
            $this->info('✅ Donation processing completed successfully!');
            $this->info("Donation status: {$donation->fresh()->status}");
            $this->info("Processed at: {$donation->fresh()->processed_at}");
            
            $donor = $donation->donor->fresh();
            $this->info("Donor statistics updated:");
            $this->info("  - Total donated: RM " . number_format($donor->total_donated, 2));
            $this->info("  - Donation count: {$donor->donation_count}");
            $this->info("  - Last donation: {$donor->last_donation_at}");
        } else {
            $this->error('❌ Donation processing failed!');
            return 1;
        }
        
        return 0;
    }
}

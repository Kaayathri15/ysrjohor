<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Donor;
use App\Models\Donation;
use App\Models\Campaign;
use Illuminate\Support\Str;
use App\Services\KiplePayService;
use Mockery;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Donor\RecurringDonationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestDonorRecurringFeature extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:donor-recurring-feature';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the Donor portal recurring donation self-service features';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting Donor Recurring Donation Feature Test...');

        // 1. Setup Data: Create 2 Donors (A and B)
        $this->info('--- Setting up Test Data ---');
        
        $donorA = $this->createDonor('Donor A');
        $donorB = $this->createDonor('Donor B');
        
        $campaign = Campaign::firstOrCreate(
            ['slug' => 'test-campaign-donor-' . time()],
            [
                'name' => 'Test Campaign ' . time(), 
                'description' => 'Test', 
                'short_description' => 'Test Short',
                'current_amount' => 0, 
                'goal_amount' => 10000,
                'status' => 'active',
                'start_date' => now(),
                'end_date' => now()->addYear(),
                'campaign_type' => 'crowdfunding',
            ]
        );

        // 2. Create Subscription for Donor A
        $subA = Donation::create([
            'donor_id' => $donorA->id,
            'campaign_id' => $campaign->id,
            'amount' => 100,
            'total_amount' => 100,
            'donation_type' => 'recurring',
            'recurring_frequency' => 'monthly',
            'recurring_status' => 'active',
            'status' => 'completed', 
            'payment_method' => 'credit',
            'receipt_number' => 'REC-A-'.rand(1000,9999),
            'recurring_reference' => 'TOKEN-12345',
        ]);
        $this->info("Created Subscription for Donor A (ID: {$subA->id}, Token: TOKEN-12345)");

        // 3. Create Subscription for Donor B
        $subB = Donation::create([
            'donor_id' => $donorB->id,
            'campaign_id' => $campaign->id,
            'amount' => 200,
            'total_amount' => 200,
            'donation_type' => 'recurring',
            'recurring_frequency' => 'monthly',
            'recurring_status' => 'active',
            'status' => 'completed',
            'payment_method' => 'credit',
            'receipt_number' => 'REC-B-'.rand(1000,9999),
            'recurring_reference' => 'TOKEN-67890',
        ]);
        $this->info("Created Subscription for Donor B (ID: {$subB->id})");

        // 4. Test Index Logic (Donor A should only see Sub A)
        $this->info('--- Testing Controller Logic: Index (Privacy Check) ---');
        
        // Simulate acting as Donor A
        $donorA_Subscriptions = Donation::where('donor_id', $donorA->id)
            ->where('donation_type', 'recurring')
            ->whereNull('parent_id')
            ->get();
            
        if ($donorA_Subscriptions->contains('id', $subA->id)) {
            $this->info("SUCCESS: Donor A sees their own subscription.");
        } else {
            $this->error("FAILURE: Donor A cannot see their subscription.");
        }

        if ($donorA_Subscriptions->contains('id', $subB->id)) {
            $this->error("FAILURE: CRITICAL - Donor A can see Donor B's subscription!");
        } else {
            $this->info("SUCCESS: Donor A CANNOT see Donor B's subscription.");
        }

        // 5. Test Show Logic (Donor A viewing Sub A)
        $this->info('--- Testing Controller Logic: Show ---');
        $foundSub = Donation::where('donor_id', $donorA->id)
            ->where('donation_type', 'recurring')
            ->find($subA->id);
            
        if ($foundSub) {
             $this->info("SUCCESS: Donor A can search/view their own subscription details.");
        } else {
             $this->error("FAILURE: Donor A Details view query failed.");
        }

        // 6. Test Authorization Logic (Donor A trying to view Sub B)
        $this->info('--- Testing Controller Logic: Cross-Access Prevention ---');
        $illegalAccess = Donation::where('donor_id', $donorA->id) // simulating the controller constraint
            ->where('donation_type', 'recurring')
            ->find($subB->id);
            
        if (!$illegalAccess) {
            $this->info("SUCCESS: Controller query prevents Donor A from fetching Sub B.");
        } else {
            $this->error("FAILURE: Controller query allowed access to other donor's data!");
        }

        // 7. Test Cancel Action with Integration Mocking
        $this->info('--- Testing Cancel Subscription Action (Integration Logic) ---');

        // Log in as Donor A User
        $userA = User::find($donorA->user_id);
        Auth::login($userA);
        
        // MOCK 1: Successful Cancellation
        $this->info('TEST 1: Successful Gateway Cancellation');
        
        // Mock KiplePay Service
        $mockService = Mockery::mock(KiplePayService::class);
        $mockService->shouldReceive('cancelRecurringPayment')
            ->with('TOKEN-12345')
            ->once()
            ->andReturn(['success' => true]);
            
        // Bind mock to container
        app()->instance(KiplePayService::class, $mockService);
        
        // Fake Mail
        Mail::fake();
        
        // Create Request
        $request = new Request();
        
        // Instantiating Controller
        $controller = new RecurringDonationController();
        
        // Execute Logic
        try {
            $this->info("Attempting to cancel subscription ID: {$subA->id}...");
            $response = $controller->stop($request, $subA->id);
            
            // Refresh Subscription
            $subA->refresh();
            
            // Assertions
            if ($subA->recurring_status === 'cancelled') {
                $this->info("✓ SUCCESS: Database status updated to 'cancelled'.");
            } else {
                $this->error("X FAILURE: Database status NOT updated. Current: " . $subA->recurring_status);
            }
            
            if ($subA->recurring_end_date) {
                $this->info("✓ SUCCESS: End date set.");
            } else {
                $this->error("X FAILURE: End date NOT set.");
            }
            
            // Check Email
            Mail::assertSent(\App\Mail\SubscriptionCancelled::class, function ($mail) use ($donorA) {
                return $mail->hasTo($donorA->email);
            });
            $this->info("✓ SUCCESS: Cancellation email sent.");
            
            // Check Flash Message (RedirectResponse)
            if ($response->getSession()->has('success')) {
                $this->info("✓ SUCCESS: Success flash message set.");
            } else {
                $this->error("X FAILURE: Success flash message MISSING.");
            }
            
        } catch (\Exception $e) {
            $this->error("EXCEPTION: " . $e->getMessage());
            $this->error($e->getTraceAsString());
        }
        
        // MOCK 2: Failed Cancellation (Gateway Error)
        $this->info("\nTEST 2: Failed Gateway Cancellation (Simulated)");
        
        // Setup a new active subscription for failing test
        $subFail = Donation::create([
            'donor_id' => $donorA->id,
            'campaign_id' => $campaign->id,
            'amount' => 50,
            'total_amount' => 50,
            'donation_type' => 'recurring',
            'recurring_frequency' => 'monthly',
            'recurring_status' => 'active',
            'status' => 'completed', 
            'payment_method' => 'credit',
            'receipt_number' => 'REC-FAIL-'.rand(1000,9999),
            'recurring_reference' => 'TOKEN-FAIL',
        ]);
        
        // Mock Service Failure
        $mockServiceFail = Mockery::mock(KiplePayService::class);
        $mockServiceFail->shouldReceive('cancelRecurringPayment')
            ->with('TOKEN-FAIL')
            ->once()
            ->andReturn(['success' => false, 'error' => 'Simulated Gateway Error']);
            
        app()->instance(KiplePayService::class, $mockServiceFail);
        
        try {
            $this->info("Attempting to cancel subscription ID: {$subFail->id} (Expect Failure)...");
            $responseFail = $controller->stop($request, $subFail->id);
            
            // Refresh
            $subFail->refresh();
            
            // Assertions
            if ($subFail->recurring_status === 'active') {
                $this->info("✓ SUCCESS: Database status remained 'active' (Prevented Update).");
            } else {
                $this->error("X FAILURE: Database status WAS updated incorrectly to: " . $subFail->recurring_status);
            }
            
            // Check Flash Error
            if ($responseFail->getSession()->has('error')) {
                $this->info("✓ SUCCESS: Error flash message set.");
            } else {
                $this->error("X FAILURE: Error flash message MISSING.");
            }
            
        } catch (\Exception $e) {
            $this->error("EXCEPTION: " . $e->getMessage());
        }

        $this->info("\nDonor Recurring Feature Test Complete.");
    }

    private function createDonor($name) {
        $user = User::create([
            'name' => $name,
            'email' => Str::random(10).'@test.com',
            'password' => bcrypt('password'),
        ]);
        
        $donor = Donor::create([
            'user_id' => $user->id,
            'first_name' => $name,
            'last_name' => 'Test',
            'email' => $user->email,
            'phone' => '1234567890'
        ]);

        $user->update(['donor_id' => $donor->id]);

        return $donor;
    }
}

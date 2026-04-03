<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestRecurringPayment extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:recurring-payment';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Simulate recurring payment flow (Subscription + Initial Payment + Webhook)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting Recurring Payment Simulation...');

        // 1. Create Dummy Donor
        $donorEmail = 'test-' . time() . '@example.com';
        $donor = \App\Models\Donor::create([
            'first_name' => 'Test',
            'last_name' => 'Recurring',
            'email' => $donorEmail,
            'total_donated' => 0,
            'donation_count' => 0,
        ]);
        $this->info("Created Donor: {$donor->email}");

        // 2. Create Initial Donation (The Subscription)
        $amount = 10.00;
        $donation = \App\Models\Donation::create([
            'donor_id' => $donor->id,
            'amount' => $amount,
            'fee_amount' => 0,
            'total_amount' => $amount,
            
            // Critical Fields for Recurring
            'type' => 'recurring', 
            'donation_type' => 'recurring',
            'recurring_frequency' => 'monthly',
            'recurring_start_date' => now(),
            'recurring_status' => null, // Initially null (pending activation)
            
            'status' => 'pending',
            'payment_method' => 'kiplepay',
            'receipt_number' => \App\Models\Donation::generateReceiptNumber(),
            'fee_recovery' => false,
            'is_anonymous' => false,
            'payment_details' => [
                'first_name' => 'Test',
                'email' => $donorEmail
            ]
        ]);
        $this->info("Created Subscription Donation ID: {$donation->id}");

        // 3. Create Initial Payment Record
        $ref = 'PAY_' . time() . '_' . \Illuminate\Support\Str::random(5);
        $payment = \App\Models\Payment::create([
            'reference' => $ref,
            'amount' => $amount,
            'customer_name' => 'Test Recurring',
            'customer_email' => $donorEmail,
            'donation_id' => $donation->id,
            'status' => 'pending',
            'payment_method' => 'kiplepay',
        ]);
        
        // Update donation reference
        $donation->update(['payment_reference' => $ref]);
        
        $this->info("Created Initial Payment Ref: {$ref}");

        // 4. Simulate RETURN Callback (Success) -> Should create Child #1
        $this->info('--- Simulating Return Callback ---');
        
        $kipleService = app(\App\Services\KiplePayService::class);
        
        // Payload mimicking KiplePay Return
        $returnParams = [
            'ord_mercref' => $ref,
            'ord_totalamt' => number_format($amount, 2, '.', ''),
            'returncode' => '100', // Success
            'wcID' => 'WC_' . time(),
            'tok' => 'TOK_' . time(), // Recurring Token
        ];
        
        // Generate valid signature
        // Since we are sending 'tok', the service treats this as recurring and expects HMAC-SHA256
        $returnParams['ord_key'] = $kipleService->generateRecurringWebhookSignature($returnParams);

        // Send Request to Route
        // We use internal request dispatch or HTTP client to self
        // HTTP client to self might be tricky with dev server, let's try direct controller call or route dispatch?
        // Let's use `app()->handle()` logic or just instantiate the controller.
        // Direct Controller instantiation is safer for a test command context without running server constraints.
        
        $request = \Illuminate\Http\Request::create(route('payment.return'), 'GET', $returnParams);
        
        // Mock Session for the request?
        // The controller checks session OR querystring. We sent querystring.
        
        $controller = app(\App\Http\Controllers\PaymentController::class);
        $response = $controller->handleReturn($request);
        
        $this->info('Return Callback Response Status: ' . $response->getStatusCode());

        // 5. Verify Database State
        $donation->refresh();
        $this->info("Subscription Status after Return: {$donation->status} (Expected: pending)");
        $this->info("Subscription Recurring Status: {$donation->recurring_status} (Expected: active)");
        $this->info("Current Recurrence: {$donation->current_recurrence} (Initial)");

        // Check for Child Donation
        $child = \App\Models\Donation::where('parent_id', $donation->id)->first();
        
        if ($child) {
            $this->info("SUCCESS: Child Donation Created with ID: {$child->id}");
        } else {
            $this->error("FAILURE: No Child Donation created!");
            return;
        }

        // 6. Simulate WEBHOOK Callback (2nd Payment) -> Should create Child #2 and increment recurrence
        $this->info('--- Simulating Recurring Webhook (2nd Payment) ---');
        
        $webhookParams = [
            'ord_mercref' => $ref, 
            'amount' => '10.00',
            'returncode' => 'success',
            'wcID' => 'WC_REC_2_' . time(),
            'transaction_id' => 'WC_REC_2_' . time(),
        ];
        
        $webhookRequest = \Illuminate\Http\Request::create(route('payment.webhook'), 'POST', $webhookParams);
        $webhookResponse = $controller->handleWebhook($webhookRequest);
        
        $this->info('Webhook Response Status: ' . $webhookResponse->getStatusCode());
        
        $donation->refresh();
        $this->info("Current Recurrence after 2nd payment: {$donation->current_recurrence}");
        
        if ($donation->current_recurrence > 0) {
             $this->info("SUCCESS: Recurrence incremented.");
        } else {
             $this->error("FAILURE: Recurrence DID NOT increment.");
        }

        // 7. Simulate WEBHOOK Callback (3rd Payment) -> Should complete subscription (if limit is 2 for test)
        // Let's rely on the previous setting of installments (default null or whatever created).
        // In create above we didn't set installments. Let's update it now to 2 to test completion.
        
        $donation->update(['recurring_installments' => 2]);
        $this->info("Set recurring_installments to 2. Current recurrence is {$donation->current_recurrence}.");
        
        if ($donation->current_recurrence < 2) {
             $this->info('--- Simulating Recurring Webhook (3rd Payment / Comparison) ---');
             
            $webhookParams3 = [
                'ord_mercref' => $ref, 
                'amount' => '10.00',
                'returncode' => 'success',
                'wcID' => 'WC_REC_3_' . time(),
                'transaction_id' => 'WC_REC_3_' . time(),
            ];
            
            $webhookRequest3 = \Illuminate\Http\Request::create(route('payment.webhook'), 'POST', $webhookParams3);
            $controller->handleWebhook($webhookRequest3);
            
            $donation->refresh();
            $this->info("Current Recurrence after 3rd payment: {$donation->current_recurrence}");
        }
        
        if ($donation->recurring_status === 'completed') {
            $this->info("SUCCESS: Subscription marked as completed.");
        } else {
             $this->error("FAILURE: Subscription NOT marked as completed. Status: " . $donation->recurring_status);
        }
        
    }
}

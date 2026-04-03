<?php

namespace Database\Seeders;

use App\Models\Donation;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Get an existing donation or create one if none exist
        $donation = Donation::first();
        
        if (!$donation) {
            // Should not happen if other seeders ran, but fallback safe
            return;
        }

        // 2. Create a One-Time Payment
        Payment::create([
            'reference' => 'PAY_' . strtoupper(Str::random(10)),
            'amount' => 100.00,
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'donation_id' => $donation->id,
            'status' => 'completed',
            'payment_method' => 'kiplepay',
            'transaction_id' => 'TXN_' . Str::random(10),
            'completed_at' => now(),
            'is_recurring_charge' => false,
            'billing_cycle_number' => null,
        ]);

        // 3. Create a Recurring Parent Donation (Subscription)
        $recurringParent = Donation::create([
            'donor_id' => $donation->donor_id,
            'campaign_id' => $donation->campaign_id,
            'amount' => 50.00,
            'fee_amount' => 0.00,
            'total_amount' => 50.00,
            'type' => 'one_time',
            'donation_type' => 'recurring',
            'recurring_frequency' => 'monthly',
            'status' => 'pending',
            'recurring_status' => 'active',
            'payment_method' => 'kiplepay',
            'receipt_number' => 'RCP-REC-PARENT-' . time(),
        ]);

        // 4. Create First Recurring Payment (Transaction 1)
        $recurringChild1 = Donation::create([
            'donor_id' => $donation->donor_id,
            'campaign_id' => $donation->campaign_id,
            'parent_id' => $recurringParent->id,
            'amount' => 50.00,
            'fee_amount' => 0.00,
            'total_amount' => 50.00,
            'type' => 'one_time',
            'donation_type' => 'one_time', // Child is one-time
            'status' => 'completed',
            'payment_method' => 'kiplepay',
            'receipt_number' => 'RCP-REC-CHILD1-' . time(),
        ]);

        Payment::create([
            'reference' => 'PAY_REC_1_' . strtoupper(Str::random(8)),
            'amount' => 50.00,
            'customer_name' => 'Jane Smith',
            'customer_email' => 'jane@example.com',
            'donation_id' => $recurringChild1->id,
            'status' => 'completed',
            'payment_method' => 'kiplepay',
            'transaction_id' => 'TXN_REC_1',
            'completed_at' => now()->subMonth(),
            'is_recurring_charge' => true,
            'billing_cycle_number' => 1,
        ]);

        // 5. Create Second Recurring Payment (Transaction 2)
        $recurringChild2 = Donation::create([
            'donor_id' => $donation->donor_id,
            'campaign_id' => $donation->campaign_id,
            'parent_id' => $recurringParent->id,
            'amount' => 50.00,
            'fee_amount' => 0.00,
            'total_amount' => 50.00,
            'type' => 'one_time',
            'donation_type' => 'one_time',
            'status' => 'completed',
            'payment_method' => 'kiplepay',
            'receipt_number' => 'RCP-REC-CHILD2-' . time(),
        ]);

        Payment::create([
            'reference' => 'PAY_REC_2_' . strtoupper(Str::random(8)),
            'amount' => 50.00,
            'customer_name' => 'Jane Smith',
            'customer_email' => 'jane@example.com',
            'donation_id' => $recurringChild2->id,
            'status' => 'completed',
            'payment_method' => 'kiplepay',
            'transaction_id' => 'TXN_REC_2',
            'completed_at' => now(),
            'is_recurring_charge' => true,
            'billing_cycle_number' => 2,
        ]);
    }
}

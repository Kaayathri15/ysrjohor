<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PaymentMethod;

class VerifyPaymentMethods extends Command
{
    protected $signature = 'payment-methods:verify';
    protected $description = 'Verify all payment methods from config are in database';

    public function handle()
    {
        $methods = config('payment_methods.methods', []);
        $expectedCodes = array_keys($methods);
        $dbCodes = PaymentMethod::pluck('code')->toArray();
        
        $missing = array_diff($expectedCodes, $dbCodes);
        $extra = array_diff($dbCodes, $expectedCodes);
        
        $this->info("Expected payment methods: " . count($expectedCodes));
        $this->info("Found in database: " . count($dbCodes));
        
        if (empty($missing) && empty($extra)) {
            $this->info("✓ All payment methods are properly synced!");
            return 0;
        }
        
        if (!empty($missing)) {
            $this->error("Missing in database:");
            foreach ($missing as $code) {
                $this->line("  - {$code}: " . ($methods[$code]['name'] ?? 'Unknown'));
            }
        }
        
        if (!empty($extra)) {
            $this->warn("Extra in database (not in config):");
            foreach ($extra as $code) {
                $this->line("  - {$code}");
            }
        }
        
        return 1;
    }
}


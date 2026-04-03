<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PaymentMethod;

class UpdateBankingIcons extends Command
{
    protected $signature = 'payment-methods:update-all-icons';
    protected $description = 'Update icons for all payment methods';

    // Map of payment method codes to appropriate Font Awesome icons
    private $methodIcons = [
        // Credit/Debit Cards
        'CC' => 'credit-card',
        
        // Online Banking - FPX Banks
        'MYBB' => 'university', // Maybank
        'MYBB2E' => 'university', // Maybank2e
        'CIMB' => 'university', // CIMB Bank
        'PUBB' => 'university', // Public Bank
        'RHBB' => 'university', // RHB Bank
        'HLBB' => 'university', // Hong Leong Bank
        'AMBB' => 'university', // AmBank
        'BIBB' => 'university', // Bank Islam
        'AFBB' => 'university', // Affin Bank
        'ALBB' => 'university', // Alliance Bank
        'AGRB' => 'university', // Agrobank
        'BSNB' => 'university', // Bank Simpanan Nasional
        'BMMB' => 'university', // Bank Muamalat
        'BKRB' => 'university', // Bank Kerjasama Rakyat
        'HSBC' => 'university', // HSBC Bank
        'OCBC' => 'university', // OCBC Bank
        'SCBB' => 'university', // Standard Chartered
        'UOBB' => 'university', // UOB Bank
        'KFHB' => 'university', // Kuwait Finance House
        'DSBB' => 'university', // DBS Bank
        'FPX' => 'university', // FPX Generic
        'FPX_B2B' => 'building', // FPX B2B
        
        // E-Wallets
        'TNG' => 'mobile-alt', // Touch 'n Go
        'GRABPAY' => 'mobile-alt', // GrabPay
        'BOOST' => 'mobile-alt', // Boost
        'MAE' => 'mobile-alt', // Maybank MAE
        'SHOPEEPAY' => 'mobile-alt', // ShopeePay
        
        // QR Payments
        'DNQR' => 'qrcode', // DuitNow QR
        
        // Other Methods
        'WEBCASH' => 'coins', // WebCash
        'WECHAT' => 'comment', // WeChat Pay
        'ALIPAY' => 'comment', // Alipay
        'GPAY' => 'mobile-alt', // Google Pay
    ];

    public function handle()
    {
        $this->info('Updating icons for all payment methods...');
        
        // Get all payment methods
        $allMethods = PaymentMethod::all();
        $updated = 0;
        $skipped = 0;
        
        foreach ($allMethods as $method) {
            // Check if icon mapping exists for this code
            if (isset($this->methodIcons[$method->code])) {
                $icon = $this->methodIcons[$method->code];
                
                // Only update if icon is different or null
                if ($method->icon !== $icon) {
                    $method->update(['icon' => $icon]);
                    $this->line("✓ Updated {$method->name} ({$method->code}) with icon: {$icon}");
                    $updated++;
                } else {
                    $this->line("  {$method->name} ({$method->code}) already has icon: {$icon}");
                    $skipped++;
                }
            } else {
                // Assign default icon based on category if no specific mapping
                $defaultIcon = $this->getDefaultIconForCategory($method->category);
                if ($method->icon !== $defaultIcon) {
                    $method->update(['icon' => $defaultIcon]);
                    $this->line("✓ Updated {$method->name} ({$method->code}) with default icon: {$defaultIcon}");
                    $updated++;
                } else {
                    $skipped++;
                }
            }
        }
        
        $this->info("\n✓ Updated {$updated} payment method(s) with icons.");
        if ($skipped > 0) {
            $this->info("  {$skipped} method(s) already had correct icons.");
        }
        return 0;
    }
    
    private function getDefaultIconForCategory($category): string
    {
        return match($category) {
            'cards' => 'credit-card',
            'online_banking', 'fpx_banks' => 'university',
            'e_wallets' => 'mobile-alt',
            'qr' => 'qrcode',
            default => 'wallet',
        };
    }
}


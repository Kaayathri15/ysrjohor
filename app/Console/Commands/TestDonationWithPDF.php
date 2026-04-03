<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Donation;
use App\Models\Donor;
use App\Http\Controllers\DonationController;
use Illuminate\Support\Facades\Log;

class TestDonationWithPDF extends Command
{
    protected $signature = 'test:donation-pdf {email}';
    protected $description = 'Test donation flow with PDF receipt generation';

    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info("Testing donation flow with PDF receipt for: {$email}");
        
        try {
            // Create or find a test donor
            $donor = Donor::where('email', $email)->first();
            if (!$donor) {
                $donor = Donor::create([
                    'first_name' => 'Test',
                    'last_name' => 'Donor',
                    'email' => $email,
                    'phone' => '+1234567890',
                    'address' => '123 Test Street',
                    'city' => 'Test City',
                    'state' => 'TS',
                    'country' => 'Test Country',
                    'postal_code' => '12345',
                    'donation_count' => 0,
                    'total_donated' => 0,
                ]);
                $this->info("Created test donor: {$donor->id}");
            } else {
                $this->info("Using existing donor: {$donor->id}");
            }
            
            // Create a test donation
            $donation = Donation::create([
                'donor_id' => $donor->id,
                'amount' => 100.00,
                'total_amount' => 100.00,
                'payment_method' => 'test',
                'donor_message' => 'Test donation for PDF receipt verification',
                'receipt_number' => 'TEST-' . time(),
                'status' => 'completed',
            ]);
            
            $this->info("Created test donation: {$donation->id}");
            $this->info("Receipt number: {$donation->receipt_number}");
            
            // Test PDF generation
            $this->info("Generating PDF receipt...");
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('emails.donation-receipt-pdf', [
                'donation' => $donation,
                'donor' => $donor,
            ]);
            $pdf->setPaper('A4', 'portrait');
            $pdfContent = $pdf->output();
            
            $this->info("✅ PDF generated successfully! Size: " . strlen($pdfContent) . " bytes");
            
            // Test email sending with PDF
            $this->info("Sending email with PDF attachment...");
            $controller = new DonationController();
            $reflection = new \ReflectionClass($controller);
            $method = $reflection->getMethod('sendDonationEmailViaResend');
            $method->setAccessible(true);
            
            $method->invoke($controller, $donation, $donor);
            
            $this->info("✅ Email with PDF receipt sent successfully!");
            $this->info("Check your inbox at: {$email}");
            $this->info("The email should contain a PDF attachment named: donation-receipt-{$donation->receipt_number}.pdf");
            
        } catch (\Exception $e) {
            $this->error("❌ Test failed: " . $e->getMessage());
            Log::error('PDF donation test failed', [
                'email' => $email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
        
        return 0;
    }
}

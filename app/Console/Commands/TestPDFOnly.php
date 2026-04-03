<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Donation;
use App\Models\Donor;
use Barryvdh\DomPDF\Facade\Pdf;

class TestPDFOnly extends Command
{
    protected $signature = 'test:pdf-only';
    protected $description = 'Generate PDF receipt only (no email)';

    public function handle()
    {
        $this->info("Generating PDF receipt only...");
        
        try {
            // Get the latest test donation
            $donation = Donation::where('receipt_number', 'like', 'TEST-%')
                ->orderBy('created_at', 'desc')
                ->first();
            
            if (!$donation) {
                $this->error("No test donation found. Please run test:donation-pdf first.");
                return 1;
            }
            
            $donor = $donation->donor;
            
            $this->info("Using donation: {$donation->receipt_number}");
            $this->info("Donor: {$donor->first_name} {$donor->last_name}");
            
            // Generate PDF
            $pdf = Pdf::loadView('emails.donation-receipt-pdf', [
                'donation' => $donation,
                'donor' => $donor,
            ]);
            $pdf->setPaper('A4', 'portrait');
            
            // Save PDF to storage for inspection
            $filename = 'test-receipt-' . $donation->receipt_number . '.pdf';
            $pdf->save(storage_path('app/' . $filename));
            
            $this->info("✅ PDF generated successfully!");
            $this->info("File saved to: storage/app/{$filename}");
            $this->info("File size: " . number_format(filesize(storage_path('app/' . $filename))) . " bytes");
            
            // Try to open the file (Windows)
            if (PHP_OS_FAMILY === 'Windows') {
                $this->info("Opening PDF file...");
                exec("start " . storage_path('app/' . $filename));
            }
            
        } catch (\Exception $e) {
            $this->error("❌ PDF generation failed: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}

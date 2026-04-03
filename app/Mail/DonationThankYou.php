<?php

namespace App\Mail;

use App\Models\Donation;
use App\Models\Donor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class DonationThankYou extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Donation $donation,
        public Donor $donor
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Receipt & Thank You for Your Donation - #' . $this->donation->receipt_number,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.donation-thank-you',
            with: [
                'donation' => $this->donation,
                'donor' => $this->donor,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        try {
            Log::info('Generating PDF receipt for email attachment', ['donation_id' => $this->donation->id]);
            
            // Generate PDF content directly here. Since this runs in queue, it's fine.
            $pdf = Pdf::loadView('emails.donation-receipt-pdf', [
                'donation' => $this->donation,
                'donor' => $this->donor,
            ]);
            $pdf->setPaper('A4', 'portrait');
            $pdfContent = $pdf->output();

            return [
                Attachment::fromData(fn () => $pdfContent, 'donation-receipt-' . $this->donation->receipt_number . '.pdf')
                    ->withMime('application/pdf'),
            ];
        } catch (\Exception $e) {
            Log::error('Failed to attach PDF receipt in Mailable', [
                'donation_id' => $this->donation->id,
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }
}

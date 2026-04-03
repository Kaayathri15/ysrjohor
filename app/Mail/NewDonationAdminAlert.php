<?php

namespace App\Mail;

use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewDonationAdminAlert extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Donation $donation
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Alert: New Donation Received',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $campaignName = $this->donation->campaign ? $this->donation->campaign->name : 'General Donation'; // Changed title to name assuming Campaign model uses name

        return new Content(
            view: 'emails.admin-new-donation-alert',
            with: [
                'donorName' => $this->donation->donor->full_name,
                'campaignName' => $campaignName,
                'amount' => $this->donation->amount,
                'date' => $this->donation->created_at->format('d M Y, h:i A'),
                'transactionLink' => route('admin.donations.show', $this->donation->id),
            ]
        );
    }
}

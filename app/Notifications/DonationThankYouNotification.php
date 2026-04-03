<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Donation;
 
class DonationThankYouNotification extends Notification
{
    use Queueable;

    protected $donation;

    /**
     * Create a new notification instance.
     */
    public function __construct(Donation $donation)
    {
        $this->donation = $donation;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        // Construct the mail message using the unified template
        return (new MailMessage)
            ->subject('Thank You for Your Donation - ' . config('app.name'))
            ->view('emails.donation-thank-you', [
                'donation' => $this->donation,
                'notifiable' => $notifiable
            ]);
            
        /* REMOVED ATTACHMENT LOGIC:
           The code previously generated a PDF here and used ->attachData().
           This has been removed as per the requirement to send the receipt 
           in a separate email later.
        */
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return [
            'donation_id' => $this->donation->id,
            'amount' => $this->donation->amount,
            'transaction_id' => $this->donation->transaction_id,
        ];
    }
}
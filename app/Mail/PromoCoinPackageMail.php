<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PromoCoinPackageMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;
    public $user, $coinPackage;
    /**
     * Create a new message instance.
     */
    public function __construct($user, $coinPackage)
    {
        $this->user = $user;
        $this->coinPackage = $coinPackage;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '⏰ 48-Hour Flash Offer: Buy $' . $this->coinPackage->dollar . ' in Lync Coins, Get $' . $this->coinPackage->coin . ' FREE!',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.promo-coin-package',
            with: [
                'user' => $this->user,
                'coinPackage' => $this->coinPackage,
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
        return [];
    }
}

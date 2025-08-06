<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CoinPurchaseSuccessMail extends Mailable
{
    use Queueable, SerializesModels;
    public $name;
    public $coins;
    public $amount;
    /**
     * Create a new message instance.
     */
    public function __construct($name, $coins, $amount)
    {
        $this->name = $name;
        $this->coins = $coins;
        $this->amount = $amount;
    }
    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Lync Coin Purchase was Successful!',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.coin_success',
            with: [
                'name' => $this->name,
                'coins' => $this->coins,
                'amount' => $this->amount,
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

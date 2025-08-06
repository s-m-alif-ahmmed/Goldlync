<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeadsMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $assign_order_to_pro;

    public function __construct($assign_order_to_pro)
    {
        $this->assign_order_to_pro = $assign_order_to_pro;
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'A New Leads here');
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.leads',
            with: [
                'assign_order_to_pro' => $this->assign_order_to_pro,
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

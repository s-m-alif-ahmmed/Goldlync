<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JobPostingConfirmationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;
    public $user;
    public $desc;
    public $budget;
    /**
     * Create a new message instance.
     */
    public function __construct($user, $desc, $budget)
    {
        $this->user = $user;
        $this->desc = $desc;
        $this->budget = $budget;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Job Is Live, '. $this->user->name .'! Pros Are Ready to Help',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.job-posting-confirm',
            with: [
                'user' => $this->user,
                'desc' => $this->desc,
                'budget' => $this->budget,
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

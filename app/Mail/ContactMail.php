<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $first_name;
    public $last_name;
    public $email;
    public $phone_number;
    public $contact_message;

    public function __construct($first_name, $last_name, $email,  $phone_number, $contact_message)
    {
        $this->first_name = $first_name;
        $this->last_name = $last_name;
        $this->email = $email;
        $this->phone_number = $phone_number;
        $this->contact_message = $contact_message;
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'A New Contact Message');
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.contact',
            with: [
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'phone_number' => $this->phone_number,
                'contact_message' => $this->contact_message,
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

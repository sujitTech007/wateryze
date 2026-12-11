<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactUsConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $email,
        public string $businessType,
        public string $phone,
        public string $contactMessage,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Thank you for contacting Wateryze');
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-us-confirmation',
            text: 'emails.contact-us-confirmation-text',
        );
    }
}

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewsletterSubscriptionConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $email) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Thanks for subscribing to Wateryze');
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.newsletter-subscription-confirmation',
            text: 'emails.newsletter-subscription-confirmation-text',
        );
    }
}

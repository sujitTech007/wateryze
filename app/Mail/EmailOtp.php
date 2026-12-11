<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmailOtp extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $code,
        public string $purpose,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: match ($this->purpose) {
                'signup' => 'Verify your Wateryze email address',
                'password_reset' => 'Your Wateryze password reset code',
                default => 'Your Wateryze sign-in code',
            },
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.email-otp',
            text: 'emails.email-otp-text',
        );
    }
}

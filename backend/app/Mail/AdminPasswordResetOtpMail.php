<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminPasswordResetOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $otp,
        public int $expiresMinutes = 10
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Your Admin Password Reset OTP ({$this->otp}) — Eyob.dev",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-password-reset-otp',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

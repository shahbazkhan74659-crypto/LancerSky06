<?php

namespace App\Mail;

use App\Services\OtpService;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * The password reset code email. Plain text on purpose: short, readable everywhere and
 * less likely to be flagged as spam than a styled message.
 */
class OtpMail extends Mailable
{
    public function __construct(public string $code) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your '.config('app.name').' password reset code',
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'mail.otp',
            with: ['minutes' => OtpService::EXPIRY_MINUTES],
        );
    }
}

<?php

namespace App\Mail;

use App\Models\MemberApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Automatic confirmation sent to the applicant after they submit a membership application.
 */
class MembershipApplicationReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public MemberApplication $application) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'We Have Received Your IESLWA Membership Application',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.membership.received',
            with: [
                'reference' => 'IESLWA-'.str_pad((string) $this->application->id, 5, '0', STR_PAD_LEFT),
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

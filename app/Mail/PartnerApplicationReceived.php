<?php

namespace App\Mail;

use App\Models\PartnerApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Automatic confirmation sent to the applicant after they submit a
 * "Become a Partner" enquiry.
 */
class PartnerApplicationReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PartnerApplication $application) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'We Have Received Your IESL WA Partnership Enquiry',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.partners.received',
            with: [
                'reference' => $this->application->reference,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

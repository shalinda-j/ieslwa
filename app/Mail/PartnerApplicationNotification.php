<?php

namespace App\Mail;

use App\Models\PartnerApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Notification sent to the organisation (partner enquiries address) whenever a
 * new "Become a Partner" enquiry is submitted through the website.
 */
class PartnerApplicationNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PartnerApplication $application, public ?string $ip = null) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New IESL WA Partnership Enquiry – '.$this->application->organization_name,
            replyTo: [new Address($this->application->email, $this->application->contact_name)],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.partners.notification',
            with: [
                'reference' => $this->application->reference,
                'ipAddress' => $this->ip ?: 'Not recorded',
                'adminUrl' => route('admin.partner-applications.show', $this->application),
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

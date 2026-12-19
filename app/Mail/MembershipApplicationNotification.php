<?php

namespace App\Mail;

use App\Models\MemberApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Notification sent to the organisation (President / membership notify address)
 * whenever a new membership application is submitted through the website.
 */
class MembershipApplicationNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public MemberApplication $application, public ?string $ip = null) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New IESLWA Membership Application – '.$this->application->applicant_name,
            replyTo: [new Address($this->application->applicant_email, $this->application->applicant_name)],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.membership.notification',
            with: [
                'reference' => 'IESLWA-'.str_pad((string) $this->application->id, 5, '0', STR_PAD_LEFT),
                'cvFilename' => $this->application->cv_path ? basename($this->application->cv_path) : 'Not provided',
                'ipAddress' => $this->ip ?: 'Not recorded',
                'adminUrl' => route('admin.applications.show', $this->application),
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

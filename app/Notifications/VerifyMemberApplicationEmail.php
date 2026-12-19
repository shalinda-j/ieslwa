<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class VerifyMemberApplicationEmail extends Notification
{
    use Queueable;

    public $application;

    /**
     * Create a new notification instance.
     */
    public function __construct($application)
    {
        $this->application = $application;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $verificationUrl = URL::temporarySignedRoute(
            'membership.verification.verify_member',
            now()->addMinutes(60),
            ['id' => $this->application->id, 'hash' => sha1($this->application->applicant_email)]
        );

        $cancelUrl = URL::temporarySignedRoute(
            'membership.cancel',
            now()->addDays(14), // Longer expiry for cancellation
            ['id' => $this->application->id, 'hash' => sha1($this->application->applicant_email)]
        );

        return (new MailMessage)
            ->subject('Verify Your IESL WA Membership Application')
            ->greeting('Hello '.$this->application->applicant_name.'!')
            ->line('Thank you for applying for IESL WA membership.')
            ->line('Please click the button below to verify your email address and complete your application.')
            ->action('Verify Email Address', $verificationUrl)
            ->line('If you submitted this application by mistake, you can cancel it below:')
            ->line('['.'Cancel Application'.']('.$cancelUrl.')')
            ->line('If you did not create an application, no further action is required.')
            ->line('Verification link expires in 60 minutes.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}

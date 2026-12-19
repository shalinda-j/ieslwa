<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VerifyMemberEmail extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public $member;

    /**
     * Create a new notification instance.
     */
    public function __construct($member)
    {
        $this->member = $member;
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
        $verificationUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'verification.verify_member',
            now()->addMinutes(60),
            ['id' => $this->member->id, 'hash' => sha1($this->member->email)]
        );

        return (new MailMessage)
            ->subject('Verify Your IESL WA Membership Application')
            ->greeting('Hello '.$this->member->first_name.'!')
            ->line('Thank you for applying for IESL WA membership.')
            ->line('Please click the button below to verify your email address and complete your application.')
            ->action('Verify Email Address', $verificationUrl)
            ->line('If you did not create an account, no further action is required.');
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

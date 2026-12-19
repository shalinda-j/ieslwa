<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewMemberApplication extends Notification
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
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Membership Application Needs Approval')
            ->line('A new membership application has been verified and is ready for your review.')
            ->line('Applicant: '.$this->application->applicant_name)
            ->line('Email: '.$this->application->applicant_email)
            ->line('Type: '.$this->application->membership_type)
            // ->action('Review Application', route('admin.applications.show', $this->application->id)) // Route to be created
            ->line('Please log in to the admin panel to review and approve/reject this application.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'application_id' => $this->application->id,
            'applicant_name' => $this->application->applicant_name,
            'type' => 'new_application_verified',
            'message' => 'New application from '.$this->application->applicant_name,
        ];
    }
}

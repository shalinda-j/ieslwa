<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewMemberIdAssigned extends Notification
{
    use Queueable;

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
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Member ID Assigned: '.$this->member->first_name.' '.$this->member->last_name)
            ->line('A new membership ID has been generated following application approval.')
            ->line('Member Name: '.$this->member->full_name)
            ->line('Email: '.$this->member->email)
            ->line('Membership ID: '.$this->member->membership_number)
            ->line('You can now proceed with any additional administrative tasks for this member.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'member_id' => $this->member->id,
            'member_name' => $this->member->full_name,
            'membership_number' => $this->member->membership_number,
            'type' => 'member_approved',
            'message' => 'New member approved: '.$this->member->full_name,
        ];
    }
}

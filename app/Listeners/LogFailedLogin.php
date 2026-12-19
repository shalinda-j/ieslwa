<?php

namespace App\Listeners;

use App\Models\LoginActivity;
use Illuminate\Auth\Events\Failed;

class LogFailedLogin
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Failed $event): void
    {
        // Log failed login attempt
        // The event->user might be null if email doesn't exist
        $userId = $event->user ? $event->user->id : null;
        $userType = $event->user ? get_class($event->user) : 'App\Models\User';

        LoginActivity::create([
            'user_id' => $userId,
            'user_type' => $userType,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'login_at' => now(),
            'event_type' => 'failed_login',
            'details' => [
                'email_attempted' => $event->credentials['email'] ?? null,
            ],
        ]);
    }
}

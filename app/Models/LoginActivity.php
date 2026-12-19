<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_type',
        'ip_address',
        'user_agent',
        'login_at',
        'event_type',
        'details',
    ];

    protected $casts = [
        'login_at' => 'datetime',
        'details' => 'array',
    ];

    public function userable()
    {
        return $this->morphTo(__FUNCTION__, 'user_type', 'user_id');
    }

    /**
     * Alias for userable relationship for backward compatibility
     */
    public function user()
    {
        return $this->userable();
    }

    /**
     * Log a login activity event.
     */
    public static function log(?int $userId, string $userType, string $eventType, array $details = []): self
    {
        return self::create([
            'user_id' => $userId,
            'user_type' => $userType,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'login_at' => now(),
            'event_type' => $eventType,
            'details' => $details,
        ]);
    }

    /**
     * Scope for login events.
     */
    public function scopeLogins($query)
    {
        return $query->where('event_type', 'login');
    }

    /**
     * Scope for failed login events.
     */
    public function scopeFailedLogins($query)
    {
        return $query->where('event_type', 'failed_login');
    }
}

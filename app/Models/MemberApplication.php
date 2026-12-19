<?php

namespace App\Models;

use Database\Factories\MemberApplicationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberApplication extends Model
{
    use HasFactory, \Illuminate\Notifications\Notifiable;

    protected static function newFactory()
    {
        return MemberApplicationFactory::new();
    }

    protected $fillable = [
        'applicant_name',
        'applicant_email',
        'applicant_phone',
        'status',
        'email_verification_token',
        'email_verified_at',
        'membership_type',
        'qualifications',
        'experience',
        'cv_path',
        'approved_by',
        'approved_at',
        'approval_notes',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',
        'rejection_reason',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'approved_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function routeNotificationForMail(): string
    {
        return $this->applicant_email;
    }

    public function member()
    {
        return $this->hasOne(Member::class);
    }

    /**
     * Get the user who approved the application.
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the user who cancelled the application.
     */
    public function canceller()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }
}

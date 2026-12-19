<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'user_id',
        'member_id',
        'registration_number',
        'attendee_name',
        'attendee_email',
        'attendee_phone',
        'organization',
        'designation',
        'special_requirements',
        'payment_status',
        'payment_method',
        'payment_reference',
        'amount_paid',
        'attendance_status',
        'certificate_issued',
        'certificate_number',
        'registered_at',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'certificate_issued' => 'boolean',
        'registered_at' => 'datetime',
    ];

    /**
     * Get the event.
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the member.
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Generate unique registration number.
     */
    public static function generateRegistrationNumber()
    {
        $year = date('Y');
        $lastReg = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $number = $lastReg ? (int) substr($lastReg->registration_number, -5) + 1 : 1;

        return 'REG'.$year.str_pad($number, 5, '0', STR_PAD_LEFT);
    }
}

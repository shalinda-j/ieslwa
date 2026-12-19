<?php

namespace App\Models;

use Database\Factories\MemberFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected static function newFactory()
    {
        return MemberFactory::new();
    }

    protected $fillable = [
        'member_application_id',
        'user_id',
        'membership_number',
        'membership_type_id',
        'title',
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'nationality',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
        'phone',
        'mobile',
        'email',
        'qualification',
        'institution',
        'year_of_graduation',
        'professional_experience',
        'current_employer',
        'job_title',
        'application_date',
        'approval_date',
        'status',
        'approved_by',
        'notes',
        'email_verified_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'application_date' => 'date',
        'approval_date' => 'date',
        'email_verified_at' => 'datetime',
        'year_of_graduation' => 'integer',
    ];

    /**
     * Get the user associated with the member.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function application()
    {
        return $this->belongsTo(MemberApplication::class, 'member_application_id');
    }

    /**
     * Get the membership type.
     */
    public function membershipType()
    {
        return $this->belongsTo(MembershipType::class);
    }

    /**
     * Get the user who approved this member.
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get event registrations for this member.
     */
    public function eventRegistrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    /**
     * Get full name attribute.
     */
    public function getFullNameAttribute()
    {
        return trim("{$this->title} {$this->first_name} {$this->last_name}");
    }

    /**
     * Scope for approved members.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope for pending members.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for rejected members.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope for active members.
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['approved']);
    }

    /**
     * Reserve and return the next unique membership number.
     */
    public static function generateMembershipNumber(): string
    {
        $prefix = 'IESLWA';

        return DB::transaction(function () use ($prefix): string {
            // Updating first makes the existing sequence row the serialization point
            // on both MySQL and SQLite. It does not rely on locking a member row that
            // may not exist yet.
            $updated = DB::table('membership_number_sequences')
                ->where('name', 'member')
                ->increment('last_number', 1, ['updated_at' => now()]);

            if ($updated !== 1) {
                throw new \RuntimeException('The membership number sequence is not initialized.');
            }

            $reservedNumber = (int) DB::table('membership_number_sequences')
                ->where('name', 'member')
                ->value('last_number');

            // Keep imported or manually assigned legacy numbers from colliding with
            // the sequence without database-specific numeric casts.
            $highestExisting = self::query()
                ->where('membership_number', 'like', "{$prefix}%")
                ->pluck('membership_number')
                ->reduce(function (int $highest, string $membershipNumber) use ($prefix): int {
                    $pattern = '/^'.preg_quote($prefix, '/').'(\d+)$/';

                    return preg_match($pattern, $membershipNumber, $matches)
                        ? max($highest, (int) $matches[1])
                        : $highest;
                }, 999);

            if ($highestExisting >= $reservedNumber) {
                $reservedNumber = $highestExisting + 1;

                DB::table('membership_number_sequences')
                    ->where('name', 'member')
                    ->update([
                        'last_number' => $reservedNumber,
                        'updated_at' => now(),
                    ]);
            }

            return $prefix.$reservedNumber;
        });
    }
}

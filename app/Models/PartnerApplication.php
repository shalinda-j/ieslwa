<?php

namespace App\Models;

use App\Enums\PartnerApplicationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PartnerApplication extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'organization_name',
        'contact_name',
        'email',
        'phone',
        'website_url',
        'tier_of_interest',
        'message',
        'status',
        'ip_address',
        'reviewed_by',
        'reviewed_at',
        'admin_notes',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'status' => PartnerApplicationStatus::class,
    ];

    /**
     * Newest applications first.
     */
    public function scopeNewest($query)
    {
        return $query->orderByDesc('created_at');
    }

    /**
     * Filter by status (accepts enum, string, or null for all).
     */
    public function scopeForStatus($query, $status)
    {
        if (! $status) {
            return $query;
        }

        $value = $status instanceof PartnerApplicationStatus ? $status->value : $status;

        return $query->where('status', $value);
    }

    /**
     * The admin user who reviewed the application.
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Short reference code for correspondence (e.g. IESLWA-P-00001).
     */
    public function getReferenceAttribute(): string
    {
        return 'IESLWA-P-'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }
}

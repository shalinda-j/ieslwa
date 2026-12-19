<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'event_type',
        'category_id',
        'venue',
        'venue_type',
        'online_link',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'registration_deadline',
        'max_participants',
        'current_participants',
        'registration_fee',
        'member_fee',
        'featured_image',
        'gallery_images',
        'status',
        'is_featured',
        'cpd_points',
        'organizer',
        'contact_person',
        'contact_email',
        'contact_phone',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'registration_deadline' => 'date',
        'max_participants' => 'integer',
        'current_participants' => 'integer',
        'registration_fee' => 'decimal:2',
        'member_fee' => 'decimal:2',
        'cpd_points' => 'decimal:2',
        'is_featured' => 'boolean',
        'gallery_images' => 'array',
    ];

    /**
     * Get the category.
     */
    public function category()
    {
        return $this->belongsTo(EventCategory::class, 'category_id');
    }

    /**
     * Get the creator.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get event registrations.
     */
    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    /**
     * Check if event is upcoming.
     */
    public function getIsUpcomingAttribute()
    {
        return $this->start_date >= Carbon::today();
    }

    /**
     * Check if registration is open.
     */
    public function getIsRegistrationOpenAttribute()
    {
        if ($this->registration_deadline && Carbon::parse($this->registration_deadline)->isPast()) {
            return false;
        }

        if ($this->max_participants && $this->current_participants >= $this->max_participants) {
            return false;
        }

        return $this->status === 'published' && $this->is_upcoming;
    }

    /**
     * Get available slots.
     */
    public function getAvailableSlotsAttribute()
    {
        if (! $this->max_participants) {
            return null;
        }

        return max(0, $this->max_participants - $this->current_participants);
    }

    /**
     * Scope for published events.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope for upcoming events.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', Carbon::today());
    }

    /**
     * Scope for featured events.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}

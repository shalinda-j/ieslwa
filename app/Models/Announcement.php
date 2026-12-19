<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'title',
        'content',
        'announcement_type',
        'priority',
        'event_id',
        'news_id',
        'link_url',
        'start_date',
        'end_date',
        'is_active',
        'show_on_homepage',
        'target_audience',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'show_on_homepage' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function news()
    {
        return $this->belongsTo(News::class, 'news_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('start_date')
                    ->orWhere('start_date', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('end_date')
                    ->orWhere('end_date', '>=', now());
            });
    }

    public function scopeHomepage($query)
    {
        return $query->where('show_on_homepage', true);
    }

    public function scopeForAudience($query, bool $isMember)
    {
        $audiences = $isMember ? ['all', 'members'] : ['all', 'public'];

        return $query->whereIn('target_audience', $audiences);
    }

    public function getUrlAttribute(): string
    {
        if ($this->event_id && $this->event && $this->event->slug) {
            return route('events.show', $this->event->slug);
        }
        if ($this->news_id && $this->news && $this->news->slug) {
            return route('news.show', $this->news->slug);
        }
        if (! empty($this->link_url)) {
            return $this->link_url;
        }

        return route('announcements.show', $this);
    }

    public function getLinkTargetLabelAttribute(): string
    {
        if ($this->event_id && $this->event) {
            return 'Event: '.$this->event->title;
        }
        if ($this->news_id && $this->news) {
            return 'News: '.$this->news->title;
        }
        if (! empty($this->link_url)) {
            return 'Custom URL';
        }

        return 'Announcement detail page';
    }
}

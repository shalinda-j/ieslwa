<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Carousel extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image_path',
        'opacity',
        'button_text',
        'button_link',
        'button_text_secondary',
        'button_link_secondary',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'opacity' => 'integer',
    ];

    /**
     * Scope to get only active carousels
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get carousels ordered
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    /**
     * Get the image URL for the carousel slide
     */
    public function getImageUrl(): string
    {
        if (! $this->image_path) {
            return asset('images/hero-placeholder.jpg');
        }

        // If it's already a full URL, return it directly
        if (Str::startsWith($this->image_path, ['http://', 'https://'])) {
            return $this->image_path;
        }

        // Check if file exists in public/storage (linked storage)
        $publicPath = public_path('storage/'.$this->image_path);
        if (file_exists($publicPath)) {
            return asset('storage/'.$this->image_path);
        }

        // Check if file exists directly in public folder
        $directPublicPath = public_path($this->image_path);
        if (file_exists($directPublicPath)) {
            return asset($this->image_path);
        }

        // Fallback to placeholder
        return asset('images/hero-placeholder.jpg');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryAlbum extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'cover_image',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get the asset URL for cover image
     */
    public function getCoverImageUrl(): string
    {
        $path = $this->cover_image ?: $this->images()->value('image_path');

        if (! $path) {
            return '';
        }

        // Check if path is in public folder (starts with 'Photo Gallery/')
        if (str_starts_with($path, 'Photo Gallery/') || str_starts_with($path, 'Committee/')) {
            return asset($path);
        }

        // Default to storage path
        return asset('storage/'.$path);
    }

    /**
     * Get images for this album
     */
    public function images()
    {
        return $this->hasMany(GalleryImage::class, 'album_id')->orderBy('order');
    }

    /**
     * Get image count accessor
     */
    public function getImageCountAttribute()
    {
        // Use cached count if loaded with withCount
        if (isset($this->attributes['images_count'])) {
            return $this->attributes['images_count'];
        }

        return $this->images()->count();
    }

    /**
     * Scope to get only active albums
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get albums ordered
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }
}

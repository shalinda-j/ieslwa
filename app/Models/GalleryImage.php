<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'album_id',
        'title',
        'image_path',
        'description',
        'order',
    ];

    protected $casts = [
        'album_id' => 'integer',
        'order' => 'integer',
    ];

    /**
     * Get the asset URL for this image
     */
    public function getImageUrl(): string
    {
        // Check if path is in public folder (starts with 'Photo Gallery/')
        if (str_starts_with($this->image_path, 'Photo Gallery/') || str_starts_with($this->image_path, 'Committee/')) {
            return asset($this->image_path);
        }

        // Default to storage path
        return asset('storage/'.$this->image_path);
    }

    /**
     * Get the album this image belongs to
     */
    public function album()
    {
        return $this->belongsTo(GalleryAlbum::class, 'album_id');
    }

    /**
     * Scope to get images ordered
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }
}

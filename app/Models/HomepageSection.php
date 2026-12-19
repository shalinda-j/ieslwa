<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @deprecated This model is currently NOT USED in the application.
 * Homepage content is managed via the Setting model with key-value pairs.
 * This model was created but never integrated with controllers/views/routes.
 * Consider either:
 * 1. Implementing HomepageSectionController to manage homepage sections dynamically
 * 2. Or removing this model and its migration if Settings approach is preferred
 * @see \App\Models\Setting for current homepage content management
 */
class HomepageSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_key',
        'title',
        'content',
        'image',
        'data',
        'order',
        'is_active',
    ];

    protected $casts = [
        'data' => 'array',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Scope to get only active sections
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get sections ordered
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    /**
     * Get section by key
     */
    public static function getByKey($key)
    {
        return static::where('section_key', $key)->first();
    }
}

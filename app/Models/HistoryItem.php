<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoryItem extends Model
{
    protected $fillable = [
        'type', 'year_label', 'title', 'description',
        'icon', 'icon_color', 'image_path', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    private static array $colorMap = [
        'brand' => ['dot' => 'bg-brand-600',   'node' => 'bg-brand-500',      'gradient' => 'from-brand-500 to-brand-700',        'label' => 'Brand Blue'],
        'emerald' => ['dot' => 'bg-emerald-600',  'node' => 'bg-luxury-emerald', 'gradient' => 'from-luxury-emerald to-luxury-teal', 'label' => 'Emerald Green'],
        'accent' => ['dot' => 'bg-accent-600',   'node' => 'bg-accent-500',     'gradient' => 'from-accent-500 to-accent-700',      'label' => 'Amber Gold'],
        'purple' => ['dot' => 'bg-purple-600',   'node' => 'bg-luxury-purple',  'gradient' => 'from-luxury-purple to-purple-700',   'label' => 'Purple'],
        'rose' => ['dot' => 'bg-rose-600',     'node' => 'bg-rose-500',       'gradient' => 'from-rose-500 to-rose-700',          'label' => 'Rose Red'],
        'sky' => ['dot' => 'bg-sky-600',      'node' => 'bg-sky-500',        'gradient' => 'from-sky-500 to-sky-700',            'label' => 'Sky Blue'],
    ];

    public function getNodeColorClass(): string
    {
        return self::$colorMap[$this->icon_color]['node'] ?? 'bg-brand-500';
    }

    public function getGradientClass(): string
    {
        return self::$colorMap[$this->icon_color]['gradient'] ?? 'from-brand-500 to-brand-700';
    }

    public function getColorLabel(): string
    {
        return self::$colorMap[$this->icon_color]['label'] ?? 'Brand Blue';
    }

    public static function colorOptions(): array
    {
        return array_map(fn ($v) => $v['label'], self::$colorMap);
    }

    public static function allColorOptions(): array
    {
        return self::$colorMap;
    }

    public function getImageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return asset('storage/'.$this->image_path);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeTimeline($query)
    {
        return $query->where('type', 'timeline');
    }

    public function scopeValueCards($query)
    {
        return $query->where('type', 'value_card');
    }
}

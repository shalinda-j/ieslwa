<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCommittee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'chair_name',
        'icon',
        'icon_color',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    // ──────────────────────────────────────────────
    // Color system — matches the gradients used in committees.blade.php
    // ──────────────────────────────────────────────

    const COLOR_MAP = [
        'brand'   => [
            'gradient' => 'from-brand-500 to-brand-700',
            'label'    => 'Brand Red',
        ],
        'emerald' => [
            'gradient' => 'from-luxury-emerald to-luxury-teal',
            'label'    => 'Emerald',
        ],
        'accent'  => [
            'gradient' => 'from-accent-500 to-accent-700',
            'label'    => 'Gold',
        ],
        'purple'  => [
            'gradient' => 'from-luxury-pink to-luxury-purple',
            'label'    => 'Purple',
        ],
        'rose'    => [
            'gradient' => 'from-rose-500 to-rose-700',
            'label'    => 'Rose',
        ],
        'sky'     => [
            'gradient' => 'from-sky-500 to-sky-700',
            'label'    => 'Sky Blue',
        ],
    ];

    public static function allColorOptions(): array
    {
        return self::COLOR_MAP;
    }

    public function getGradientClass(): string
    {
        return self::COLOR_MAP[$this->icon_color]['gradient'] ?? 'from-brand-500 to-brand-700';
    }

    public function getColorLabel(): string
    {
        return self::COLOR_MAP[$this->icon_color]['label'] ?? ucfirst($this->icon_color);
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }
}

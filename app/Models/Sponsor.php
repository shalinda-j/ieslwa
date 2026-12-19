<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sponsor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo_path',
        'website_url',
        'description',
        'tier',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Display hierarchy: lower number = shown first / more prominent.
     * Drives the tier order on the public /sponsors page
     * (principal -> platinum -> gold -> silver -> bronze -> general).
     * `principal` is the headline tier rendered as a full-width spotlight card;
     * `general` is the dense catch-all grid of general supporters.
     */
    public const TIER_ORDER = [
        'principal' => 1,
        'platinum' => 2,
        'gold' => 3,
        'silver' => 4,
        'bronze' => 5,
        'general' => 6,
    ];

    /**
     * Single source of truth for tier presentation, consumed by the public page
     * and the admin panel. `star` is the Tailwind text-colour for the star icon
     * (and the no-logo placeholder); `grid` is the responsive card grid.
     */
    public const TIER_META = [
        'principal' => [
            'label' => 'Principal Sponsor',
            'star' => 'text-accent-500',          // gold — the headline
            'grid' => 'grid-cols-1',
        ],
        'platinum' => [
            'label' => 'Platinum Sponsors',
            'star' => 'text-slate-500',
            'grid' => 'grid-cols-2 md:grid-cols-3',
        ],
        'gold' => [
            'label' => 'Gold Sponsors',
            'star' => 'text-amber-500',
            'grid' => 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-4',
        ],
        'silver' => [
            'label' => 'Silver Sponsors',
            'star' => 'text-slate-400',
            'grid' => 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-5',
        ],
        'bronze' => [
            'label' => 'Bronze Sponsors',
            'star' => 'text-orange-500',
            'grid' => 'grid-cols-2 sm:grid-cols-4 lg:grid-cols-5',
        ],
        'general' => [
            'label' => 'General Sponsors',
            'star' => 'text-emerald-500',
            'grid' => 'grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6',
        ],
    ];

    /** Valid tier keys (validation + dropdowns). */
    public static function tierKeys(): array
    {
        return array_keys(self::TIER_META);
    }

    /**
     * Get the logo URL, with a placeholder fallback for missing images.
     */
    public function getLogoUrl(): string
    {
        if (! $this->logo_path) {
            return $this->getDefaultLogoUrl();
        }

        $fullPath = storage_path('app/public/'.$this->logo_path);
        if (! file_exists($fullPath)) {
            return $this->getDefaultLogoUrl();
        }

        return asset('storage/'.$this->logo_path);
    }

    /**
     * Get default placeholder logo URL (used by the admin thumbnail).
     */
    private function getDefaultLogoUrl(): string
    {
        return 'data:image/svg+xml,'.urlencode('<svg xmlns="http://www.w3.org/2000/svg" width="150" height="60" viewBox="0 0 150 60"><rect fill="#e5e7eb" width="150" height="60" rx="4"/><text x="75" y="35" font-family="sans-serif" font-size="12" fill="#6b7280" text-anchor="middle">'.$this->name.'</text></svg>');
    }

    /**
     * Whether this sponsor has an uploaded logo file on disk.
     * The public page falls back to a tier-coloured star icon when false.
     */
    public function hasLogo(): bool
    {
        if (! $this->logo_path) {
            return false;
        }

        return file_exists(storage_path('app/public/'.$this->logo_path));
    }

    /**
     * Scope to get only active sponsors.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope ordering by manual sort_order, then name (the public display order
     * within a tier).
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('name', 'asc');
    }

    /**
     * Admin list badge colour for a tier.
     */
    public function getTierColorAttribute(): string
    {
        return match ($this->tier) {
            'principal' => 'bg-indigo-100 text-indigo-800',
            'platinum' => 'bg-slate-200 text-slate-700',
            'gold' => 'bg-amber-100 text-amber-800',
            'silver' => 'bg-gray-200 text-gray-700',
            'bronze' => 'bg-orange-100 text-orange-800',
            'general' => 'bg-emerald-100 text-emerald-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Human-readable heading for a tier.
     */
    public static function tierLabel(string $tier): string
    {
        return self::TIER_META[$tier]['label'] ?? ucfirst($tier).' Sponsors';
    }

    /**
     * Tailwind text-colour class for a tier's star icon / placeholder.
     */
    public static function tierStar(string $tier): string
    {
        return self::TIER_META[$tier]['star'] ?? 'text-accent-400';
    }

    /**
     * Responsive grid columns for a tier's card grid.
     */
    public static function tierGrid(string $tier): string
    {
        return self::TIER_META[$tier]['grid'] ?? 'grid-cols-2 md:grid-cols-4';
    }
}

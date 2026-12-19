<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IpRestriction extends Model
{
    protected $fillable = [
        'ip_address',
        'type',
        'reason',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope for active restrictions
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for whitelist
     */
    public function scopeWhitelist($query)
    {
        return $query->where('type', 'whitelist');
    }

    /**
     * Scope for blacklist
     */
    public function scopeBlacklist($query)
    {
        return $query->where('type', 'blacklist');
    }

    /**
     * Check if IP is blocked
     */
    public static function isBlocked($ipAddress)
    {
        return self::active()
            ->blacklist()
            ->where('ip_address', $ipAddress)
            ->exists();
    }

    /**
     * Check if IP is whitelisted
     */
    public static function isWhitelisted($ipAddress)
    {
        return self::active()
            ->whitelist()
            ->where('ip_address', $ipAddress)
            ->exists();
    }
}

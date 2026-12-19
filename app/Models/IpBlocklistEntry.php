<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class IpBlocklistEntry extends Model
{
    protected $table = 'ip_blocklist';

    protected $fillable = [
        'ip_address',
        'reason',
        'strike_count',
        'blocked_until',
        'first_seen_at',
        'last_seen_at',
    ];

    protected $casts = [
        'blocked_until' => 'datetime',
        'first_seen_at' => 'datetime',
        'last_seen_at' => 'datetime',
        'strike_count' => 'integer',
    ];

    public static function isBlocked(string $ip, string $reason): bool
    {
        return static::query()
            ->where('ip_address', $ip)
            ->where('reason', $reason)
            ->whereNotNull('blocked_until')
            ->where('blocked_until', '>', now())
            ->exists();
    }

    public static function recordStrike(string $ip, string $reason, int $thresholdToBlock = 5, int $blockMinutes = 60): self
    {
        $now = now();

        static::query()->insertOrIgnore([
            'ip_address' => $ip,
            'reason' => $reason,
            'strike_count' => 0,
            'first_seen_at' => $now,
            'last_seen_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return DB::transaction(function () use ($ip, $reason, $thresholdToBlock, $blockMinutes, $now): self {
            $entry = static::query()
                ->where('ip_address', $ip)
                ->where('reason', $reason)
                ->lockForUpdate()
                ->firstOrFail();

            static::query()->whereKey($entry->getKey())->update([
                'strike_count' => DB::raw('strike_count + 1'),
                'last_seen_at' => $now,
                'updated_at' => $now,
            ]);

            $entry->refresh();

            if ($entry->strike_count >= $thresholdToBlock) {
                $multiplier = max(1, intdiv($entry->strike_count, max(1, $thresholdToBlock)));
                $effectiveMinutes = min(1440, max(1, $blockMinutes) * $multiplier);

                $entry->forceFill([
                    'blocked_until' => $now->copy()->addMinutes($effectiveMinutes),
                ])->save();
            }

            return $entry;
        });
    }
}

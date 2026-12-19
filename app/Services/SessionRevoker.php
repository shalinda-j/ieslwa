<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SessionRevoker
{
    /**
     * Revoke all persisted sessions for a user after a credential change.
     */
    public static function revokeAll(User $user): void
    {
        self::ensureSupportedDriver();

        DB::connection(config('session.connection'))
            ->table(config('session.table', 'sessions'))
            ->where('user_id', $user->getKey())
            ->delete();
    }

    public static function ensureSupportedDriver(): void
    {
        if (config('session.driver') !== 'database') {
            throw new RuntimeException('Session revocation requires the database session driver.');
        }
    }
}

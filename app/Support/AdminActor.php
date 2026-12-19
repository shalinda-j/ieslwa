<?php

namespace App\Support;

use App\Models\User;

final class AdminActor
{
    public static function id(): ?int
    {
        if (auth('super_admin')->check()) {
            return null;
        }

        $user = auth('web')->user();

        return $user instanceof User ? (int) $user->getKey() : null;
    }
}

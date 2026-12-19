<?php

namespace App\Support;

use App\Models\User;

final class AdministrativeRole
{
    private const ADMIN_ALIASES = ['admin'];

    private const SUPER_ADMIN_ALIASES = ['super admin', 'super_admin', 'super-admin', 'superadmin'];

    public static function allows(User $user): bool
    {
        return $user->getRoleNames()->contains(
            fn (string $role): bool => in_array(self::normalize($role), [
                ...self::ADMIN_ALIASES,
                ...self::SUPER_ADMIN_ALIASES,
            ], true)
        );
    }

    public static function userIsSuperAdmin(User $user): bool
    {
        return $user->getRoleNames()->contains(
            fn (string $role): bool => self::isSuperAdmin($role)
        );
    }

    public static function isSuperAdmin(string $role): bool
    {
        return in_array(self::normalize($role), self::SUPER_ADMIN_ALIASES, true);
    }

    private static function normalize(string $role): string
    {
        return strtolower(trim($role));
    }
}

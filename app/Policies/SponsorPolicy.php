<?php

namespace App\Policies;

use App\Models\Sponsor;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SponsorPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function view(User $user, Sponsor $sponsor): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function update(User $user, Sponsor $sponsor): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function delete(User $user, Sponsor $sponsor): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }
}

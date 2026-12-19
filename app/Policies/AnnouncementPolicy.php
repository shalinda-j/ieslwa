<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AnnouncementPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function view(User $user, Announcement $announcement): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function update(User $user, Announcement $announcement): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function delete(User $user, Announcement $announcement): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }
}

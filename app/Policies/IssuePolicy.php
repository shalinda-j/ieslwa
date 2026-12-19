<?php

namespace App\Policies;

use App\Models\Issue;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class IssuePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function view(User $user, Issue $issue): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function update(User $user, Issue $issue): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function delete(User $user, Issue $issue): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }
}

<?php

namespace App\Policies;

use App\Models\Newsletter;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class NewsletterPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function view(User $user, Newsletter $newsletter): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function update(User $user, Newsletter $newsletter): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function delete(User $user, Newsletter $newsletter): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }
}

<?php

namespace App\Policies;

use App\Models\Carousel;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CarouselPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function view(User $user, Carousel $carousel): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function update(User $user, Carousel $carousel): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }

    public function delete(User $user, Carousel $carousel): bool
    {
        return $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']);
    }
}

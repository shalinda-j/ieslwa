<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class SuperAdmin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guard = 'super_admin';

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * A Super Admin is authorized for every admin-area role gate.
     *
     * The admin controllers defensively call the Spatie HasRoles API
     * (hasAnyRole()/hasRole()), which lives on the User model but not here.
     * Because the super_admin guard is already fully privileged via
     * CheckAdminAccess, these shims let those defensive checks pass instead of
     * throwing "Call to undefined method App\Models\SuperAdmin::hasAnyRole()"
     * (which 500'd every admin write action performed by a Super Admin).
     */
    public function hasAnyRole(...$roles): bool
    {
        return true;
    }

    public function hasRole($roles, ?string $guard = null): bool
    {
        $superRoles = ['Super Admin', 'super_admin', 'super-admin', 'SuperAdmin'];
        $roles = is_array($roles) ? $roles : [$roles];

        return (bool) array_intersect(array_map(fn ($r) => (string) $r, $roles), $superRoles);
    }
}

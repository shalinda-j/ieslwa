<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Determine if the user is authenticated for the specified guards.
     * This override ensures proper guard-specific handling.
     */
    protected function authenticate($request, array $guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if ($this->auth->guard($guard)->check()) {
                return $this->auth->shouldUse($guard);
            }
        }

        // Store guards for redirectTo method
        $this->guards = $guards;

        $this->unauthenticated($request, $guards);
    }

    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        // Determine which login route to redirect to based on the guard being checked
        $guards = $this->guards ?? [];

        foreach ($guards as $guard) {
            if ($guard === 'super_admin') {
                return route('super-admin.login');
            }
        }

        // Default redirect for web guard or unspecified guard
        return route('login');
    }
}

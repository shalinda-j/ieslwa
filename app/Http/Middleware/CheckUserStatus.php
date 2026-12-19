<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check web guard (regular users/admins)
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            if (! $user->is_active) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors(['email' => 'Your account has been deactivated.']);
            }
        }

        // Check super_admin guard if applicable
        if (Auth::guard('super_admin')->check()) {
            $superAdmin = Auth::guard('super_admin')->user();
            // SuperAdmin model may have is_active field in future
            // If the field exists and is false, logout
            if (isset($superAdmin->is_active) && ! $superAdmin->is_active) {
                Auth::guard('super_admin')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('super-admin.login')->withErrors(['email' => 'Your account has been deactivated.']);
            }
        }

        return $next($request);
    }
}

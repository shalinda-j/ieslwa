<?php

namespace App\Http\Middleware;

use App\Support\AdministrativeRole;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ?string $access = null): Response
    {
        // Check if this is a super-admin route
        $isSuperAdminRoute = $request->routeIs('super-admin.*') || $request->is('super-admin/*');

        // If a Super Admin is logged in via the super_admin guard
        if (Auth::guard('super_admin')->check()) {
            // Set the default auth guard to super_admin for the rest of the request
            // This ensures Auth::user() returns the super admin in admin controllers.
            Auth::shouldUse('super_admin');

            return $next($request);
        }

        // If a standard web user is logged in
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();

            // For super-admin routes, web users are not allowed even if they have admin role
            if ($isSuperAdminRoute) {
                abort(403, 'Unauthorized action. Super admin access required.');
            }

            // Admins retain full access. Secretaries are restricted to explicitly
            // approved content-editor and read-only application routes below.
            if (AdministrativeRole::allows($user)) {
                Auth::shouldUse('web');

                return $next($request);
            }

            if ($user->hasAnyRole(['Secretary', 'secretary'])
                && $access !== 'privileged'
                && $this->secretaryCanAccess($request)) {
                Auth::shouldUse('web');

                return $next($request);
            }
        }

        // Neither super_admin nor authorized web user
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        if (Auth::guard('web')->check()) {
            abort(403, 'Unauthorized action.');
        }

        // Redirect to appropriate login based on route
        $loginRoute = $isSuperAdminRoute ? 'super-admin.login' : 'login';

        return redirect()->route($loginRoute)->with('error', 'You do not have permission to access that area.');
    }

    private function secretaryCanAccess(Request $request): bool
    {
        $routeName = (string) $request->route()?->getName();

        if (in_array($routeName, [
            'admin.applications.index',
            'admin.applications.show',
            'admin.applications.cv',
            'admin.partner-applications.index',
            'admin.partner-applications.show',
        ], true)) {
            return true;
        }

        foreach ([
            'admin.dashboard',
            'admin.knowledge-space.',
            'admin.carousel.',
            'admin.announcements.',
            'admin.events.',
            'admin.event-categories.',
            'admin.pages.',
            'admin.news.',
            'admin.newsletters.',
            'admin.gallery.',
            'admin.faqs.',
            'admin.sponsors.',
            'admin.chatbot.',
            'admin.menus.',
            'admin.committee.',
            'admin.sub-committees.',
            'admin.history.',
            'admin.about-page.',
            'admin.profile.',
        ] as $allowedPrefix) {
            if ($routeName === $allowedPrefix || str_starts_with($routeName, $allowedPrefix)) {
                return true;
            }
        }

        return false;
    }
}

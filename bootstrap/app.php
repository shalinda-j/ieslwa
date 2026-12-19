<?php

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\BlockSpamIp;
use App\Http\Middleware\CheckAdminAccess;
use App\Http\Middleware\CheckIpRestriction;
use App\Http\Middleware\CheckMaintenanceMode;
use App\Http\Middleware\CheckUserStatus;
use App\Http\Middleware\ForceHttps;
use App\Http\Middleware\Honeypot;
use App\Http\Middleware\RateLimitRequests;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Reject unrecognised Host headers before URL generation (password reset,
        // signed links and canonical URLs) can be poisoned by an attacker.
        $middleware->trustHosts(
            at: function (): array {
                $host = parse_url((string) config('app.url'), PHP_URL_HOST);

                if (! is_string($host) || $host === '') {
                    return [];
                }

                $escapedHost = preg_quote($host, '#');

                return [
                    "^{$escapedHost}$",
                    "^www\\.{$escapedHost}$",
                ];
            },
            subdomains: false,
        );

        // CSRF exemption for API routes (stateless authentication)
        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);

        // Register security middleware globally for web routes
        $middleware->web(append: [
            ForceHttps::class,
            SecurityHeaders::class,
            RateLimitRequests::class,
            CheckUserStatus::class,
            CheckMaintenanceMode::class,
        ]);

        $middleware->api(append: [
            ForceHttps::class,
            SecurityHeaders::class,
            CheckMaintenanceMode::class,
        ]);

        $middleware->redirectUsersTo(function () {
            if (Auth::guard('super_admin')->check()) {
                return route('super-admin.dashboard');
            }
            if (Auth::guard('web')->check() && \App\Support\AdministrativeRole::allows(Auth::user())) {
                return route('admin.dashboard');
            }

            return route('home');
        });

        // Register middleware aliases for route-specific use
        $middleware->alias([
            'rate.limit' => RateLimitRequests::class,
            'ip.restrict' => CheckIpRestriction::class,
            'force.https' => ForceHttps::class,
            'security.headers' => SecurityHeaders::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'admin.access' => CheckAdminAccess::class,
            'auth' => Authenticate::class,
            'honeypot' => Honeypot::class,
            'ip.blocklist' => BlockSpamIp::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

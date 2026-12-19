<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Site-wide "Under Construction" / maintenance mode driven by the Super Admin.
 *
 * When the Super Admin flips maintenance ON (Setting key `maintenance_mode_enabled`),
 * every public page returns a branded 503 "We'll be back soon" page. The control
 * panels (/admin, /super-admin), the auth flows, static assets, and any logged-in
 * Admin or Super Admin are ALWAYS exempt — so an operator can never lock themselves
 * out, and the live site can be previewed during the outage.
 *
 * Uses a dedicated cache containing only the three maintenance settings, so
 * unrelated credentials can never enter the maintenance middleware cache.
 */
class CheckMaintenanceMode
{
    private const SETTING_KEYS = [
        'maintenance_mode_enabled',
        'maintenance_title',
        'maintenance_message',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('health')) {
            return $next($request);
        }

        if (! $this->maintenanceEnabled()) {
            return $next($request);
        }

        // Super Admin "preview the maintenance page" override — bypasses the usual
        // admin exemption so the operator can see exactly what visitors will see.
        if ($request->boolean('maintenance_preview') && Auth::guard('super_admin')->check()) {
            return $this->renderMaintenancePage();
        }

        if ($this->isExempt($request)) {
            return $next($request);
        }

        return $this->renderMaintenancePage();
    }

    /**
     * Is maintenance mode currently turned on?
     */
    protected function maintenanceEnabled(): bool
    {
        $settings = $this->maintenanceSettings();

        return ($settings['maintenance_mode_enabled'] ?? '0') === '1';
    }

    /**
     * Requests that must never be blocked, even while the public site is down.
     */
    protected function isExempt(Request $request): bool
    {
        // Admin & Super Admin control panels — always reachable.
        if ($request->is('admin/*', 'super-admin/*')) {
            return true;
        }

        // Auth flows must stay open so staff can still sign in.
        if ($request->is(
            'login', 'logout',
            'forgot-password', 'reset-password/*',
            'super-admin/login', 'super-admin/logout'
        )) {
            return true;
        }

        // Static assets & uploads — so any error page renders with its styles/images.
        if ($request->is('storage/*', 'build/*', 'vendor/*', 'fonts/*', 'images/*', 'img/*', 'assets/*')) {
            return true;
        }

        if (preg_match('#\.(css|js|png|jpe?g|gif|svg|ico|webp|avif|woff2?|ttf|eot|map)$#i', '/'.$request->path())) {
            return true;
        }

        // Authenticated Super Admin — always through.
        if (Auth::guard('super_admin')->check()) {
            return true;
        }

        // Authenticated staff/Admin on the web guard — let them preview & work.
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            // Role casing intentionally broad (migration-era Admin/admin both seen).
            if ($user && $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super-admin', 'Secretary', 'secretary'])) {
                return true;
            }
        }

        return false;
    }

    protected function renderMaintenancePage(): Response
    {
        $settings = $this->maintenanceSettings();

        return response()->view('errors.maintenance', [
            'maintenanceTitle' => $settings['maintenance_title'] ?? "We'll Be Right Back",
            'maintenanceMessage' => $settings['maintenance_message'] ?? '',
        ], 503)->header('Retry-After', '3600');
    }

    /** @return array<string, string|null> */
    private function maintenanceSettings(): array
    {
        return cache()->remember('maintenance_settings', 3600, function () {
            try {
                return $this->loadMaintenanceSettings();
            } catch (\Throwable $e) {
                Log::critical('Unable to read maintenance settings; failing closed.', [
                    'error' => $e->getMessage(),
                ]);

                return [
                    'maintenance_mode_enabled' => '1',
                    'maintenance_title' => 'Service Temporarily Unavailable',
                    'maintenance_message' => '',
                ];
            }
        });
    }

    /** @return array<string, string|null> */
    protected function loadMaintenanceSettings(): array
    {
        return Setting::whereIn('key', self::SETTING_KEYS)
            ->pluck('value', 'key')
            ->toArray();
    }
}

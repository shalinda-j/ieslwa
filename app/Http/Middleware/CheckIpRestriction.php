<?php

namespace App\Http\Middleware;

use App\Models\IpRestriction;
use App\Services\SecurityService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIpRestriction
{
    protected $securityService;

    public function __construct(SecurityService $securityService)
    {
        $this->securityService = $securityService;
    }

    /**
     * Handle an incoming request.
     *
     * Check if the requesting IP address is allowed based on whitelist/blacklist rules.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();

        // Check if IP is blacklisted
        if ($this->isBlacklisted($ip)) {
            $this->securityService->logEvent('ip_blocked', null, [
                'ip' => $ip,
                'reason' => 'IP is blacklisted',
                'url' => $request->fullUrl(),
            ]);

            return response('Forbidden', 403);
        }

        // Check if whitelist mode is enabled and IP is not whitelisted
        if ($this->isWhitelistMode() && ! $this->isWhitelisted($ip)) {
            $this->securityService->logEvent('ip_not_whitelisted', null, [
                'ip' => $ip,
                'reason' => 'IP not in whitelist',
                'url' => $request->fullUrl(),
            ]);

            return response('Forbidden', 403);
        }

        return $next($request);
    }

    /**
     * Check if IP is in the blacklist
     */
    protected function isBlacklisted(string $ip): bool
    {
        return IpRestriction::where('type', 'blacklist')
            ->where('is_active', true)
            ->where('ip_address', $ip)
            ->exists();
    }

    /**
     * Check if IP is in the whitelist
     */
    protected function isWhitelisted(string $ip): bool
    {
        return IpRestriction::where('type', 'whitelist')
            ->where('is_active', true)
            ->where('ip_address', $ip)
            ->exists();
    }

    /**
     * Check if whitelist mode is enabled (at least one whitelist entry exists)
     */
    protected function isWhitelistMode(): bool
    {
        return IpRestriction::where('type', 'whitelist')
            ->where('is_active', true)
            ->exists();
    }
}

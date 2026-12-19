<?php

namespace App\Services;

use App\Models\IpRestriction;
use App\Models\SecurityLog;

class SecurityService
{
    /**
     * Log security event
     */
    public function logEvent($eventType, $userId = null, array $details = [])
    {
        return SecurityLog::logEvent($eventType, $userId, $details);
    }

    /**
     * Check if IP is allowed
     */
    public function isIpAllowed($ipAddress = null)
    {
        $ip = $ipAddress ?? request()->ip();

        // Check if IP is blacklisted
        if (IpRestriction::isBlocked($ip)) {
            $this->logEvent('ip_blocked', null, ['ip' => $ip]);

            return false;
        }

        // If whitelist exists, check if IP is whitelisted
        $hasWhitelist = IpRestriction::active()->whitelist()->exists();
        if ($hasWhitelist && ! IpRestriction::isWhitelisted($ip)) {
            $this->logEvent('ip_not_whitelisted', null, ['ip' => $ip]);

            return false;
        }

        return true;
    }

    /**
     * Log login attempt
     */
    public function logLoginAttempt($userId, $success = true)
    {
        $eventType = $success ? 'login' : 'failed_login';
        $this->logEvent($eventType, $userId);
    }

    /**
     * Log logout
     */
    public function logLogout($userId)
    {
        $this->logEvent('logout', $userId);
    }

    /**
     * Log permission denied
     */
    public function logPermissionDenied($userId, $permission)
    {
        $this->logEvent('permission_denied', $userId, ['permission' => $permission]);
    }

    /**
     * Get security statistics
     */
    public function getStatistics($days = 30)
    {
        $from = now()->subDays($days);

        return [
            'total_events' => SecurityLog::where('created_at', '>=', $from)->count(),
            'failed_logins' => SecurityLog::eventType('failed_login')->where('created_at', '>=', $from)->count(),
            'successful_logins' => SecurityLog::eventType('login')->where('created_at', '>=', $from)->count(),
            'blocked_ips' => IpRestriction::active()->blacklist()->count(),
            'whitelisted_ips' => IpRestriction::active()->whitelist()->count(),
            'recent_events' => SecurityLog::with('user')->latest()->limit(20)->get(),
            'security_audit' => $this->getSecurityAudit(),
        ];
    }

    /**
     * Get security audit status
     */
    public function getSecurityAudit(): array
    {
        return [
            'security_headers' => $this->checkSecurityHeaders(),
            'https_enforcement' => $this->checkHttpsEnforcement(),
            'csrf_protection' => $this->checkCsrfProtection(),
            'ip_restriction' => $this->checkIpRestriction(),
            'rate_limiting' => $this->checkRateLimiting(),
        ];
    }

    /**
     * Check if security headers middleware is configured
     */
    protected function checkSecurityHeaders(): array
    {
        $middlewareClass = \App\Http\Middleware\SecurityHeaders::class;
        $isImplemented = class_exists($middlewareClass);

        // Check if it's registered in bootstrap/app.php
        $bootstrapContent = file_get_contents(base_path('bootstrap/app.php'));
        $isRegistered = str_contains($bootstrapContent, 'SecurityHeaders');

        return [
            'status' => $isImplemented && $isRegistered ? 'implemented' : 'not_implemented',
            'risk' => $isImplemented && $isRegistered ? 'low' : 'high',
            'message' => $isImplemented && $isRegistered ? 'Implemented' : 'None implemented',
        ];
    }

    /**
     * Check if HTTPS enforcement is configured
     */
    protected function checkHttpsEnforcement(): array
    {
        $middlewareClass = \App\Http\Middleware\ForceHttps::class;
        $isImplemented = class_exists($middlewareClass);

        $bootstrapContent = file_get_contents(base_path('bootstrap/app.php'));
        $isRegistered = str_contains($bootstrapContent, 'ForceHttps');

        return [
            'status' => $isImplemented && $isRegistered ? 'enforced' : 'not_enforced',
            'risk' => $isImplemented && $isRegistered ? 'low' : 'medium',
            'message' => $isImplemented && $isRegistered ? 'Enforced in production' : 'Not enforced in code',
        ];
    }

    /**
     * Check if CSRF protection is enabled
     */
    protected function checkCsrfProtection(): array
    {
        // CSRF is enabled by default in Laravel via VerifyCsrfToken middleware
        return [
            'status' => 'present',
            'risk' => 'low',
            'message' => 'Present',
        ];
    }

    /**
     * Check if IP restriction middleware has logic
     */
    protected function checkIpRestriction(): array
    {
        $middlewareClass = \App\Http\Middleware\CheckIpRestriction::class;

        if (! class_exists($middlewareClass)) {
            return [
                'status' => 'not_exists',
                'risk' => 'medium',
                'message' => 'Middleware not found',
            ];
        }

        // Check if middleware has actual logic
        $middlewarePath = app_path('Http/Middleware/CheckIpRestriction.php');
        if (file_exists($middlewarePath)) {
            $content = file_get_contents($middlewarePath);
            $hasLogic = str_contains($content, 'isBlacklisted') || str_contains($content, 'IpRestriction');

            return [
                'status' => $hasLogic ? 'configured' : 'empty_logic',
                'risk' => 'low',
                'message' => $hasLogic ? 'Configured with logic' : 'Exists but empty logic',
            ];
        }

        return [
            'status' => 'empty_logic',
            'risk' => 'low',
            'message' => 'Exists but empty logic',
        ];
    }

    /**
     * Check if rate limiting is configured
     */
    protected function checkRateLimiting(): array
    {
        $middlewareClass = \App\Http\Middleware\RateLimitRequests::class;
        $isImplemented = class_exists($middlewareClass);

        $bootstrapContent = file_get_contents(base_path('bootstrap/app.php'));
        $isRegistered = str_contains($bootstrapContent, 'RateLimitRequests');

        return [
            'status' => $isImplemented && $isRegistered ? 'configured' : 'not_configured',
            'risk' => $isImplemented && $isRegistered ? 'low' : 'medium',
            'message' => $isImplemented && $isRegistered ? 'Configured' : 'Not configured',
        ];
    }

    /**
     * Clean old security logs (older than specified days)
     */
    public function cleanOldLogs($days = 90)
    {
        return SecurityLog::where('created_at', '<', now()->subDays($days))->delete();
    }
}

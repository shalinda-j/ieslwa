<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Security headers for protecting against common web vulnerabilities.
     * Based on 2025-2026 OWASP best practices.
     *
     * IMPORTANT: CSP does NOT support:
     * - Port wildcards (localhost:* is invalid)
     * - IPv6 bracket notation ([::1] is invalid)
     *
     * Use specific ports and IPv4 addresses only.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Strict-Transport-Security (HSTS)
        if (config('app.env') === 'production') {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        // Content-Security-Policy (CSP)
        // Detect Replit environment
        $appUrl = config('app.url');
        $requestHost = $request->getHost();
        $isReplit = str_contains($appUrl, '.replit.dev')
            || str_contains($appUrl, '.pike.replit.dev')
            || str_contains($requestHost, '.replit.dev')
            || str_contains($requestHost, '.pike.replit.dev');

        // Vite dev server port (must match vite.config.js)
        $vitePort = 5173;

        if (config('app.debug') && ! $isReplit) {
            // Local development CSP - specific ports only (NO wildcards, NO IPv6)
            $csp = implode('; ', [
                "default-src 'self'",
                // Scripts - specific URLs only
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' http://localhost:{$vitePort} http://127.0.0.1:{$vitePort} https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://www.google.com https://www.gstatic.com",
                "script-src-elem 'self' 'unsafe-inline' http://localhost:{$vitePort} http://127.0.0.1:{$vitePort} https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://www.google.com https://www.gstatic.com",
                // Styles
                "style-src 'self' 'unsafe-inline' http://localhost:{$vitePort} http://127.0.0.1:{$vitePort} https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net",
                "style-src-elem 'self' 'unsafe-inline' http://localhost:{$vitePort} http://127.0.0.1:{$vitePort} https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net",
                // Fonts
                "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com data:",
                // Images
                "img-src 'self' data: https: blob:",
                // Connections (AJAX, WebSocket for Vite HMR)
                "connect-src 'self' ws://localhost:{$vitePort} ws://127.0.0.1:{$vitePort} https:",
                // Frames
                "frame-src 'self' https://www.google.com https://www.youtube.com https://www.youtube-nocookie.com",
                // No plugins
                "object-src 'none'",
                // Security
                "base-uri 'self'",
                "form-action 'self'",
            ]);
        } elseif (config('app.debug') && $isReplit) {
            // Replit development CSP
            $replitHost = $requestHost ?: parse_url($appUrl, PHP_URL_HOST);
            $replitHttps = $replitHost ? "https://{$replitHost} " : '';
            $replitHttp = $replitHost ? "http://{$replitHost} " : '';

            $csp = implode('; ', [
                "default-src 'self'",
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' {$replitHttps}{$replitHttp}https://*.replit.dev http://*.replit.dev https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://www.google.com https://www.gstatic.com",
                "script-src-elem 'self' 'unsafe-inline' {$replitHttps}{$replitHttp}https://*.replit.dev http://*.replit.dev https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://www.google.com https://www.gstatic.com",
                "style-src 'self' 'unsafe-inline' {$replitHttps}{$replitHttp}https://*.replit.dev http://*.replit.dev https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net",
                "style-src-elem 'self' 'unsafe-inline' {$replitHttps}{$replitHttp}https://*.replit.dev http://*.replit.dev https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net",
                "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com data:",
                "img-src 'self' data: https: blob:",
                "connect-src 'self' {$replitHttps}{$replitHttp}wss://*.replit.dev ws://*.replit.dev https:",
                "frame-src 'self' https://www.google.com https://www.youtube.com https://www.youtube-nocookie.com",
                "object-src 'none'",
                "base-uri 'self'",
                "form-action 'self'",
            ]);
        } else {
            // Production CSP - Alpine.js requires 'unsafe-eval' for expression evaluation
            // Security note: 'unsafe-eval' is needed for Alpine.js x-data, x-show, x-bind etc.
            // Risk is mitigated because we control all Alpine expressions in our templates
            $csp = implode('; ', [
                "default-src 'self'",
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://www.google.com https://www.gstatic.com",
                "script-src-elem 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://www.google.com https://www.gstatic.com",
                "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net",
                "style-src-elem 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net",
                "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com data:",
                "img-src 'self' data: https: blob:",
                "connect-src 'self' https:",
                "frame-src 'self' https://www.google.com https://www.youtube.com https://www.youtube-nocookie.com",
                "object-src 'none'",
                "base-uri 'self'",
                "form-action 'self'",
            ]);
        }
        $response->headers->set('Content-Security-Policy', $csp);

        // A strict candidate policy can be enabled in report-only mode while
        // legacy inline handlers, styles, and Alpine expressions are migrated.
        // It produces browser violation diagnostics without blocking users.
        if (config('security.csp.report_only', false)) {
            $strictCsp = implode('; ', [
                "default-src 'self'",
                "script-src 'self' 'report-sample' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://www.google.com https://www.gstatic.com",
                "script-src-elem 'self' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://www.google.com https://www.gstatic.com",
                "script-src-attr 'none'",
                "style-src 'self' 'report-sample' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net",
                "style-src-elem 'self' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net",
                "style-src-attr 'none'",
                "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com data:",
                "img-src 'self' data: https: blob:",
                "connect-src 'self' https://www.google.com https://www.gstatic.com",
                "frame-src 'self' https://www.google.com https://www.youtube.com https://www.youtube-nocookie.com",
                "frame-ancestors 'self'",
                "object-src 'none'",
                "base-uri 'self'",
                "form-action 'self'",
            ]);

            $response->headers->set('Content-Security-Policy-Report-Only', $strictCsp);
        }

        // X-Frame-Options
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // X-Content-Type-Options
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Referrer-Policy
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Permissions-Policy
        $permissionsPolicy = implode(', ', [
            'accelerometer=()',
            'camera=()',
            'geolocation=()',
            'gyroscope=()',
            'magnetometer=()',
            'microphone=()',
            'payment=()',
            'usb=()',
        ]);
        $response->headers->set('Permissions-Policy', $permissionsPolicy);

        // Disable legacy browser XSS auditors; CSP is the modern control and
        // old auditors can create vulnerabilities by rewriting page content.
        $response->headers->set('X-XSS-Protection', '0');

        // X-Permitted-Cross-Domain-Policies
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');

        // Cross-Origin-Opener-Policy
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        // Cross-Origin-Resource-Policy
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');

        // Avoid disclosing the PHP runtime/version when an upstream layer adds it.
        $response->headers->remove('X-Powered-By');

        return $response;
    }
}

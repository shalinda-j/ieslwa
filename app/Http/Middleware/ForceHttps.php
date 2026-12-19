<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceHttps
{
    /**
     * Handle an incoming request.
     *
     * Force HTTPS in production environment for security.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only enforce HTTPS in production
        if (config('app.env') === 'production') {
            // Check if request is not secure
            if (! $request->secure()) {
                // Redirect to HTTPS
                return redirect()->secure($request->getRequestUri(), 301);
            }
        }

        return $next($request);
    }
}

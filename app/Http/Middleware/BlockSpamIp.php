<?php

namespace App\Http\Middleware;

use App\Models\IpBlocklistEntry;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class BlockSpamIp
{
    public function handle(Request $request, Closure $next, string $reason = 'public_form'): Response
    {
        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH'], true)) {
            return $next($request);
        }

        $ip = $request->ip();

        if (IpBlocklistEntry::isBlocked($ip, $reason)) {
            Log::info('Blocked IP attempted submission', [
                'ip' => $ip,
                'reason' => $reason,
                'route' => $request->route()?->getName(),
            ]);

            return back()
                ->withInput($request->except(['_token', 'password', 'password_confirmation']))
                ->with('success', 'Thank you. Your submission has been received.');
        }

        return $next($request);
    }
}

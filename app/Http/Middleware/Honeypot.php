<?php

namespace App\Http\Middleware;

use App\Services\SpamSignals;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class Honeypot
{
    public const FIELD = 'website_url_hp';

    public const TIMESTAMP_FIELD = 'form_loaded_at';

    private const MIN_FORM_FILL_SECONDS = 2;

    private const MAX_FORM_AGE_SECONDS = 86400;

    public function handle(Request $request, Closure $next): Response
    {
        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH'], true)) {
            return $next($request);
        }

        if (filled($request->input(self::FIELD))) {
            return $this->reject($request, 'Honeypot field filled', [
                'ip' => $request->ip(),
                'route' => $request->route()?->getName(),
                'ua' => substr((string) $request->userAgent(), 0, 200),
            ]);
        }

        // The form-load timestamp is encrypted by the server, so it cannot be
        // forged or omitted by bots that POST straight to the endpoint.
        $loadedAt = $this->decodeLoadedAt($request->input(self::TIMESTAMP_FIELD));

        if ($loadedAt <= 0) {
            return $this->reject($request, 'Honeypot form token missing or invalid', [
                'ip' => $request->ip(),
                'route' => $request->route()?->getName(),
            ]);
        }

        $age = time() - $loadedAt;

        if ($age < self::MIN_FORM_FILL_SECONDS) {
            return $this->reject($request, 'Honeypot speed-trap triggered', [
                'ip' => $request->ip(),
                'route' => $request->route()?->getName(),
                'fill_seconds' => $age,
            ]);
        }

        if ($age > self::MAX_FORM_AGE_SECONDS) {
            return $this->reject($request, 'Honeypot form token expired', [
                'ip' => $request->ip(),
                'route' => $request->route()?->getName(),
                'age_seconds' => $age,
            ]);
        }

        return $next($request);
    }

    private function decodeLoadedAt(mixed $value): int
    {
        if (! is_string($value) || $value === '') {
            return 0;
        }

        try {
            $decrypted = Crypt::decryptString($value);

            return ctype_digit($decrypted) ? (int) $decrypted : 0;
        } catch (\Throwable) {
            return 0;
        }
    }

    private function reject(Request $request, string $reason, array $context): Response
    {
        Log::info($reason, $context);

        try {
            SpamSignals::recordStrikeAndMaybeBlock((string) $request->ip(), 'public_form', 5, 60);
        } catch (\Throwable $e) {
            Log::warning('Failed to record spam strike: '.$e->getMessage());
        }

        return back()
            ->withInput($request->except([self::FIELD, self::TIMESTAMP_FIELD, '_token', 'password', 'password_confirmation']))
            ->with('success', 'Thank you. Your submission has been received.');
    }
}

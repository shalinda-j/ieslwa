<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecaptchaService
{
    /**
     * Determine whether reCAPTCHA should be enforced for the given form.
     *
     * When both site and secret keys are present, reCAPTCHA is on. A form is
     * protected when the enabled list contains "*" (or is empty) or names the
     * form explicitly.
     */
    public static function isEnabled(?string $formName = null): bool
    {
        if (! self::keysAreConfigured()) {
            return false;
        }

        if ($formName === null) {
            return true;
        }

        $enabledForms = self::enabledForms();

        return $enabledForms === []
            || in_array('*', $enabledForms, true)
            || in_array($formName, $enabledForms, true);
    }

    public static function getSiteKey(): ?string
    {
        $key = Setting::get('recaptcha_site_key') ?: config('services.recaptcha.site_key');

        return filled($key) ? trim((string) $key) : null;
    }

    public static function getSecretKey(): ?string
    {
        $setting = Setting::where('key', 'recaptcha_secret_key')->first();

        if (! $setting || ! $setting->value) {
            $key = config('services.recaptcha.secret_key');

            return filled($key) ? trim((string) $key) : null;
        }

        try {
            $secret = decrypt($setting->value);

            return filled($secret) ? trim((string) $secret) : null;
        } catch (\Throwable $e) {
            if (self::looksEncrypted($setting->value)) {
                Log::warning('Stored reCAPTCHA secret could not be decrypted.');

                return null;
            }

            $legacySecret = $setting->value;

            // Compare the old value during migration so a concurrent update cannot
            // be overwritten by this compatibility path.
            Setting::whereKey($setting->getKey())
                ->where('value', $legacySecret)
                ->update(['value' => encrypt($legacySecret)]);

            return filled($legacySecret) ? trim((string) $legacySecret) : null;
        }
    }

    private static function looksEncrypted(string $value): bool
    {
        $payload = json_decode(base64_decode($value, true) ?: '', true);

        return is_array($payload)
            && isset($payload['iv'], $payload['value'], $payload['mac']);
    }

    public static function verify(?string $token, ?string $ip = null): bool
    {
        if (! self::keysAreConfigured()) {
            return true;
        }

        $secretKey = self::getSecretKey();

        if (! $secretKey || ! $token) {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(5)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $token,
                'remoteip' => $ip,
            ]);

            $body = $response->json();

            return is_array($body) && ($body['success'] ?? false) === true;
        } catch (\Throwable $e) {
            Log::warning('reCAPTCHA verify failed: '.$e->getMessage());

            return false;
        }
    }

    /** @return array<int, string> */
    private static function enabledForms(): array
    {
        $forms = json_decode(Setting::get('recaptcha_enabled_forms', '[]'), true);

        return is_array($forms) ? array_values(array_filter($forms, 'is_string')) : [];
    }

    private static function keysAreConfigured(): bool
    {
        return filled(self::getSiteKey()) && filled(self::getSecretKey());
    }
}

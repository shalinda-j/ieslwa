<?php

namespace App\Providers;

use App\Http\View\Composers\SponsorComposer;
use App\Listeners\LogFailedLogin;
use App\Listeners\LogSuccessfulLogin;
use App\Models\Page;
use App\Models\Setting;
use App\Models\SuperAdmin;
use App\Models\User;
use App\Support\AdministrativeRole;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('password-reset', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->ip().'|'.strtolower((string) $request->input('email')));
        });

        Event::listen(
            Login::class,
            LogSuccessfulLogin::class
        );

        Event::listen(
            Failed::class,
            LogFailedLogin::class
        );

        // Super admins are fully privileged: short-circuit EVERY policy before its
        // methods run. Policy methods type-hint `App\Models\User`, so without this a
        // SuperAdmin (super_admin guard) triggers a TypeError that 500'd policy-gated
        // admin screens (e.g. Events create/edit). Registered here because the app's
        // AuthServiceProvider is not loaded in bootstrap/providers.php (policies are
        // auto-discovered in Laravel 12), so its Gate::before would never fire.
        Gate::before(function ($user, string $ability): ?bool {
            if ($user instanceof SuperAdmin) {
                return true;
            }

            if (! $user instanceof User) {
                return null;
            }

            return AdministrativeRole::userIsSuperAdmin($user) ? true : null;
        });

        // Apply DB-stored mail settings to the live mailer (web, queue & console)
        $this->configureMailFromSettings();

        // Share site settings globally with all views
        View::composer('*', function ($view) {
            $siteSettings = cache()->remember('site_settings_global', 3600, function () {
                if (class_exists(Setting::class)) {
                    try {
                        return Setting::pluck('value', 'key')
                            ->reject(fn ($value, $key) => preg_match('/(?:password|secret|api[_-]?key|token)/i', (string) $key))
                            ->toArray();
                    } catch (\Exception $e) {
                        return [];
                    }
                }

                return [];
            });

            // Also filter cached values created by older releases so a stale cache
            // cannot continue exposing credentials after this code is deployed.
            $siteSettings = collect($siteSettings)
                ->reject(fn ($value, $key) => preg_match('/(?:password|secret|api[_-]?key|token)/i', (string) $key))
                ->toArray();

            $view->with('siteSettings', $siteSettings);

            // Check if Membership pages are published (for navigation menu)
            $publishedPages = cache()->remember('published_pages_status', 3600, function () {
                if (class_exists(Page::class)) {
                    try {
                        return Page::whereIn('slug', ['entry-requirements', 'code-of-ethics'])
                            ->where('status', 'published')
                            ->pluck('slug')
                            ->toArray();
                    } catch (\Exception $e) {
                        return [];
                    }
                }

                return [];
            });
            $view->with('publishedPages', $publishedPages);
        });

        // Feed the global sponsor marquee strip (bottom of every public page).
        View::composer('frontend.partials.sponsors', SponsorComposer::class);
    }

    /**
     * Apply the SMTP / mail settings stored in the database to the live mail config.
     *
     * Runs in boot() so it applies to web requests, queued jobs and console commands —
     * not only when a view happens to render. Decrypts the stored password (the previous
     * implementation passed the still-encrypted value, which silently broke SMTP auth).
     */
    private function configureMailFromSettings(): void
    {
        try {
            if (! class_exists(Setting::class)) {
                return;
            }

            // Runtime credentials must never enter the globally shared view cache.
            $settings = Setting::pluck('value', 'key')->toArray();
        } catch (\Throwable $e) {
            return; // DB not ready (e.g. during migrate) — keep .env defaults
        }

        $mailer = $settings['mail_mailer'] ?? null;

        if (! $mailer) {
            return;
        }

        config([
            'mail.default' => $mailer,
            'mail.from.address' => $settings['mail_from_address'] ?? config('mail.from.address'),
            'mail.from.name' => $settings['mail_from_name'] ?? config('mail.from.name'),
        ]);

        // sendmail / log need no further config; only SMTP carries a host + credentials.
        if ($mailer === 'smtp') {
            $password = $this->decryptStoredSecret('mail_password', $settings['mail_password'] ?? null);

            config([
                'mail.mailers.smtp.host' => $settings['mail_host'] ?? config('mail.mailers.smtp.host'),
                'mail.mailers.smtp.port' => $settings['mail_port'] ?? config('mail.mailers.smtp.port'),
                'mail.mailers.smtp.encryption' => $settings['mail_encryption'] ?? config('mail.mailers.smtp.encryption'),
                // Laravel only auto-derives the smtps scheme for tls+465; set it explicitly for ssl.
                'mail.mailers.smtp.scheme' => ($settings['mail_encryption'] ?? null) === 'ssl' ? 'smtps' : null,
                'mail.mailers.smtp.username' => $settings['mail_username'] ?? config('mail.mailers.smtp.username'),
                'mail.mailers.smtp.password' => $password ?? config('mail.mailers.smtp.password'),
            ]);
        }
    }

    private function decryptStoredSecret(string $key, ?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        try {
            return decrypt($value);
        } catch (\Throwable $e) {
            $payload = json_decode(base64_decode($value, true) ?: '', true);

            if (is_array($payload) && isset($payload['iv'], $payload['value'], $payload['mac'])) {
                logger()->warning('Stored encrypted setting could not be decrypted.', ['key' => $key]);

                return null;
            }

            Setting::where('key', $key)
                ->where('value', $value)
                ->update(['value' => encrypt($value)]);

            return $value;
        }
    }
}

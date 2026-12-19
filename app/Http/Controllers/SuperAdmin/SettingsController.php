<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = $this->getSettings();

        return view('super-admin.settings.index', compact('settings'));
    }

    // ──────────────────────────────────────────────────────────────────
    // Site Status / Maintenance mode ("Under Construction")
    // ──────────────────────────────────────────────────────────────────

    /**
     * Default values for the maintenance-mode settings. Used to seed rows on
     * first visit and as fallbacks so the feature works even before seeding.
     */
    public const MAINTENANCE_DEFAULTS = [
        'maintenance_mode_enabled' => '0',
        'maintenance_title' => "We'll Be Right Back",
        'maintenance_message' => "IESL WA is undergoing scheduled maintenance to bring you a better experience. We apologise for the inconvenience — please check back shortly.",
    ];

    public function siteStatus()
    {
        $this->ensureMaintenanceDefaults();

        $settings = Setting::whereIn('key', array_keys(self::MAINTENANCE_DEFAULTS))
            ->pluck('value', 'key')
            ->toArray();

        return view('super-admin.settings.site-status', compact('settings'));
    }

    public function updateSiteStatus(Request $request)
    {
        $validated = $request->validate([
            'maintenance_mode_enabled' => 'sometimes|boolean',
            'maintenance_title' => 'nullable|string|max:120',
            'maintenance_message' => 'nullable|string|max:1000',
        ]);

        Setting::updateOrCreate(
            ['key' => 'maintenance_mode_enabled'],
            [
                'value' => $request->boolean('maintenance_mode_enabled') ? '1' : '0',
                'type' => 'boolean',
                'group_name' => 'maintenance',
                'description' => 'Maintenance mode (Under Construction) ON/OFF',
            ]
        );
        Setting::updateOrCreate(
            ['key' => 'maintenance_title'],
            [
                'value' => $validated['maintenance_title'] ?? self::MAINTENANCE_DEFAULTS['maintenance_title'],
                'type' => 'text',
                'group_name' => 'maintenance',
                'description' => 'Maintenance page headline',
            ]
        );
        Setting::updateOrCreate(
            ['key' => 'maintenance_message'],
            [
                'value' => $validated['maintenance_message'] ?? '',
                'type' => 'textarea',
                'group_name' => 'maintenance',
                'description' => 'Maintenance page message shown to visitors',
            ]
        );

        // Invalidate the shared settings cache so the middleware picks the new state
        // up on the very next request.
        cache()->forget('site_settings_global');
        cache()->forget('site_settings');
        cache()->forget('maintenance_settings');

        $on = $request->boolean('maintenance_mode_enabled');

        return redirect()->route('super-admin.site-status.index')->with(
            'success',
            $on
                ? 'Maintenance mode is now ON — public visitors see the "Under Construction" page.'
                : 'Maintenance mode is now OFF — the public website is live again.'
        );
    }

    /**
     * Make sure the maintenance settings exist (idempotent) so the form never
     * renders against a missing key after a fresh install.
     */
    protected function ensureMaintenanceDefaults(): void
    {
        foreach (self::MAINTENANCE_DEFAULTS as $key => $default) {
            Setting::firstOrCreate(
                ['key' => $key],
                [
                    'value' => $default,
                    'type' => $key === 'maintenance_mode_enabled' ? 'boolean' : 'text',
                    'group_name' => 'maintenance',
                    'description' => 'Maintenance mode setting',
                ]
            );
        }
    }

    // ──────────────────────────────────────────────────────────────────
    // SEO / AEO / GEO / LEO discoverability settings
    // ──────────────────────────────────────────────────────────────────

    /**
     * Show the SEO & Discoverability settings form. All editable keys live in
     * config/seo.php (group_name = "seo"); the form is rendered from that map.
     */
    public function seo()
    {
        $keys = array_keys(config('seo.defaults'));
        $settings = Setting::whereIn('key', $keys)->pluck('value', 'key')->toArray();

        return view('super-admin.settings.seo', [
            'settings' => $settings,
            'defaults' => config('seo.defaults'),
        ]);
    }

    /**
     * Persist the SEO settings (text fields + checkboxes + the OG share image).
     */
    public function updateSeo(Request $request)
    {
        $validated = $request->validate([
            'seo_default_title' => 'nullable|string|max:255',
            'seo_default_description' => 'nullable|string|max:500',
            'seo_default_keywords' => 'nullable|string|max:500',
            'seo_twitter_handle' => 'nullable|string|max:50',
            'seo_og_image' => 'nullable|image|max:1048576',
            'seo_org_name' => 'nullable|string|max:255',
            'seo_org_legal_name' => 'nullable|string|max:255',
            'seo_org_email' => 'nullable|email|max:255',
            'seo_org_phone' => 'nullable|string|max:40',
            'seo_org_founding_year' => 'nullable|digits:4',
            'seo_org_member_count' => 'nullable|integer|min:0|max:1000000',
            'seo_street_address' => 'nullable|string|max:255',
            'seo_locality' => 'nullable|string|max:120',
            'seo_region' => 'nullable|string|max:120',
            'seo_postal_code' => 'nullable|string|max:20',
            'seo_country' => 'nullable|string|max:60',
            'seo_price_range' => 'nullable|string|max:20',
            'seo_geo_lat' => 'nullable|numeric|between:-90,90',
            'seo_geo_lng' => 'nullable|numeric|between:-180,180',
            'seo_geo_radius' => 'nullable|numeric|min:0|max:20000',
            'seo_open_time' => 'nullable|date_format:H:i',
            'seo_close_time' => 'nullable|date_format:H:i',
            'seo_social_facebook' => 'nullable|url|max:255',
            'seo_social_linkedin' => 'nullable|url|max:255',
            'seo_social_twitter' => 'nullable|url|max:255',
            'seo_social_instagram' => 'nullable|url|max:255',
            'seo_social_youtube' => 'nullable|url|max:255',
            'seo_rating_value' => 'nullable|numeric|between:0,5',
            'seo_rating_count' => 'nullable|integer|min:0',
            'seo_knows_about' => 'nullable|string|max:2000',
            'seo_knows_language' => 'nullable|string|max:255',
            'seo_ai_summary' => 'nullable|string|max:1000',
        ]);

        // Checkbox toggles (absent = off).
        $booleans = ['seo_search_indexing', 'seo_enable_llms_txt', 'seo_enable_speakable'];

        // The OG image is a file upload — handled separately, not a text Setting.
        if ($request->hasFile('seo_og_image')) {
            $existing = Setting::where('key', 'seo_og_image')->value('value');
            if ($existing && Storage::disk('public')->exists($existing)) {
                Storage::disk('public')->delete($existing);
            }
            $path = ImageOptimizer::storeAndOptimize($request->file('seo_og_image'), 'seo', 'public', 1200);
            Setting::updateOrCreate(['key' => 'seo_og_image'], ['value' => $path, 'type' => 'image', 'group_name' => 'seo']);
        }

        foreach (array_keys(config('seo.defaults')) as $key) {
            if ($key === 'seo_og_image') {
                continue; // handled above
            }

            if (! in_array($key, $booleans, true) && ! $request->exists($key)) {
                continue;
            }

            $value = in_array($key, $booleans, true)
                ? ($request->boolean($key) ? '1' : '0')
                : ($validated[$key] ?? $request->input($key));

            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => 'text', 'group_name' => 'seo']
            );
        }

        cache()->forget('site_settings');
        cache()->forget('site_settings_global');

        return redirect()->route('super-admin.seo.index')->with('success', 'SEO & discoverability settings updated successfully.');
    }

    public function update(Request $request)
    {
        $request->validate([
            'mail_mailer' => 'nullable|in:smtp,sendmail,mailgun,log',
            'mail_host' => 'nullable|string|max:255',
            'mail_port' => 'nullable|numeric|min:1|max:65535',
            'mail_encryption' => 'nullable|in:tls,ssl,',
            'mail_username' => 'nullable|string|max:255',
            'mail_password' => 'nullable|string|max:255',
            'mail_from_address' => 'nullable|email|max:255',
            'mail_from_name' => 'nullable|string|max:255',
        ]);

        $keys = [
            'mail_mailer',
            'mail_host',
            'mail_port',
            'mail_encryption',
            'mail_username',
            'mail_password',
            'mail_from_address',
            'mail_from_name',
        ];

        foreach ($keys as $key) {
            // Skip password if blank — preserve existing encrypted value
            if ($key === 'mail_password' && ! $request->filled('mail_password')) {
                continue;
            }

            $value = $request->input($key);

            if ($key === 'mail_password' && $value) {
                $value = encrypt($value);
            }

            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        cache()->forget('site_settings');
        cache()->forget('site_settings_global');

        return redirect()->route('super-admin.settings.index')->with('success', 'SMTP settings updated successfully.');
    }

    public function testEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'test_email' => 'required|email',
        ], [
            'test_email.required' => 'Please enter a recipient email address.',
            'test_email.email' => 'Please enter a valid recipient email address.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first('test_email'),
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $settings = $this->getSettings();

            config([
                'mail.default' => $settings['mail_mailer'] ?? 'smtp',
                'mail.mailers.smtp.host' => $settings['mail_host'] ?? env('MAIL_HOST'),
                'mail.mailers.smtp.port' => $settings['mail_port'] ?? env('MAIL_PORT'),
                'mail.mailers.smtp.encryption' => $settings['mail_encryption'] ?? env('MAIL_ENCRYPTION'),
                'mail.mailers.smtp.scheme' => ($settings['mail_encryption'] ?? null) === 'ssl' ? 'smtps' : null,
                'mail.mailers.smtp.username' => $settings['mail_username'] ?? env('MAIL_USERNAME'),
                'mail.mailers.smtp.password' => $settings['mail_password'] ?? env('MAIL_PASSWORD'),
                'mail.from.address' => $settings['mail_from_address'] ?? env('MAIL_FROM_ADDRESS'),
                'mail.from.name' => $settings['mail_from_name'] ?? env('MAIL_FROM_NAME'),
            ]);

            Mail::forgetMailers();

            Mail::raw(
                'This is a test email from '.($settings['site_name'] ?? 'IESL WA').'. Your SMTP settings are working correctly!',
                function ($message) use ($request) {
                    $message->to($request->test_email)
                        ->subject('Test Email — SMTP Configuration');
                }
            );

            return response()->json(['success' => true, 'message' => 'Test email sent successfully!']);
        } catch (\Throwable $e) {
            Log::warning('SMTP test email failed: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $this->friendlyMailError($e->getMessage()),
            ], 422);
        }
    }

    /**
     * Translate raw SMTP transport errors into actionable guidance for the operator.
     * The underlying exception text from Symfony Mailer / the mail server is verbose
     * and intimidating; this surfaces the one thing that actually needs fixing.
     */
    private function friendlyMailError(string $raw): string
    {
        // Gmail / Google Workspace rejecting the login (most common misconfiguration).
        if (str_contains($raw, '535') || str_contains($raw, '5.7.8') || str_contains($raw, 'BadCredentials')) {
            if (str_contains($raw, 'gsmtp') || str_contains($raw, 'google')) {
                return 'Google rejected the username/password (535 BadCredentials). For Gmail / Google Workspace you must: '
                    .'(1) enable 2-Step Verification on the Google account, then '
                    .'(2) create a 16-character App Password at myaccount.google.com → Security → App passwords, and '
                    .'(3) paste that App Password here (with NO spaces) — your normal Google password will always be rejected. '
                    .'Also confirm the Username is the full Google account address.';
            }

            return 'The mail server rejected the username or password (535 authentication failed). '
                .'Double-check the Username (use the full email address) and Password. If this is a cPanel mailbox, '
                .'use the exact mailbox password set in cPanel → Email Accounts.';
        }

        // Encryption / port mismatch.
        if (str_contains($raw, 'STARTTLS') || str_contains($raw, 'SSL') || str_contains($raw, 'TLS')) {
            return 'TLS/SSL handshake failed. Check the Encryption + Port pair: use TLS with port 587, or SSL with port 465. '
                .'Original error: '.$raw;
        }

        // Cannot reach the host at all (wrong host, blocked port, firewall).
        if (str_contains($raw, 'Connection could not be established') || str_contains($raw, 'timed out') || str_contains($raw, 'getaddrinfo')) {
            return 'Could not connect to the SMTP host. Verify the SMTP Host and Port are correct and that the server allows '
                .'outbound mail on that port. Original error: '.$raw;
        }

        return 'Failed to send email: '.$raw;
    }

    private function getSettings(): array
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        foreach (['mail_password', 'openai_api_key', 'recaptcha_secret_key'] as $key) {
            if (! empty($settings[$key])) {
                try {
                    $settings[$key] = decrypt($settings[$key]);
                } catch (\Exception $e) {
                    // Value may not be encrypted yet — use as-is
                }
            }
        }

        return $settings;
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = $this->getSettings();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'nullable|string|max:255',
            'site_tagline' => 'nullable|string|max:255',
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:1048576',
            'site_favicon' => 'nullable|mimes:jpeg,png,jpg,svg,webp,ico|max:1048576',
            'home_accreditation_eyebrow' => 'nullable|string|max:255',
            'home_accreditation_logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:1048576',
            'home_accreditation_title' => 'nullable|string|max:255',
            'home_accreditation_subtitle' => 'nullable|string|max:255',
            'home_accreditation_enabled' => 'nullable|in:0,1',
            'home_accreditation_link' => 'nullable|url|max:255',
            'contact_email' => 'nullable|email|max:255',
            'membership_notification_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_address' => 'nullable|string|max:500',
            'contact_map_embed' => 'nullable|string',
            'social_facebook' => 'nullable|url|max:255',
            'social_twitter' => 'nullable|url|max:255',
            'social_linkedin' => 'nullable|url|max:255',
            'social_youtube' => 'nullable|url|max:255',
            // Home Page Content
            'home_welcome_title' => 'nullable|string|max:255',
            'home_welcome_subtitle' => 'nullable|string|max:255',
            'home_welcome_desc' => 'nullable|string|max:1000',
            'home_stats_members' => 'nullable|string|max:255',
            'home_stats_events' => 'nullable|string|max:255',
            'home_stats_years' => 'nullable|string|max:255',
            'home_stats_global' => 'nullable|string|max:255',
            'home_about_title' => 'nullable|string|max:255',
            'home_about_subtitle' => 'nullable|string|max:255',
            'home_about_excerpt' => 'nullable|string|max:1000',
            'home_about_external_link' => 'nullable|url|max:255',
            'home_about_external_link_text' => 'nullable|string|max:50',
            'home_cta_title' => 'nullable|string|max:255',
            'home_cta_desc' => 'nullable|string|max:1000',
            'footer_about' => 'nullable|string|max:1000',
            'sponsors_visibility' => 'nullable|array',
        ]);

        // Handle logo upload
        if ($request->hasFile('site_logo')) {
            $oldLogo = $this->getSetting('site_logo');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }
            $validated['site_logo'] = $request->file('site_logo')->store('settings', 'public');
        } else {
            unset($validated['site_logo']);
        }

        // Handle favicon upload
        if ($request->hasFile('site_favicon')) {
            $oldFavicon = $this->getSetting('site_favicon');
            if ($oldFavicon) {
                Storage::disk('public')->delete($oldFavicon);
            }
            $validated['site_favicon'] = $request->file('site_favicon')->store('settings', 'public');
        } else {
            unset($validated['site_favicon']);
        }

        // Handle accreditation logo upload
        if ($request->hasFile('home_accreditation_logo')) {
            $oldAccreditationLogo = $this->getSetting('home_accreditation_logo');
            if ($oldAccreditationLogo) {
                Storage::disk('public')->delete($oldAccreditationLogo);
            }
            $validated['home_accreditation_logo'] = $request->file('home_accreditation_logo')->store('settings', 'public');
        } else {
            unset($validated['home_accreditation_logo']);
        }

        // Handle Array inputs (like sponsors_visibility)
        // Only process if the form included the 'sponsors_visibility_submitted' hidden field
        if ($request->has('sponsors_visibility_submitted')) {
            $request->merge(['sponsors_visibility' => $request->input('sponsors_visibility', [])]);
            $validated['sponsors_visibility'] = json_encode($request->input('sponsors_visibility', []));
        }

        // Filter validated data to only include keys present in the request
        // This prevents overwriting other settings with null/default values when submitting a partial form
        $settingsToUpdate = array_intersect_key($validated, $request->all());

        // Special case for files: if not uploaded, don't update (handled above by unset)
        // Re-merge file paths if they were set above
        if (isset($validated['site_logo'])) {
            $settingsToUpdate['site_logo'] = $validated['site_logo'];
        }
        if (isset($validated['site_favicon'])) {
            $settingsToUpdate['site_favicon'] = $validated['site_favicon'];
        }
        if (isset($validated['home_accreditation_logo'])) {
            $settingsToUpdate['home_accreditation_logo'] = $validated['home_accreditation_logo'];
        }

        // Special case for sponsors_visibility: check if it was part of the request
        if ($request->has('sponsors_visibility_submitted')) {
            $settingsToUpdate['sponsors_visibility'] = $validated['sponsors_visibility'];
        }

        // Save each setting
        foreach ($settingsToUpdate as $key => $value) {
            // Encrypt sensitive settings
            if (in_array($key, ['mail_password', 'openai_api_key', 'recaptcha_secret_key'])) {
                $value = $value ? encrypt($value) : null;
            }
            $this->setSetting($key, $value);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully!');
    }

    /**
     * Get all settings as key-value pairs
     */
    private function getSettings(): array
    {
        // Try to use Setting model if it exists
        if (class_exists(Setting::class)) {
            $settings = Setting::pluck('value', 'key')->toArray();

            // Decrypt sensitive settings
            $sensitiveKeys = ['mail_password', 'openai_api_key', 'recaptcha_secret_key'];
            foreach ($sensitiveKeys as $key) {
                if (isset($settings[$key]) && $settings[$key]) {
                    try {
                        $settings[$key] = decrypt($settings[$key]);
                    } catch (\Exception $e) {
                        // Value might not be encrypted yet
                    }
                }
            }

            return $settings;
        }

        // Fallback to config or cache
        return cache()->remember('site_settings', 3600, function () {
            return [];
        });
    }

    /**
     * Get a single setting value
     */
    private function getSetting(string $key, $default = null)
    {
        if (class_exists(Setting::class)) {
            $setting = Setting::where('key', $key)->first();
            if ($setting) {
                // Decrypt sensitive settings
                if (in_array($key, ['mail_password', 'openai_api_key', 'recaptcha_secret_key'])) {
                    try {
                        return $setting->value ? decrypt($setting->value) : $default;
                    } catch (\Exception $e) {
                        return $setting->value;
                    }
                }

                return $setting->value;
            }
        }

        return $default;
    }

    /**
     * Set a setting value
     */
    private function setSetting(string $key, $value): void
    {
        if (class_exists(Setting::class)) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        // Clear settings cache
        cache()->forget('site_settings');
        cache()->forget('site_settings_global');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Sponsor;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SponsorController extends Controller
{
    /**
     * Default copy for the public /sponsors page (single source of truth).
     * Admin can override every field; the frontend merges stored values over
     * these defaults. group_name = 'sponsors'.
     */
    public const PAGE_DEFAULTS = [
        // Section heading
        'sponsors_hero_title' => 'Our Sponsors',
        'sponsors_hero_subtitle' => 'We are proud to partner with the organisations that support engineering excellence across Western Australia.',
        // "Become a Sponsor" call-to-action
        'sponsors_cta_title' => 'Become a Sponsor',
        'sponsors_cta_subtitle' => 'Partner with IESL WA and connect your brand with a respected engineering community. We would love to hear from you.',
        'sponsors_cta_button' => 'Get in touch',
        // CTA target — leave blank to fall back to the Contact page.
        'sponsors_cta_link' => '',
    ];

    /** Validation rule string for the tier field. */
    private function tierRule(): string
    {
        return 'required|in:'.implode(',', Sponsor::tierKeys());
    }

    /**
     * Display a listing of sponsors, grouped by tier for the admin table.
     */
    public function index()
    {
        $sponsors = Sponsor::ordered()
            ->get()
            ->sortBy(fn ($s) => Sponsor::TIER_ORDER[$s->tier] ?? 99)
            ->groupBy('tier');

        $pageUnderDevelopment = Setting::get('sponsors_page_under_development', '0');
        $partnerNotificationEmail = Setting::get('partner_notification_email', '');
        $stripEnabled = Setting::get('sponsor_strip_enabled', '1');

        $stored = Setting::getByGroup('sponsors');
        $pageSettings = [];
        foreach (self::PAGE_DEFAULTS as $key => $default) {
            $pageSettings[$key] = $stored[$key] ?? $default;
        }

        return view('admin.sponsors.index', compact('sponsors', 'pageUnderDevelopment', 'pageSettings', 'partnerNotificationEmail', 'stripEnabled'));
    }

    /**
     * Show the form for creating a new sponsor.
     */
    public function create()
    {
        return view('admin.sponsors.create');
    }

    /**
     * Store a newly created sponsor.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:1048576',
            'website_url' => 'nullable|url|max:255',
            'description' => 'nullable|string|max:1000',
            'tier' => $this->tierRule(),
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = ImageOptimizer::storeAndOptimize($request->file('logo'), 'sponsors', 'public', 800, 90);
        }

        Sponsor::create([
            'name' => $validated['name'],
            'logo_path' => $logoPath,
            'website_url' => $validated['website_url'] ?? null,
            'description' => $validated['description'] ?? null,
            'tier' => $validated['tier'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.sponsors.index')->with('success', 'Sponsor added successfully!');
    }

    public function show(Sponsor $sponsor)
    {
        return redirect()->route('admin.sponsors.edit', $sponsor);
    }

    /**
     * Show the form for editing the specified sponsor.
     */
    public function edit(Sponsor $sponsor)
    {
        return view('admin.sponsors.edit', compact('sponsor'));
    }

    /**
     * Update the specified sponsor.
     */
    public function update(Request $request, Sponsor $sponsor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:1048576',
            'website_url' => 'nullable|url|max:255',
            'description' => 'nullable|string|max:1000',
            'tier' => $this->tierRule(),
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data = [
            'name' => $validated['name'],
            'website_url' => $validated['website_url'] ?? null,
            'description' => $validated['description'] ?? null,
            'tier' => $validated['tier'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('logo')) {
            if ($sponsor->logo_path) {
                Storage::disk('public')->delete($sponsor->logo_path);
            }
            $data['logo_path'] = ImageOptimizer::storeAndOptimize($request->file('logo'), 'sponsors', 'public', 800, 90);
        }

        $sponsor->update($data);

        return redirect()->route('admin.sponsors.index')->with('success', 'Sponsor updated successfully!');
    }

    /**
     * Remove the specified sponsor.
     */
    public function destroy(Sponsor $sponsor)
    {
        if ($sponsor->logo_path) {
            Storage::disk('public')->delete($sponsor->logo_path);
        }

        $sponsor->delete();

        return redirect()->route('admin.sponsors.index')->with('success', 'Sponsor deleted successfully!');
    }

    /**
     * Toggle sponsor active status.
     */
    public function toggleStatus(Sponsor $sponsor)
    {
        $sponsor->update(['is_active' => ! $sponsor->is_active]);

        return redirect()->route('admin.sponsors.index')->with('success', 'Sponsor status updated!');
    }

    /**
     * Toggle the "Under Development" page gate + the partner-enquiry email.
     */
    public function updateSettings(Request $request)
    {
        Setting::set(
            'sponsor_strip_enabled',
            $request->has('sponsor_strip_enabled') ? '1' : '0',
            'boolean',
            'sponsors',
            'Show the auto-scrolling sponsor logo strip at the bottom of every public page'
        );

        Setting::set(
            'sponsors_page_under_development',
            $request->has('sponsors_page_under_development') ? '1' : '0',
            'boolean',
            'sponsors',
            'Show an "Under Development" page at /sponsors (hide the live sponsors page while it is being refined)'
        );

        Setting::set(
            'partner_notification_email',
            $request->input('partner_notification_email', ''),
            'text',
            'sponsors',
            'Where "Become a Partner" enquiry notifications are sent (falls back to membership notify, then contact email)'
        );

        // The global $siteSettings array is cached for an hour in AppServiceProvider;
        // bust it so admin changes here take effect immediately site-wide.
        cache()->forget('site_settings_global');

        return redirect()->route('admin.sponsors.index')->with('success', 'Sponsor display settings updated!');
    }

    /**
     * Update the editable copy on the public /sponsors page.
     */
    public function updatePageSettings(Request $request)
    {
        $rules = [];
        foreach (array_keys(self::PAGE_DEFAULTS) as $key) {
            $rules[$key] = (str_ends_with($key, '_subtitle'))
                ? 'nullable|string|max:500'
                : 'nullable|string|max:255';
        }
        $validated = $request->validate($rules);

        foreach (self::PAGE_DEFAULTS as $key => $default) {
            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $validated[$key] ?? '',
                    'type' => 'text',
                    'group_name' => 'sponsors',
                ]
            );
        }

        return redirect()->route('admin.sponsors.index')->with('success', 'Sponsors page content updated successfully!');
    }
}

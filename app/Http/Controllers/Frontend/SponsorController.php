<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Admin\SponsorController as AdminSponsorController;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Sponsor;

class SponsorController extends Controller
{
    /**
     * Public Sponsors page: a tier-grouped showcase of the chapter's sponsors,
     * fully managed from Admin → Sponsors, with admin-editable heading & CTA copy.
     */
    public function index()
    {
        // Optional maintenance gate (Admin → Sponsors).
        if (Setting::get('sponsors_page_under_development', '0') === '1') {
            return view('frontend.sponsors.under-development');
        }

        // Active sponsors, sorted by sort_order then name, grouped by tier and
        // ordered by the tier hierarchy (principal -> ... -> general).
        $sponsors = Sponsor::active()
            ->ordered()
            ->get()
            ->groupBy('tier')
            ->sortKeysUsing(fn ($a, $b) => (Sponsor::TIER_ORDER[$a] ?? 99) <=> (Sponsor::TIER_ORDER[$b] ?? 99));

        // Editable page content: stored settings merged over the defaults.
        $stored = Setting::getByGroup('sponsors');
        $pageSettings = [];
        foreach (AdminSponsorController::PAGE_DEFAULTS as $key => $default) {
            $pageSettings[$key] = $stored[$key] ?? $default;
        }

        return view('frontend.sponsors.index', [
            'sponsors' => $sponsors,
            'pageSettings' => $pageSettings,
        ]);
    }
}

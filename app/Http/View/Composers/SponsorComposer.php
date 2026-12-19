<?php

namespace App\Http\View\Composers;

use App\Models\Setting;
use App\Models\Sponsor;
use Illuminate\Support\Facades\Request;
use Illuminate\View\View;

/**
 * Feeds the global sponsor marquee strip rendered at the bottom of every
 * public page (frontend.partials.sponsors).
 *
 * The master on/off switch is the `sponsor_strip_enabled` setting, controlled
 * from Admin -> Sponsors -> "Page Display Settings". It is read FRESH here (a
 * single cheap query) rather than from the cached $siteSettings array, so the
 * admin toggle takes effect immediately on save instead of waiting up to an
 * hour for the site_settings_global cache to expire.
 *
 * Exposes the list as $stripSponsors (NOT $sponsors) to avoid colliding with
 * the page-level $sponsors variable on the /sponsors index.
 */
class SponsorComposer
{
    public function compose(View $view): void
    {
        $enabled = Setting::get('sponsor_strip_enabled', '1');

        // The strip is redundant on the dedicated /sponsors page (which already
        // lists every sponsor), so suppress it there.
        $onSponsorsPage = Request::route() && Request::route()->named('sponsors.*');

        $sponsors = (in_array((string) $enabled, ['1', 'true'], true) && ! $onSponsorsPage)
            ? Sponsor::active()->ordered()->get()
            : collect();

        $view->with('stripSponsors', $sponsors);
    }
}

<?php

/*
|--------------------------------------------------------------------------
| SEO / AEO / GEO / LEO defaults
|--------------------------------------------------------------------------
|
| Single source of truth for every discoverability setting. The values here
| are the *fallbacks* used when a Super Admin has not (yet) provided one in
| Super Admin → System Settings → SEO & Discoverability. The DB `settings`
| table (group_name = "seo") overrides any value below.
|
| IMPORTANT — honesty over decoration:
|   Fields that were previously hard-coded with placeholder/fabricated data
|   (phone number, street address, aggregate review rating, social profiles,
|   member count) now default to EMPTY. Empty values are simply omitted from
|   the emitted schema.org markup, so the site never advertises fake contact
|   details or fake reviews (the latter violates Google's structured-data
|   spam policy). An operator fills in verified values from the panel.
|
*/

return [

    'defaults' => [

        // ── General meta (SEO) ──────────────────────────────────────────
        'seo_default_title' => 'IESL WA - Institution of Engineers Sri Lanka Western Australia',
        'seo_default_description' => 'Institution of Engineers Sri Lanka - Western Australia Chapter. Professional engineering association for Sri Lankan engineers in Perth, WA. Membership, events, networking, and professional development.',
        'seo_default_keywords' => 'IESL WA, engineers Sri Lanka, Western Australia, Perth engineers, engineering association, professional engineers, IESL membership, engineering events, Sri Lankan engineers Australia',
        'seo_twitter_handle' => '@ieslwa',
        'seo_og_image' => '', // storage path; falls back to images/og-default.jpg
        'seo_search_indexing' => '1', // 0 = emit noindex,nofollow (use on staging)

        // ── Organization / contact (GEO) ────────────────────────────────
        'seo_org_name' => 'Institution of Engineers Sri Lanka - Western Australia Chapter',
        'seo_org_legal_name' => 'Institution of Engineers Sri Lanka - Western Australia Chapter',
        'seo_org_email' => 'info@ieslwa.org',
        'seo_org_phone' => '',          // verified phone only — empty = omitted
        'seo_org_founding_year' => '2020',
        'seo_org_member_count' => '',   // verified count only — empty = omitted

        // ── Location / NAP (LEO – Local) ────────────────────────────────
        'seo_street_address' => '',     // verified address only — empty = omitted
        'seo_locality' => 'Perth',
        'seo_region' => 'Western Australia',
        'seo_postal_code' => '6000',
        'seo_country' => 'AU',
        'seo_price_range' => '$',
        'seo_geo_lat' => '-31.9505',
        'seo_geo_lng' => '115.8605',
        'seo_geo_radius' => '50',       // km
        'seo_open_time' => '09:00',
        'seo_close_time' => '17:00',

        // ── Social profiles (sameAs) ────────────────────────────────────
        'seo_social_facebook' => '',
        'seo_social_linkedin' => '',
        'seo_social_twitter' => '',
        'seo_social_instagram' => '',
        'seo_social_youtube' => '',

        // ── Aggregate rating (only emitted when BOTH are set & > 0) ──────
        'seo_rating_value' => '',
        'seo_rating_count' => '',

        // ── Knowledge / AI answer surface (AEO / GEO) ───────────────────
        'seo_knows_about' => "Engineering\nProfessional engineering association\nSri Lankan engineers\nWestern Australia engineering\nProfessional development\nEngineering networking\nCivil engineering\nMechanical engineering\nElectrical engineering\nSoftware engineering",
        'seo_knows_language' => 'English, Sinhala, Tamil',
        'seo_ai_summary' => 'IESL WA is the Institution of Engineers Sri Lanka Western Australia Chapter, a professional engineering association for Sri Lankan engineers in Perth and across Western Australia. It provides membership, professional development, networking events, and engineering resources.',

        // ── Discoverability toggles ─────────────────────────────────────
        'seo_enable_llms_txt' => '1', // serve /llms.txt for AI crawlers
        'seo_enable_speakable' => '1', // emit SpeakableSpecification schema
    ],

];

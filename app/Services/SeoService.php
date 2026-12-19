<?php

namespace App\Services;

use App\Models\Setting;

class SeoService
{
    protected string $title;

    protected string $description;

    protected string $keywords;

    protected string $canonicalUrl;

    protected string $ogImage;

    protected string $ogType;

    protected string $twitterCard;

    protected array $breadcrumbs;

    /**
     * Settings map (group_name = "seo" et al), loaded once per request.
     * DB values override the config/seo.php fallbacks.
     */
    protected array $settings = [];

    public function __construct()
    {
        $this->settings = $this->loadSettings();

        $this->title = $this->cfg('seo_default_title');
        $this->description = $this->cfg('seo_default_description');
        $this->keywords = $this->cfg('seo_default_keywords');
        $this->canonicalUrl = $this->resolveCanonicalUrl();
        $this->ogImage = $this->resolveOgImage();
        $this->ogType = 'website';
        $this->twitterCard = 'summary_large_image';
        $this->breadcrumbs = [];
    }

    // ──────────────────────────────────────────────────────────────────
    // Settings helpers
    // ──────────────────────────────────────────────────────────────────

    protected function loadSettings(): array
    {
        try {
            if (! class_exists(Setting::class)) {
                return [];
            }

            // Reuse the global settings cache populated by AppServiceProvider.
            return cache()->remember('site_settings_global', 3600, fn () => Setting::pluck('value', 'key')->toArray());
        } catch (\Throwable $e) {
            return []; // DB not ready (e.g. during migrate) — use config fallbacks
        }
    }

    /**
     * Resolve a setting: DB value, else the config/seo.php default, else $hard.
     * Treats empty string / null as "not set" so blank fields fall back.
     */
    protected function cfg(string $key, $hard = '')
    {
        $value = $this->settings[$key] ?? null;

        if ($value === null || $value === '') {
            $value = config('seo.defaults.'.$key, $hard);
        }

        return $value;
    }

    protected function resolveOgImage(): string
    {
        $custom = $this->settings['seo_og_image'] ?? null;

        return $custom ? asset('storage/'.$custom) : asset('images/og-default.jpg');
    }

    /**
     * Canonical URL for the current request: strips filters/search query strings
     * but keeps the pagination parameter so page 2+ is not folded into page 1.
     */
    protected function resolveCanonicalUrl(): string
    {
        $url = url()->current();
        $page = request()->query('page');

        if (is_scalar($page) && ctype_digit((string) $page) && (int) $page > 1) {
            $url .= '?page='.(int) $page;
        }

        return $url;
    }

    public function getSiteName(): string
    {
        $name = trim((string) ($this->settings['site_name'] ?? ''));

        return $name !== '' ? $name : 'IESL WA';
    }

    /**
     * Build the final document title from a page's own title, returning the
     * configured default for the homepage/empty titles, stripping any suffix a
     * view already appended, and never duplicating the site name.
     */
    public function formatTitle(?string $pageTitle): string
    {
        $siteName = $this->getSiteName();
        $title = trim((string) $pageTitle);

        if ($title === '') {
            return $this->getTitle();
        }

        $title = preg_replace('/\s*[|\-–—]\s*'.preg_quote($siteName, '/').'\s*$/iu', '', $title);
        $title = trim((string) $title);

        if ($title === '' || strcasecmp($title, $siteName) === 0 || strcasecmp($title, 'Home') === 0) {
            return $this->getTitle();
        }

        // Title already carries the brand name (e.g. "Thank You - IESL WA Partnerships").
        if (mb_stripos($title, $siteName) !== false) {
            return $title;
        }

        return $title.' | '.$siteName;
    }

    /** Split a newline/comma separated setting into a clean list. */
    protected function listFrom(string $key): array
    {
        $raw = (string) $this->cfg($key);

        return collect(preg_split('/[\r\n,]+/', $raw))
            ->map(fn ($v) => trim($v))
            ->filter()
            ->values()
            ->all();
    }

    /** Non-empty social profile URLs, for schema.org sameAs. */
    protected function socialLinks(): array
    {
        return collect([
            $this->settings['seo_social_facebook'] ?? config('seo.defaults.seo_social_facebook'),
            $this->settings['seo_social_linkedin'] ?? config('seo.defaults.seo_social_linkedin'),
            $this->settings['seo_social_twitter'] ?? config('seo.defaults.seo_social_twitter'),
            $this->settings['seo_social_instagram'] ?? config('seo.defaults.seo_social_instagram'),
            $this->settings['seo_social_youtube'] ?? config('seo.defaults.seo_social_youtube'),
        ])->map(fn ($v) => trim((string) $v))->filter()->values()->all();
    }

    /** schema.org PostalAddress built only from populated fields. */
    protected function postalAddress(): array
    {
        $address = ['@type' => 'PostalAddress'];

        if ($street = trim((string) $this->cfg('seo_street_address'))) {
            $address['streetAddress'] = $street;
        }
        if ($locality = trim((string) $this->cfg('seo_locality'))) {
            $address['addressLocality'] = $locality;
        }
        if ($region = trim((string) $this->cfg('seo_region'))) {
            $address['addressRegion'] = $region;
        }
        if ($postal = trim((string) $this->cfg('seo_postal_code'))) {
            $address['postalCode'] = $postal;
        }
        if ($country = trim((string) $this->cfg('seo_country'))) {
            $address['addressCountry'] = $country;
        }

        return $address;
    }

    /** Aggregate rating array, or null when not genuinely set (anti-spam). */
    protected function aggregateRating(): ?array
    {
        $value = trim((string) ($this->settings['seo_rating_value'] ?? ''));
        $count = trim((string) ($this->settings['seo_rating_count'] ?? ''));

        if (! is_numeric($value) || ! is_numeric($count) || (float) $value <= 0 || (int) $count <= 0) {
            return null;
        }

        return [
            '@type' => 'AggregateRating',
            'ratingValue' => (string) $value,
            'reviewCount' => (string) $count,
            'bestRating' => '5',
        ];
    }

    // ──────────────────────────────────────────────────────────────────
    // Public accessors used by the seo-meta component
    // ──────────────────────────────────────────────────────────────────

    public function shouldIndex(): bool
    {
        return (string) $this->cfg('seo_search_indexing') !== '0';
    }

    public function speakableEnabled(): bool
    {
        return (string) $this->cfg('seo_enable_speakable') !== '0';
    }

    public function llmsTxtEnabled(): bool
    {
        return (string) $this->cfg('seo_enable_llms_txt') !== '0';
    }

    public function getTwitterHandle(): string
    {
        $handle = trim((string) $this->cfg('seo_twitter_handle'));

        return $handle !== '' && $handle[0] !== '@' ? '@'.$handle : $handle;
    }

    public function getOrgName(): string
    {
        return $this->cfg('seo_org_name');
    }

    public function getGeoRegion(): string
    {
        return 'AU-WA';
    }

    public function getLocality(): string
    {
        return $this->cfg('seo_locality');
    }

    public function getRegion(): string
    {
        return $this->cfg('seo_region');
    }

    public function getGeoPosition(): string
    {
        return $this->cfg('seo_geo_lat').';'.$this->cfg('seo_geo_lng');
    }

    public function getGeoLocationLabel(): string
    {
        return collect([$this->cfg('seo_locality'), $this->cfg('seo_region'), 'Australia'])
            ->filter()->implode(', ');
    }

    // ──────────────────────────────────────────────────────────────────
    // Fluent per-page setters / getters (unchanged API)
    // ──────────────────────────────────────────────────────────────────

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function setKeywords(string $keywords): self
    {
        $this->keywords = $keywords;

        return $this;
    }

    public function setCanonicalUrl(string $url): self
    {
        $this->canonicalUrl = $url;

        return $this;
    }

    public function setOgImage(string $image): self
    {
        $this->ogImage = $image;

        return $this;
    }

    public function setOgType(string $type): self
    {
        $this->ogType = $type;

        return $this;
    }

    public function setTwitterCard(string $card): self
    {
        $this->twitterCard = $card;

        return $this;
    }

    public function addBreadcrumb(string $name, ?string $url = null): self
    {
        $this->breadcrumbs[] = ['name' => $name, 'url' => $url];

        return $this;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getKeywords(): string
    {
        return $this->keywords;
    }

    public function getCanonicalUrl(): string
    {
        return $this->canonicalUrl;
    }

    public function getOgImage(): string
    {
        return $this->ogImage;
    }

    public function getOgType(): string
    {
        return $this->ogType;
    }

    public function getTwitterCard(): string
    {
        return $this->twitterCard;
    }

    public function getBreadcrumbs(): array
    {
        return $this->breadcrumbs;
    }

    /**
     * Generate Organization schema (GEO optimization - AI search engines).
     * Built from editable settings; empty fields are omitted (never faked).
     */
    public function getOrganizationSchema(): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => url('/').'#organization',
            'name' => $this->cfg('seo_org_name'),
            'legalName' => $this->cfg('seo_org_legal_name'),
            'alternateName' => ['IESL WA', 'IESL Western Australia', 'IESL WA Chapter'],
            'url' => url('/'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('images/logo.png'),
                'width' => 512,
                'height' => 512,
            ],
            'image' => $this->getOgImage(),
            'description' => $this->cfg('seo_ai_summary'),
            'slogan' => 'Engineering Excellence in Western Australia',
            'email' => $this->cfg('seo_org_email'),
            'address' => $this->postalAddress(),
            'areaServed' => [
                '@type' => 'GeoCircle',
                'geoMidpoint' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => (float) $this->cfg('seo_geo_lat'),
                    'longitude' => (float) $this->cfg('seo_geo_lng'),
                ],
                'geoRadius' => $this->cfg('seo_geo_radius').' km',
            ],
            'knowsAbout' => $this->listFrom('seo_knows_about'),
            'knowsLanguage' => $this->listFrom('seo_knows_language'),
        ];

        if ($phone = trim((string) $this->cfg('seo_org_phone'))) {
            $schema['telephone'] = $phone;
        }

        if ($year = trim((string) $this->cfg('seo_org_founding_year'))) {
            $schema['foundingDate'] = $year;
        }

        // numberOfEmployees means staff, not members — expose the member count
        // as a labelled additionalProperty instead.
        if (is_numeric($this->cfg('seo_org_member_count'))) {
            $schema['additionalProperty'] = [
                '@type' => 'PropertyValue',
                'name' => 'Members',
                'value' => (int) $this->cfg('seo_org_member_count'),
            ];
        }

        if ($social = $this->socialLinks()) {
            $schema['sameAs'] = $social;
        }

        $contactPoint = [
            '@type' => 'ContactPoint',
            'contactType' => 'customer service',
            'email' => $this->cfg('seo_org_email'),
            'availableLanguage' => $this->listFrom('seo_knows_language'),
            'areaServed' => $this->cfg('seo_country'),
        ];
        if ($phone = trim((string) $this->cfg('seo_org_phone'))) {
            $contactPoint['telephone'] = $phone;
        }
        $schema['contactPoint'] = [$contactPoint];

        return $schema;
    }

    /**
     * Generate LocalBusiness schema (LEO optimization - Local SEO).
     */
    public function getLocalBusinessSchema(): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            '@id' => url('/').'#localbusiness',
            'parentOrganization' => [
                '@type' => 'Organization',
                '@id' => url('/').'#organization',
            ],
            'name' => $this->cfg('seo_org_name'),
            'image' => asset('images/logo.png'),
            'url' => url('/'),
            'email' => $this->cfg('seo_org_email'),
            'priceRange' => $this->cfg('seo_price_range'),
            'address' => $this->postalAddress(),
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => (float) $this->cfg('seo_geo_lat'),
                'longitude' => (float) $this->cfg('seo_geo_lng'),
            ],
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => $this->cfg('seo_open_time'),
                'closes' => $this->cfg('seo_close_time'),
            ],
            'areaServed' => [
                '@type' => 'City',
                'name' => $this->cfg('seo_locality'),
                'containedInPlace' => [
                    '@type' => 'State',
                    'name' => $this->cfg('seo_region'),
                    'containedInPlace' => [
                        '@type' => 'Country',
                        'name' => 'Australia',
                    ],
                ],
            ],
            'hasMap' => 'https://maps.google.com/?q='.urlencode($this->getGeoLocationLabel()),
            'category' => 'Professional Association',
            'keywords' => ['engineering association', 'professional engineers', 'Sri Lankan engineers', 'Perth engineering'],
        ];

        if ($phone = trim((string) $this->cfg('seo_org_phone'))) {
            $schema['telephone'] = $phone;
        }

        // Only emit a rating when real values exist (Google spam policy).
        if ($rating = $this->aggregateRating()) {
            $schema['aggregateRating'] = $rating;
        }

        if ($social = $this->socialLinks()) {
            $schema['sameAs'] = $social;
        }

        return $schema;
    }

    /**
     * Generate WebSite schema with SearchAction (SEO/GEO).
     */
    public function getWebsiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => url('/').'#website',
            'name' => $this->cfg('seo_org_name'),
            'alternateName' => 'IESL WA',
            'url' => url('/'),
            'description' => $this->cfg('seo_default_description'),
            'inLanguage' => 'en-AU',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => url('/').'/search?q={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
            'publisher' => [
                '@type' => 'Organization',
                '@id' => url('/').'#organization',
            ],
        ];
    }

    /**
     * Generate BreadcrumbList schema.
     */
    public function getBreadcrumbSchema(): array
    {
        if (empty($this->breadcrumbs)) {
            return [];
        }

        $items = [];
        foreach ($this->breadcrumbs as $index => $crumb) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $crumb['name'],
                'item' => $crumb['url'] ?: url()->current(),
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    }

    /**
     * Generate FAQ schema for AEO optimization (Answer Engine/Voice Search).
     */
    public function getFaqSchema(array $faqs): array
    {
        $mainEntity = [];
        foreach ($faqs as $faq) {
            $mainEntity[] = [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            '@id' => url()->current().'#faq',
            'mainEntity' => $mainEntity,
        ];
    }

    /**
     * Generate SpeakableSpecification schema for voice search (AEO).
     */
    public function getSpeakableSchema(): array
    {
        $url = url()->current();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            '@id' => $url.'#webpage',
            'url' => $url,
            'name' => $this->formatTitle(\Illuminate\Support\Facades\View::getSection('seo_title') ?: \Illuminate\Support\Facades\View::getSection('title')),
            'inLanguage' => 'en-AU',
            'isPartOf' => [
                '@type' => 'WebSite',
                '@id' => url('/').'#website',
            ],
            'speakable' => [
                '@type' => 'SpeakableSpecification',
                'cssSelector' => [
                    '.hero-title',
                    '.hero-description',
                    '.section-title',
                    '.faq-answer',
                    '.event-description',
                ],
                'xpath' => [
                    '/html/head/title',
                    '/html/body/main/h1',
                    '/html/body/main/p[@class="description"]',
                ],
            ],
        ];
    }

    /**
     * Generate Article schema for news/blog posts (GEO/AEO).
     */
    public function getArticleSchema(array $article): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $article['schema_type'] ?? 'NewsArticle',
            '@id' => url()->current().'#article',
            'headline' => $article['title'] ?? '',
            'description' => $article['description'] ?? '',
            'image' => [
                '@type' => 'ImageObject',
                'url' => $article['image'] ?? $this->getOgImage(),
            ],
            'author' => [
                '@type' => 'Organization',
                '@id' => url('/').'#organization',
            ],
            'publisher' => [
                '@type' => 'Organization',
                '@id' => url('/').'#organization',
                'name' => $this->cfg('seo_org_name'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logo.png'),
                    'width' => 512,
                    'height' => 512,
                ],
            ],
            'datePublished' => $article['published_at'] ?? now()->toIso8601String(),
            'dateModified' => $article['updated_at'] ?? now()->toIso8601String(),
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => url()->current(),
            ],
            'inLanguage' => 'en-AU',
            'articleSection' => $article['category'] ?? 'News',
        ];

        if ($this->speakableEnabled()) {
            $schema['speakable'] = [
                '@type' => 'SpeakableSpecification',
                'cssSelector' => ['.hero-title', '.article-body', 'article h1'],
            ];
        }

        return $schema;
    }

    /**
     * Generate Event schema for events (GEO/AEO).
     */
    public function getEventSchema(array $event): array
    {
        $isVirtual = (bool) ($event['is_virtual'] ?? false);
        $venueName = trim((string) ($event['venue'] ?? '')) ?: $this->getGeoLocationLabel();
        $streetAddress = trim((string) ($event['venue_address'] ?? ''));

        $address = [
            '@type' => 'PostalAddress',
            'addressLocality' => $event['city'] ?? $this->cfg('seo_locality'),
            'addressRegion' => $event['region'] ?? $this->cfg('seo_region'),
            'addressCountry' => $this->cfg('seo_country'),
        ];
        if ($streetAddress !== '') {
            $address['streetAddress'] = $streetAddress;
        }

        $location = [
            '@type' => 'Place',
            'name' => $venueName,
            'address' => $address,
        ];
        if (! $isVirtual) {
            $location['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => $event['latitude'] ?? (float) $this->cfg('seo_geo_lat'),
                'longitude' => $event['longitude'] ?? (float) $this->cfg('seo_geo_lng'),
            ];
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Event',
            '@id' => url()->current().'#event',
            'name' => $event['name'] ?? '',
            'description' => $event['description'] ?? '',
            'startDate' => $event['start_date'] ?? '',
            'endDate' => $event['end_date'] ?? $event['start_date'] ?? '',
            'eventStatus' => 'https://schema.org/EventScheduled',
            'eventAttendanceMode' => $isVirtual
                ? 'https://schema.org/OnlineEventAttendanceMode'
                : 'https://schema.org/OfflineEventAttendanceMode',
            'location' => $location,
            'organizer' => [
                '@type' => 'Organization',
                '@id' => url('/').'#organization',
                'name' => 'IESL WA',
                'url' => url('/'),
            ],
            'performer' => [
                '@type' => 'Organization',
                'name' => 'IESL WA',
            ],
            'image' => $event['image'] ?? $this->getOgImage(),
        ];

        // Offers only make sense for events that can still be registered for.
        if (($event['offers_available'] ?? false) === true) {
            $schema['offers'] = [
                '@type' => 'Offer',
                'url' => url()->current(),
                'price' => (string) ($event['price'] ?? 0),
                'priceCurrency' => 'AUD',
                'availability' => 'https://schema.org/InStock',
            ];
        }

        return $schema;
    }

    /**
     * Generate AboutPage schema (GEO optimization).
     */
    public function getAboutPageSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'AboutPage',
            '@id' => url()->current().'#aboutpage',
            'name' => 'About IESL WA',
            'description' => 'Learn about the Institution of Engineers Sri Lanka Western Australia Chapter, our mission, vision, history, and commitment to engineering excellence.',
            'mainEntity' => [
                '@type' => 'Organization',
                '@id' => url('/').'#organization',
            ],
            'significantLink' => [
                url('/membership/apply'),
                url('/events'),
                url('/contact'),
            ],
        ];
    }

    /**
     * Generate ContactPage schema (LEO optimization).
     */
    public function getContactPageSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'ContactPage',
            '@id' => url()->current().'#contactpage',
            'name' => 'Contact IESL WA',
            'description' => 'Get in touch with the Institution of Engineers Sri Lanka Western Australia Chapter. Contact us for membership inquiries, event information, or general questions.',
            'mainEntity' => [
                '@type' => 'Organization',
                '@id' => url('/').'#organization',
            ],
        ];
    }

    /**
     * Generate ProfilePage schema for member profiles.
     */
    public function getProfilePageSchema(array $member): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'ProfilePage',
            '@id' => url()->current().'#profile',
            'name' => $member['name'] ?? '',
            'description' => $member['description'] ?? '',
            'mainEntity' => [
                '@type' => 'Person',
                'name' => $member['name'] ?? '',
                'jobTitle' => $member['title'] ?? '',
                'worksFor' => [
                    '@type' => 'Organization',
                    '@id' => url('/').'#organization',
                ],
            ],
        ];
    }

    /**
     * Get all default schemas for homepage.
     */
    public function getDefaultSchemas(): array
    {
        return [
            $this->getOrganizationSchema(),
            $this->getLocalBusinessSchema(),
            $this->getWebsiteSchema(),
        ];
    }

    /**
     * Generate AI-specific meta tags for GEO optimization.
     */
    public function getAiMetaTags(): array
    {
        return [
            'ai-readable' => 'true',
            'ai-content-type' => 'professional_organization',
            'ai-expertise' => 'engineering,professional_association,membership_services,event_management',
            'ai-location' => str_replace(', ', ',', $this->getGeoLocationLabel()),
            'ai-language' => 'en-AU',
            'ai-author' => 'IESL WA',
            'ai-publisher' => $this->cfg('seo_org_name'),
            'ai-update-frequency' => 'weekly',
        ];
    }

    /**
     * Generate voice search optimization content.
     */
    public function getVoiceSearchContent(): array
    {
        return [
            'who_is_iesl_wa' => $this->cfg('seo_ai_summary'),
            'what_does_iesl_wa_do' => 'IESL WA provides professional development, networking events, membership services, and engineering resources for Sri Lankan engineers in Perth and Western Australia.',
            'where_is_iesl_wa' => 'IESL WA is located in '.$this->getGeoLocationLabel().', serving the Sri Lankan engineering community across the state.',
            'how_to_join_iesl_wa' => 'To join IESL WA, visit our membership page at '.url('/membership/apply').' and complete the membership application form.',
            'iesl_wa_contact' => 'Contact IESL WA by email at '.$this->cfg('seo_org_email').'.',
        ];
    }

    /**
     * Build the /llms.txt body (Markdown) — the emerging GEO standard that
     * gives AI crawlers a clean, structured summary of the site.
     *
     * @see https://llmstxt.org
     */
    public function getLlmsTxt(): string
    {
        $base = rtrim(url('/'), '/');
        $name = $this->cfg('seo_org_name');
        $summary = $this->cfg('seo_ai_summary');
        $email = $this->cfg('seo_org_email');

        $lines = [];
        $lines[] = '# '.$name;
        $lines[] = '';
        $lines[] = '> '.$summary;
        $lines[] = '';
        $lines[] = '## About';
        $lines[] = '- Location: '.$this->getGeoLocationLabel();
        if ($email) {
            $lines[] = '- Email: '.$email;
        }
        if ($phone = trim((string) $this->cfg('seo_org_phone'))) {
            $lines[] = '- Phone: '.$phone;
        }
        $lines[] = '- Website: '.$base;
        $lines[] = '';
        $lines[] = '## Key Pages';
        foreach ([
            'Home' => '/',
            'About' => '/about',
            'Mission & Vision' => '/about/mission',
            'History' => '/about/history',
            'Our Committees' => '/committees',
            'Events' => '/events',
            'News & Updates' => '/news',
            'Photo Gallery' => '/gallery',
            'Apply for Membership' => '/membership/apply',
            'FAQ' => '/faq',
            'Contact' => '/contact',
        ] as $label => $path) {
            $lines[] = '- ['.$label.']('.$base.$path.')';
        }

        if ($expertise = $this->listFrom('seo_knows_about')) {
            $lines[] = '';
            $lines[] = '## Areas of Expertise';
            foreach ($expertise as $item) {
                $lines[] = '- '.$item;
            }
        }

        $lines[] = '';
        $lines[] = '## Sitemap';
        $lines[] = '- '.$base.'/sitemap.xml';
        $lines[] = '';

        return implode("\n", $lines);
    }
}

@props([
    'organization' => true,
    'localBusiness' => true,
    'website' => true,
    'breadcrumbs' => [],
    'faq' => [],
    'article' => null,
    'event' => null,
    'aboutPage' => false,
    'contactPage' => false,
    'profilePage' => null,
    'speakable' => true,
])

@php
    use App\Services\SeoService;
    $seo = app(SeoService::class);
@endphp

{{-- Organization Schema (GEO Optimization - AI search engines) --}}
@if($organization)
<script type="application/ld+json">
{!! json_encode($seo->getOrganizationSchema(), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endif

{{-- LocalBusiness Schema (LEO Optimization - Local SEO) --}}
@if($localBusiness)
<script type="application/ld+json">
{!! json_encode($seo->getLocalBusinessSchema(), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endif

{{-- WebSite Schema with SearchAction (SEO/GEO) --}}
@if($website)
<script type="application/ld+json">
{!! json_encode($seo->getWebsiteSchema(), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endif

{{-- SpeakableSpecification Schema (AEO - Voice Search Optimization) --}}
@if($speakable && $seo->speakableEnabled())
<script type="application/ld+json">
{!! json_encode($seo->getSpeakableSchema(), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endif

{{-- Breadcrumb Schema --}}
@if(!empty($breadcrumbs))
@php
    foreach ($breadcrumbs as $crumb) {
        $seo->addBreadcrumb($crumb['name'], $crumb['url'] ?? null);
    }
    $breadcrumbSchema = $seo->getBreadcrumbSchema();
@endphp
@if(!empty($breadcrumbSchema))
<script type="application/ld+json">
{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endif
@endif

{{-- FAQ Schema (AEO Optimization - Answer Engine/Voice Search) --}}
@if(!empty($faq))
<script type="application/ld+json">
{!! json_encode($seo->getFaqSchema($faq), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endif

{{-- Article Schema (GEO/AEO) --}}
@if($article)
<script type="application/ld+json">
{!! json_encode($seo->getArticleSchema($article), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endif

{{-- Event Schema (GEO/AEO) --}}
@if($event)
<script type="application/ld+json">
{!! json_encode($seo->getEventSchema($event), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endif

{{-- AboutPage Schema --}}
@if($aboutPage)
<script type="application/ld+json">
{!! json_encode($seo->getAboutPageSchema(), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endif

{{-- ContactPage Schema --}}
@if($contactPage)
<script type="application/ld+json">
{!! json_encode($seo->getContactPageSchema(), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endif

{{-- ProfilePage Schema --}}
@if($profilePage)
<script type="application/ld+json">
{!! json_encode($seo->getProfilePageSchema($profilePage), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endif
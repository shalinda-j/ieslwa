@props([
    'title' => null,
    'description' => null,
    'keywords' => null,
    'canonical' => null,
    'ogImage' => null,
    'ogType' => 'website',
    'twitterCard' => 'summary_large_image',
    'article' => null,
    'author' => null,
    'noindex' => false,
])

@php
    // SeoService resolves every editable value from Super Admin → SEO settings
    // (DB), falling back to config/seo.php. Keeps this component data-driven.
    $seo = app(\App\Services\SeoService::class);

    $defaultDescription = $seo->getDescription();
    $defaultKeywords = $seo->getKeywords();

    $pageTitle = $seo->formatTitle($title);
    $pageDescription = trim((string) ($description ?: $defaultDescription));
    $pageKeywords = $keywords ?: $defaultKeywords;
    $pageCanonical = $canonical ?? $seo->getCanonicalUrl();
    $pageOgImage = $ogImage ?: $seo->getOgImage();
    $pageOgType = $ogType ?: 'website';

    $orgName = $seo->getOrgName();
    $siteName = $seo->getSiteName();
    $twitterHandle = $seo->getTwitterHandle();
    $robotsDirective = ($noindex || ! $seo->shouldIndex())
        ? 'noindex, nofollow'
        : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';

    $ogPath = (string) parse_url($pageOgImage, PHP_URL_PATH);
    $ogExt = strtolower(pathinfo($ogPath, PATHINFO_EXTENSION));
    $ogMime = match ($ogExt) {
        'png' => 'image/png',
        'webp' => 'image/webp',
        'gif' => 'image/gif',
        default => 'image/jpeg',
    };
    $isDefaultOg = str_ends_with($ogPath, '/images/og-default.jpg');
@endphp

{{-- Primary Meta Tags --}}
<meta name="title" content="{{ $pageTitle }}">
<meta name="description" content="{{ $pageDescription }}">
<meta name="keywords" content="{{ $pageKeywords }}">
<meta name="author" content="{{ $author ?? $orgName }}">
<meta name="robots" content="{{ $robotsDirective }}">
<meta name="language" content="English">

{{-- Canonical URL --}}
<link rel="canonical" href="{{ $pageCanonical }}">
<link rel="alternate" href="{{ $pageCanonical }}" hreflang="en-AU">

{{-- Open Graph / Facebook --}}
<meta property="og:type" content="{{ $pageOgType }}">
<meta property="og:url" content="{{ $pageCanonical }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:image" content="{{ $pageOgImage }}">
<meta property="og:image:secure_url" content="{{ $pageOgImage }}">
<meta property="og:image:type" content="{{ $ogMime }}">
@if($isDefaultOg)
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
@endif
<meta property="og:image:alt" content="{{ $pageTitle }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="en_AU">

@if($pageOgType === 'article' && $article)
@if(!empty($article['published_at']))
<meta property="article:published_time" content="{{ $article['published_at'] }}">
@endif
@if(!empty($article['updated_at']))
<meta property="article:modified_time" content="{{ $article['updated_at'] }}">
@endif
<meta property="article:section" content="{{ $article['category'] ?? 'News' }}">
@endif

{{-- Twitter --}}
<meta name="twitter:card" content="{{ $twitterCard }}">
@if($twitterHandle)
<meta name="twitter:site" content="{{ $twitterHandle }}">
<meta name="twitter:creator" content="{{ $twitterHandle }}">
@endif
<meta name="twitter:url" content="{{ $pageCanonical }}">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDescription }}">
<meta name="twitter:image" content="{{ $pageOgImage }}">
<meta name="twitter:image:alt" content="{{ $pageTitle }}">

{{-- AI/GEO Optimization Meta Tags (Generative Engine Optimization) --}}
{{-- Helps AI search engines like Google Gemini, ChatGPT, Perplexity understand content --}}
@foreach($seo->getAiMetaTags() as $aiName => $aiValue)
<meta name="{{ $aiName }}" content="{{ $aiValue }}">
@endforeach
@if($seo->llmsTxtEnabled())
<link rel="alternate" type="text/markdown" title="llms.txt" href="{{ url('/llms.txt') }}">
@endif

{{-- LEO Optimization (Local Engine Optimization) --}}
<meta name="geo.region" content="{{ $seo->getGeoRegion() }}">
<meta name="geo.placename" content="{{ $seo->getLocality() }}">
<meta name="geo.position" content="{{ $seo->getGeoPosition() }}">
<meta name="ICBM" content="{{ str_replace(';', ', ', $seo->getGeoPosition()) }}">
<meta name="location" content="{{ $seo->getGeoLocationLabel() }}">
<meta name="area-served" content="{{ $seo->getRegion() }}">

{{-- AEO Optimization (Answer Engine Optimization) --}}
<meta name="speakable" content="true">
<meta name="answer-engine" content="optimized">

{{-- Technical Meta Tags --}}
<meta name="generator" content="Laravel">
<meta name="application-name" content="{{ $siteName }}">
<meta name="theme-color" content="#1a2f5a" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#101c36" media="(prefers-color-scheme: dark)">
<meta name="msapplication-TileColor" content="#1a2f5a">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="{{ $siteName }}">
<meta name="referrer" content="strict-origin-when-cross-origin">

{{-- Content Rating --}}
<meta name="rating" content="general">

{{-- Preconnect for performance --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
<link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">

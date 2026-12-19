<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $seoTitleService = app(\App\Services\SeoService::class);
        $siteName = $seoTitleService->getSiteName();
        // Inline @section('key', 'value') is HTML-escaped by Blade; decode once so
        // titles/descriptions are not double-escaped when rendered or encoded.
        $sectionText = static fn (string $key): string => trim(html_entity_decode(
            (string) View::getSection($key),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        ));
        $seoTitleSection = $sectionText('seo_title');
        $titleSection = $sectionText('title');
        $seoDescriptionSection = $sectionText('seo_description');
        $metaDescriptionSection = $sectionText('meta_description');
        $seoKeywordsSection = $sectionText('seo_keywords');
        $metaKeywordsSection = $sectionText('meta_keywords');
        $documentTitle = $seoTitleService->formatTitle($seoTitleSection ?: $titleSection);
        $pageOgType = $sectionText('seo_og_type') ?: (isset($articleSchemaData) ? 'article' : 'website');
        $pageOgImage = View::getSection('seo_image') ?: ($articleSchemaData['image'] ?? $eventSchemaData['image'] ?? null);
        $pageNoindex = (bool) View::getSection('noindex');
        $pageArticle = $articleSchemaData ?? null;
        $pageBreadcrumbs = View::getSection('breadcrumbs');
        $pageBreadcrumbs = is_array($pageBreadcrumbs) ? $pageBreadcrumbs : [];
        $rawCrumbTitle = $seoTitleSection ?: $titleSection;
        if ($pageBreadcrumbs === [] && ! $pageNoindex && ! request()->routeIs('home') && $rawCrumbTitle !== '') {
            $crumbName = trim((string) preg_replace('/\s*\|\s*'.preg_quote($siteName, '/').'\s*$/u', '', $rawCrumbTitle));
            if ($crumbName !== '') {
                $pageBreadcrumbs = [
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => $crumbName, 'url' => url()->current()],
                ];
            }
        }
    @endphp
    <title>{{ $documentTitle }}</title>

    <x-seo-meta
        :title="$seoTitleSection ?: $titleSection"
        :description="$seoDescriptionSection ?: $metaDescriptionSection"
        :keywords="$seoKeywordsSection ?: $metaKeywordsSection"
        :og-image="$pageOgImage"
        :og-type="$pageOgType"
        :article="$pageArticle"
        :noindex="$pageNoindex"
    />
    <x-schema-org
        :organization="true"
        :local-business="true"
        :website="true"
        :speakable="true"
        :breadcrumbs="$pageBreadcrumbs"
        :faq="$faqSchemaData ?? []"
        :event="$eventSchemaData ?? null"
        :article="$articleSchemaData ?? null"
        :about-page="request()->routeIs('about.*')"
        :contact-page="request()->routeIs('contact')"
    />
    <!-- Favicon -->
    @if($favicon = $siteSettings['site_favicon'] ?? null)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $favicon) }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
        <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    @endif
    <script>
        // Apply the saved theme before first paint to avoid a flash.
        (function () {
            try {
                var t = localStorage.getItem('iesl-theme');
                if (t === 'dark' || (!t && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    {{-- Swiper CSS is bundled locally via Vite (resources/js/app.js) — see note there --}}
    @stack('styles')
</head>
<body class="frontend-site bg-white text-gray-900 antialiased font-body">

    {{-- Brand-aligned preloader (inline; appears instantly) --}}
    @include('frontend.partials.preloader')

    <!-- Skip Navigation Link (Accessibility) -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[200] focus:px-4 focus:py-2 focus:bg-brand-600 focus:text-white focus:rounded-lg focus:shadow-lg">
        Skip to main content
    </a>

    <!-- ═══════════════════════════════════════════════════
         TOP UTILITY BAR
    ═══════════════════════════════════════════════════ -->
    <div class="bg-brand-900 text-white text-xs py-2 hidden sm:block">
        <div class="container-custom">
            <div class="flex items-center justify-between">
                <!-- Contact info -->
                <div class="flex items-center divide-x divide-white/20">
                    <a href="mailto:{{ $siteSettings['contact_email'] ?? 'info@ieslwa.org' }}"
                       class="flex items-center pr-4 text-white/70 hover:text-white transition-colors">
                        <i class="fas fa-envelope mr-1.5 text-accent-400" aria-hidden="true"></i>
                        {{ $siteSettings['contact_email'] ?? 'info@ieslwa.org' }}
                    </a>
                    <a href="tel:{{ $siteSettings['contact_phone'] ?? '+61 412 345 678' }}"
                       class="flex items-center px-4 text-white/70 hover:text-white transition-colors">
                        <i class="fas fa-phone mr-1.5 text-accent-400" aria-hidden="true"></i>
                        {{ $siteSettings['contact_phone'] ?? '+61 412 345 678' }}
                    </a>
                </div>

                <!-- Right side -->
                <div class="flex items-center space-x-4">
                    <x-dark-mode-toggle size="sm" />
                    <!-- Member login/account -->
                    @auth
                        <a href="{{ route('profile.edit') }}"
                           title="My Account"
                           aria-label="My Account"
                           class="flex items-center justify-center bg-accent-500 hover:bg-accent-600 text-white px-3 py-1.5 rounded transition-colors">
                            <i class="fas fa-user text-sm" aria-hidden="true"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           title="Member Login"
                           aria-label="Member Login"
                           class="flex items-center justify-center bg-accent-500 hover:bg-accent-600 text-white px-3 py-1.5 rounded transition-colors">
                            <i class="fas fa-sign-in-alt text-sm" aria-hidden="true"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════
         BRAND HEADER
    ═══════════════════════════════════════════════════ -->
    <div class="bg-white border-b border-gray-100 py-3 md:py-4">
        <div class="container-custom">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                    @if(isset($siteSettings['site_logo']) && $siteSettings['site_logo'])
                        <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}"
                             alt="{{ $siteSettings['site_name'] ?? 'IESL WA' }}"
                             class="h-12 md:h-14 w-auto object-contain group-hover:opacity-90 transition-opacity">
                    @else
                        <div class="w-12 h-12 md:w-14 md:h-14 bg-brand-900 rounded-xl flex items-center justify-center shadow-md group-hover:shadow-lg transition-shadow flex-shrink-0">
                            <span class="text-white font-display font-black text-lg md:text-xl">IE</span>
                        </div>
                    @endif
                    <div>
                        <p class="text-brand-900 font-display font-black text-xl md:text-2xl leading-none tracking-tight">
                            {{ $siteSettings['site_name'] ?? 'IESL WA' }}
                        </p>
                        <p class="text-brand-600 text-xs font-medium mt-0.5 hidden sm:block">
                            {{ $siteSettings['site_tagline'] ?? 'Institution of Engineers, Sri Lanka — Western Australia Chapter' }}
                        </p>
                    </div>
                </a>

                <!-- Desktop utilities -->
                <div class="hidden lg:flex items-center space-x-6">
                    <a href="{{ route('faq.index') }}"
                       class="flex items-center space-x-2 text-sm text-gray-500 hover:text-brand-600 transition-colors font-medium">
                        <i class="fas fa-question-circle"></i>
                        <span>FAQ</span>
                    </a>

                    <!-- Search (desktop) -->
                    <form action="{{ route('search') }}" method="GET" class="relative" role="search">
                        <label for="header-search" class="sr-only">Search</label>
                        <div class="flex items-center bg-gray-50 border border-gray-200 rounded-full pl-4 pr-1 py-1 focus-within:ring-2 focus-within:ring-brand-400 focus-within:border-transparent transition-all w-52 xl:w-64">
                            <i class="fas fa-search text-gray-400 text-sm mr-2 flex-shrink-0" aria-hidden="true"></i>
                            <input type="search"
                                   id="header-search"
                                   name="q"
                                   value="{{ request('q') }}"
                                   placeholder="Search IESL WA..."
                                   minlength="2"
                                   maxlength="120"
                                   autocomplete="off"
                                   required
                                   class="bg-transparent border-none outline-none text-sm w-full text-gray-700 placeholder-gray-400 focus:ring-0 p-0 py-1.5">
                            <button type="submit"
                                    class="ml-1 w-8 h-8 flex items-center justify-center rounded-full bg-brand-600 hover:bg-brand-700 text-white transition-colors flex-shrink-0"
                                    aria-label="Submit search">
                                <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                            </button>
                        </div>
                    </form>

                </div>
                <!-- Tablet login button -->
                <div class="hidden md:flex lg:hidden">
                    @auth
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center space-x-1.5 bg-accent-500 hover:bg-accent-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                            <i class="fas fa-user"></i>
                            <span>My Account</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="flex items-center space-x-1.5 bg-accent-500 hover:bg-accent-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Member Login</span>
                        </a>
                    @endauth
                </div>

                <!-- Mobile buttons -->
                <div class="flex items-center space-x-2 lg:hidden">
                    <!-- Mobile search trigger (opens the search field at top of mobile menu) -->
                    <button type="button"
                            onclick="toggleMobileMenu(); setTimeout(() => document.getElementById('mobile-search-input')?.focus(), 200);"
                            aria-label="Open search"
                            class="w-10 h-10 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:text-brand-600 hover:border-brand-300 transition-all">
                        <i class="fas fa-search text-sm" aria-hidden="true"></i>
                    </button>
                    @auth
                        <a href="{{ route('profile.edit') }}"
                           class="sm:hidden flex items-center bg-accent-500 text-white px-2.5 py-1.5 rounded-lg text-xs font-semibold">
                            <i class="fas fa-user mr-1"></i> Account
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="sm:hidden flex items-center bg-accent-500 text-white px-2.5 py-1.5 rounded-lg text-xs font-semibold">
                            <i class="fas fa-sign-in-alt mr-1"></i> Login
                        </a>
                    @endauth
                    <button id="mobile-menu-btn" onclick="toggleMobileMenu()"
                            aria-label="Open main menu"
                            aria-expanded="false"
                            aria-controls="mobile-menu"
                            class="w-10 h-10 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:text-brand-600 hover:border-brand-300 transition-all">
                        <i class="fas fa-bars text-base" id="mobile-menu-icon" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════
         MAIN NAVIGATION
    ═══════════════════════════════════════════════════ -->
    <nav id="main-nav" class="bg-brand-900 sticky top-0 z-50 shadow-xl transition-all duration-300">
        <div class="container-custom">

            <!-- Desktop Nav -->
            <div class="hidden lg:flex items-center justify-center">
                <a href="{{ route('home') }}"
                   class="nav-item px-5 py-4 text-sm font-semibold text-white/80 hover:text-white border-b-2 border-transparent hover:border-accent-400 transition-all duration-200 {{ request()->routeIs('home') ? 'text-white border-accent-400 bg-white/5' : '' }}">
                    Home
                </a>

                <!-- About Dropdown -->
                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button class="flex items-center space-x-1.5 px-5 py-4 text-sm font-semibold text-white/80 hover:text-white border-b-2 border-transparent hover:border-accent-400 transition-all duration-200 {{ request()->routeIs('about.*', 'committees.*') ? 'text-white border-accent-400 bg-white/5' : '' }}"
                            :aria-expanded="open.toString()"
                            aria-haspopup="true"
                            aria-controls="about-dropdown">
                        <span>About IESL WA</span>
                        <i class="fas fa-chevron-down text-[10px] text-white/50 transition-transform duration-200" :class="{ 'rotate-180': open }" aria-hidden="true"></i>
                    </button>
                    <div id="about-dropdown" class="nav-dropdown absolute left-0 top-full w-56 bg-white rounded-b-xl shadow-2xl border-t-2 border-accent-400 py-2 z-50"
                         :class="open ? 'opacity-100 visible translate-y-0' : 'opacity-0 invisible -translate-y-1'"
                         role="menu"
                         style="transition: opacity 0.2s, transform 0.2s, visibility 0.2s">
                        <a href="{{ route('about.index') }}" class="nav-dropdown-item" role="menuitem">
                            About IESL WA
                        </a>
                        <a href="{{ route('about.mission') }}" class="nav-dropdown-item" role="menuitem">
                            Mission & Vision
                        </a>
                        <a href="{{ route('about.history') }}" class="nav-dropdown-item" role="menuitem">
                            Our History
                        </a>
                        <a href="{{ route('committees.index') }}" class="nav-dropdown-item" role="menuitem">
                            Committees
                        </a>
                    </div>
                </div>

                <a href="{{ route('events.index') }}"
                   class="nav-item px-5 py-4 text-sm font-semibold text-white/80 hover:text-white border-b-2 border-transparent hover:border-accent-400 transition-all duration-200 {{ request()->routeIs('events.*') ? 'text-white border-accent-400 bg-white/5' : '' }}">
                    Events & Programs
                </a>

                <!-- Membership Dropdown -->
                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button class="flex items-center space-x-1.5 px-5 py-4 text-sm font-semibold text-white/80 hover:text-white border-b-2 border-transparent hover:border-accent-400 transition-all duration-200 {{ request()->routeIs('membership.*') ? 'text-white border-accent-400 bg-white/5' : '' }}"
                            :aria-expanded="open.toString()"
                            aria-haspopup="true"
                            aria-controls="membership-dropdown">
                        <span>Membership</span>
                        <i class="fas fa-chevron-down text-[10px] text-white/50 transition-transform duration-200" :class="{ 'rotate-180': open }" aria-hidden="true"></i>
                    </button>
                    <div id="membership-dropdown" class="nav-dropdown absolute left-0 top-full w-56 bg-white rounded-b-xl shadow-2xl border-t-2 border-accent-400 py-2 z-50"
                         :class="open ? 'opacity-100 visible translate-y-0' : 'opacity-0 invisible -translate-y-1'"
                         role="menu"
                         style="transition: opacity 0.2s, transform 0.2s, visibility 0.2s">
                        <a href="{{ route('membership.apply') }}" class="nav-dropdown-item" role="menuitem">
                            Apply for Membership
                        </a>
                        @if(in_array('entry-requirements', $publishedPages ?? []))
                        <a href="{{ route('membership.requirements') }}" class="nav-dropdown-item" role="menuitem">
                            Membership Eligibility
                        </a>
                        @endif
                        @if(in_array('code-of-ethics', $publishedPages ?? []))
                        <a href="{{ route('membership.ethics') }}" class="nav-dropdown-item" role="menuitem">
                            Code of Professional Ethics
                        </a>
                        @endif
                    </div>
                </div>

                <a href="{{ route('newsletters.index') }}"
                   class="nav-item px-5 py-4 text-sm font-semibold text-white/80 hover:text-white border-b-2 border-transparent hover:border-accent-400 transition-all duration-200 {{ request()->routeIs('newsletters.*') ? 'text-white border-accent-400 bg-white/5' : '' }}">
                    Newsletter
                </a>

                <a href="{{ route('gallery.index') }}"
                   class="nav-item px-5 py-4 text-sm font-semibold text-white/80 hover:text-white border-b-2 border-transparent hover:border-accent-400 transition-all duration-200 {{ request()->routeIs('gallery.*') ? 'text-white border-accent-400 bg-white/5' : '' }}">
                    Photo Gallery
                </a>

                <a href="{{ route('sponsors.index') }}"
                   class="nav-item px-5 py-4 text-sm font-semibold text-white/80 hover:text-white border-b-2 border-transparent hover:border-accent-400 transition-all duration-200 {{ request()->routeIs('sponsors.*') ? 'text-white border-accent-400 bg-white/5' : '' }}">
                    Sponsors
                </a>

                <a href="{{ route('contact') }}"
                   class="nav-item px-5 py-4 text-sm font-semibold text-white/80 hover:text-white border-b-2 border-transparent hover:border-accent-400 transition-all duration-200 {{ request()->routeIs('contact') ? 'text-white border-accent-400 bg-white/5' : '' }}">
                    Contact Us
                </a>
            </div>

            <!-- Mobile Nav Placeholder (flex item for the hamburger alignment handled above) -->
            <div class="lg:hidden flex items-center justify-between h-0 overflow-hidden"></div>
        </div>

        <!-- Mobile Dropdown Menu -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-brand-800/60 bg-brand-900">
            <div class="container-custom py-3 space-y-0.5">
                {{-- Mobile search bar (at top of expanded menu) --}}
                <form action="{{ route('search') }}" method="GET" role="search" class="px-2 pt-1 pb-3 border-b border-white/10 mb-2">
                    <label for="mobile-search-input" class="sr-only">Search</label>
                    <div class="flex items-center bg-white/10 rounded-full pl-4 pr-1 py-1 focus-within:bg-white/15 focus-within:ring-2 focus-within:ring-accent-400 transition-all">
                        <i class="fas fa-search text-white/60 text-sm mr-2 flex-shrink-0" aria-hidden="true"></i>
                        <input type="search"
                               id="mobile-search-input"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Search IESL WA..."
                               minlength="2"
                               maxlength="120"
                               autocomplete="off"
                               required
                               class="bg-transparent border-none outline-none text-sm w-full text-white placeholder-white/50 focus:ring-0 p-0 py-2">
                        <button type="submit"
                                class="ml-1 w-9 h-9 flex items-center justify-center rounded-full bg-accent-500 hover:bg-accent-600 text-white transition-colors flex-shrink-0"
                                aria-label="Submit search">
                            <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                        </button>
                    </div>
                </form>
                <a href="{{ route('home') }}" class="mobile-nav-item {{ request()->routeIs('home') ? 'text-white bg-white/10' : '' }}">
                    <i class="fas fa-home w-5 text-accent-400"></i> Home
                </a>
                <div x-data="{ open: false }">
                    <button @click="open = !open" class="mobile-nav-item w-full justify-between">
                        <span class="flex items-center"><i class="fas fa-info-circle w-5 text-accent-400 mr-3"></i> About Us</span>
                        <i class="fas fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-collapse class="pl-8 space-y-0.5">
                        <a href="{{ route('about.index') }}" class="mobile-nav-sub-item">About IESL WA</a>
                        <a href="{{ route('about.mission') }}" class="mobile-nav-sub-item">Mission & Vision</a>
                        <a href="{{ route('about.history') }}" class="mobile-nav-sub-item">Our History</a>
                        <a href="{{ route('committees.index') }}" class="mobile-nav-sub-item">Committees</a>
                    </div>
                </div>
                <a href="{{ route('events.index') }}" class="mobile-nav-item {{ request()->routeIs('events.*') ? 'text-white bg-white/10' : '' }}">
                    <i class="fas fa-calendar-alt w-5 text-accent-400"></i> Events & Programs
                </a>
                <div x-data="{ open: false }">
                    <button @click="open = !open" class="mobile-nav-item w-full justify-between">
                        <span class="flex items-center"><i class="fas fa-id-card w-5 text-accent-400 mr-3"></i> Membership</span>
                        <i class="fas fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-collapse class="pl-8 space-y-0.5">
                        <a href="{{ route('membership.apply') }}" class="mobile-nav-sub-item">Apply for Membership</a>
                    </div>
                </div>
                <a href="{{ route('newsletters.index') }}" class="mobile-nav-item {{ request()->routeIs('newsletters.*') ? 'text-white bg-white/10' : '' }}">
                    <i class="fas fa-newspaper w-5 text-accent-400"></i> Newsletter
                </a>
                <a href="{{ route('gallery.index') }}" class="mobile-nav-item {{ request()->routeIs('gallery.*') ? 'text-white bg-white/10' : '' }}">
                    <i class="fas fa-images w-5 text-accent-400"></i> Photo Gallery
                </a>
                <a href="{{ route('sponsors.index') }}" class="mobile-nav-item {{ request()->routeIs('sponsors.*') ? 'text-white bg-white/10' : '' }}">
                    <i class="fas fa-handshake w-5 text-accent-400"></i> Sponsors
                </a>
                <a href="{{ route('contact') }}" class="mobile-nav-item {{ request()->routeIs('contact') ? 'text-white bg-white/10' : '' }}">
                    <i class="fas fa-envelope w-5 text-accent-400"></i> Contact Us
                </a>
            </div>
        </div>
    </nav>

    <!-- ═══════════════════════════════════════════════════
         PAGE CONTENT
    ═══════════════════════════════════════════════════ -->
    <main id="main-content">
        @yield('content')
    </main>

    <!-- Global sponsor marquee strip (toggle: Admin → Sponsors → Page Display Settings) -->
    @include('frontend.partials.sponsors')

    <!-- ═══════════════════════════════════════════════════
         FOOTER
    ═══════════════════════════════════════════════════ -->
    <footer class="bg-brand-950 text-white">
        <!-- Main footer body -->
        <div class="container-custom py-14 lg:py-16">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">

                <!-- Column 1: Brand & Social -->
                <div class="sm:col-span-2 lg:col-span-1">
                    <div class="flex items-center space-x-3 mb-5">
                        <div class="w-10 h-10 bg-brand-700 rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="text-white font-black text-sm">IE</span>
                        </div>
                        <div>
                            <p class="text-white font-bold text-base leading-none">{{ $siteSettings['site_name'] ?? 'IESL WA' }}</p>
                            <p class="text-white/40 text-xs mt-0.5">Western Australia Chapter</p>
                        </div>
                    </div>
                    <p class="text-white/55 text-sm leading-relaxed mb-6">
                        {{ Str::limit($siteSettings['footer_about'] ?? 'The Institution of Engineers, Sri Lanka (IESL) is the premier professional body for engineers, dedicated to advancing engineering excellence and professional development.', 160) }}
                    </p>
                    <!-- Social Links -->
                    <div class="flex items-center space-x-2">
                        @if(!empty($siteSettings['social_facebook']))
                        <a href="{{ $siteSettings['social_facebook'] }}" target="_blank" rel="noopener"
                           class="w-9 h-9 bg-white/8 hover:bg-brand-600 rounded-lg flex items-center justify-center transition-all hover:scale-110 text-white/60 hover:text-white">
                            <i class="fab fa-facebook-f text-xs" aria-hidden="true"></i>
                        </a>
                        @endif
                        @if(!empty($siteSettings['social_linkedin']))
                        <a href="{{ $siteSettings['social_linkedin'] }}" target="_blank" rel="noopener"
                           class="w-9 h-9 bg-white/8 hover:bg-brand-600 rounded-lg flex items-center justify-center transition-all hover:scale-110 text-white/60 hover:text-white">
                            <i class="fab fa-linkedin-in text-xs" aria-hidden="true"></i>
                        </a>
                        @endif
                        @if(!empty($siteSettings['social_twitter']))
                        <a href="{{ $siteSettings['social_twitter'] }}" target="_blank" rel="noopener"
                           class="w-9 h-9 bg-white/8 hover:bg-brand-600 rounded-lg flex items-center justify-center transition-all hover:scale-110 text-white/60 hover:text-white">
                            <i class="fab fa-twitter text-xs" aria-hidden="true"></i>
                        </a>
                        @endif
                        @if(!empty($siteSettings['social_youtube']))
                        <a href="{{ $siteSettings['social_youtube'] }}" target="_blank" rel="noopener"
                           class="w-9 h-9 bg-white/8 hover:bg-red-500 rounded-lg flex items-center justify-center transition-all hover:scale-110 text-white/60 hover:text-white">
                            <i class="fab fa-youtube text-xs"></i>
                        </a>
                        @endif
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Quick Links</h4>
                    <ul class="space-y-2.5">
                        @foreach([
                            [route('events.index'), 'Events & Programs'],
                            [route('membership.apply'), 'Apply for Membership'],
                            [route('newsletters.index'), 'Newsletter'],
                            [route('gallery.index'), 'Photo Gallery'],
                            [route('contact'), 'Contact Us'],
                            [route('faq.index'), 'FAQs'],
                        ] as [$href, $label])
                        <li>
                            <a href="{{ $href }}"
                               class="flex items-center text-sm text-white/55 hover:text-accent-400 transition-colors group">
                                <i class="fas fa-chevron-right text-[10px] text-accent-500/50 group-hover:text-accent-400 mr-2 transition-colors"></i>
                                {{ $label }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Column 3: Resources -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Resources</h4>
                    <ul class="space-y-2.5">
                        <li>
                            <a href="{{ route('about.mission') }}"
                               class="flex items-center text-sm text-white/55 hover:text-accent-400 transition-colors group">
                                <i class="fas fa-chevron-right text-[10px] text-accent-500/50 group-hover:text-accent-400 mr-2 transition-colors"></i>
                                Mission & Vision
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('about.history') }}"
                               class="flex items-center text-sm text-white/55 hover:text-accent-400 transition-colors group">
                                <i class="fas fa-chevron-right text-[10px] text-accent-500/50 group-hover:text-accent-400 mr-2 transition-colors"></i>
                                Our History
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('committees.index') }}"
                               class="flex items-center text-sm text-white/55 hover:text-accent-400 transition-colors group">
                                <i class="fas fa-chevron-right text-[10px] text-accent-500/50 group-hover:text-accent-400 mr-2 transition-colors"></i>
                                Committees
                            </a>
                        </li>
                        @if(in_array('code-of-ethics', $publishedPages ?? []))
                        <li>
                            <a href="{{ route('membership.ethics') }}"
                               class="flex items-center text-sm text-white/55 hover:text-accent-400 transition-colors group">
                                <i class="fas fa-chevron-right text-[10px] text-accent-500/50 group-hover:text-accent-400 mr-2 transition-colors"></i>
                                Code of Professional Ethics
                            </a>
                        </li>
                        @endif
                        @if(in_array('entry-requirements', $publishedPages ?? []))
                        <li>
                            <a href="{{ route('membership.requirements') }}"
                               class="flex items-center text-sm text-white/55 hover:text-accent-400 transition-colors group">
                                <i class="fas fa-chevron-right text-[10px] text-accent-500/50 group-hover:text-accent-400 mr-2 transition-colors"></i>
                                Membership Eligibility
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>

                <!-- Column 4: Contact -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Contact Info</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start space-x-3 text-sm">
                            <div class="w-7 h-7 bg-accent-500/15 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fas fa-map-marker-alt text-accent-400 text-xs"></i>
                            </div>
                            <span class="text-white/55 leading-relaxed">
                                {!! nl2br(e($siteSettings['contact_address'] ?? 'Perth, Western Australia')) !!}
                            </span>
                        </li>
                        <li class="flex items-center space-x-3 text-sm">
                            <div class="w-7 h-7 bg-accent-500/15 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-phone text-accent-400 text-xs"></i>
                            </div>
                            <a href="tel:{{ $siteSettings['contact_phone'] ?? '' }}"
                               class="text-white/55 hover:text-accent-400 transition-colors">
                                {{ $siteSettings['contact_phone'] ?? '+61 412 345 678' }}
                            </a>
                        </li>
                        <li class="flex items-center space-x-3 text-sm">
                            <div class="w-7 h-7 bg-accent-500/15 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-envelope text-accent-400 text-xs"></i>
                            </div>
                            <a href="mailto:{{ $siteSettings['contact_email'] ?? '' }}"
                               class="text-white/55 hover:text-accent-400 transition-colors break-all">
                                {{ $siteSettings['contact_email'] ?? 'info@ieslwa.org' }}
                            </a>
                        </li>
                    </ul>

                    <!-- CTA Button -->
                    {{--<div class="mt-6">
                        <a href="{{ route('membership.apply') }}"
                           class="inline-flex items-center space-x-2 bg-accent-500 hover:bg-accent-600 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors">
                            <i class="fas fa-user-plus text-xs"></i>
                            <span>Join IESL WA</span>
                        </a>
                    </div>--}}
                </div>
            </div>
        </div>

        <!-- Footer Bottom Bar -->
        <div class="border-t border-white/8">
            <div class="container-custom py-5">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white/35">
                    <p>&copy; {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'IESL WA' }}. All rights reserved.</p>
                    <div class="flex items-center space-x-5">
                        <a href="{{ route('page.show', 'privacy-policy') }}" class="hover:text-white/70 transition-colors">Privacy Policy</a>
                        <a href="{{ route('page.show', 'terms-of-service') }}" class="hover:text-white/70 transition-colors">Terms of Service</a>
                        @if(\Route::has('sitemap'))<a href="{{ route('sitemap') }}" class="hover:text-white/70 transition-colors">Sitemap</a>@endif
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scroll to top button -->
    <button id="scroll-top"
            onclick="window.scrollTo({top:0,behavior:'smooth'})"
            class="fixed bottom-6 right-6 w-11 h-11 bg-brand-600 hover:bg-brand-500 text-white rounded-full shadow-lg shadow-brand-600/30 flex items-center justify-center transition-all duration-300 z-40 opacity-0 translate-y-4 pointer-events-none hover:scale-110 active:scale-95"
            aria-label="Scroll to top">
        <i class="fas fa-chevron-up text-sm" aria-hidden="true"></i>
    </button>

    <!-- Toast notification container for dynamic notifications -->
    <div id="toast-container" class="fixed top-4 right-4 z-[100] space-y-2 pointer-events-none"></div>

    {{-- Swiper JS is bundled locally via Vite (resources/js/app.js), which sets window.Swiper --}}

    <script>
        // Mobile menu toggle with animation and aria updates
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const icon = document.getElementById('mobile-menu-icon');
            const btn = document.getElementById('mobile-menu-btn');
            const isHidden = menu.classList.contains('hidden');

            if (isHidden) {
                menu.classList.remove('hidden');
                menu.style.maxHeight = menu.scrollHeight + 'px';
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
                btn.classList.add('bg-brand-800', 'text-white');
                btn.classList.remove('text-gray-600', 'border-gray-200');
                btn.setAttribute('aria-expanded', 'true');
                btn.setAttribute('aria-label', 'Close main menu');
            } else {
                menu.style.maxHeight = '0';
                setTimeout(() => menu.classList.add('hidden'), 300);
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
                btn.classList.remove('bg-brand-800', 'text-white');
                btn.classList.add('text-gray-600', 'border-gray-200');
                btn.setAttribute('aria-expanded', 'false');
                btn.setAttribute('aria-label', 'Open main menu');
            }
        }

        // Scroll-aware nav + scroll-to-top with smooth behavior
        const scrollTopBtn = document.getElementById('scroll-top');
        const mainNav = document.getElementById('main-nav');

        window.addEventListener('scroll', () => {
            const scrolled = window.scrollY > 100;
            const heroPassed = window.scrollY > 200;

            // Scroll to top button
            scrollTopBtn.classList.toggle('opacity-0', !scrolled);
            scrollTopBtn.classList.toggle('translate-y-4', !scrolled);
            scrollTopBtn.classList.toggle('pointer-events-none', !scrolled);
            scrollTopBtn.classList.toggle('opacity-100', scrolled);
            scrollTopBtn.classList.toggle('translate-y-0', scrolled);
            scrollTopBtn.classList.toggle('pointer-events-auto', scrolled);

            // Nav shadow enhancement on scroll
            if (heroPassed) {
                mainNav.classList.add('shadow-xl');
            } else {
                mainNav.classList.remove('shadow-xl');
            }
        }, { passive: true });

        // Animate on scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));

        // Keyboard accessibility for dropdowns
        document.querySelectorAll('[x-data]').forEach(component => {
            component.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && window.Alpine && typeof window.Alpine.$data === 'function') {
                    try {
                        const data = window.Alpine.$data(component);
                        if (data && 'open' in data) data.open = false;
                        if (data && 'showDropdown' in data) data.showDropdown = false;
                    } catch (_) {}
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>

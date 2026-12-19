<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') — IESL WA Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @if($favicon = $siteSettings['site_favicon'] ?? null)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $favicon) }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    @endif
    @stack('styles')
</head>
<body class="bg-slate-50 font-body text-slate-700 antialiased">

    <!-- Skip Navigation -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[200] focus:px-4 focus:py-2 focus:bg-brand-600 focus:text-white focus:rounded-lg">
        Skip to main content
    </a>

    <!-- ══════════════════ SIDEBAR ══════════════════ -->
    <aside id="sidebar"
           class="fixed top-0 left-0 h-screen w-64 bg-[#0f1729] flex flex-col z-50 transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0 select-none">

        <!-- Brand Logo -->
        <div class="h-16 flex items-center px-5 border-b border-white/5 flex-shrink-0">
            <a href="{{ auth('super_admin')->check() ? route('super-admin.dashboard') : route('admin.dashboard') }}"
               class="flex items-center space-x-3 group min-w-0">
                @if($logo = \App\Models\Setting::where('key', 'site_logo')->value('value'))
                    <img src="{{ asset('storage/' . $logo) }}" alt="IESL WA" class="h-8 w-auto rounded-lg bg-white/10 p-0.5 object-contain flex-shrink-0">
                @else
                    <div class="w-8 h-8 bg-brand-600 rounded-lg flex items-center justify-center flex-shrink-0 shadow-lg shadow-brand-600/30">
                        <span class="text-white font-display font-black text-sm">IE</span>
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="text-white font-display font-bold text-sm leading-none truncate">
                        {{ \App\Models\Setting::where('key', 'site_name')->value('value') ?? 'IESL WA' }}
                    </p>
                    <p class="text-white/40 text-[10px] mt-0.5 uppercase tracking-wider font-semibold">
                        @if(auth('super_admin')->check()) Super Admin @else Admin Panel @endif
                    </p>
                </div>
            </a>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5 scrollbar-thin" role="navigation">

            @php
            $navLink = function(string $route, string $icon, string $label, string $routePattern = '') use (&$navLink) {
                $isActive = request()->routeIs($routePattern ?: $route);
                $base = 'flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 group';
                $active = 'bg-brand-600 text-white shadow-lg shadow-brand-600/20';
                $inactive = 'text-white/50 hover:text-white hover:bg-white/8';
                return [$base . ' ' . ($isActive ? $active : $inactive), $icon, $label, $isActive];
            };
            @endphp

            @if(auth('super_admin')->check())

            {{-- ── SUPER ADMIN SECTION ── --}}
            <div class="px-3 pt-2 pb-1">
                <p class="text-white/25 text-[10px] uppercase tracking-widest font-bold">Overview</p>
            </div>

            @php [$cls, $ico, $lbl, $active] = $navLink('super-admin.dashboard', 'fa-chart-pie', 'Super Dashboard', 'super-admin.dashboard'); @endphp
            <a href="{{ route('super-admin.dashboard') }}" class="{{ $cls }}">
                <span class="w-5 h-5 flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $ico }} text-xs {{ $active ? 'text-white' : 'text-white/40 group-hover:text-white/80' }}"></i>
                </span>
                <span>{{ $lbl }}</span>
            </a>

            <div class="px-3 pt-4 pb-1">
                <p class="text-white/25 text-[10px] uppercase tracking-widest font-bold">Security & Access</p>
            </div>
            @php [$cls, $ico, $lbl, $active] = $navLink('super-admin.users.index', 'fa-user-shield', 'Manage Admins', 'super-admin.users.*'); @endphp
            <a href="{{ route('super-admin.users.index') }}" class="{{ $cls }}">
                <span class="w-5 h-5 flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $ico }} text-xs {{ $active ? 'text-white' : 'text-white/40 group-hover:text-white/80' }}"></i>
                </span>
                <span>{{ $lbl }}</span>
            </a>

            <div class="px-3 pt-4 pb-1">
                <p class="text-white/25 text-[10px] uppercase tracking-widest font-bold">Configuration</p>
            </div>
            @php [$cls, $ico, $lbl, $active] = $navLink('super-admin.settings.index', 'fa-cog', 'SMTP Settings', 'super-admin.settings.*'); @endphp
            <a href="{{ route('super-admin.settings.index') }}" class="{{ $cls }}">
                <span class="w-5 h-5 flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $ico }} text-xs {{ $active ? 'text-white' : 'text-white/40 group-hover:text-white/80' }}"></i>
                </span>
                <span>{{ $lbl }}</span>
            </a>

            @else

            {{-- ── ADMIN SECTION ── --}}
            <div class="px-3 pt-2 pb-1">
                <p class="text-white/25 text-[10px] uppercase tracking-widest font-bold">Overview</p>
            </div>
            @php [$cls, $ico, $lbl, $active] = $navLink('admin.dashboard', 'fa-chart-pie', 'Dashboard', 'admin.dashboard'); @endphp
            <a href="{{ route('admin.dashboard') }}" class="{{ $cls }}">
                <span class="w-5 h-5 flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $ico }} text-xs {{ $active ? 'text-white' : 'text-white/40 group-hover:text-white/80' }}"></i>
                </span>
                <span>{{ $lbl }}</span>
            </a>

            {{-- ── HOME ── --}}
            <div class="px-3 pt-4 pb-1">
                <p class="text-white/25 text-[10px] uppercase tracking-widest font-bold">Home</p>
            </div>
            @foreach([
                ['admin.carousel.index',        'fa-layer-group',   'Carousel',         'admin.carousel.*'],
                ['admin.announcements.index',   'fa-bullhorn',      'Announcements',    'admin.announcements.*'],
            ] as [$route, $icon, $label, $pattern])
            @php [$cls, $ico, $lbl, $isActive] = $navLink($route, $icon, $label, $pattern); @endphp
            <a href="{{ route($route) }}" class="{{ $cls }}">
                <span class="w-5 h-5 flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $ico }} text-xs {{ $isActive ? 'text-white' : 'text-white/40 group-hover:text-white/80' }}"></i>
                </span>
                <span>{{ $lbl }}</span>
            </a>
            @endforeach

            {{-- ── ABOUT ── --}}
            <div class="px-3 pt-4 pb-1">
                <p class="text-white/25 text-[10px] uppercase tracking-widest font-bold">About</p>
            </div>
            @foreach([
                ['admin.pages.index',           'fa-file-alt',      'Pages',            'admin.pages.*'],
                ['admin.about-page.index',      'fa-info-circle',   'About Page',       'admin.about-page.*'],
                ['admin.committee.index',       'fa-sitemap',       'Committee',        'admin.committee.*'],
                ['admin.history.index',         'fa-history',       'Our History',      'admin.history.*'],
            ] as [$route, $icon, $label, $pattern])
            @php [$cls, $ico, $lbl, $isActive] = $navLink($route, $icon, $label, $pattern); @endphp
            <a href="{{ route($route) }}" class="{{ $cls }}">
                <span class="w-5 h-5 flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $ico }} text-xs {{ $isActive ? 'text-white' : 'text-white/40 group-hover:text-white/80' }}"></i>
                </span>
                <span>{{ $lbl }}</span>
            </a>
            @endforeach

            {{-- ── EVENTS & PROGRAMS ── --}}
            <div class="px-3 pt-4 pb-1">
                <p class="text-white/25 text-[10px] uppercase tracking-widest font-bold">Events & Programs</p>
            </div>
            @foreach([
                ['admin.events.index',           'fa-calendar-alt',  'Events & Programs',    'admin.events.*'],
                ['admin.members.index',          'fa-users',         'Members',              'admin.members.*'],
                ['admin.membership-types.index', 'fa-id-card',       'Membership Types',     'admin.membership-types.*'],
            ] as [$route, $icon, $label, $pattern])
            @php [$cls, $ico, $lbl, $isActive] = $navLink($route, $icon, $label, $pattern); @endphp
            <a href="{{ route($route) }}" class="{{ $cls }}">
                <span class="w-5 h-5 flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $ico }} text-xs {{ $isActive ? 'text-white' : 'text-white/40 group-hover:text-white/80' }}"></i>
                </span>
                <span>{{ $lbl }}</span>
            </a>
            @endforeach

            {{-- ── NEWS & PUBLICATIONS ── --}}
            <div class="px-3 pt-4 pb-1">
                <p class="text-white/25 text-[10px] uppercase tracking-widest font-bold">News & Publications</p>
            </div>
            @foreach([
                ['admin.news.index',         'fa-newspaper',  'News & Updates',  'admin.news.*'],
                ['admin.newsletters.index',  'fa-file-pdf',   'Newsletters',     'admin.newsletters.*'],
            ] as [$route, $icon, $label, $pattern])
            @php [$cls, $ico, $lbl, $isActive] = $navLink($route, $icon, $label, $pattern); @endphp
            <a href="{{ route($route) }}" class="{{ $cls }}">
                <span class="w-5 h-5 flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $ico }} text-xs {{ $isActive ? 'text-white' : 'text-white/40 group-hover:text-white/80' }}"></i>
                </span>
                <span>{{ $lbl }}</span>
            </a>
            @endforeach

            {{-- ── GALLERY ── --}}
            <div class="px-3 pt-4 pb-1">
                <p class="text-white/25 text-[10px] uppercase tracking-widest font-bold">Gallery</p>
            </div>
            @php [$cls, $ico, $lbl, $isActive] = $navLink('admin.gallery.index', 'fa-photo-video', 'Photo Gallery', 'admin.gallery.*'); @endphp
            <a href="{{ route('admin.gallery.index') }}" class="{{ $cls }}">
                <span class="w-5 h-5 flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $ico }} text-xs {{ $isActive ? 'text-white' : 'text-white/40 group-hover:text-white/80' }}"></i>
                </span>
                <span>{{ $lbl }}</span>
            </a>

            {{-- ── SPONSORS ── --}}
            <div class="px-3 pt-4 pb-1">
                <p class="text-white/25 text-[10px] uppercase tracking-widest font-bold">Sponsors</p>
            </div>
            @php [$cls, $ico, $lbl, $isActive] = $navLink('admin.sponsors.index', 'fa-handshake', 'Sponsors', 'admin.sponsors.*'); @endphp
            <a href="{{ route('admin.sponsors.index') }}" class="{{ $cls }}">
                <span class="w-5 h-5 flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $ico }} text-xs {{ $isActive ? 'text-white' : 'text-white/40 group-hover:text-white/80' }}"></i>
                </span>
                <span>{{ $lbl }}</span>
            </a>

            @php [$cls, $ico, $lbl, $isActive] = $navLink('admin.partner-applications.index', 'fa-pen-nib', 'Partner Applications', 'admin.partner-applications.*'); @endphp
            @php $pendingPartners = \App\Models\PartnerApplication::forStatus(\App\Enums\PartnerApplicationStatus::PENDING)->count(); @endphp
            <a href="{{ route('admin.partner-applications.index') }}" class="{{ $cls }}">
                <span class="w-5 h-5 flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $ico }} text-xs {{ $isActive ? 'text-white' : 'text-white/40 group-hover:text-white/80' }}"></i>
                </span>
                <span>{{ $lbl }}</span>
                @if($pendingPartners > 0)
                <span class="ml-auto bg-amber-500 text-white text-[10px] font-bold rounded-full px-1.5 py-0.5 leading-none">{{ $pendingPartners }}</span>
                @endif
            </a>

            {{-- ── CONTACT ── --}}
            <div class="px-3 pt-4 pb-1">
                <p class="text-white/25 text-[10px] uppercase tracking-widest font-bold">Contact</p>
            </div>
            @foreach([
                ['admin.contact.index',         'fa-envelope-open-text', 'Contact Messages', 'admin.contact.*'],
                ['admin.faqs.index',            'fa-question-circle',    'FAQs',             'admin.faqs.*'],
            ] as [$route, $icon, $label, $pattern])
            @php [$cls, $ico, $lbl, $isActive] = $navLink($route, $icon, $label, $pattern); @endphp
            <a href="{{ route($route) }}" class="{{ $cls }}">
                <span class="w-5 h-5 flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $ico }} text-xs {{ $isActive ? 'text-white' : 'text-white/40 group-hover:text-white/80' }}"></i>
                </span>
                <span>{{ $lbl }}</span>
            </a>
            @endforeach

            {{-- ── SYSTEM ── --}}
            <div class="px-3 pt-4 pb-1">
                <p class="text-white/25 text-[10px] uppercase tracking-widest font-bold">System</p>
            </div>
            @foreach([
                ['admin.menus.builder',           'fa-stream',      'Menu Builder',     'admin.menus.*'],
                ['admin.chatbot.index',           'fa-robot',       'AI Chatbot',       'admin.chatbot.*'],
                ['admin.email-templates.index',   'fa-envelope',    'Email Templates',  'admin.email-templates.*'],
                ['admin.email-subscribers.index', 'fa-paper-plane', 'Subscribers',      'admin.email-subscribers.*'],
                ['admin.issues.index',            'fa-bug',         'Issues',           'admin.issues.*'],
                ['admin.settings.index',          'fa-sliders-h',   'Settings',         'admin.settings.*'],
            ] as [$route, $icon, $label, $pattern])
            @php [$cls, $ico, $lbl, $isActive] = $navLink($route, $icon, $label, $pattern); @endphp
            <a href="{{ route($route) }}" class="{{ $cls }}">
                <span class="w-5 h-5 flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $ico }} text-xs {{ $isActive ? 'text-white' : 'text-white/40 group-hover:text-white/80' }}"></i>
                </span>
                <span>{{ $lbl }}</span>
            </a>
            @endforeach

            @endif

            <!-- Bottom spacer -->
            <div class="h-20"></div>
        </nav>

        <!-- User Profile Card (pinned to bottom) -->
        <div class="absolute bottom-0 left-0 right-0 p-3 bg-[#080d1a] border-t border-white/5"
             x-data="{ showDropdown: false }">
            <div class="relative">
                <!-- User Card Button (opens dropdown) -->
                <button @click="showDropdown = !showDropdown"
                        class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 transition-colors cursor-pointer">
                    <!-- Avatar -->
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 flex items-center justify-center text-white font-bold text-sm flex-shrink-0 shadow-lg shadow-brand-600/20">
                        @if(auth('super_admin')->check())
                            {{ strtoupper(substr(auth('super_admin')->user()->name ?? 'SA', 0, 1)) }}
                        @else
                            {{ strtoupper(substr(auth('web')->user()->name ?? 'A', 0, 1)) }}
                        @endif
                    </div>
                    <!-- Info -->
                    <div class="flex-1 min-w-0 text-left">
                        <p class="text-white text-xs font-semibold truncate">
                            @if(auth('super_admin')->check())
                                {{ auth('super_admin')->user()->name ?? 'Super Admin' }}
                            @else
                                {{ auth('web')->user()->name ?? 'Admin' }}
                            @endif
                        </p>
                        <p class="text-[10px] font-bold uppercase tracking-wider mt-0.5
                            @if(auth('super_admin')->check()) text-red-400 @else text-brand-400 @endif">
                            @if(auth('super_admin')->check()) Root Access @else Administrator @endif
                        </p>
                    </div>
                    <!-- Dropdown Arrow -->
                    <i class="fas fa-chevron-up text-white/40 text-xs transition-transform duration-200"
                       :class="{ 'rotate-180': showDropdown }" aria-hidden="true"></i>
                </button>

                <!-- Dropdown Menu -->
                <div x-show="showDropdown"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     @click.outside="showDropdown = false"
                     x-cloak
                     class="absolute bottom-full left-0 right-0 mb-2 bg-slate-800 rounded-xl shadow-xl border border-white/10 overflow-hidden z-50">
                    @if(!auth('super_admin')->check())
                    <!-- Profile Link -->
                    <a href="{{ route('admin.profile.edit') }}"
                       class="flex items-center px-4 py-3 text-sm text-white/80 hover:text-white hover:bg-white/10 transition-colors">
                        <i class="fas fa-user-circle w-5 text-brand-400" aria-hidden="true"></i>
                        <span class="ml-3">View Profile</span>
                    </a>
                    @endif
                    <!-- Logout -->
                    <form method="POST"
                          action="{{ auth('super_admin')->check() ? route('super-admin.logout') : route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center px-4 py-3 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-colors">
                            <i class="fas fa-sign-out-alt w-5" aria-hidden="true"></i>
                            <span class="ml-3">Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <!-- ══════════════════ MAIN CONTENT ══════════════════ -->
    <div id="main-content" class="lg:ml-64 flex flex-col min-h-screen transition-all duration-300">

        <!-- ── Top Header Bar ── -->
        <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-40 flex items-center px-4 sm:px-6 gap-4 shadow-sm">

            <!-- Mobile menu toggle -->
            <button id="sidebar-toggle"
                    onclick="adminSidebarToggle()"
                    aria-label="Toggle sidebar menu"
                    aria-expanded="false"
                    aria-controls="sidebar"
                    class="lg:hidden w-9 h-9 flex items-center justify-center rounded-lg text-slate-500 hover:text-brand-600 hover:bg-brand-50 transition-all">
                <i class="fas fa-bars text-base" aria-hidden="true"></i>
            </button>

            <!-- Page title / Breadcrumb area -->
            <div class="flex-1 min-w-0">
                @hasSection('breadcrumbs')
                    @yield('breadcrumbs')
                @else
                    <h1 class="text-base font-display font-bold text-slate-800 truncate">
                        @yield('page-title', 'Dashboard')
                    </h1>
                @endif
            </div>

            <!-- Right actions -->
            <div class="flex items-center space-x-2 flex-shrink-0">
                <!-- Knowledge Space (Admin panel only — not shown to Super Admin) -->
                @if(!auth('super_admin')->check())
                <a href="{{ route('admin.knowledge-space.index') }}"
                   title="Knowledge Space — learn how the admin panel works"
                   class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-lg bg-brand-600 text-white hover:bg-brand-700 border border-brand-600 transition-all text-xs font-semibold shadow-sm shadow-brand-600/20">
                    <i class="fas fa-book-open text-xs" aria-hidden="true"></i>
                    <span class="hidden sm:inline">Knowledge</span>
                </a>
                @endif

                <!-- View Site -->
                <a href="{{ route('home') }}" target="_blank"
                   class="hidden sm:inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-lg bg-slate-50 text-slate-600 hover:bg-brand-50 hover:text-brand-700 border border-slate-200 hover:border-brand-200 transition-all text-xs font-semibold">
                    <i class="fas fa-external-link-alt text-xs"></i>
                    <span>View Site</span>
                </a>

                <!-- User badge (desktop) -->
                <div class="hidden sm:flex items-center space-x-2 pl-3 border-l border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand-500 to-brand-700 flex items-center justify-center text-white font-bold text-xs shadow-sm">
                        @if(auth('super_admin')->check())
                            {{ strtoupper(substr(auth('super_admin')->user()->name ?? 'SA', 0, 1)) }}
                        @else
                            {{ strtoupper(substr(auth('web')->user()->name ?? 'A', 0, 1)) }}
                        @endif
                    </div>
                    <div class="text-left">
                        <p class="text-xs font-semibold text-slate-800 leading-none">
                            @if(auth('super_admin')->check())
                                {{ Str::limit(auth('super_admin')->user()->name ?? 'Super Admin', 16) }}
                            @else
                                {{ Str::limit(auth('web')->user()->name ?? 'Admin', 16) }}
                            @endif
                        </p>
                        <p class="text-[10px] text-slate-400 leading-none mt-0.5">
                            @if(auth('super_admin')->check()) Super Admin @else Administrator @endif
                        </p>
                    </div>
                </div>
            </div>
        </header>

        <!-- ── Page Content ── -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1400px] w-full mx-auto">

            {{-- Flash messages with auto-dismiss --}}
            @if(session('success'))
            <div class="flex items-start space-x-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-6 shadow-sm flash-message"
                 x-data="{ show: true }" x-show="show" x-transition
                 x-init="setTimeout(() => { show = false }, 5000)"
                 role="alert"
                 aria-live="polite">
                <i class="fas fa-check-circle text-emerald-500 mt-0.5 flex-shrink-0" aria-hidden="true"></i>
                <div class="flex-1 text-sm font-medium">{{ session('success') }}</div>
                <button @click="show = false" class="text-emerald-400 hover:text-emerald-600 ml-2 transition-colors p-1 rounded hover:bg-emerald-100" aria-label="Close notification">
                    <i class="fas fa-times text-xs" aria-hidden="true"></i>
                </button>
            </div>
            @endif

            @if(session('error'))
            <div class="flex items-start space-x-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6 shadow-sm flash-message"
                 x-data="{ show: true }" x-show="show" x-transition
                 x-init="setTimeout(() => { show = false }, 5000)"
                 role="alert"
                 aria-live="assertive">
                <i class="fas fa-exclamation-circle text-red-500 mt-0.5 flex-shrink-0" aria-hidden="true"></i>
                <div class="flex-1 text-sm font-medium">{{ session('error') }}</div>
                <button @click="show = false" class="text-red-400 hover:text-red-600 ml-2 transition-colors p-1 rounded hover:bg-red-100" aria-label="Close notification">
                    <i class="fas fa-times text-xs" aria-hidden="true"></i>
                </button>
            </div>
            @endif

            @if(session('warning'))
            <div class="flex items-start space-x-3 bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl mb-6 shadow-sm flash-message"
                 x-data="{ show: true }" x-show="show" x-transition
                 x-init="setTimeout(() => { show = false }, 5000)"
                 role="alert"
                 aria-live="polite">
                <i class="fas fa-exclamation-triangle text-amber-500 mt-0.5 flex-shrink-0" aria-hidden="true"></i>
                <div class="flex-1 text-sm font-medium">{{ session('warning') }}</div>
                <button @click="show = false" class="text-amber-400 hover:text-amber-600 ml-2 transition-colors p-1 rounded hover:bg-amber-100" aria-label="Close notification">
                    <i class="fas fa-times text-xs" aria-hidden="true"></i>
                </button>
            </div>
            @endif

            @if(session('info'))
            <div class="flex items-start space-x-3 bg-brand-50 border border-brand-200 text-brand-800 px-4 py-3 rounded-xl mb-6 shadow-sm flash-message"
                 x-data="{ show: true }" x-show="show" x-transition
                 x-init="setTimeout(() => { show = false }, 5000)"
                 role="status"
                 aria-live="polite">
                <i class="fas fa-info-circle text-brand-500 mt-0.5 flex-shrink-0" aria-hidden="true"></i>
                <div class="flex-1 text-sm font-medium">{{ session('info') }}</div>
                <button @click="show = false" class="text-brand-400 hover:text-brand-600 ml-2 transition-colors p-1 rounded hover:bg-brand-100" aria-label="Close notification">
                    <i class="fas fa-times text-xs" aria-hidden="true"></i>
                </button>
            </div>
            @endif

            @yield('content')
        </main>

        <!-- ── Footer ── -->
        <footer class="px-6 py-4 border-t border-slate-200 bg-white">
            <p class="text-xs text-slate-400 text-center">
                &copy; {{ date('Y') }} IESL WA &mdash; Admin Panel &mdash; All rights reserved
            </p>
        </footer>
    </div>

    <!-- Sidebar overlay (mobile) -->
    <div id="sidebar-overlay"
         class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 lg:hidden hidden"
         onclick="adminSidebarToggle()">
    </div>

    <script>
        function adminSidebarToggle() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const btn = document.getElementById('sidebar-toggle');
            const isHidden = sidebar.classList.contains('-translate-x-full');

            if (isHidden) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
                btn.setAttribute('aria-expanded', 'true');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
                btn.setAttribute('aria-expanded', 'false');
            }
        }

        // Close sidebar on ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const sidebar = document.getElementById('sidebar');
                if (!sidebar.classList.contains('-translate-x-full')) adminSidebarToggle();
            }
        });

        // Handle resize - auto-close sidebar on larger screens if open
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebar-overlay');
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        });

        /**
         * Reusable Image Preview Utility
         * Displays a preview of selected image files before form submission
         *
         * @param {HTMLElement} input - The file input element
         * @param {string} previewContainerId - ID of the container to show preview
         * @param {string} previewImageId - ID of the img element for preview
         * @param {string} placeholderId - ID of the placeholder element to hide
         * @param {string} removeBtnId - ID of the remove button (optional)
         * @param {boolean} showRemoveButton - Whether to show a remove button
         */
        function initImagePreview(input, previewContainerId, previewImageId, placeholderId, removeBtnId = null, showRemoveButton = true) {
            if (!input || !input.files || !input.files[0]) return;

            const file = input.files[0];

            // Validate file is an image
            if (!file.type.startsWith('image/')) {
                alert('Please select a valid image file.');
                input.value = '';
                return;
            }

            // No client-side image size limit

            const reader = new FileReader();
            reader.onload = function(e) {
                const previewContainer = document.getElementById(previewContainerId);
                const previewImage = document.getElementById(previewImageId);
                const placeholder = document.getElementById(placeholderId);

                if (previewImage) {
                    previewImage.src = e.target.result;
                }
                if (previewContainer) {
                    previewContainer.classList.remove('hidden');
                }
                if (placeholder) {
                    placeholder.classList.add('hidden');
                }

                // Add remove button functionality
                if (showRemoveButton && removeBtnId) {
                    const removeBtn = document.getElementById(removeBtnId);
                    if (removeBtn) {
                        removeBtn.classList.remove('hidden');
                        removeBtn.onclick = function() {
                            input.value = '';
                            previewContainer.classList.add('hidden');
                            placeholder.classList.remove('hidden');
                            removeBtn.classList.add('hidden');
                            if (previewImage) {
                                previewImage.src = '';
                            }
                        };
                    }
                }
            };
            reader.readAsDataURL(file);
        }

        /**
         * Simple image preview for standard file inputs
         * Usage: onchange="previewImage(this, 'previewContainer', 'previewImg')"
         */
        function previewImage(input, previewContainerId = 'imagePreview', previewImageId = 'preview', placeholderId = 'uploadPlaceholder') {
            initImagePreview(input, previewContainerId, previewImageId, placeholderId);
        }

        /**
         * Preview for logo uploads (sponsors)
         */
        function previewLogo(input) {
            initImagePreview(input, 'logoPreview', 'preview', 'uploadPlaceholder', 'removeLogoBtn');
        }

        /**
         * Document file preview (shows filename for non-image files like PDFs)
         */
        function previewDocument(input, previewContainerId = 'documentPreview', filenameId = 'documentFilename') {
            const previewContainer = document.getElementById(previewContainerId);
            const filenameEl = document.getElementById(filenameId);

            if (!previewContainer || !input.files || !input.files[0]) return;

            const file = input.files[0];
            // No client-side document size limit

            // Show filename
            if (filenameEl) {
                filenameEl.textContent = file.name;

                // Add file type icon
                const icon = filenameEl.previousElementSibling;
                if (icon && icon.classList.contains('fa')) {
                    if (file.type === 'application/pdf') {
                        icon.className = 'fas fa-file-pdf text-red-500';
                    } else if (file.type.includes('word') || file.name.endsWith('.doc') || file.name.endsWith('.docx')) {
                        icon.className = 'fas fa-file-word text-blue-500';
                    } else {
                        icon.className = 'fas fa-file text-slate-500';
                    }
                }
            }

            previewContainer.classList.remove('hidden');
        }

        /**
         * Clear document preview
         */
        function clearDocumentPreview(input, previewContainerId = 'documentPreview') {
            const previewContainer = document.getElementById(previewContainerId);
            if (previewContainer) {
                previewContainer.classList.add('hidden');
            }
            if (input) {
                input.value = '';
            }
        }

        /**
         * Simple clear image preview by preview ID
         * Usage: onclick="clearImagePreview('image-preview')"
         * Requires: preview container with id, img element inside, and optional placeholder
         */
        function clearImagePreview(previewId, inputId = null, placeholderId = null) {
            const previewContainer = document.getElementById(previewId);
            if (previewContainer) {
                previewContainer.classList.add('hidden');
                const img = previewContainer.querySelector('img');
                if (img) {
                    img.src = '';
                }
            }
            if (inputId) {
                const input = document.getElementById(inputId);
                if (input) {
                    input.value = '';
                }
            }
            if (placeholderId) {
                const placeholder = document.getElementById(placeholderId);
                if (placeholder) {
                    placeholder.classList.remove('hidden');
                }
            }
        }
    </script>

    @stack('scripts')
</body>
</html>

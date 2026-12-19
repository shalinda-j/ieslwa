<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | IESL WA Super Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
</head>
<body class="bg-slate-100 font-body text-slate-600 antialiased">
    <!-- Skip Navigation Link -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2 focus:bg-red-600 focus:text-white focus:rounded-lg focus:shadow-lg">
        Skip to main content
    </a>
    <!-- Sidebar -->
    <aside class="fixed top-0 left-0 h-screen w-64 bg-gradient-to-b from-slate-900 to-slate-800 flex flex-col z-50 transition-transform duration-300 -translate-x-full lg:translate-x-0 scrollbar-thin" id="sidebar">
        <!-- Logo -->
        <div class="p-4 border-b border-slate-700/50">
            <a href="{{ route('super-admin.dashboard') }}" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 bg-red-600 rounded-lg flex items-center justify-center shadow-lg shadow-red-600/20 group-hover:scale-105 transition-transform">
                    <span class="text-white font-display font-bold">SA</span>
                </div>
                <div>
                    <h1 class="text-white font-display font-bold text-lg tracking-wide">Super Admin</h1>
                    <p class="text-slate-400 text-xs font-medium">Control Panel</p>
                </div>
            </a>
        </div>
        
        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto p-3 pb-24 scrollbar-thin" role="navigation" aria-label="Main navigation">
            <div class="px-3 py-2 text-xs uppercase tracking-wider text-slate-400 font-bold mt-2">Main</div>
            <a href="{{ route('super-admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('super-admin.dashboard') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-tachometer-alt w-6 group-hover:text-red-400 {{ request()->routeIs('super-admin.dashboard') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">System Overview</span>
            </a>
            
            <div class="px-3 py-2 text-xs uppercase tracking-wider text-slate-400 font-bold mt-4">Security</div>
            <a href="{{ route('super-admin.users.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('super-admin.users.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-users-cog w-6 group-hover:text-red-400 {{ request()->routeIs('super-admin.users.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">Manage Admins</span>
            </a>
            <a href="{{ route('admin.security.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('admin.security.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-shield-alt w-6 group-hover:text-red-400 {{ request()->routeIs('admin.security.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">Security</span>
            </a>

            <div class="px-3 py-2 text-xs uppercase tracking-wider text-slate-400 font-bold mt-4">Content</div>
            <a href="{{ route('admin.carousel.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('admin.carousel.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-images w-6 group-hover:text-red-400 {{ request()->routeIs('admin.carousel.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">Carousel</span>
            </a>
            <a href="{{ route('admin.announcements.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('admin.announcements.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-bullhorn w-6 group-hover:text-red-400 {{ request()->routeIs('admin.announcements.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">Announcements</span>
            </a>
            <a href="{{ route('admin.news.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('admin.news.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-newspaper w-6 group-hover:text-red-400 {{ request()->routeIs('admin.news.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">News & Updates</span>
            </a>
            <a href="{{ route('admin.pages.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('admin.pages.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-file-alt w-6 group-hover:text-red-400 {{ request()->routeIs('admin.pages.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">Pages</span>
            </a>
            <a href="{{ route('admin.sponsors.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('admin.sponsors.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-handshake w-6 group-hover:text-red-400 {{ request()->routeIs('admin.sponsors.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">Sponsors</span>
            </a>
            
            <div class="px-3 py-2 text-xs uppercase tracking-wider text-slate-400 font-bold mt-4">Events & Members</div>
            <a href="{{ route('admin.events.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('admin.events.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-calendar-alt w-6 group-hover:text-red-400 {{ request()->routeIs('admin.events.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">Events & Programs</span>
            </a>
            <a href="{{ route('admin.members.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('admin.members.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-users w-6 group-hover:text-red-400 {{ request()->routeIs('admin.members.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">Members</span>
            </a>
            
            <div class="px-3 py-2 text-xs uppercase tracking-wider text-slate-400 font-bold mt-4">Media</div>
            <a href="{{ route('admin.gallery.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('admin.gallery.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-photo-video w-6 group-hover:text-red-400 {{ request()->routeIs('admin.gallery.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">Photo Gallery</span>
            </a>
            
            <div class="px-3 py-2 text-xs uppercase tracking-wider text-slate-400 font-bold mt-4">Communication</div>
            <a href="{{ route('admin.contact.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('admin.contact.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-envelope w-6 group-hover:text-red-400 {{ request()->routeIs('admin.contact.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">Contact Messages</span>
            </a>
            
            <div class="px-3 py-2 text-xs uppercase tracking-wider text-slate-400 font-bold mt-4">System</div>
            <a href="{{ route('admin.menus.builder') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('admin.menus.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-bars w-6 group-hover:text-red-400 {{ request()->routeIs('admin.menus.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">Menus</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('admin.settings.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-cog w-6 group-hover:text-red-400 {{ request()->routeIs('admin.settings.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">Settings</span>
            </a>
            <a href="{{ route('super-admin.settings.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('super-admin.settings.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-envelope-open-text w-6 group-hover:text-red-400 {{ request()->routeIs('super-admin.settings.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">Email / SMTP</span>
            </a>
            <a href="{{ route('super-admin.seo.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-400 hover:bg-red-600/10 hover:text-white transition-all group {{ request()->routeIs('super-admin.seo.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-magnifying-glass-chart w-6 group-hover:text-red-400 {{ request()->routeIs('super-admin.seo.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">SEO &amp; Discoverability</span>
            </a>
            @php $maintOn = ($siteSettings['maintenance_mode_enabled'] ?? '0') === '1'; @endphp
            <a href="{{ route('super-admin.site-status.index') }}" class="flex items-center px-4 py-3 rounded-lg transition-all group {{ $maintOn ? 'bg-red-600/20 text-white border-l-4 border-red-500' : 'text-slate-400 hover:bg-red-600/10 hover:text-white' }} {{ request()->routeIs('super-admin.site-status.*') ? 'bg-red-600/15 text-white border-l-4 border-red-500' : '' }}">
                <i class="fas fa-tools w-6 group-hover:text-red-400 {{ $maintOn || request()->routeIs('super-admin.site-status.*') ? 'text-red-400' : '' }} transition-colors"></i>
                <span class="font-medium">Site Status</span>
                @if($maintOn)
                    <span class="ml-auto inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-red-500 text-white animate-pulse">ON</span>
                @endif
            </a>

        </nav>
        
        <!-- User Profile -->
        <div class="absolute bottom-0 left-0 right-0 p-4 bg-slate-900/95 backdrop-blur-md border-t border-slate-700/50">
            <div class="flex items-center justify-between p-3 bg-slate-800/50 rounded-xl border border-slate-700/50 hover:bg-slate-800 hover:border-red-500/30 transition-all group">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center text-white font-bold shadow-lg shadow-red-500/20 relative overflow-hidden">
                        {{ substr(auth('super_admin')->user()->name ?? 'SA', 0, 1) }}
                        <div class="absolute inset-0 bg-white/20 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-200">{{ auth('super_admin')->user()->name ?? 'Super Admin' }}</p>
                        <p class="text-[0.65rem] text-red-400 uppercase tracking-wider font-bold">Root Access</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('super-admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white transition-all" title="Logout" aria-label="Logout">
                        <i class="fas fa-sign-out-alt text-xs" aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main id="main-content" class="lg:ml-64 min-h-screen bg-slate-50 transition-all duration-300">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm sticky top-0 z-40 px-6 py-4 flex items-center justify-between border-b border-slate-200">
            <div class="flex items-center space-x-4">
                <button onclick="toggleSidebar()" class="lg:hidden text-slate-500 hover:text-red-600 transition-colors">
                    <i class="fas fa-bars text-xl" aria-hidden="true"></i>
                </button>
                <h1 class="text-xl font-display font-bold text-slate-800">@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center space-x-2 px-4 py-2 rounded-lg bg-slate-100 text-slate-600 hover:bg-red-50 hover:text-red-600 transition-all group font-medium text-sm border border-slate-200">
                    <span>View Site</span>
                    <i class="fas fa-external-link-alt text-xs group-hover:translate-x-0.5 transition-transform"></i>
                </a>
            </div>
        </header>

        @if(($siteSettings['maintenance_mode_enabled'] ?? '0') === '1')
        <!-- Maintenance-mode alert banner -->
        <div class="bg-red-600 text-white px-6 py-2.5 flex items-center justify-center gap-2 text-sm font-semibold">
            <span class="relative flex h-2.5 w-2.5">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-white"></span>
            </span>
            <i class="fas fa-tools"></i>
            <span>MAINTENANCE MODE IS ON — the public website is currently showing the Under Construction page.</span>
            <a href="{{ route('super-admin.site-status.index') }}" class="underline hover:no-underline ml-1 font-bold">Turn it off →</a>
        </div>
        @endif

        <!-- Page Content -->
        <div class="p-6 max-w-7xl mx-auto">
            @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm flash-message"
                 x-data="{ show: true }" x-show="show" x-transition
                 x-init="setTimeout(() => { show = false }, 5000)">
                <i class="fas fa-check-circle mr-3 text-lg flex-shrink-0 text-emerald-500"></i>
                <span class="font-medium flex-1">{{ session('success') }}</span>
                <button @click="show = false" class="text-emerald-400 hover:text-emerald-600 ml-2 transition-colors p-1 rounded hover:bg-emerald-100">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
            @endif

            @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm flash-message"
                 x-data="{ show: true }" x-show="show" x-transition
                 x-init="setTimeout(() => { show = false }, 5000)">
                <i class="fas fa-exclamation-circle mr-3 text-lg flex-shrink-0 text-red-500"></i>
                <span class="font-medium flex-1">{{ session('error') }}</span>
                <button @click="show = false" class="text-red-400 hover:text-red-600 ml-2 transition-colors p-1 rounded hover:bg-red-100">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
            @endif

            @if(session('warning'))
            <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm flash-message"
                 x-data="{ show: true }" x-show="show" x-transition
                 x-init="setTimeout(() => { show = false }, 5000)">
                <i class="fas fa-exclamation-triangle mr-3 text-lg flex-shrink-0 text-amber-500"></i>
                <span class="font-medium flex-1">{{ session('warning') }}</span>
                <button @click="show = false" class="text-amber-400 hover:text-amber-600 ml-2 transition-colors p-1 rounded hover:bg-amber-100">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
            @endif

            @yield('content')
        </div>
    </main>
    
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 lg:hidden hidden" id="sidebar-overlay" onclick="toggleSidebar()"></div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
            }
        }

        // Close sidebar on ESC key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const sidebar = document.getElementById('sidebar');
                if (!sidebar.classList.contains('-translate-x-full')) toggleSidebar();
            }
        });

        // Handle resize - show sidebar on larger screens
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebar-overlay');
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>

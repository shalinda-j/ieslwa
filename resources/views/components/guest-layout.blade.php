<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'IESL WA') }} — Member Portal</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if($favicon = \App\Models\Setting::where('key', 'site_favicon')->value('value'))
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $favicon) }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    @endif
    <!-- Alpine.js x-cloak - Hide elements until Alpine initializes -->
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="antialiased font-body bg-gray-50">

    <!-- Skip Navigation Link (Accessibility) -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[200] focus:px-4 focus:py-2 focus:bg-brand-600 focus:text-white focus:rounded-lg focus:shadow-lg">
        Skip to main content
    </a>

<div class="min-h-screen flex flex-col lg:flex-row">

    <!-- ─── Left Brand Panel ─── -->
    <div class="hidden lg:flex lg:w-[45%] flex-col justify-between bg-brand-900 relative overflow-hidden p-12 xl:p-16">
        <!-- Geometric background decoration -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-brand-700/40 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-32 w-96 h-96 rounded-full bg-brand-800/60 blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] rounded-full border border-white/5"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] rounded-full border border-white/5"></div>
            <svg class="absolute bottom-0 left-0 w-full opacity-5" viewBox="0 0 400 200" fill="none">
                <path d="M0 100 Q100 20 200 100 Q300 180 400 100 L400 200 L0 200Z" fill="white"/>
            </svg>
        </div>

        <!-- Logo & Brand -->
        <div class="relative z-10">
            <a href="{{ route('home') }}" class="flex items-center space-x-4 group no-underline">
                @php
                    $siteSettings = \App\Models\Setting::whereIn('key', ['site_logo', 'site_name'])->pluck('value', 'key')->toArray();
                @endphp
                @if(!empty($siteSettings['site_logo']))
                    <div class="w-14 h-14 bg-white/15 backdrop-blur-sm rounded-2xl flex items-center justify-center border border-white/20 group-hover:bg-white/20 transition-all shadow-lg overflow-hidden">
                        <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="{{ $siteSettings['site_name'] ?? 'IESL WA' }}" class="w-full h-full object-contain p-1">
                    </div>
                @else
                    <div class="w-14 h-14 bg-white/15 backdrop-blur-sm rounded-2xl flex items-center justify-center border border-white/20 group-hover:bg-white/20 transition-all shadow-lg">
                        <span class="text-white font-display font-black text-xl tracking-tight">IE</span>
                    </div>
                @endif
                <div>
                    <h1 class="text-white font-display font-bold text-2xl tracking-wide leading-none">{{ $siteSettings['site_name'] ?? 'IESL WA' }}</h1>
                    <p class="text-white/60 text-xs mt-0.5 tracking-wider uppercase font-medium">Member Portal</p>
                </div>
            </a>
        </div>

        <!-- Centre Content -->
        <div class="relative z-10 flex-1 flex flex-col justify-center py-12">
            <p class="text-brand-300 text-sm font-semibold uppercase tracking-widest mb-4">Welcome Back</p>
            <h2 class="text-white font-display font-bold text-4xl xl:text-5xl leading-tight mb-6">
                Your Professional<br>
                <span class="text-accent-400">Engineering</span><br>
                Community
            </h2>
            <p class="text-white/70 text-base leading-relaxed mb-10 max-w-sm">
                Access your membership, discover events, and connect with fellow engineers across Western Australia.
            </p>

            <!-- Feature list -->
            <ul class="space-y-4">
                @foreach([
                    ['icon' => 'fa-calendar-check', 'text' => 'Register for exclusive CPD events & workshops'],
                    ['icon' => 'fa-id-card', 'text' => 'Manage your professional membership profile'],
                    ['icon' => 'fa-users', 'text' => 'Connect with 500+ Sri Lankan engineers in WA'],
                    ['icon' => 'fa-certificate', 'text' => 'Track your professional development hours'],
                ] as $feature)
                <li class="flex items-start space-x-3">
                    <div class="w-8 h-8 rounded-lg bg-accent-500/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="fas {{ $feature['icon'] }} text-accent-400 text-sm"></i>
                    </div>
                    <span class="text-white/80 text-sm leading-relaxed">{{ $feature['text'] }}</span>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Bottom stats -->
        <div class="relative z-10 grid grid-cols-3 gap-4 pt-8 border-t border-white/10">
            @foreach([['500+', 'Members'], ['25+', 'Years'], ['100+', 'Events']] as $stat)
            <div class="text-center">
                <p class="text-white font-display font-bold text-2xl leading-none">{{ $stat[0] }}</p>
                <p class="text-white/50 text-xs mt-1 tracking-wide">{{ $stat[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <!-- ─── Right Form Panel ─── -->
    <div class="flex-1 flex flex-col justify-center min-h-screen bg-gray-50 px-6 py-12 sm:px-12 lg:px-16 xl:px-20 relative">

        <!-- Mobile logo (shows only on small screens) -->
        <div class="lg:hidden text-center mb-10">
            <a href="{{ route('home') }}" class="inline-flex flex-col items-center">
                @if(!empty($siteSettings['site_logo']))
                    <div class="w-16 h-16 bg-brand-900 rounded-2xl flex items-center justify-center shadow-lg mb-3 overflow-hidden">
                        <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}" alt="{{ $siteSettings['site_name'] ?? 'IESL WA' }}" class="w-full h-full object-contain p-2">
                    </div>
                @else
                    <div class="w-16 h-16 bg-brand-900 rounded-2xl flex items-center justify-center shadow-lg mb-3">
                        <span class="text-white font-display font-black text-2xl">IE</span>
                    </div>
                @endif
                <h1 class="text-brand-900 font-display font-bold text-xl">{{ $siteSettings['site_name'] ?? 'IESL WA' }}</h1>
                <p class="text-gray-400 text-xs mt-0.5 uppercase tracking-widest">Member Portal</p>
            </a>
        </div>

        <div class="w-full max-w-md mx-auto">

            <!-- Auth Card -->
            <div class="bg-white rounded-2xl shadow-xl shadow-gray-200/60 border border-gray-100 p-8 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-500 via-brand-600 to-accent-500 rounded-t-2xl"></div>
                {{ $slot }}
            </div>

            <!-- Back to site -->
            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center text-sm text-gray-400 hover:text-brand-600 transition-colors">
                    <i class="fas fa-arrow-left mr-2 text-xs"></i>
                    Back to IESL WA website
                </a>
            </div>
        </div>

        <!-- Copyright -->
        <div class="mt-12 text-center">
            <p class="text-gray-400 text-xs">&copy; {{ date('Y') }} Institution of Engineers, Sri Lanka — Western Australia Chapter</p>
        </div>
    </div>

</div>

<!-- Password Toggle Script -->
<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('password-toggle-icon');

        if (passwordInput && toggleIcon) {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    }
</script>

@stack('scripts')
</body>
</html>
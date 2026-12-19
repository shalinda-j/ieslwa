@php
    /** @var string $title */
    /** @var string $subtitle */
    /** @var string $icon */
    $iconPaths = [
        'envelope' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        'users' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5.13a4 4 0 11-8 0 4 4 0 018 0zm6 3a3 3 0 11-6 0 3 3 0 016 0z',
        'chat' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
    ];
    $iconPath = $iconPaths[$icon ?? 'envelope'] ?? $iconPaths['envelope'];
@endphp

<div class="space-y-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">{{ $title }}</h1>
        <p class="text-sm text-slate-500 mt-1">{{ $subtitle }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-12 text-center">
        <div class="w-16 h-16 bg-brand-50 rounded-full mx-auto flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconPath }}"/>
            </svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-900 mb-2">Coming Soon</h2>
        <p class="text-slate-600 max-w-md mx-auto">{{ $message ?? 'This feature is currently being developed. Check back soon for full management capabilities.' }}</p>
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 mt-6 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Dashboard
        </a>
    </div>
</div>

@extends('frontend.layouts.app')

@section('title', $newsletter->title . ' - IESL WA Newsletter')

@push('styles')
<style>
    .pdf-viewer-wrap { position: relative; background: #525659; }
    .pdf-viewer-frame {
        width: 100%;
        height: calc(100vh - 220px);
        height: calc(100dvh - 220px);
        min-height: 600px;
        border: 0;
        background: #525659;
        display: block;
    }
    @media (max-width: 768px) {
        .pdf-viewer-frame {
            height: calc(100vh - 180px);
            height: calc(100dvh - 180px);
            min-height: 480px;
        }
    }
    .pdf-loading-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #525659;
        color: #fff;
        gap: 0.75rem;
        transition: opacity 0.3s ease;
        pointer-events: none;
    }
    .pdf-loading-overlay.is-hidden { opacity: 0; }
    .pdf-loading-spinner {
        width: 48px; height: 48px;
        border: 4px solid rgba(255,255,255,0.2);
        border-top-color: #fff;
        border-radius: 50%;
        animation: pdf-spin 0.9s linear infinite;
    }
    @keyframes pdf-spin { to { transform: rotate(360deg); } }
    .no-select { user-select: none; -webkit-user-select: none; -moz-user-select: none; }
</style>
@endpush

@section('content')
<section class="bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900 py-8">
    <div class="container-custom">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 text-white">
            <div>
                <a href="{{ route('newsletters.index', ['year' => $newsletter->year]) }}" class="text-white/70 hover:text-white text-sm inline-flex items-center mb-2">
                    <i class="fas fa-arrow-left mr-2" aria-hidden="true"></i> Back to {{ $newsletter->year }} newsletters
                </a>
                <h1 class="text-2xl md:text-3xl font-display font-bold">{{ $newsletter->title }}</h1>
                <p class="text-white/70 text-sm mt-1">{{ $newsletter->month }} {{ $newsletter->year }} &middot; Online reading view</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-100 py-6">
    <div class="container-custom">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden no-select pdf-viewer-wrap" id="pdf-viewer-wrap" oncontextmenu="return false;">
            <div class="pdf-loading-overlay" id="pdf-loading">
                <div class="pdf-loading-spinner" aria-hidden="true"></div>
                <p class="text-sm">Loading newsletter…</p>
            </div>
            <iframe
                id="pdf-viewer-iframe"
                src="{{ $viewerUrl }}"
                class="pdf-viewer-frame"
                title="{{ $newsletter->title }}"
                onload="document.getElementById('pdf-loading')?.classList.add('is-hidden');"
            ></iframe>
        </div>
        <p class="text-center text-xs text-slate-500 mt-3">
            <i class="fas fa-info-circle mr-1" aria-hidden="true"></i>
            This newsletter is provided for online reading.
        </p>
    </div>
</section>

@push('scripts')
<script>
    (function () {
        var wrap = document.getElementById('pdf-viewer-wrap');
        if (!wrap) return;
        wrap.addEventListener('contextmenu', function (e) { e.preventDefault(); });
        document.addEventListener('keydown', function (e) {
            var k = (e.key || '').toLowerCase();
            if ((e.ctrlKey || e.metaKey) && (k === 's' || k === 'p' || k === 'u')) {
                e.preventDefault();
            }
        });
        wrap.addEventListener('dragstart', function (e) { e.preventDefault(); });

        // Fallback: hide spinner even if iframe load event misses (e.g. cached)
        var iframe = document.getElementById('pdf-viewer-iframe');
        var loading = document.getElementById('pdf-loading');
        if (iframe && loading) {
            setTimeout(function () { loading.classList.add('is-hidden'); }, 6000);
        }
    })();
</script>
@endpush
@endsection

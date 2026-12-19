@extends('admin.layouts.app')

@section('title', 'Knowledge Space')
@section('page-title', 'Knowledge Space')

@push('styles')
<style>
    /* ── Knowledge Space prose (scoped to rendered markdown) ── */
    .ks-guide { color:#334155; line-height:1.75; font-size:0.975rem; }
    .ks-guide > *:first-child { margin-top:0; }
    .ks-guide h1 { font-size:1.85rem; font-weight:800; color:#0f172a; margin:2.2rem 0 1rem; letter-spacing:-.02em; }
    .ks-guide h2 { font-size:1.4rem; font-weight:800; color:#7f1d1d; margin:2.4rem 0 1rem; padding-bottom:.5rem; border-bottom:2px solid #fee2e2; letter-spacing:-.01em; }
    .ks-guide h3 { font-size:1.12rem; font-weight:700; color:#0f172a; margin:1.8rem 0 .75rem; }
    .ks-guide h4 { font-size:1rem; font-weight:700; color:#334155; margin:1.4rem 0 .5rem; }
    .ks-guide p { margin:0 0 1rem; }
    .ks-guide a { color:#b91c1c; font-weight:600; text-decoration:underline; text-underline-offset:2px; }
    .ks-guide a:hover { color:#7f1d1d; }
    .ks-guide ul, .ks-guide ol { margin:0 0 1.1rem; padding-left:1.4rem; }
    .ks-guide li { margin:0 0 .4rem; }
    .ks-guide li::marker { color:#b91c1c; }
    .ks-guide strong { color:#0f172a; font-weight:700; }
    .ks-guide hr { border:0; border-top:1px solid #e2e8f0; margin:2rem 0; }
    .ks-guide blockquote { border-left:4px solid #fca5a5; background:#fef2f2; padding:.75rem 1rem; border-radius:0 .5rem .5rem 0; margin:0 0 1.1rem; color:#7f1d1d; }
    .ks-guide blockquote p { margin:0; }
    .ks-guide code { background:#f1f5f9; color:#be123c; padding:.12rem .4rem; border-radius:.3rem; font-size:.85em; font-family:ui-monospace,SFMono-Regular,Menlo,monospace; }
    .ks-guide pre { background:#0f172a; color:#e2e8f0; padding:1rem 1.2rem; border-radius:.6rem; overflow-x:auto; margin:0 0 1.1rem; }
    .ks-guide pre code { background:transparent; color:inherit; padding:0; }
    .ks-guide table { width:100%; border-collapse:collapse; margin:0 0 1.1rem; font-size:.9rem; box-shadow:0 1px 0 #e2e8f0; border-radius:.5rem; overflow:hidden; }
    .ks-guide th { background:#fef2f2; color:#7f1d1d; text-align:left; font-weight:700; padding:.6rem .8rem; border:1px solid #fecaca; }
    .ks-guide td { padding:.6rem .8rem; border:1px solid #fee2e2; vertical-align:top; }
    .ks-guide tr:nth-child(even) td { background:#fffbeb; }
    .ks-guide img { max-width:100%; height:auto; border-radius:.6rem; border:1px solid #e2e8f0; box-shadow:0 10px 25px -12px rgba(15,23,42,.25); margin:1rem 0; display:block; }
    .ks-guide .toc-link.is-active { background:#fee2e2; color:#7f1d1d; border-left-color:#dc2626; font-weight:700; }

    /* sidebar scrollbar */
    .ks-toc::-webkit-scrollbar { width:6px; }
    .ks-toc::-webkit-scrollbar-thumb { background:#cbd5e1; border-radius:3px; }
</style>
@endpush

@section('content')

@php
    // Lowercased section texts for the Alpine client-side search filter.
    $sectionTexts = collect($toc)
        ->filter(fn ($i) => $i['level'] >= 2)
        ->map(fn ($i) => strtolower($i['text']))
        ->values()
        ->all();
@endphp

<div x-data="{ search: '', mobileToc: false, texts: @js($sectionTexts) }" class="mb-6">

    {{-- Hero --}}
    <div class="rounded-2xl overflow-hidden mb-6 relative" style="background:linear-gradient(135deg,#7f1d1d,#9b1c1c 55%,#b45309);">
        <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 90% 20%, #fff 0, transparent 40%);"></div>
        <div class="relative px-6 sm:px-8 py-7 flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="w-16 h-16 rounded-2xl bg-white/15 backdrop-blur flex items-center justify-center flex-shrink-0 ring-1 ring-white/25">
                <i class="fas fa-book-open text-white text-2xl"></i>
            </div>
            <div class="flex-1 min-w-0">
                <h1 class="text-2xl sm:text-3xl font-display font-black text-white tracking-tight">Knowledge Space</h1>
                <p class="text-white/85 text-sm mt-1 max-w-2xl">Everything about running the IESL WA website — what each menu does, where to edit, how it all connects. Scroll, search, and jump to any section.</p>
                @if($updatedAt)
                    <p class="text-white/70 text-xs mt-2"><i class="fas fa-clock mr-1"></i> Last updated {{ $updatedAt }}</p>
                @endif
            </div>
        </div>
    </div>

    @if($html === '')

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-10 text-center">
        <i class="fas fa-book-open text-4xl text-slate-300 mb-3"></i>
        <p class="text-slate-500">The admin guide is being prepared. Please check back shortly.</p>
    </div>

    @else

    {{-- Mobile TOC toggle --}}
    <button @click="mobileToc = !mobileToc"
            class="lg:hidden w-full mb-4 flex items-center justify-between px-4 py-3 rounded-xl bg-white border border-slate-200 shadow-sm text-sm font-semibold text-slate-700">
        <span><i class="fas fa-list-ul mr-2 text-brand-600"></i> Sections</span>
        <i class="fas fa-chevron-down transition-transform" :class="mobileToc ? 'rotate-180' : ''"></i>
    </button>

    <div class="grid grid-cols-1 lg:grid-cols-[260px_minmax(0,1fr)] gap-6 items-start">

        {{-- ── Sidebar TOC ── --}}
        <aside class="lg:sticky lg:top-20"
               :class="mobileToc ? 'block' : 'hidden lg:block'">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-3 border-b border-slate-100">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" x-model="search" placeholder="Search sections…"
                               class="w-full pl-8 pr-3 py-2 text-sm rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
                    </div>
                </div>
                <nav class="ks-toc max-h-[60vh] lg:max-h-[calc(100vh-220px)] overflow-y-auto p-2">
                    @foreach($toc as $item)
                        @php $isSection = $item['level'] >= 2; @endphp
                        @if($isSection)
                            <a href="#{{ $item['id'] }}"
                               @click="mobileToc = false"
                               x-show="!search || {{ json_encode(strtolower($item['text'])) }}.includes(search.toLowerCase())"
                               class="toc-link block text-sm rounded-md py-1.5 px-3 mb-0.5 border-l-2 border-transparent text-slate-600 hover:bg-slate-50 hover:text-brand-700 transition-colors {{ $item['level'] === 3 ? 'pl-5 text-slate-500 text-[13px]' : 'font-semibold text-slate-700' }}">
                                {{ $item['text'] }}
                            </a>
                        @endif
                    @endforeach
                    {{-- Empty state when a search yields no matches (client-side) --}}
                    <p x-show="search && texts.filter(t => t.includes(search.toLowerCase())).length === 0"
                       class="text-xs text-slate-400 px-3 py-4 text-center" style="display:none;">
                        No matching sections.
                    </p>
                    @if(count($toc) === 0)
                        <p class="text-xs text-slate-400 px-3 py-4 text-center">No sections found.</p>
                    @endif
                </nav>
            </div>
            <a href="#ks-top" class="hidden lg:flex items-center justify-center gap-2 mt-3 text-xs font-semibold text-slate-500 hover:text-brand-600 transition-colors">
                <i class="fas fa-arrow-up"></i> Back to top
            </a>
        </aside>

        {{-- ── Guide document ── --}}
        <article id="ks-top" class="bg-white rounded-xl border border-slate-200 shadow-sm px-5 sm:px-8 py-7 sm:py-9 min-w-0">
            <div class="ks-guide">{!! $html !!}</div>
        </article>

    </div>
    @endif

</div>

@push('scripts')
<script>
// Scrollspy: highlight the TOC link for the section currently in view.
window.addEventListener('DOMContentLoaded', () => {
    const headings = Array.from(document.querySelectorAll('.guide-anchor'));
    const links = Array.from(document.querySelectorAll('.toc-link'));
    if (!headings.length) return;

    let activeId = '';
    const setActive = (id) => {
        if (id === activeId) return;
        activeId = id;
        links.forEach(a => {
            a.classList.toggle('is-active', a.getAttribute('href') === '#' + id);
        });
        // auto-scroll the active link into view inside the TOC (desktop only)
        const active = links.find(a => a.getAttribute('href') === '#' + id);
        if (active && window.innerWidth >= 1024) {
            active.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
        }
    };

    const observer = new IntersectionObserver((entries) => {
        // pick the topmost heading currently intersecting
        const visible = entries.filter(e => e.isIntersecting)
            .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
        if (visible[0]) setActive(visible[0].target.id);
    }, { rootMargin: '-90px 0px -70% 0px', threshold: 0 });

    headings.forEach(h => observer.observe(h));
});
</script>
@endpush

@endsection

@extends('frontend.layouts.app')

@section('title', $hasQuery ? 'Search: ' . $q . ' - IESL WA' : 'Search - IESL WA')
@section('noindex', true)
@section('seo_description', 'Search across IESL WA events, news, newsletters, announcements, and pages.')

@php
    $highlight = function ($text, $query) {
        if (!$text || !$query) return e($text);
        $safe = e($text);
        $escapedQ = preg_quote($query, '/');
        return preg_replace('/(' . $escapedQ . ')/iu', '<mark class="bg-accent-100 text-accent-800 px-0.5 rounded">$1</mark>', $safe);
    };

    // Full literal class names so Tailwind's JIT compiler emits every variant.
    $sectionColors = [
        'brand'  => ['iconBg' => 'bg-brand-100',  'iconText' => 'text-brand-600',  'hoverBorder' => 'hover:border-brand-300',  'groupHover' => 'group-hover:text-brand-700'],
        'accent' => ['iconBg' => 'bg-accent-100', 'iconText' => 'text-accent-600', 'hoverBorder' => 'hover:border-accent-300', 'groupHover' => 'group-hover:text-accent-700'],
    ];
    $sectionMeta = [
        'events'        => ['icon' => 'fa-calendar-alt',  'label' => 'Events',        'color' => 'brand']  + $sectionColors['brand'],
        'news'          => ['icon' => 'fa-newspaper',     'label' => 'News',          'color' => 'brand']  + $sectionColors['brand'],
        'newsletters'   => ['icon' => 'fa-file-pdf',      'label' => 'Newsletters',   'color' => 'accent'] + $sectionColors['accent'],
        'announcements' => ['icon' => 'fa-bullhorn',      'label' => 'Announcements', 'color' => 'accent'] + $sectionColors['accent'],
        'pages'         => ['icon' => 'fa-file-alt',      'label' => 'Pages',         'color' => 'brand']  + $sectionColors['brand'],
    ];
@endphp

@section('content')
{{-- Hero --}}
<section class="bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900 py-12 md:py-16">
    <div class="container-custom">
        <div class="max-w-3xl mx-auto text-center text-white">
            <h1 class="text-3xl md:text-4xl font-display font-black tracking-tight">Search</h1>
            <p class="text-white/70 text-sm md:text-base mt-2">
                Find events, news, newsletters, announcements, and pages across IESL WA.
            </p>

            <form action="{{ route('search') }}" method="GET" class="mt-6 max-w-2xl mx-auto">
                <div class="flex items-center bg-white rounded-full shadow-xl shadow-brand-950/30 overflow-hidden focus-within:ring-4 focus-within:ring-accent-400/40 transition-all">
                    <i class="fas fa-search text-gray-400 ml-5 text-base" aria-hidden="true"></i>
                    <input type="search"
                           name="q"
                           value="{{ $q }}"
                           placeholder="Search IESL WA..."
                           minlength="{{ $minLength }}"
                           maxlength="120"
                           autofocus
                           autocomplete="off"
                           required
                           class="flex-1 bg-transparent border-none outline-none px-3 py-3.5 text-base md:text-lg text-gray-800 placeholder-gray-400 focus:ring-0">
                    <button type="submit"
                            class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-5 md:px-7 py-3.5 transition-colors flex-shrink-0"
                            aria-label="Submit search">
                        <span class="hidden sm:inline">Search</span>
                        <i class="fas fa-arrow-right sm:hidden" aria-hidden="true"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

{{-- Results --}}
<section class="py-12 md:py-16 bg-gray-50">
    <div class="container-custom">
        @if(!$hasQuery)
            <div class="max-w-xl mx-auto text-center bg-white rounded-2xl p-10 shadow-sm border border-gray-100">
                <div class="w-16 h-16 mx-auto bg-brand-50 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-keyboard text-brand-500 text-2xl" aria-hidden="true"></i>
                </div>
                <h2 class="font-display font-bold text-xl text-gray-800">Type at least {{ $minLength }} characters</h2>
                <p class="text-gray-500 text-sm mt-2">Start typing in the search box above to find content across the site.</p>
            </div>
        @elseif($total === 0)
            <div class="max-w-xl mx-auto text-center bg-white rounded-2xl p-10 shadow-sm border border-gray-100">
                <div class="w-16 h-16 mx-auto bg-red-50 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-search-minus text-red-500 text-2xl" aria-hidden="true"></i>
                </div>
                <h2 class="font-display font-bold text-xl text-gray-800">No results for "{{ $q }}"</h2>
                <p class="text-gray-500 text-sm mt-2">Try different keywords or check your spelling.</p>
                <div class="mt-6 flex flex-wrap gap-2 justify-center">
                    <a href="{{ route('events.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-full text-sm font-medium transition-colors">Browse Events</a>
                    <a href="{{ route('news.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-full text-sm font-medium transition-colors">Browse News</a>
                    <a href="{{ route('newsletters.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-full text-sm font-medium transition-colors">Newsletters</a>
                </div>
            </div>
        @else
            <div class="mb-6 flex items-baseline gap-3">
                <h2 class="font-display font-bold text-xl text-gray-800">
                    {{ $total }} {{ $total === 1 ? 'result' : 'results' }} for "<span class="text-brand-600">{{ $q }}</span>"
                </h2>
            </div>

            @foreach($sectionMeta as $key => $meta)
                @php $items = $results[$key]; @endphp
                @if($items->isEmpty()) @continue @endif

                <div class="mb-10">
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-9 h-9 rounded-lg {{ $meta['iconBg'] }} flex items-center justify-center">
                            <i class="fas {{ $meta['icon'] }} {{ $meta['iconText'] }} text-sm" aria-hidden="true"></i>
                        </div>
                        <h3 class="font-display font-bold text-lg text-gray-800">{{ $meta['label'] }}</h3>
                        <span class="text-sm text-gray-500">({{ $items->count() }})</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($items as $item)
                            @php
                                $url = match($key) {
                                    'events'        => route('events.show', $item->slug ?? $item->id),
                                    'news'          => route('news.show', $item->slug ?? $item->id),
                                    'newsletters'   => route('newsletters.show', $item),
                                    'announcements' => url('/announcements/' . $item->id),
                                    'pages'         => url('/' . $item->slug),
                                };
                                $excerpt = match($key) {
                                    'events'        => $item->description,
                                    'news'          => $item->summary ?? $item->content,
                                    'newsletters'   => $item->description,
                                    'announcements' => $item->content,
                                    'pages'         => $item->content,
                                };
                                $excerpt = strip_tags((string) $excerpt);
                                $excerpt = mb_strlen($excerpt) > 180 ? mb_substr($excerpt, 0, 180) . '…' : $excerpt;
                            @endphp
                            <a href="{{ $url }}"
                               class="block bg-white rounded-xl border border-gray-100 {{ $meta['hoverBorder'] }} hover:shadow-md p-5 transition-all group">
                                <h4 class="font-semibold text-gray-800 {{ $meta['groupHover'] }} mb-1 leading-snug">
                                    {!! $highlight($item->title, $q) !!}
                                </h4>
                                @if($excerpt)
                                    <p class="text-sm text-gray-500 line-clamp-2 leading-relaxed">
                                        {!! $highlight($excerpt, $q) !!}
                                    </p>
                                @endif
                                <span class="inline-flex items-center gap-1 mt-2 text-xs font-semibold text-{{ $meta['color'] }}-600 group-hover:gap-1.5 transition-all">
                                    View {{ rtrim($meta['label'], 's') }}
                                    <i class="fas fa-arrow-right text-[10px]" aria-hidden="true"></i>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</section>
@endsection

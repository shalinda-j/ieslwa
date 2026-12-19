@extends('frontend.layouts.app')

@section('title', 'Newsletter - IESL WA')

@section('content')
<section class="relative py-20 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="container-custom relative z-10">
        <div class="text-center text-white">
            <h1 class="text-4xl md:text-5xl font-display font-bold mt-2 mb-4">Newsletter</h1>
            <p class="text-xl text-white/80 max-w-3xl mx-auto">Read IESL WA newsletters in-browser. Select a year to view available editions.</p>
        </div>
    </div>
</section>

<section class="section bg-white">
    <div class="container-custom">
        @if($availableYears->count() > 0)
            {{-- Year filter --------------------------------------------------
                 Desktop (sm:+): horizontal pill strip — one click to switch year, each pill
                                 shows the count of newsletters available for that year.
                 Mobile  (<sm):  styled native dropdown that auto-submits on change.
            ------------------------------------------------------------------- --}}

            {{-- Desktop pill strip --}}
            <div class="hidden sm:block mb-10">
                <div class="flex items-center justify-center gap-2 mb-3">
                    <i class="fas fa-calendar-alt text-brand-600" aria-hidden="true"></i>
                    <span class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Browse by year</span>
                </div>

                <div role="tablist" aria-label="Newsletter year" class="flex flex-wrap justify-center gap-2 max-w-3xl mx-auto">
                    @foreach($availableYears as $year)
                        @php $isActive = $year == $selectedYear; @endphp
                        <a href="{{ route('newsletters.index', ['year' => $year]) }}"
                           role="tab"
                           aria-selected="{{ $isActive ? 'true' : 'false' }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold transition-all border
                                  {{ $isActive
                                      ? 'bg-brand-600 text-white border-brand-600 shadow-md shadow-brand-600/25'
                                      : 'bg-white text-gray-700 border-gray-200 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700' }}">
                            <span>{{ $year }}</span>
                            <span class="inline-flex items-center justify-center min-w-[1.5rem] px-1.5 h-5 rounded-full text-[10px] font-bold leading-none
                                         {{ $isActive ? 'bg-white/25 text-white' : 'bg-gray-100 text-gray-500 group-hover:bg-brand-100' }}">
                                {{ $yearCounts[$year] ?? 0 }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Mobile dropdown --}}
            <form method="GET" action="{{ route('newsletters.index') }}"
                  class="sm:hidden mb-10"
                  x-data="{ loading: false }"
                  @submit="loading = true">
                <label for="year-mobile" class="sr-only">Select year</label>
                <div class="relative">
                    <i class="fas fa-calendar-alt absolute left-4 top-1/2 -translate-y-1/2 text-brand-500 pointer-events-none" aria-hidden="true"></i>
                    <select id="year-mobile" name="year"
                            onchange="this.form.submit()"
                            class="block w-full pl-11 pr-12 py-3 text-base font-semibold text-gray-800 bg-white border border-gray-200 rounded-xl shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100 focus:outline-none transition-all"
                            style="appearance: none; -webkit-appearance: none; -moz-appearance: none;">
                        @foreach($availableYears as $year)
                            <option value="{{ $year }}" @selected($year == $selectedYear)>
                                {{ $year }} ({{ $yearCounts[$year] ?? 0 }} {{ ($yearCounts[$year] ?? 0) === 1 ? 'edition' : 'editions' }})
                            </option>
                        @endforeach
                    </select>
                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs transition-transform pointer-events-none"
                       :class="loading ? 'animate-spin' : ''" aria-hidden="true"></i>
                </div>
                <noscript>
                    <button type="submit" class="btn btn-primary w-full mt-3">View year</button>
                </noscript>
            </form>
        @endif

        @if($newsletters->count() > 0)
            <h2 class="section-title text-center mb-8">{{ $selectedYear }} Editions</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach($newsletters as $newsletter)
                    <a href="{{ route('newsletters.show', $newsletter) }}" class="card hover-lift group flex flex-col p-6 h-full">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-14 h-14 bg-brand-100 rounded-lg flex items-center justify-center group-hover:bg-brand-200 transition-colors">
                                <i class="fas fa-file-pdf text-brand-600 text-2xl" aria-hidden="true"></i>
                            </div>
                            <div class="flex-grow min-w-0">
                                <h3 class="font-display font-bold text-lg text-gray-900 group-hover:text-brand-600 leading-snug [display:-webkit-box] [-webkit-line-clamp:2] [-webkit-box-orient:vertical] overflow-hidden">
                                    {{ $newsletter->title }}
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $newsletter->month }} {{ $newsletter->year }}
                                </p>
                            </div>
                        </div>
                        @if($newsletter->description)
                            <p class="text-sm text-gray-600 mt-4 [display:-webkit-box] [-webkit-line-clamp:3] [-webkit-box-orient:vertical] overflow-hidden">{{ $newsletter->description }}</p>
                        @endif
                        <div class="mt-auto pt-4 flex items-center justify-between">
                            <span class="text-xs text-gray-400">{{ $newsletter->getFileSizeFormatted() }}</span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-brand-600 group-hover:bg-brand-700 text-white transition-colors">
                                <i class="fas fa-eye mr-1" aria-hidden="true"></i> Read
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <i class="fas fa-newspaper text-6xl text-gray-300 mb-4" aria-hidden="true"></i>
                <h3 class="font-display font-bold text-2xl text-gray-700">
                    @if($availableYears->count() === 0)
                        No Newsletters Available Yet
                    @else
                        No Newsletters for {{ $selectedYear }}
                    @endif
                </h3>
                @if($availableYears->count() > 0)
                    <p class="text-gray-500 mt-2">Try selecting a different year from the dropdown above.</p>
                @else
                    <p class="text-gray-500 mt-2">Check back soon for our latest newsletters!</p>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection

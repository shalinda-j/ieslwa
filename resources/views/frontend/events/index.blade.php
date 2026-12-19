@extends('frontend.layouts.app')

@section('title', 'Events & Programs - IESL WA')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="absolute inset-0 bg-pattern-grid opacity-10"></div>
    <div class="container-custom relative z-10">
        <div class="text-center text-white">
            <span class="text-accent-300 font-semibold text-sm uppercase tracking-wider">What's Happening</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-bold mt-2 mb-4">
                Events & Programs
            </h1>
            <p class="text-xl text-white/80 max-w-3xl mx-auto">
                Join us for engaging events, workshops, and networking opportunities
            </p>
        </div>
    </div>
</section>

<!-- Filters Section -->
<section class="bg-white border-b border-gray-100 py-6 static md:sticky md:top-[56px] z-40" aria-label="Event filters">
    <div class="container-custom">
        <form action="{{ route('events.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
                <!-- Event Category Filter -->
                <div class="relative">
                    <label for="event-category" class="sr-only">Filter by category</label>
                    <select id="event-category" name="category" onchange="this.form.submit()" aria-label="Filter events by category" class="w-full appearance-none pl-4 pr-10 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-brand-500 focus:border-transparent bg-white text-gray-700" style="background-image: none !important; appearance: none; -webkit-appearance: none; -moz-appearance: none;">
                        <option value="all">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>

                <!-- Event Timeframe Filter -->
                <div class="relative">
                    <label for="event-timeframe" class="sr-only">Filter by timeframe</label>
                    <select id="event-timeframe" name="timeframe" onchange="this.form.submit()" aria-label="Filter events by timeframe" class="w-full appearance-none pl-4 pr-10 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-brand-500 focus:border-transparent bg-white text-gray-700" style="background-image: none !important; appearance: none; -webkit-appearance: none; -moz-appearance: none;">
                        <option value="upcoming" {{ request('timeframe', 'upcoming') == 'upcoming' ? 'selected' : '' }}>Upcoming Events</option>
                        <option value="past" {{ request('timeframe') == 'past' ? 'selected' : '' }}>Past Events</option>
                        <option value="all" {{ request('timeframe') == 'all' ? 'selected' : '' }}>All Events</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>

            <!-- Search -->
            <div class="flex gap-2 w-full md:w-auto">
                <div class="relative flex-1 md:w-64">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" aria-hidden="true"></i>
                    <label for="events-search" class="sr-only">Search events</label>
                    <input id="events-search" type="search" name="search" value="{{ request('search') }}" placeholder="Search events..."
                        aria-label="Search events by keyword" class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-200 bg-white text-gray-700 focus:ring-2 focus:ring-brand-500 focus:border-transparent">
                </div>
                <button type="submit" class="btn btn-primary px-6" aria-label="Apply event filters">
                    Search
                </button>
            </div>
        </form>
        <div aria-live="polite" aria-atomic="true" class="mt-4 text-sm text-gray-500">
            <span id="results-count">Showing {{ $events->count() }} events</span>
        </div>
    </div>
</section>

<!-- Events Grid -->
<section class="section bg-gradient-to-br from-gray-50 to-white">
    <div class="container-custom">
        @if($events->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($events as $event)
            <div class="card hover-lift animate-on-scroll group">
                <div class="relative overflow-hidden h-48">
                    @if($event->featured_image)
                    <img src="{{ asset('storage/' . $event->featured_image) }}" alt="{{ $event->title }}"
                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-brand-500 to-brand-700 flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-5xl text-white/50"></i>
                    </div>
                    @endif
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 bg-brand-500 text-white text-xs font-semibold rounded-full">
                            {{ ucfirst(str_replace('_', ' ', $event->event_type)) }}
                        </span>
                    </div>
                    <div class="absolute top-4 right-4 bg-white rounded-lg p-2 shadow-lg text-center">
                        <span class="block text-2xl font-bold text-brand-600">{{ \Carbon\Carbon::parse($event->start_date)->format('d') }}</span>
                        <span class="block text-xs text-gray-500 uppercase">{{ \Carbon\Carbon::parse($event->start_date)->format('M') }}</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3 space-x-4">
                        @if($event->start_time)
                        <span class="flex items-center">
                            <i class="fas fa-clock mr-2 text-brand-500"></i>
                            {{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }}
                        </span>
                        @endif
                        @if($event->venue)
                        <span class="flex items-center">
                            <i class="fas fa-map-marker-alt mr-2 text-brand-500"></i>
                            {{ Str::limit($event->venue, 20) }}
                        </span>
                        @endif
                    </div>
                    <h3 class="font-display font-bold text-xl mb-3 group-hover:text-brand-600 transition-colors">
                        {{ $event->title }}
                    </h3>
                    <p class="text-gray-600 mb-4 line-clamp-2">
                        {{ Str::limit($event->description, 100) }}
                    </p>
                    <a href="{{ route('events.show', $event->slug) }}" class="inline-flex items-center text-brand-600 font-semibold hover:text-brand-700 transition-colors">
                        View Details
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $events->withQueryString()->links() }}
        </div>
        @else
        <div class="text-center py-16" role="status" aria-label="No events found">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6" aria-hidden="true">
                <i class="fas fa-calendar-times text-4xl text-gray-400"></i>
            </div>
            <h3 class="font-display font-bold text-2xl mb-3 text-gray-700">No Events Found</h3>
            <p class="text-gray-500 mb-6">No events match your selected filters. Try selecting "All Events" or check back later for new programs.</p>
            <a href="{{ route('events.index') }}" class="btn btn-outline mr-2">View All Events</a>
            <a href="{{ route('home') }}" class="btn btn-primary">
                Back to Home
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Past Events -->
@if(request('timeframe', 'upcoming') !== 'past' && isset($pastEvents) && $pastEvents->count() > 0)
<section class="section bg-white">
    <div class="container-custom">
        <div class="text-center mb-12 animate-on-scroll">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Archive</span>
            <h2 class="text-2xl font-display font-bold text-gray-900 mt-2 mb-4">Past Events</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($pastEvents as $event)
            <div class="card p-6 opacity-80 hover:opacity-100 transition-opacity">
                <div class="flex items-start space-x-4">
                    <div class="w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center shrink-0">
                        <span class="text-2xl font-bold text-gray-500">{{ \Carbon\Carbon::parse($event->start_date)->format('d') }}</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm text-gray-400 mb-1 font-medium">{{ \Carbon\Carbon::parse($event->start_date)->format('F Y') }}</p>
                        <h4 class="font-semibold text-gray-800 text-base leading-snug">{{ $event->title }}</h4>
                        <span class="inline-block mt-1 text-sm text-gray-500 font-medium">{{ ucfirst(str_replace('_', ' ', $event->event_type)) }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="section bg-gradient-royal relative overflow-hidden">
    <div class="absolute inset-0 bg-pattern-grid opacity-10"></div>
    <div class="container-custom text-center relative z-10">
        <div class="max-w-3xl mx-auto animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-display font-bold text-white mb-6">
                Never Miss an Event
            </h2>
            <p class="text-xl text-white/90 mb-8">
                Become a member to receive priority invitations and exclusive access to all IESL WA events
            </p>
            <a href="{{ route('membership.apply') }}" class="btn btn-secondary text-lg px-8 py-4">
                <i class="fas fa-user-plus mr-2"></i>
                Join IESL WA
            </a>
        </div>
    </div>
</section>

@endsection

@extends('frontend.layouts.app')

@section('title', $event->title . ' - IESL WA')
@section('seo_title', $event->title)
@section('seo_description', Str::limit(trim(strip_tags((string) ($event->description ?? ''))), 160))
@section('seo_keywords', 'IESL WA event, ' . $event->title . ', engineering event Perth, ' . $event->event_type)

@section('content')
{{-- Event Hero — uses brand gradient backdrop. --}}
<section class="relative py-20 md:py-28 overflow-hidden bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="absolute inset-0 bg-pattern-grid opacity-10"></div>

    <div class="container-custom relative z-10">
        <div class="max-w-4xl mx-auto text-center text-white">
            <div class="mb-4">
                <span class="px-4 py-2 bg-accent-500 text-white text-sm font-semibold rounded-full shadow-lg shadow-accent-500/20">
                    {{ ucfirst(str_replace('_', ' ', $event->event_type)) }}
                </span>
            </div>
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-display font-bold mb-4 drop-shadow-lg">
                {{ $event->title }}
            </h1>
            <div class="flex flex-wrap justify-center gap-x-6 gap-y-2 text-white/85 text-sm md:text-base">
                <span class="flex items-center">
                    <i class="fas fa-calendar-alt mr-2 text-accent-300" aria-hidden="true"></i>
                    {{ \Carbon\Carbon::parse($event->start_date)->format('l, F d, Y') }}
                </span>
                @if($event->start_time)
                <span class="flex items-center">
                    <i class="fas fa-clock mr-2 text-accent-300" aria-hidden="true"></i>
                    {{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }}@if($event->end_time) – {{ \Carbon\Carbon::parse($event->end_time)->format('g:i A') }}@endif
                </span>
                @endif
                @if($event->venue)
                <span class="flex items-center">
                    <i class="fas fa-map-marker-alt mr-2 text-accent-300" aria-hidden="true"></i>
                    {{ $event->venue }}
                </span>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Event Content -->
<section class="section bg-white">
    <div class="container-custom">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                @if($event->featured_image)
                {{-- Full flyer/poster shown uncropped: object-contain scales the whole image to fit,
                     centered on a neutral backdrop. Tall PNGs are never clipped. --}}
                <div class="mb-8 rounded-xl shadow-md border border-gray-100 bg-gray-50 flex justify-center">
                    <img src="{{ asset('storage/' . $event->featured_image) }}" alt="{{ $event->title }}"
                         class="max-w-full w-auto h-auto max-h-[80vh] object-contain rounded-xl">
                </div>
                @endif

                <div class="prose prose-lg max-w-none">
                    <h2 class="font-display font-bold text-2xl mb-4">About This Event</h2>
                    {!! nl2br(e($event->description)) !!}
                </div>

                @if($event->agenda)
                <div class="mt-8">
                    <h3 class="font-display font-bold text-xl mb-4">Event Agenda</h3>
                    <div class="bg-gray-50 rounded-xl p-6">
                        {!! nl2br(e($event->agenda)) !!}
                    </div>
                </div>
                @endif

                @if($event->speakers)
                <div class="mt-8">
                    <h3 class="font-display font-bold text-xl mb-4">Speakers</h3>
                    <div class="bg-gray-50 rounded-xl p-6">
                        {!! nl2br(e($event->speakers)) !!}
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Event Details Card -->
                <div class="card-luxury p-6 mb-6 sticky top-24">
                    <h3 class="font-display font-bold text-lg mb-4">Event Details</h3>

                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-brand-50 rounded-lg flex items-center justify-center mr-4 shrink-0">
                                <i class="fas fa-calendar text-brand-600" aria-hidden="true"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Date</p>
                                <p class="font-semibold">{{ \Carbon\Carbon::parse($event->start_date)->format('F d, Y') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-brand-50 rounded-lg flex items-center justify-center mr-4 shrink-0">
                                <i class="fas fa-clock text-brand-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Time</p>
                                <p class="font-semibold">
                                    @if($event->start_time)
                                        {{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }}@if($event->end_time) – {{ \Carbon\Carbon::parse($event->end_time)->format('g:i A') }}@endif
                                    @else
                                        To be announced
                                    @endif
                                </p>
                            </div>
                        </div>

                        @if($event->venue)
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-brand-50 rounded-lg flex items-center justify-center mr-4 shrink-0">
                                <i class="fas fa-map-marker-alt text-brand-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Location</p>
                                <p class="font-semibold">{{ $event->venue }}</p>
                            </div>
                        </div>
                        @endif

                        @if($event->registration_fee)
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-brand-50 rounded-lg flex items-center justify-center mr-4 shrink-0">
                                <i class="fas fa-ticket-alt text-brand-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Registration Fee</p>
                                <p class="font-semibold">${{ number_format($event->registration_fee, 2) }}</p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-100">
                        @if($event->registration_link)
                        <a href="{{ $event->registration_link }}" target="_blank" class="btn btn-primary w-full mb-3">
                            <i class="fas fa-ticket-alt mr-2" aria-hidden="true"></i>
                            Register Now
                        </a>
                        @endif

                        <a href="{{ route('contact') }}" class="btn btn-outline w-full">
                            <i class="fas fa-question-circle mr-2" aria-hidden="true"></i>
                            Have Questions?
                        </a>
                    </div>

                    <!-- Share -->
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <p class="text-sm text-gray-500 mb-3">Share this event</p>
                        <div class="flex space-x-3">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank"
                               class="w-10 h-10 bg-blue-600 text-white rounded-lg flex items-center justify-center hover:bg-blue-700 transition-colors">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($event->title) }}" target="_blank"
                               class="w-10 h-10 bg-sky-500 text-white rounded-lg flex items-center justify-center hover:bg-sky-600 transition-colors">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" target="_blank"
                               class="w-10 h-10 bg-blue-700 text-white rounded-lg flex items-center justify-center hover:bg-blue-800 transition-colors">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="mailto:?subject={{ urlencode($event->title) }}&body={{ urlencode(request()->url()) }}"
                               class="w-10 h-10 bg-gray-600 text-white rounded-lg flex items-center justify-center hover:bg-gray-700 transition-colors">
                                <i class="fas fa-envelope"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Events -->
@if($relatedEvents->count() > 0)
<section class="section bg-gradient-to-br from-gray-50 to-white">
    <div class="container-custom">
        <div class="text-center mb-12">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">More Events</span>
            <h2 class="section-title mt-2">Related Events</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($relatedEvents as $relEvent)
            <div class="card hover-lift group">
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <i class="fas fa-calendar-alt mr-2 text-brand-500"></i>
                        {{ \Carbon\Carbon::parse($relEvent->start_date)->format('M d, Y') }}
                    </div>
                    <h3 class="font-display font-bold text-lg mb-2 group-hover:text-brand-600 transition-colors">
                        {{ $relEvent->title }}
                    </h3>
                    <a href="{{ route('events.show', $relEvent->slug) }}" class="text-brand-600 text-sm font-semibold">
                        Learn More <i class="fas fa-arrow-right ml-1" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Back to Events -->
<section class="py-8 bg-white border-t border-gray-100">
    <div class="container-custom text-center">
        <a href="{{ route('events.index') }}" class="inline-flex items-center text-brand-600 font-semibold hover:text-brand-700">
            <i class="fas fa-arrow-left mr-2" aria-hidden="true"></i>
            Back to All Events
        </a>
    </div>
</section>

@endsection

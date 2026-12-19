@extends('frontend.layouts.app')

@section('title', 'Our History - IESL WA')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="absolute inset-0 bg-pattern-grid opacity-10"></div>
    <div class="container-custom relative z-10">
        <div class="text-center text-white">
            <span class="text-accent-300 font-semibold text-sm uppercase tracking-wider">Our Journey</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-bold mt-2 mb-4">
                Our History
            </h1>
            <p class="text-xl text-white/80 max-w-3xl mx-auto">
                Tracing the remarkable journey of IESL WA from its founding to the present day
            </p>
        </div>
    </div>
</section>

<!-- Timeline Section -->
<section class="section bg-white">
    <div class="container-custom">
        <div class="max-w-4xl mx-auto">
            @if($historyItems->isEmpty())
            <p class="text-center text-gray-400 py-12">No history items available yet.</p>
            @else
            <div class="relative">
                <!-- Timeline Line -->
                <div class="absolute left-0 md:left-1/2 transform md:-translate-x-1/2 h-full w-1 bg-brand-200"></div>

                @foreach($historyItems as $index => $item)
                @php $isLeft = ($index % 2 === 0); @endphp

                <div class="relative flex flex-col md:flex-row items-center {{ $loop->last ? '' : 'mb-12' }} animate-on-scroll">

                    @if($isLeft)
                    {{-- LEFT side content --}}
                    <div class="flex-1 md:pr-12 md:text-right mb-4 md:mb-0">
                        <span class="text-brand-600 font-semibold">{{ $item->year_label }}</span>
                        <h3 class="font-display font-bold text-xl mt-1 mb-2">{{ $item->title }}</h3>
                        @if($item->description)
                        <p class="text-gray-600">{{ $item->description }}</p>
                        @endif
                        @if($item->getImageUrl())
                        <img src="{{ $item->getImageUrl() }}" alt="{{ $item->title }}"
                             class="mt-3 rounded-xl w-full max-w-xs ml-auto object-cover shadow-sm" loading="lazy">
                        @endif
                    </div>
                    {{-- Icon node --}}
                    <div class="z-10 flex items-center justify-center w-12 h-12 {{ $item->getNodeColorClass() }} rounded-full border-4 border-white shadow-lg flex-shrink-0">
                        <i class="fas {{ $item->icon }} text-white" aria-hidden="true"></i>
                    </div>
                    <div class="flex-1 md:pl-12"></div>

                    @else
                    {{-- RIGHT side content --}}
                    <div class="flex-1 md:pr-12 md:text-right order-1 md:order-1"></div>
                    {{-- Icon node --}}
                    <div class="z-10 flex items-center justify-center w-12 h-12 {{ $item->getNodeColorClass() }} rounded-full border-4 border-white shadow-lg order-2 md:order-2 flex-shrink-0">
                        <i class="fas {{ $item->icon }} text-white" aria-hidden="true"></i>
                    </div>
                    <div class="flex-1 md:pl-12 order-3 md:order-3 mb-4 md:mb-0">
                        <span class="text-brand-600 font-semibold">{{ $item->year_label }}</span>
                        <h3 class="font-display font-bold text-xl mt-1 mb-2">{{ $item->title }}</h3>
                        @if($item->description)
                        <p class="text-gray-600">{{ $item->description }}</p>
                        @endif
                        @if($item->getImageUrl())
                        <img src="{{ $item->getImageUrl() }}" alt="{{ $item->title }}"
                             class="mt-3 rounded-xl w-full max-w-xs object-cover shadow-sm" loading="lazy">
                        @endif
                    </div>
                    @endif

                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</section>

<!-- Legacy Section -->
<section class="section bg-gradient-to-br from-gray-50 to-white">
    <div class="container-custom">
        <div class="text-center mb-12 animate-on-scroll">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Our Legacy</span>
            <h2 class="section-title mt-2 mb-4">{{ $page->title ?? 'Building on Strong Foundations' }}</h2>
        </div>

        <div class="prose prose-lg max-w-4xl mx-auto">
             @if(isset($page) && $page->content)
                {!! \App\Support\RichTextSanitizer::clean($page->content) !!}
            @else
                <p>Content coming soon...</p>
            @endif
        </div>

        @if($valueCards->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
            @foreach($valueCards as $card)
            <div class="card-luxury p-8 text-center animate-on-scroll">
                <div class="w-16 h-16 bg-gradient-to-br {{ $card->getGradientClass() }} rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas {{ $card->icon }} text-2xl text-white" aria-hidden="true"></i>
                </div>
                <h3 class="font-display font-bold text-xl mb-3">{{ $card->title }}</h3>
                @if($card->description)
                <p class="text-gray-600">{{ $card->description }}</p>
                @endif
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="section bg-gradient-royal relative overflow-hidden">
    <div class="absolute inset-0 bg-pattern-grid opacity-10"></div>
    <div class="container-custom text-center relative z-10">
        <div class="max-w-3xl mx-auto animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-display font-bold text-white mb-6">
                Write the Next Chapter With Us
            </h2>
            <p class="text-xl text-white/90 mb-8">
                Be part of our continuing story of excellence and innovation
            </p>
            <a href="{{ route('membership.apply') }}" class="btn btn-secondary text-lg px-8 py-4">
                <i class="fas fa-user-plus mr-2"></i>
                Join IESL WA
            </a>
        </div>
    </div>
</section>
@endsection

@extends('frontend.layouts.app')

@section('title', 'About Us - IESL WA')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="absolute inset-0 bg-pattern-grid opacity-10"></div>
    <div class="container-custom relative z-10">
        <div class="text-center text-white">
            <span class="text-accent-300 font-semibold text-sm uppercase tracking-wider">About Us</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-bold mt-2 mb-4">
                {!! \App\Support\RichTextSanitizer::clean($aboutSettings['about_hero_title'] ?? 'Institution of Engineers,<br>Sri Lanka - WA Chapter') !!}
            </h1>
            <p class="text-xl text-white/80 max-w-3xl mx-auto">
                {{ $aboutSettings['about_hero_subtitle'] ?? 'Empowering engineers, fostering innovation, and building a stronger professional community in Western Australia' }}
            </p>
        </div>
    </div>
</section>

<!-- Mission & Vision Overview -->
<section class="section bg-white">
    <div class="container-custom">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="animate-on-scroll">
                <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Who We Are</span>
                <h2 class="section-title mt-2 mb-6">
                    {!! \App\Support\RichTextSanitizer::clean($aboutSettings['about_intro_title'] ?? 'A Premier Professional<br><span class="text-gray-900">Engineering Body</span>') !!}
                </h2>
                <p class="text-gray-600 text-lg leading-relaxed mb-6">
                    {{ $aboutSettings['about_intro_body_1'] ?? 'The Institution of Engineers, Sri Lanka (IESL) is the national professional body for engineers in Sri Lanka, established in 1906. Our Western Australia Chapter represents the vibrant community of Sri Lankan engineers residing in Western Australia.' }}
                </p>
                <p class="text-gray-600 text-lg leading-relaxed mb-8">
                    {{ $aboutSettings['about_intro_body_2'] ?? 'We are committed to maintaining the highest standards of professional practice, promoting continuous professional development, and fostering collaboration among engineers.' }}
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('about.mission') }}" class="btn btn-primary">
                        Our Mission & Vision
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    <a href="{{ route('about.history') }}" class="btn btn-outline hover:bg-brand-900/50">
                        Our History
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-6 animate-on-scroll">
                @if(($stats ?? collect())->count() > 0)
                    @foreach($stats as $stat)
                    <div class="card-luxury p-6 text-center">
                        <div class="w-16 h-16 bg-gradient-to-br {{ $stat->getGradientClass() }} rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas {{ $stat->icon }} text-2xl text-white"></i>
                        </div>
                        <h3 class="text-3xl font-display font-bold text-gray-900 mb-2">{{ $stat->value }}</h3>
                        <p class="text-gray-600 text-sm">{{ $stat->label }}</p>
                    </div>
                    @endforeach
                @else
                    <div class="card-luxury p-6 text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-brand-500 to-brand-700 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-users text-2xl text-white"></i>
                        </div>
                        <h3 class="text-3xl font-display font-bold text-gray-900 mb-2">500+</h3>
                        <p class="text-gray-600 text-sm">Active Members</p>
                    </div>
                    <div class="card-luxury p-6 text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-luxury-emerald to-luxury-teal rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-calendar-check text-2xl text-white"></i>
                        </div>
                        <h3 class="text-3xl font-display font-bold text-gray-900 mb-2">100+</h3>
                        <p class="text-gray-600 text-sm">Events Hosted</p>
                    </div>
                    <div class="card-luxury p-6 text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-luxury-pink to-luxury-purple rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-award text-2xl text-white"></i>
                        </div>
                        <h3 class="text-3xl font-display font-bold text-gray-900 mb-2">25+</h3>
                        <p class="text-gray-600 text-sm">Years of Excellence</p>
                    </div>
                    <div class="card-luxury p-6 text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-accent-500 to-accent-700 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-globe text-2xl text-white"></i>
                        </div>
                        <h3 class="text-3xl font-display font-bold text-gray-900 mb-2">Global</h3>
                        <p class="text-gray-600 text-sm">Network Reach</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
@if(($values ?? collect())->count() > 0)
<section class="section bg-gradient-to-br from-gray-50 to-white">
    <div class="container-custom">
        <div class="text-center mb-12 animate-on-scroll">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Our Foundation</span>
            <h2 class="section-title mt-2 mb-4">Core Values</h2>
            <p class="section-subtitle max-w-2xl mx-auto">
                The principles that guide our actions and define our commitment to excellence
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($values as $value)
            <div class="card-luxury p-8 text-center hover-lift animate-on-scroll">
                <div class="w-20 h-20 bg-gradient-to-br {{ $value->getGradientClass() }} rounded-3xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas {{ $value->icon }} text-3xl text-white"></i>
                </div>
                <h3 class="font-display font-bold text-xl mb-3">{{ $value->title }}</h3>
                @if($value->description)
                <p class="text-gray-600 text-sm leading-relaxed">
                    {{ $value->description }}
                </p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- What We Do -->
@if(($activities ?? collect())->count() > 0)
<section class="section bg-white">
    <div class="container-custom">
        <div class="text-center mb-12 animate-on-scroll">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Our Activities</span>
            <h2 class="section-title mt-2 mb-4">What We Do</h2>
            <p class="section-subtitle max-w-2xl mx-auto">
                Comprehensive programs and initiatives to support the engineering community
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($activities as $activity)
            <div class="card hover-lift animate-on-scroll group">
                <div class="p-8">
                    <div class="w-14 h-14 bg-gradient-to-br {{ $activity->getGradientClass() }} rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas {{ $activity->icon }} text-2xl text-white"></i>
                    </div>
                    <h3 class="font-display font-bold text-xl mb-3">{{ $activity->title }}</h3>
                    @if($activity->description)
                    <p class="text-gray-600 leading-relaxed">
                        {{ $activity->description }}
                    </p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Resources & Downloads -->
@if(($documents ?? collect())->count() > 0)
<section class="section bg-gradient-to-br from-gray-50 to-white">
    <div class="container-custom">
        <div class="text-center mb-12 animate-on-scroll">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Resources</span>
            <h2 class="section-title mt-2 mb-4">Important Documents</h2>
            <p class="section-subtitle max-w-2xl mx-auto">
                Download official IESL WA documents and resources
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($documents as $doc)
            <a href="{{ $doc->getUrl() }}" target="{{ $doc->link_url ? '_self' : '_blank' }}" class="card hover-lift animate-on-scroll group p-6 flex items-center">
                <div class="w-14 h-14 bg-gradient-to-br {{ $doc->getGradientClass() }} rounded-xl flex items-center justify-center mr-4 shrink-0 group-hover:scale-110 transition-transform">
                    <i class="fas {{ $doc->icon }} text-2xl text-white"></i>
                </div>
                <div>
                    <h3 class="font-display font-bold text-lg group-hover:text-brand-600 transition-colors">{{ $doc->title }}</h3>
                    @if($doc->subtitle)
                    <p class="text-gray-500 text-sm">{{ $doc->subtitle }}</p>
                    @endif
                </div>
            </a>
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
                Join Our Engineering Community
            </h2>
            <p class="text-xl text-white/90 mb-8">
                Become part of a network of professionals dedicated to excellence in engineering
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('membership.apply') }}" class="btn btn-secondary text-lg px-8 py-4">
                    <i class="fas fa-user-plus mr-2"></i>
                    Apply for Membership
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline border-white text-white hover:bg-white hover:text-brand-600 text-lg px-8 py-4">
                    <i class="fas fa-envelope mr-2"></i>
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

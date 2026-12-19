@extends('frontend.layouts.app')

@section('title', 'Our Committees - IESL WA')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="absolute inset-0 bg-pattern-grid opacity-10"></div>
    <div class="container-custom relative z-10">
        <div class="text-center text-white">
            <span class="text-accent-300 font-semibold text-sm uppercase tracking-wider">{{ $headings['committee_hero_badge'] ?? 'Leadership' }}</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-bold mt-2 mb-4">
                {{ $headings['committee_hero_title'] ?? 'Our Committees' }}
            </h1>
            <p class="text-xl text-white/80 max-w-3xl mx-auto">
                {{ $headings['committee_hero_subtitle'] ?? 'Meet the dedicated team leading IESL WA towards excellence' }}
            </p>
        </div>
    </div>
</section>

<!-- Committee Team Photo -->
<section class="section bg-white pb-0">
    <div class="container-custom">
        <div class="text-center mb-8 animate-on-scroll">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">{{ $headings['committee_team_badge'] ?? 'Our Team' }}</span>
            <h2 class="section-title mt-2 mb-4">{{ $headings['committee_team_title'] ?? 'IESL WA Committee 2024-2025' }}</h2>
        </div>
        <div class="rounded-2xl overflow-hidden shadow-2xl border border-gray-100 animate-on-scroll">
            <img src="{{ !empty($headings['committee_team_image']) ? asset('storage/' . $headings['committee_team_image']) : asset('storage/committee/committee 2024-25.jpg') }}"
                 alt="{{ $headings['committee_team_title'] ?? 'IESL WA Committee 2024-2025' }}"
                 class="w-full h-auto object-cover">
        </div>
    </div>
</section>

<!-- Executive Committee -->
<section class="section bg-white">
    <div class="container-custom">
        <div class="text-center mb-12 animate-on-scroll">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">{{ $headings['committee_exec_badge'] ?? 'Leadership Team' }}</span>
            <h2 class="section-title mt-2 mb-4">{{ $headings['committee_exec_title'] ?? 'Executive Committee 2024/2025' }}</h2>
            <p class="section-subtitle max-w-2xl mx-auto">
                {{ $headings['committee_exec_subtitle'] ?? "Our elected leaders guiding the chapter's strategic direction" }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($executive ?? [] as $member)
            <div class="card-luxury p-6 text-center hover-lift animate-on-scroll">
                @if($member->image)
                <div class="w-24 h-24 mx-auto mb-4 overflow-hidden rounded-full border-2 border-brand-200 shadow-md">
                    <img src="{{ asset('storage/' . $member->image) }}"
                         alt="{{ $member->name }}"
                         class="w-full h-full object-cover">
                </div>
                @else
                <div class="w-24 h-24 bg-gradient-to-br from-brand-500 to-brand-700 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user text-4xl text-white"></i>
                </div>
                @endif
                <h3 class="font-display font-bold text-lg mb-1">{{ $member->name }}</h3>
                <p class="text-brand-600 font-semibold text-sm mb-2">{{ $member->role }}</p>
                @if($member->bio)
                <p class="text-gray-500 text-xs mb-4">{{ $member->bio }}</p>
                @endif
                <div class="flex justify-center space-x-3">
                    @if($member->linkedin)
                    <a href="{{ $member->linkedin }}" target="_blank" rel="noopener" class="text-gray-400 hover:text-brand-600 transition-colors">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    @endif
                    @if($member->email)
                    <a href="mailto:{{ $member->email }}" class="text-gray-400 hover:text-brand-600 transition-colors">
                        <i class="fas fa-envelope"></i>
                    </a>
                    @endif
                </div>
            </div>
            @empty
            <!-- Default placeholders when no data -->
            <div class="card-luxury p-6 text-center hover-lift animate-on-scroll">
                <div class="w-24 h-24 bg-gradient-to-br from-brand-500 to-brand-700 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user text-4xl text-white"></i>
                </div>
                <h3 class="font-display font-bold text-lg mb-1">Position Available</h3>
                <p class="text-brand-600 font-semibold text-sm mb-2">President</p>
                <p class="text-gray-500 text-xs mb-4">&nbsp;</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Sub-Committees -->
@if(($subCommittees ?? collect())->count() > 0)
<section class="section bg-gradient-to-br from-gray-50 to-white">
    <div class="container-custom">
        <div class="text-center mb-12 animate-on-scroll">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">{{ $headings['committee_sub_badge'] ?? 'Working Groups' }}</span>
            <h2 class="section-title mt-2 mb-4">{{ $headings['committee_sub_title'] ?? 'Sub-Committees' }}</h2>
            <p class="section-subtitle max-w-2xl mx-auto">
                {{ $headings['committee_sub_subtitle'] ?? 'Specialized teams driving our programs and initiatives' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($subCommittees as $sub)
            <div class="card hover-lift animate-on-scroll">
                <div class="p-8">
                    <div class="w-16 h-16 bg-gradient-to-br {{ $sub->getGradientClass() }} rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas {{ $sub->icon }} text-2xl text-white" aria-hidden="true"></i>
                    </div>
                    <h3 class="font-display font-bold text-xl mb-3">{{ $sub->name }}</h3>
                    @if($sub->description)
                    <p class="text-gray-600 mb-4">{{ $sub->description }}</p>
                    @endif
                    @if($sub->chair_name)
                    <p class="text-sm text-gray-500">
                        <strong class="text-gray-700">Chair:</strong> {{ $sub->chair_name }}
                    </p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Join Committee CTA -->
<section class="section bg-gradient-royal relative overflow-hidden">
    <div class="absolute inset-0 bg-pattern-grid opacity-10"></div>
    <div class="container-custom text-center relative z-10">
        <div class="max-w-3xl mx-auto animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-display font-bold text-white mb-6">
                {{ $headings['committee_cta_title'] ?? 'Interested in Volunteering?' }}
            </h2>
            <p class="text-xl text-white/90 mb-8">
                {{ $headings['committee_cta_subtitle'] ?? "We're always looking for dedicated members to join our committees and contribute to IESL WA's success" }}
            </p>
            <a href="{{ route('contact') }}" class="btn btn-secondary text-lg px-8 py-4">
                <i class="fas fa-hand-paper mr-2"></i>
                Express Your Interest
            </a>
        </div>
    </div>
</section>
@endsection

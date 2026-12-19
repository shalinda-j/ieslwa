@extends('frontend.layouts.app')

@section('title', 'Our Sponsors - IESL WA')
@section('seo_description', 'The organisations that proudly support the Institution of Engineers Sri Lanka, Western Australia Chapter.')

@php
    use App\Models\Sponsor;

    // Resolve the CTA target: an explicit admin link, otherwise the Contact page.
    $ctaLink = trim((string) ($pageSettings['sponsors_cta_link'] ?? ''));
    if ($ctaLink === '') {
        $ctaLink = route('contact');
    }

    // Split the headline (Principal) tier from the rest. groupBy() yields an
    // Eloquent collection (which rejects ->except()), so coerce to a plain one.
    $principal      = $sponsors->get('principal', collect());
    $remainingTiers = collect($sponsors->all())->except('principal');

    // Frosted-glass card on the light theme (the "glass look", default palette).
    $glass = 'bg-white/70 backdrop-blur-md border border-white/60 ring-1 ring-gray-900/5 shadow-lg';
@endphp

@section('content')
@once
<style>
    .sponsor-card { transition: transform .3s ease, box-shadow .3s ease; }
    .sponsor-card:hover { transform: translateY(-4px); }
    .sponsor-logo { transition: transform .3s ease; }
    .sponsor-card:hover .sponsor-logo { transform: scale(1.05); }
    @media (prefers-reduced-motion: reduce) {
        .sponsor-card, .sponsor-logo { transition: none; }
        .sponsor-card:hover { transform: none; }
        .sponsor-card:hover .sponsor-logo { transform: none; }
    }
</style>
@endonce

<!-- ════════════════════════════════════════════════════
     HERO (standard brand header)
════════════════════════════════════════════════════ -->
<section class="relative overflow-hidden py-20 md:py-28 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="absolute inset-0 bg-pattern-grid opacity-10" aria-hidden="true"></div>
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-accent-500/15 rounded-full blur-3xl" aria-hidden="true"></div>
    <div class="absolute -bottom-32 -left-24 w-96 h-96 bg-brand-500/15 rounded-full blur-3xl" aria-hidden="true"></div>
    <div class="container-custom relative z-10">
        <div class="max-w-3xl mx-auto text-center text-white animate-on-scroll">
            <h1 class="text-4xl md:text-5xl font-display font-bold leading-[1.1] mb-5">
                {{ $pageSettings['sponsors_hero_title'] ?? 'Our Sponsors' }}
            </h1>
            <p class="text-lg text-white/80 leading-relaxed max-w-2xl mx-auto">
                {{ $pageSettings['sponsors_hero_subtitle'] ?? '' }}
            </p>
            <div class="mx-auto mt-7 h-1 w-24 rounded-full bg-gradient-to-r from-transparent via-accent-400 to-transparent"></div>
        </div>
    </div>
</section>

<!-- ════════════════════════════════════════════════════
     SHOWCASE (default light theme + glass cards)
════════════════════════════════════════════════════ -->
<section class="section section-alt relative overflow-hidden">
    <div class="absolute inset-0 bg-pattern-grid opacity-[0.4]" aria-hidden="true"></div>
    <div class="absolute -top-24 right-0 w-80 h-80 bg-accent-400/10 rounded-full blur-3xl" aria-hidden="true"></div>
    <div class="absolute bottom-0 -left-24 w-80 h-80 bg-brand-400/10 rounded-full blur-3xl" aria-hidden="true"></div>

    <div class="container-custom relative z-10">

        @if($sponsors->isEmpty())
            {{-- ── Empty state ── --}}
            <div class="max-w-xl mx-auto text-center text-gray-500 animate-on-scroll">
                <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-white shadow-sm border border-gray-100 flex items-center justify-center">
                    <i class="fas fa-handshake text-3xl text-gray-300" aria-hidden="true"></i>
                </div>
                <p class="text-lg">Our sponsor showcase is being updated. Please check back shortly.</p>
            </div>
        @else

            {{-- ════ PRINCIPAL SPONSOR — centered main feature ════ --}}
            @if($principal->isNotEmpty())
            <div class="max-w-4xl mx-auto mb-16 md:mb-24 animate-on-scroll">
                @include('frontend.sponsors.partials.tier-pill', ['tier' => 'principal'])

                <div class="space-y-6 mt-9">
                    @foreach($principal as $sponsor)
                    @php $isLink = ! empty($sponsor->website_url); @endphp
                    <{{ $isLink ? 'a' : 'div' }}
                        @if($isLink) href="{{ $sponsor->website_url }}" target="_blank" rel="noopener noreferrer sponsored" aria-label="Visit {{ $sponsor->name }} (opens in new tab)" @endif
                        class="sponsor-card group block rounded-3xl bg-white/75 backdrop-blur-md border border-accent-200 ring-1 ring-accent-100 shadow-xl hover:shadow-2xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400 p-8 md:p-12">
                        <div class="flex flex-col items-center text-center">
                            {{-- "Principal Sponsor" label --}}
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 mb-6 rounded-full bg-accent-100 text-accent-800 text-[11px] font-bold uppercase tracking-wider">
                                <i class="fas fa-star" aria-hidden="true"></i> Principal Sponsor
                            </span>
                            {{-- Logo — centered, on top --}}
                            <div class="w-full max-w-sm h-40 md:h-48 rounded-2xl bg-white flex items-center justify-center p-6 shadow-inner">
                                @if($sponsor->hasLogo())
                                <img src="{{ $sponsor->getLogoUrl() }}" alt="{{ $sponsor->name }} logo"
                                     loading="lazy" decoding="async"
                                     class="sponsor-logo max-h-full w-auto max-w-full object-contain">
                                @else
                                <i class="fas fa-star text-6xl {{ Sponsor::tierStar('principal') }}" aria-hidden="true"></i>
                                @endif
                            </div>
                            {{-- Name — below the logo --}}
                            <h3 class="text-2xl md:text-3xl font-display font-bold text-gray-900 mt-6">{{ $sponsor->name }}</h3>
                            @if($sponsor->description)
                            <p class="text-gray-600 leading-relaxed max-w-2xl mx-auto mt-3">{{ $sponsor->description }}</p>
                            @endif
                        </div>
                    </{{ $isLink ? 'a' : 'div' }}>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- ════ REMAINING TIERS — centered ════ --}}
            @foreach($remainingTiers as $tier => $tierSponsors)
            <div class="max-w-6xl mx-auto mb-14 md:mb-20 animate-on-scroll">
                @include('frontend.sponsors.partials.tier-pill', ['tier' => $tier])

                <div class="mt-9 grid {{ Sponsor::tierGrid($tier) }} gap-4 md:gap-5 justify-items-stretch">
                    @foreach($tierSponsors as $sponsor)
                    @php $isLink = ! empty($sponsor->website_url); @endphp
                    <{{ $isLink ? 'a' : 'div' }}
                        @if($isLink) href="{{ $sponsor->website_url }}" target="_blank" rel="noopener noreferrer sponsored" aria-label="Visit {{ $sponsor->name }} (opens in new tab)" @endif
                        class="sponsor-card group flex flex-col rounded-2xl {{ $glass }} hover:shadow-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400 p-4 md:p-5">
                        <div class="w-full h-20 md:h-24 rounded-xl bg-white flex items-center justify-center p-3 mb-3 shadow-inner">
                            @if($sponsor->hasLogo())
                            <img src="{{ $sponsor->getLogoUrl() }}" alt="{{ $sponsor->name }} logo"
                                 loading="lazy" decoding="async"
                                 class="sponsor-logo max-h-full w-auto max-w-full object-contain">
                            @else
                            <i class="fas fa-star text-3xl md:text-4xl {{ Sponsor::tierStar($tier) }}" aria-hidden="true"></i>
                            @endif
                        </div>
                        <span class="text-sm font-semibold text-gray-700 text-center leading-snug line-clamp-2">{{ $sponsor->name }}</span>
                    </{{ $isLink ? 'a' : 'div' }}>
                    @endforeach
                </div>
            </div>
            @endforeach

        @endif

        {{-- ════ BECOME A SPONSOR — centered CTA ════ --}}
        <div class="max-w-4xl mx-auto mt-4 animate-on-scroll">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-800 to-brand-900 shadow-2xl px-6 py-12 md:px-14 md:py-16 text-center">
                <div class="absolute inset-0 bg-pattern-grid opacity-10" aria-hidden="true"></div>
                <div class="absolute -top-16 -right-16 w-64 h-64 bg-accent-500/15 rounded-full blur-3xl" aria-hidden="true"></div>
                <div class="relative z-10 max-w-2xl mx-auto">
                    <h2 class="text-2xl md:text-3xl font-display font-bold text-white mb-3">
                        {{ $pageSettings['sponsors_cta_title'] ?? 'Become a Sponsor' }}
                    </h2>
                    <p class="text-white/80 leading-relaxed mb-8">
                        {{ $pageSettings['sponsors_cta_subtitle'] ?? '' }}
                    </p>
                    <a href="{{ $ctaLink }}"
                       class="inline-flex items-center gap-2 px-8 py-4 bg-accent-500 hover:bg-accent-400 text-brand-950 font-bold rounded-xl hover:-translate-y-0.5 transition-all duration-300 shadow-lg shadow-accent-500/20">
                        <i class="fas fa-paper-plane" aria-hidden="true"></i>
                        {{ $pageSettings['sponsors_cta_button'] ?? 'Get in touch' }}
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

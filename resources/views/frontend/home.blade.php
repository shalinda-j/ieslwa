@extends('frontend.layouts.app')

@section('title', 'Home — ' . ($siteSettings['site_name'] ?? 'IESL WA'))

@push('styles')
<style>
    /* DO NOT add `transform: translate3d(0,0,0) !important` to the fade slides.
       Swiper's fade effect gives each slide its OWN inline transform
       (translate3d(-N * slideWidth, 0, 0)) to STACK every slide at x=0 so opacity
       can cross-fade them. An !important override here zeroes those inline
       transforms, which leaves every slide except the first sitting at its
       horizontal flex position — off-screen, clipped by the carousel's
       overflow:hidden. The result was a hero where only slide 1 ever appeared
       and slides 2+ showed blank/dark (the container bg). Let Swiper own the
       transforms. */

    /* ── Hero slide images: never crop baked-in logos / text ──
       object-fit:cover fills the slide; object-position:center keeps the focal
       point centered even when an off-ratio photo is uploaded (Tailwind's
       `object-cover` sets fit only, not position, so the centre was drifting on
       the newer slides). The dark brand placeholder shows behind the image
       while the ~5MB file decodes so there is no white flash and the overlay
       text stays readable. */
    .heroSwiper .swiper-slide img {
        object-fit: cover !important;
        object-position: center center;
        background-color: #0f172a; /* brand-900 */
    }

    /* Opaque dark STAGE behind the slides. During a fade cross-fade both the
       outgoing and incoming slides sit around 0.5 opacity at the midpoint, so
       roughly 25% of whatever is BEHIND them shows through. Without this rule
       the white page background flashes through on every transition (and an
       incoming slide whose image hasn't decoded yet shows white, not dark).
       The dark stage matches the photos + gradient overlay, so the blend reads
       as a smooth fade instead of a white flash. */
    .heroSwiper {
        background-color: #0f172a; /* brand-900 */
    }

    /* ── Hero nav buttons: circular frosted-glass pill ── */
    .heroSwiper .swiper-button-next,
    .heroSwiper .swiper-button-prev {
        width: 44px !important;
        height: 44px !important;
        background: rgba(15, 23, 42, 0.45) !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        border-radius: 9999px !important;
        color: #ffffff !important;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        z-index: 20 !important;
        pointer-events: auto !important;
        cursor: pointer !important;
    }
    @media (min-width: 768px) {
        .heroSwiper .swiper-button-next,
        .heroSwiper .swiper-button-prev {
            width: 54px !important;
            height: 54px !important;
        }
    }
    .heroSwiper .swiper-button-next:hover,
    .heroSwiper .swiper-button-prev:hover {
        background: #d97706 !important;
        border-color: #d97706 !important;
        color: #ffffff !important;
        box-shadow: 0 0 20px rgba(217, 119, 6, 0.5);
        transform: scale(1.05);
    }

    /* Swiper 12 injects a <svg class="swiper-navigation-icon"> into the DOM.
       Hide it — we use our own FA chevron icons instead. */
    .heroSwiper .swiper-navigation-icon {
        display: none !important;
    }

    /* Also neutralise the legacy ::after pseudo-element (older Swiper builds) */
    .heroSwiper .swiper-button-next::after,
    .heroSwiper .swiper-button-prev::after {
        display: none !important;
        content: none !important;
    }

    /* Keep the FA icon centred and correctly sized */
    .heroSwiper .swiper-button-next i,
    .heroSwiper .swiper-button-prev i {
        font-size: 14px;
        line-height: 1;
        pointer-events: none;
    }
    @media (min-width: 768px) {
        .heroSwiper .swiper-button-next i,
        .heroSwiper .swiper-button-prev i {
            font-size: 16px;
        }
    }

    /* Dim the button when Swiper marks it as disabled */
    .heroSwiper .swiper-button-disabled {
        opacity: 0.35 !important;
        cursor: not-allowed !important;
    }

    /* Phones: hide the prev/next arrows — at <640px they overlapped the centred
       hero text. Touch users swipe, and autoplay keeps rotating. Pull the arrows
       a little tighter to the edge on the tablet range so they clear the text. */
    @media (max-width: 639px) {
        .heroSwiper .swiper-button-next,
        .heroSwiper .swiper-button-prev {
            display: none !important;
        }
    }
    @media (min-width: 640px) and (max-width: 1023px) {
        .heroSwiper .swiper-button-prev { left: 6px !important; }
        .heroSwiper .swiper-button-next { right: 6px !important; }
    }

    /* Very small phones (≤360px): trim hero content so it never exceeds the slide height */
    @media (max-width: 360px) {
        .heroSwiper h1 { font-size: 1.5rem !important; line-height: 1.2 !important; }
        .heroSwiper .swiper-slide p { font-size: 0.9rem !important; line-height: 1.35 !important; }
        .heroSwiper .swiper-slide .mt-8 { margin-top: 1rem !important; }
    }
</style>
@endpush

@section('content')

{{-- ════════════════════════════════════════════════════
     HERO CAROUSEL
════════════════════════════════════════════════════ --}}
<div class="relative">
    <div class="swiper heroSwiper overflow-hidden h-[60vh] min-h-[400px] md:h-[70vh] md:min-h-[500px] lg:h-[75vh] lg:min-h-[520px] lg:max-h-[600px] xl:h-[80vh] xl:max-h-[680px]"
         role="region"
         aria-label="Featured highlights"
         aria-roledescription="carousel">
        <div class="swiper-wrapper">
            @forelse($carouselSlides ?? [] as $index => $slide)
            <div class="swiper-slide relative" role="group" aria-roledescription="slide" aria-label="Slide {{ $index + 1 }} of {{ $carouselSlides->count() }}">
                {{-- Background Image --}}
                @if($slide->image_path)
                @php
                    $path = $slide->image_path;
                    if (Str::startsWith($path, ['http://', 'https://'])) {
                        $imgUrl = $path;
                    } elseif (Str::startsWith($path, '/')) {
                        // absolute path under public/ (e.g., "/images/carousel/slide1.jpg")
                        $imgUrl = asset(ltrim($path, '/'));
                    } else {
                        // relative path stored by file upload via store('carousel','public') — lives under /storage/
                        $imgUrl = asset('storage/' . $path);
                    }
                @endphp
                <picture>
                    <img src="{{ $imgUrl }}"
                         alt="{{ $slide->title }}"
                         width="1920"
                         height="900"
                         decoding="async"
                         {{-- All hero slides are above-the-fold and needed within seconds (autoplay
                              advances every 4.5s). Lazy-loading them caused an incoming slide's image
                              to still be mid-download when it faded in -> white flash. Load them all
                              eagerly; only the first gets fetchpriority="high" so it wins the race. --}}
                         loading="eager"
                         @if($index === 0) fetchpriority="high" @endif
                         class="absolute inset-0 w-full h-full object-cover">
                </picture>
                @else
                <div class="absolute inset-0 bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800"
                     role="img"
                     aria-label="{{ $slide->title }}"></div>
                @endif

                {{-- Overlay gradient --}}
                <div class="carousel-gradient" style="opacity: {{ $slide->opacity / 100 }}"></div>

                {{-- Content --}}
                <div class="absolute inset-0 flex items-center justify-center px-6 sm:px-20 md:px-24 lg:px-28">
                    <div class="container-custom text-center text-white">
                        <div class="max-w-3xl mx-auto">
                            @if($slide->subtitle)
                            <p class="text-accent-400 text-sm sm:text-base font-semibold uppercase tracking-widest mb-4 animate-fade-up" style="animation-delay:0.05s">
                                {{ $slide->subtitle }}
                            </p>
                            @endif
                            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-display font-bold text-white drop-shadow-lg leading-tight animate-fade-up" style="animation-delay:0.15s">
                                {{ $slide->title }}
                            </h1>
                            @if($slide->description)
                            <p class="text-lg sm:text-xl text-white/90 mt-4 max-w-2xl mx-auto animate-fade-up" style="animation-delay:0.25s">
                                {{ $slide->description }}
                            </p>
                            @endif
                            <div class="flex flex-col sm:flex-row gap-3 mt-8 justify-center animate-fade-up" style="animation-delay:0.35s">
                                @if($slide->button_text && $slide->button_link)
                                <a href="{{ $slide->button_link }}"
                                   class="inline-flex items-center justify-center bg-accent-500 hover:bg-accent-600 text-white font-bold px-8 py-4 rounded-xl shadow-xl shadow-accent-500/30 transition-all hover:-translate-y-0.5 hover:shadow-accent-500/50 text-base focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none">
                                    {{ $slide->button_text }}
                                    <i class="fas fa-arrow-right ml-2.5 text-sm" aria-hidden="true"></i>
                                </a>
                                @endif
                                @if($slide->button_text_secondary && $slide->button_link_secondary)
                                <a href="{{ $slide->button_link_secondary }}"
                                   class="inline-flex items-center justify-center border-2 border-white/40 hover:border-white text-white font-bold px-8 py-4 rounded-xl backdrop-blur-sm hover:bg-white/10 transition-all hover:-translate-y-0.5 text-base focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none">
                                    {{ $slide->button_text_secondary }}
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @empty
            {{-- Default slide --}}
            <div class="swiper-slide relative" role="group" aria-roledescription="slide" aria-label="Welcome slide">
                <div class="absolute inset-0 bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800"></div>
                <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;" aria-hidden="true"></div>
                <div class="absolute inset-0 flex items-center justify-center px-6 sm:px-20 md:px-24 lg:px-28">
                    <div class="container-custom text-center text-white">
                        <div class="max-w-3xl mx-auto">
                            <p class="text-accent-400 text-sm font-semibold uppercase tracking-widest mb-4">
                                Western Australia Chapter
                            </p>
                            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-display font-bold text-white drop-shadow-lg leading-tight">
                                {{ $siteSettings['home_welcome_title'] ?? 'Welcome to IESL WA' }}
                            </h1>
                            <p class="text-lg sm:text-xl text-white/90 mt-4 max-w-2xl mx-auto">
                                {{ $siteSettings['home_welcome_desc'] ?? 'Connecting Sri Lankan engineers in Western Australia. Advancing excellence, fostering innovation, and building a stronger professional community.' }}
                            </p>
                            <div class="flex flex-col sm:flex-row gap-3 mt-8 justify-center">
                                <a href="{{ route('membership.apply') }}"
                                   class="inline-flex items-center justify-center bg-accent-500 hover:bg-accent-600 text-white font-bold px-8 py-4 rounded-xl shadow-xl transition-all hover:-translate-y-0.5 text-base focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none">
                                    <i class="fas fa-user-plus mr-2.5" aria-hidden="true"></i> Become a Member
                                </a>
                                <a href="{{ route('events.index') }}"
                                   class="inline-flex items-center justify-center border-2 border-white/40 hover:border-white text-white font-bold px-8 py-4 rounded-xl hover:bg-white/10 transition-all hover:-translate-y-0.5 text-base focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none">
                                    <i class="fas fa-calendar-alt mr-2.5" aria-hidden="true"></i> View Events
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
        <div class="swiper-button-next" aria-label="Next slide" role="button" tabindex="0">
            <i class="fas fa-chevron-right" aria-hidden="true"></i>
        </div>
        <div class="swiper-button-prev" aria-label="Previous slide" role="button" tabindex="0">
            <i class="fas fa-chevron-left" aria-hidden="true"></i>
        </div>
    </div>
</div>


{{-- ════════════════════════════════════════════════════
     STATS BAR
════════════════════════════════════════════════════ --}}
<section class="bg-brand-900 py-0" aria-label="IESL WA key statistics">
    <div class="container-custom">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-x divide-white/10">
            @foreach([
                ['icon' => 'fa-users',          'value' => $siteSettings['home_stats_members'] ?? ($totalMembers ?? '500+'), 'label' => 'Active Members'],
                ['icon' => 'fa-calendar-check', 'value' => $siteSettings['home_stats_events'] ?? ($totalEvents ?? '100+'),  'label' => 'Events Hosted'],
                ['icon' => 'fa-award',           'value' => $siteSettings['home_stats_years'] ?? '25+',                      'label' => 'Years of Excellence'],
                ['icon' => 'fa-globe-asia',      'value' => $siteSettings['home_stats_global'] ?? 'Global',                  'label' => 'Network Reach'],
            ] as $stat)
            <div class="flex items-center justify-center gap-4 py-6 px-4 group">
                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center flex-shrink-0 group-hover:bg-accent-500/20 transition-colors">
                    <i class="fas {{ $stat['icon'] }} text-accent-400 text-base" aria-hidden="true"></i>
                </div>
                <div>
                    <p class="text-white font-display font-black text-2xl leading-none">{{ $stat['value'] }}</p>
                    <p class="text-white/50 text-xs font-medium mt-0.5">{{ $stat['label'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════
     ACCREDITATION BANNER
════════════════════════════════════════════════════ --}}
@if(($siteSettings['home_accreditation_enabled'] ?? '1') == '1' && (!empty($siteSettings['home_accreditation_eyebrow']) || !empty($siteSettings['home_accreditation_logo']) || !empty($siteSettings['home_accreditation_title']) || !empty($siteSettings['home_accreditation_subtitle'])))
<section style="
  background: #ffffff;
  border-top: 3px solid #d97706; /* gold/amber brand accent */
  border-bottom: 1px solid #f1f5f9;
  padding: 24px 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 28px;
  flex-wrap: wrap;
" aria-label="Accreditation status">

  {{-- Eyebrow with gold accent dot --}}
  <div style="display: inline-flex; align-items: center; gap: 8px;">
    <span style="width: 6px; height: 6px; border-radius: 9999px; background: #d97706;"></span>
    <p style="font-size: 11px; font-weight: 700; color: #000000; text-transform: uppercase; letter-spacing: 0.15em; margin: 0;">
      {{ $siteSettings['home_accreditation_eyebrow'] ?? 'Proudly accredited by' }}
    </p>
  </div>

  {{-- Interactive Card --}}
  <a href="{{ $siteSettings['home_accreditation_link'] ?? '#' }}" target="_blank" rel="noopener noreferrer" 
     style="
       display: flex;
       align-items: center;
       gap: 16px;
       border: 1px solid #e2e8f0;
       border-radius: 16px;
       padding: 12px 24px;
       text-decoration: none;
       background: #ffffff;
       box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
       transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
     " 
     onmouseover="this.style.borderColor='#d97706'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 15px -3px rgba(217, 119, 6, 0.08), 0 4px 6px -4px rgba(217, 119, 6, 0.08)';"
     onmouseout="this.style.borderColor='#e2e8f0'; this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05)';">
    
    @if(!empty($siteSettings['home_accreditation_logo']))
        <img src="{{ asset('storage/' . $siteSettings['home_accreditation_logo']) }}" 
             alt="{{ $siteSettings['home_accreditation_title'] ?? 'Accreditation Logo' }}" 
             style="width: 140px; height: auto; object-fit: contain; max-height: 50px;"/>
    @else
        <span style="font-size: 11px; font-weight: 700; color: #cbd5e1; text-transform: uppercase; letter-spacing: 0.05em;">Org Logo</span>
    @endif

    <div style="display: flex; flex-direction: column; align-items: flex-start;">
      <p style="font-size: 14px; font-weight: 700; color: #0f172a; margin: 0; letter-spacing: -0.01em;">
        {{ $siteSettings['home_accreditation_title'] ?? 'Engineers Australia' }}
      </p>
      @if(!empty($siteSettings['home_accreditation_subtitle']))
      <span style="
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 10px;
        color: #15803d; /* emerald-700 */
        font-weight: 600;
        background: #f0fdf4; /* emerald-50 */
        padding: 2px 8px;
        border-radius: 9999px;
        margin-top: 4px;
        border: 1px solid #bbf7d0; /* emerald-200 */
      ">
        <i class="fas fa-check" style="font-size: 8px;"></i>
        <span>{{ $siteSettings['home_accreditation_subtitle'] }}</span>
      </span>
      @endif
    </div>
  </a>

</section>
@endif


{{-- ════════════════════════════════════════════════════
     ANNOUNCEMENTS CAROUSEL
════════════════════════════════════════════════════ --}}
@if(isset($announcements) && $announcements->count() > 0)
<section class="py-16 md:py-24 bg-white">
    <div class="container-custom">
        <div class="flex items-end justify-between mb-10 animate-on-scroll">
            <div>
                <p class="text-brand-600 text-xs font-bold uppercase tracking-widest mb-2">Stay Informed</p>
                <h2 class="text-3xl md:text-4xl font-display font-black text-gray-900">Latest Announcements</h2>
                <div class="section-divider-left mt-3"></div>
            </div>
        </div>

        <div class="swiper announcementSwiper px-1 pb-10"
             role="region"
             aria-label="Latest announcements carousel"
             aria-roledescription="carousel">
            <div class="swiper-wrapper items-stretch">
                @foreach($announcements as $announcement)
                <div class="swiper-slide h-auto" role="group" aria-roledescription="slide">
                    <a href="{{ $announcement->url }}"
                       class="block h-full rounded-2xl focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:outline-none"
                       aria-label="{{ $announcement->title }}">
                    <div class="h-full flex flex-col bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden group">
                        {{-- Top color stripe --}}
                        <div class="h-1 w-full
                            @if($announcement->priority === 'high') bg-red-500
                            @elseif($announcement->priority === 'medium') bg-amber-400
                            @else bg-brand-500 @endif" aria-hidden="true">
                        </div>

                        <div class="flex-1 p-5">
                            {{-- Header --}}
                            <div class="flex items-start justify-between mb-3">
                                <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0
                                    @if($announcement->priority === 'high') bg-red-50 text-red-600
                                    @elseif($announcement->priority === 'medium') bg-amber-50 text-amber-600
                                    @else bg-brand-50 text-brand-600 @endif">
                                    <i class="fas
                                        @if($announcement->announcement_type === 'urgent') fa-exclamation-circle
                                        @elseif($announcement->announcement_type === 'event') fa-calendar-star
                                        @else fa-bullhorn @endif text-sm" aria-hidden="true"></i>
                                </div>
                                <span class="badge
                                    @if($announcement->announcement_type === 'urgent') badge-danger
                                    @elseif($announcement->announcement_type === 'event') badge-purple
                                    @else badge-primary @endif text-[10px]">
                                    {{ ucfirst($announcement->announcement_type) }}
                                </span>
                            </div>

                            {{-- Content --}}
                            <h3 class="font-display font-bold text-gray-900 text-base mb-2 line-clamp-2 group-hover:text-brand-700 transition-colors">
                                {{ $announcement->title }}
                            </h3>
                            <p class="text-gray-500 text-sm leading-relaxed line-clamp-2 mb-4">
                                {!! Str::limit(strip_tags($announcement->content), 90) !!}
                            </p>
                        </div>

                        {{-- Footer --}}
                        <div class="px-5 pb-4 border-t border-gray-50 pt-3 flex items-center justify-between">
                            <span class="flex items-center text-xs text-gray-400">
                                <i class="far fa-clock mr-1.5 text-brand-400" aria-hidden="true"></i>
                                {{ $announcement->created_at->format('d M Y') }}
                            </span>
                            @if($announcement->priority === 'high')
                            <span class="badge badge-danger text-[10px]">
                                <i class="fas fa-circle-dot mr-1 text-red-500 animate-pulse" aria-hidden="true"></i> Urgent
                            </span>
                            @endif
                        </div>
                    </div>
                    </a>
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination !bottom-0 mt-6"></div>
        </div>
    </div>
</section>
@endif


{{-- ════════════════════════════════════════════════════
     ABOUT SECTION
════════════════════════════════════════════════════ --}}
<section class="py-16 md:py-24 section-alt">
    <div class="container-custom">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 xl:gap-20 items-center">

            {{-- Left: Text --}}
            <div class="animate-on-scroll">
                <p class="text-brand-600 text-xs font-bold uppercase tracking-widest mb-3">About IESL WA</p>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-black text-gray-900 mb-6 leading-tight">
                    {{ $siteSettings['home_about_title'] ?? 'Empowering Engineers,' }}<br>
                    <span class="text-brand-600">{{ $siteSettings['home_about_subtitle'] ?? 'Building the Future' }}</span>
                </h2>
                <div class="section-divider-left mb-6"></div>
                <p class="text-gray-600 text-base lg:text-lg leading-relaxed mb-5">
                    {{ $siteSettings['home_about_excerpt'] ?? 'The Institution of Engineers, Sri Lanka (IESL) is the premier professional body for engineers in Sri Lanka. Our Western Australia chapter serves the engineering community with professional development, networking opportunities, and technical excellence.' }}
                </p>
                <p class="text-gray-500 text-base italic leading-relaxed pl-4 border-l-2 border-brand-500 mb-8">
                    We are committed to advancing the engineering profession through continuous professional development, knowledge sharing, and community engagement.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('about.index') }}"
                       class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white px-6 py-3 rounded-xl font-semibold text-sm shadow-lg shadow-brand-600/20 transition-all hover:-translate-y-0.5 focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:outline-none">
                        Learn More <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                    </a>
                    @if(!empty($siteSettings['home_about_external_link']))
                    <a href="{{ $siteSettings['home_about_external_link'] }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 border-2 border-brand-200 text-brand-700 hover:border-brand-500 hover:bg-brand-50 px-6 py-3 rounded-xl font-semibold text-sm transition-all focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:outline-none">
                        {{ $siteSettings['home_about_external_link_text'] ?? 'Learn More' }}
                        <i class="fas fa-external-link-alt text-xs" aria-hidden="true"></i>
                    </a>
                    @endif
                </div>
            </div>

            {{-- Right: Feature Cards Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 animate-on-scroll">
                @foreach([
                    ['icon' => 'fa-lightbulb',     'color' => 'bg-brand-600',    'title' => 'Innovation',    'desc' => 'Driving technological advancement and creative engineering solutions'],
                    ['icon' => 'fa-handshake',     'color' => 'bg-emerald-600',  'title' => 'Collaboration', 'desc' => 'Building strong professional networks and lasting partnerships'],
                    ['icon' => 'fa-graduation-cap','color' => 'bg-purple-600',   'title' => 'Education',     'desc' => 'Continuous learning, CPD programs, and professional certifications'],
                    ['icon' => 'fa-shield-alt',    'color' => 'bg-accent-600',   'title' => 'Excellence',    'desc' => 'Upholding the highest standards in engineering practice and ethics'],
                ] as $i => $feature)
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 sm:{{ $i === 1 ? 'mt-6' : '' }}">
                    <div class="w-12 h-12 {{ $feature['color'] }} rounded-xl flex items-center justify-center mb-4 shadow-sm">
                        <i class="fas {{ $feature['icon'] }} text-white text-lg" aria-hidden="true"></i>
                    </div>
                    <h4 class="font-display font-bold text-gray-900 text-base mb-1.5">{{ $feature['title'] }}</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $feature['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════
     UPCOMING EVENTS
════════════════════════════════════════════════════ --}}
<section class="py-16 md:py-24 bg-white">
    <div class="container-custom">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-12 gap-4 animate-on-scroll">
            <div>
                <p class="text-brand-600 text-xs font-bold uppercase tracking-widest mb-2">What's Happening</p>
                <h2 class="text-3xl md:text-4xl font-display font-black text-gray-900">Upcoming Events</h2>
                <div class="section-divider-left mt-3"></div>
            </div>
            <a href="{{ route('events.index') }}"
               class="inline-flex items-center gap-2 text-brand-600 font-semibold text-sm hover:text-brand-700 whitespace-nowrap focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:outline-none rounded">
                View all events <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($upcomingEvents ?? [] as $event)
            <article class="group bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-md transition-shadow animate-on-scroll flex flex-col">
                {{-- Image or gradient header --}}
                @if($event->featured_image)
                <div class="relative aspect-video overflow-hidden bg-slate-100">
                    <img src="{{ asset('storage/' . $event->featured_image) }}"
                         alt="{{ $event->title }}"
                         loading="lazy"
                         width="800"
                         height="450"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent" aria-hidden="true"></div>
                    {{-- Date badge overlay --}}
                    <span class="absolute top-3 left-3 bg-brand-700 text-white px-3 py-1.5 rounded-lg font-semibold text-sm shadow">
                        {{ \Carbon\Carbon::parse($event->start_date)->format('d M Y') }}
                    </span>
                    {{-- Event type chip --}}
                    <span class="absolute top-3 right-3 badge badge-primary text-[10px] bg-white/90 text-brand-800 border-0 shadow-sm backdrop-blur-sm">
                        {{ ucwords(str_replace('_', ' ', $event->event_type)) }}
                    </span>
                </div>
                @else
                <div class="h-3 bg-gradient-to-r from-brand-600 to-brand-800" aria-hidden="true"></div>
                @endif

                <div class="flex-1 p-5 flex flex-col">
                    {{-- Date + type row (only when no image) --}}
                    @if(!$event->featured_image)
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-1.5 text-xs text-gray-500">
                            <i class="fas fa-calendar-alt text-brand-500" aria-hidden="true"></i>
                            <span class="font-medium">{{ \Carbon\Carbon::parse($event->start_date)->format('d M Y') }}</span>
                        </div>
                        <span class="badge badge-primary text-[10px]">{{ ucwords(str_replace('_', ' ', $event->event_type)) }}</span>
                    </div>
                    @endif

                    <h3 class="text-lg font-semibold text-slate-900 group-hover:text-brand-700 transition-colors line-clamp-2 mb-2 flex-1">
                        {{ $event->title }}
                    </h3>

                    @if($event->venue)
                    <div class="flex items-center gap-1.5 text-xs text-gray-400 mb-3">
                        <i class="fas fa-map-marker-alt text-brand-400" aria-hidden="true"></i>
                        <span class="truncate">{{ $event->venue }}</span>
                    </div>
                    @endif

                    @if($event->description)
                    <p class="text-gray-500 text-sm line-clamp-2 mb-4">{{ Str::limit($event->description, 100) }}</p>
                    @endif

                    <a href="{{ route('events.show', $event->slug) }}"
                       class="inline-flex items-center gap-1.5 text-brand-600 font-semibold text-sm hover:text-brand-700 transition-colors mt-auto focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:outline-none rounded">
                        Learn more <i class="fas fa-arrow-right text-xs group-hover:translate-x-0.5 transition-transform" aria-hidden="true"></i>
                    </a>
                </div>
            </article>
            @empty
            <div class="col-span-full text-center py-16">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-calendar-times text-3xl text-gray-300" aria-hidden="true"></i>
                </div>
                <p class="text-gray-500 font-medium">No upcoming events at the moment.</p>
                <p class="text-gray-400 text-sm mt-1">Check back soon for new events!</p>
            </div>
            @endforelse
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════
     LATEST NEWS
════════════════════════════════════════════════════ --}}
<section class="py-16 md:py-24 section-alt">
    <div class="container-custom">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-12 gap-4 animate-on-scroll">
            <div>
                <p class="text-brand-600 text-xs font-bold uppercase tracking-widest mb-2">Stay Updated</p>
                <h2 class="text-3xl md:text-4xl font-display font-black text-gray-900">Latest News</h2>
                <div class="section-divider-left mt-3"></div>
            </div>
            <a href="{{ route('news.index') }}"
               class="inline-flex items-center gap-2 text-brand-600 font-semibold text-sm hover:text-brand-700 whitespace-nowrap focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:outline-none rounded">
                View all news <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($latestNews ?? [] as $news)
            <article class="group bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-md transition-shadow animate-on-scroll flex flex-col">
                @if($news->featured_image)
                <div class="relative aspect-video overflow-hidden bg-slate-100">
                    <img src="{{ asset('storage/' . $news->featured_image) }}"
                         alt="{{ $news->title }}"
                         loading="lazy"
                         width="800"
                         height="450"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent" aria-hidden="true"></div>
                    @if($news->published_at)
                    <span class="absolute top-3 left-3 bg-brand-700 text-white px-3 py-1.5 rounded-lg font-semibold text-sm shadow">
                        {{ $news->published_at->format('d M Y') }}
                    </span>
                    @endif
                </div>
                @else
                <div class="h-3 bg-gradient-to-r from-accent-500 to-accent-700" aria-hidden="true"></div>
                @endif

                <div class="flex-1 p-5 flex flex-col">
                    <div class="flex items-center gap-2 text-xs text-gray-400 mb-3">
                        @if(!$news->featured_image)
                        <i class="fas fa-clock text-brand-400" aria-hidden="true"></i>
                        <span>{{ $news->published_at ? $news->published_at->format('d M Y') : 'Draft' }}</span>
                        @endif
                        @if($news->category)
                        <span class="ml-auto category-chip">{{ $news->category->name }}</span>
                        @endif
                    </div>

                    <h3 class="text-lg font-semibold text-slate-900 group-hover:text-brand-700 transition-colors line-clamp-2 mb-2 flex-1">
                        {{ $news->title }}
                    </h3>

                    <p class="text-gray-500 text-sm leading-relaxed line-clamp-3 mb-4">
                        {{ Str::limit($news->summary, 130) }}
                    </p>

                    <a href="{{ route('news.show', $news->slug) }}"
                       class="inline-flex items-center gap-1.5 text-brand-600 font-semibold text-sm hover:text-brand-700 transition-colors mt-auto focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:outline-none rounded">
                        Read more <i class="fas fa-arrow-right text-xs group-hover:translate-x-0.5 transition-transform" aria-hidden="true"></i>
                    </a>
                </div>
            </article>
            @empty
            <div class="col-span-full text-center py-16">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-newspaper text-3xl text-gray-300" aria-hidden="true"></i>
                </div>
                <p class="text-gray-500 font-medium">No news articles available.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════
     CALL TO ACTION SECTION
════════════════════════════════════════════════════ --}}
<section class="relative py-16 md:py-24 bg-gradient-to-r from-brand-700 to-brand-900 overflow-hidden">
    {{-- Background decoration --}}
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute -top-32 -right-32 w-96 h-96 bg-brand-600/40 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-accent-500/10 rounded-full blur-3xl"></div>
        <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 48px 48px;"></div>
    </div>

    <div class="container-custom text-center relative z-10 animate-on-scroll">
        <div class="max-w-3xl mx-auto">
            <p class="text-accent-400 text-xs font-bold uppercase tracking-widest mb-4">Join Our Community</p>
            <h2 class="text-3xl md:text-5xl font-display font-black text-white mb-6 leading-tight">
                {{ $siteSettings['home_cta_title'] ?? 'Ready to Join IESL WA?' }}
            </h2>
            <p class="text-xl text-white/80 mb-10 max-w-2xl mx-auto">
                {{ $siteSettings['home_cta_desc'] ?? 'Become part of a vibrant community of engineering professionals and take your career to the next level.' }}
            </p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('membership.apply') }}"
                   class="inline-flex items-center justify-center bg-accent-500 hover:bg-accent-600 text-white font-bold px-8 py-4 rounded-xl shadow-xl shadow-accent-500/30 transition-all hover:-translate-y-0.5 text-base focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none">
                    <i class="fas fa-user-plus mr-2.5" aria-hidden="true"></i>
                    Apply for Membership
                </a>
                <a href="{{ route('contact') }}"
                   class="inline-flex items-center justify-center border-2 border-white/30 hover:border-white text-white font-bold px-8 py-4 rounded-xl hover:bg-white/10 transition-all hover:-translate-y-0.5 text-base focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none">
                    <i class="fas fa-envelope mr-2.5" aria-hidden="true"></i>
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    (function () {
        const heroSlideCount = {{ isset($carouselSlides) ? $carouselSlides->count() : 1 }};
        const announcementCount = {{ isset($announcements) ? $announcements->count() : 0 }};
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function buildSwipers() {
            // Auto-advance whenever there are 2+ slides. We intentionally do NOT gate this
            // on reduced-motion (which previously froze the hero entirely for those users);
            // instead we honour reduced-motion by making the transition near-instant below.
            //
            // GOTCHA: the transition speed must be > 0, never 0. With speed:0 Swiper's
            // autoplay advances ONE slide then stalls forever (a zero-duration transition
            // never fires transitionend, so the autoplay timer never re-arms). speed:1 is
            // imperceptible to users but keeps the autoplay loop healthy. Verified via
            // Playwright under reducedMotion:'reduce' (full 0→5→0 loop).
            // delay 4500ms: previously 6000ms which read as "static / barely moving".
            // 4.5s is lively yet leaves time to read the slide copy.
            const heroAutoplay = (heroSlideCount >= 2)
                ? { delay: 4500, disableOnInteraction: false, pauseOnMouseEnter: false }
                : false;

            const heroSwiper = new Swiper('.heroSwiper', {
                loop: heroSlideCount >= 2,
                autoplay: heroAutoplay,
                navigation: { nextEl: '.heroSwiper .swiper-button-next', prevEl: '.heroSwiper .swiper-button-prev' },
                effect: 'fade',
                // crossFade:true => outgoing 1->0 while incoming 0->1 simultaneously,
                // a TRUE cross-fade. With crossFade:false the old slide sat at full
                // opacity during the transition, so a slide change (autoplay OR an
                // arrow click) was nearly invisible — the carousel "looked static"
                // and arrows "looked broken" even though they worked.
                fadeEffect: { crossFade: true },
                speed: prefersReducedMotion ? 1 : 700,
                a11y: {
                    enabled: true,
                    prevSlideMessage: 'Previous slide',
                    nextSlideMessage: 'Next slide',
                },
                on: {
                    init(swiper) {
                        if (swiper.autoplay && heroAutoplay) {
                            swiper.autoplay.start();
                        }
                    },
                },
            });

            window.heroSwiperInstance = heroSwiper;
            if (heroSwiper.autoplay && heroAutoplay) heroSwiper.autoplay.start();

            if (announcementCount > 0) {
                new Swiper('.announcementSwiper', {
                    slidesPerView: 1,
                    spaceBetween: 20,
                    loop: announcementCount >= 6,
                    autoplay: (announcementCount >= 2 && !prefersReducedMotion)
                        ? { delay: 4000, disableOnInteraction: false, pauseOnMouseEnter: false }
                        : false,
                    pagination: { el: '.announcementSwiper .swiper-pagination', clickable: true, dynamicBullets: true },
                    breakpoints: {
                        640:  { slidesPerView: Math.min(2, announcementCount), spaceBetween: 20 },
                        1024: { slidesPerView: Math.min(3, announcementCount), spaceBetween: 24 },
                    },
                });
            }
        }

        /**
         * Wait until every hero slide image has finished decoding before building
         * Swiper. On a cold first load the ~5MB hero images saturate the network,
         * which delays the bundled Swiper asset; if Swiper initialises while the
         * fade-effect slides are still empty, the stacked slides end up with bad
         * opacity and an invisible layer sits on top of the hero buttons + arrows,
         * swallowing their clicks. (On refresh the images are cached, Swiper lands
         * instantly, and everything works — the classic "works on refresh" race.)
         *
         * The 2.5s safety timeout guarantees the carousel still starts even if a
         * single image stalls or 404s — a slow image must never block the slider.
         */
        function waitForHeroImages() {
            const imgs = Array.prototype.slice.call(document.querySelectorAll('.heroSwiper img'));
            if (imgs.length === 0) {
                return Promise.resolve();
            }

            const decoded = imgs.map((img) => {
                // Already loaded + decoded (e.g. cached) — nothing to wait for.
                if (img.complete && img.naturalWidth > 0) {
                    return Promise.resolve();
                }
                return new Promise((resolve) => {
                    // Resolve on success OR failure — a broken image is not a reason
                    // to leave the whole carousel uninitialised.
                    img.addEventListener('load', resolve, { once: true });
                    img.addEventListener('error', resolve, { once: true });
                    if (typeof img.decode === 'function') {
                        img.decode().then(resolve).catch(resolve);
                    }
                });
            });

            return Promise.race([
                Promise.all(decoded),
                new Promise((resolve) => setTimeout(resolve, 2500)),
            ]);
        }

        let built = false;
        function start() {
            if (built || typeof Swiper === 'undefined') {
                return false;
            }
            built = true;
            waitForHeroImages().then(buildSwipers);
            return true;
        }

        let attempts = 0;
        function tryInit() {
            if (start()) {
                return;
            }
            // Swiper bundle not here yet — retry. ~10s window covers slow first
            // loads where the 5MB hero images delay the deferred Swiper asset.
            if (attempts++ < 200) {
                setTimeout(tryInit, 50);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', tryInit);
        } else {
            tryInit();
        }

        // Belt-and-braces: window 'load' fires after every sub-resource (including
        // the deferred Swiper bundle) has arrived. If the retry window expired
        // before Swiper landed, this guarantees we still build the carousel.
        window.addEventListener('load', start);
    })();
</script>
@endpush

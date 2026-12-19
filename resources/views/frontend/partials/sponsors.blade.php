{{--
    Global sponsor marquee strip — rendered at the bottom of every public page
    (included from frontend/layouts/app.blade.php, fed by SponsorComposer).

    $stripSponsors : flat collection of active sponsors (empty when the master
    `sponsor_strip_enabled` toggle is off — in which case nothing renders).

    Continuous CSS auto-scroll (two duplicated halves -> seamless -50% loop),
    pauses on hover, and degrades to a static, horizontally-scrollable row under
    prefers-reduced-motion. Logos are grayscale by default -> full colour on
    hover. CSS is inlined once; no Vite/CSS build is required.
--}}
@if(isset($stripSponsors) && $stripSponsors->isNotEmpty())
    @once
        {{-- Inlined directly (NOT @push) because this partial is included from the
             layout AFTER <head>, so an @push would never reach @stack('styles').
             A <style> in the body is valid and applies fine. --}}
        <style>
            .sponsor-marquee { overflow: hidden; }
            .sponsor-marquee__track {
                display: flex;
                width: max-content;
                align-items: center;
                animation: sponsor-marquee-scroll 45s linear infinite;
            }
            .sponsor-marquee:hover .sponsor-marquee__track,
            .sponsor-marquee:focus-within .sponsor-marquee__track { animation-play-state: paused; }
            .sponsor-marquee__item {
                flex: 0 0 auto;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 0 2.5rem;
            }
            .sponsor-marquee__item img {
                height: 72px;
                width: auto;
                max-width: 200px;
                object-fit: contain;
                opacity: 1;
                transition: transform .3s ease;
            }
            .sponsor-marquee__item:hover img {
                transform: scale(1.06);
            }
            @keyframes sponsor-marquee-scroll {
                from { transform: translateX(0); }
                to   { transform: translateX(-50%); }
            }
            @media (prefers-reduced-motion: reduce) {
                .sponsor-marquee { overflow-x: auto; }
                .sponsor-marquee__track { animation: none; }
            }
        </style>
    @endonce

    <section class="section-alt border-t border-gray-100 py-14" aria-label="Our sponsors">
        <div class="container-custom">
            <p class="text-center text-xs font-semibold uppercase tracking-widest text-gray-400 mb-7">
                Proudly supported by
            </p>

            <div class="sponsor-marquee" role="list">
                <div class="sponsor-marquee__track">
                    {{-- Render the set twice so the -50% keyframe loops seamlessly. --}}
                    @foreach($stripSponsors as $sponsor)
                        @php $tag = $sponsor->website_url ? 'a' : 'span'; @endphp
                        <{{ $tag }}
                            class="sponsor-marquee__item"
                            role="listitem"
                            @if($sponsor->website_url) href="{{ $sponsor->website_url }}" target="_blank" rel="noopener noreferrer" title="{{ $sponsor->name }}" @endif
                        >
                            <img src="{{ $sponsor->getLogoUrl() }}" alt="{{ $sponsor->name }}" loading="lazy" decoding="async">
                        </{{ $tag }}>
                    @endforeach
                    @foreach($stripSponsors as $sponsor)
                        @php $tag = $sponsor->website_url ? 'a' : 'span'; @endphp
                        <{{ $tag }}
                            class="sponsor-marquee__item"
                            aria-hidden="true"
                            @if($sponsor->website_url) href="{{ $sponsor->website_url }}" target="_blank" rel="noopener noreferrer" tabindex="-1" @endif
                        >
                            <img src="{{ $sponsor->getLogoUrl() }}" alt="" loading="lazy" decoding="async">
                        </{{ $tag }}>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif

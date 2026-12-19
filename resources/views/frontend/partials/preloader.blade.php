{{-- ════════════════════════════════════════════════════════════════════
     IESL WA preloader — appears INSTANTLY (inline CSS/SVG, no asset deps)
     ════════════════════════════════════════════════════════════════════
     • Brand-gradient background (brand-950 → brand-900 → brand-800)
     • Animated "IE" monogram (path stroke draws itself)
     • Gold orbital ring (accent-500) rotates around the monogram
     • Letter-by-letter brand wordmark
     • Fades out on window.load (or after 6s safety timeout)
     • Respects prefers-reduced-motion (no animations, instant fade)
--}}
<div id="iesl-preloader" role="status" aria-live="polite" aria-label="Loading IESL WA">
    <div class="iesl-preloader__inner">
        @if(!empty($siteSettings['site_logo']))
            {{-- Official IESL WA logo (uploaded in Settings). Replaces the old auto-generated "IE" monogram. --}}
            <img class="iesl-preloader__logo" src="{{ asset('storage/' . $siteSettings['site_logo']) }}"
                 alt="IESL WA" width="120" height="120" decoding="async" fetchpriority="high">
        @endif

        <div class="iesl-preloader__brand" aria-hidden="true">
            <span style="--i:0">I</span><span style="--i:1">E</span><span style="--i:2">S</span><span style="--i:3">L</span><span class="iesl-preloader__sep" style="--i:4">·</span><span style="--i:5">W</span><span style="--i:6">A</span>
        </div>
        <p class="iesl-preloader__tag" aria-hidden="true">Institution of Engineers · Western Australia</p>

        <div class="iesl-preloader__bar" aria-hidden="true"><span></span></div>
    </div>
</div>

<style>
    /* Preloader root — fills viewport, sits above everything */
    #iesl-preloader {
        position: fixed; inset: 0; z-index: 99999;
        display: flex; align-items: center; justify-content: center;
        background:
            radial-gradient(circle at 30% 20%, rgba(35,105,230,0.18) 0%, transparent 50%),
            radial-gradient(circle at 75% 80%, rgba(217,119,6,0.10) 0%, transparent 55%),
            linear-gradient(135deg, #101c36 0%, #1a2f5a 50%, #203a72 100%);
        opacity: 1;
        transition: opacity 0.45s ease, visibility 0.45s ease;
        contain: strict;
    }
    #iesl-preloader.is-hidden {
        opacity: 0; visibility: hidden; pointer-events: none;
    }

    .iesl-preloader__inner {
        display: flex; flex-direction: column; align-items: center;
        gap: 1.25rem;
    }

    /* Official logo */
    .iesl-preloader__logo {
        width: 96px; height: auto; max-height: 96px;
        object-fit: contain;
        filter: drop-shadow(0 6px 20px rgba(0,0,0,0.35));
        animation: ieslPreLogoIn 0.5s ease-out both;
    }
    @media (min-width: 768px) {
        .iesl-preloader__logo { width: 120px; max-height: 120px; }
    }
    @keyframes ieslPreLogoIn {
        from { opacity: 0; transform: scale(0.92); }
        to   { opacity: 1; transform: scale(1); }
    }

    /* Brand wordmark — letter-by-letter fade-up */
    .iesl-preloader__brand {
        display: flex; align-items: baseline; gap: 0.18rem;
        font-family: 'Roboto', system-ui, sans-serif;
        font-size: 1.55rem; font-weight: 900; letter-spacing: 0.18em;
        color: #ffffff;
    }
    @media (min-width: 768px) {
        .iesl-preloader__brand { font-size: 2rem; }
    }
    .iesl-preloader__brand span {
        opacity: 0;
        transform: translateY(6px);
        animation: ieslPreLetterIn 0.4s ease-out forwards;
        animation-delay: calc(1.05s + (var(--i) * 0.06s));
    }
    .iesl-preloader__sep {
        color: #fbbf24;
        margin: 0 0.35rem;
    }

    /* Tagline */
    .iesl-preloader__tag {
        font-family: 'Roboto', system-ui, sans-serif;
        color: rgba(255,255,255,0.55);
        font-size: 0.7rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin: 0;
        opacity: 0;
        animation: ieslPreFade 0.5s ease 1.6s forwards;
    }
    @media (min-width: 768px) {
        .iesl-preloader__tag { font-size: 0.78rem; }
    }

    /* Bottom progress bar (indeterminate shimmer) */
    .iesl-preloader__bar {
        width: 180px; height: 2px;
        background: rgba(255,255,255,0.08); border-radius: 999px;
        overflow: hidden; margin-top: 0.5rem;
        opacity: 0;
        animation: ieslPreFade 0.4s ease 1.2s forwards;
    }
    .iesl-preloader__bar span {
        display: block; width: 40%; height: 100%;
        background: linear-gradient(90deg, transparent, #fbbf24, transparent);
        animation: ieslPreSlide 1.4s ease-in-out infinite;
    }

    /* Keyframes */
    @keyframes ieslPreSpin {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }
    @keyframes ieslPreDraw {
        to { stroke-dashoffset: 0; }
    }
    @keyframes ieslPreLetterIn {
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes ieslPreFade {
        to { opacity: 1; }
    }
    @keyframes ieslPreSlide {
        0%   { transform: translateX(-100%); }
        100% { transform: translateX(350%); }
    }

    /* Accessibility: respect users who don't want motion */
    @media (prefers-reduced-motion: reduce) {
        .iesl-preloader__logo,
        .iesl-preloader__brand span,
        .iesl-preloader__tag,
        .iesl-preloader__bar,
        .iesl-preloader__bar span {
            animation: none !important;
            opacity: 1;
            transform: none;
        }
    }

    /* Lock body scroll while preloader visible */
    body.iesl-preloading {
        overflow: hidden;
    }
</style>

<script>
    (function () {
        var pre = document.getElementById('iesl-preloader');
        if (!pre) return;
        document.body.classList.add('iesl-preloading');

        var hidden = false;
        function hide() {
            if (hidden) return;
            hidden = true;
            pre.classList.add('is-hidden');
            document.body.classList.remove('iesl-preloading');
            setTimeout(function () { if (pre.parentNode) pre.parentNode.removeChild(pre); }, 600);
        }

        // Preferred: hide once the page (incl. images) has loaded, with a 200ms grace
        if (document.readyState === 'complete') {
            setTimeout(hide, 200);
        } else {
            window.addEventListener('load', function () { setTimeout(hide, 200); }, { once: true });
        }

        // Safety: never let the preloader linger longer than 6s
        setTimeout(hide, 6000);
    })();
</script>

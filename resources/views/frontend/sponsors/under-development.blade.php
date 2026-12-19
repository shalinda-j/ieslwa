{{--
    Temporary "Under Development" page shown for /sponsors while the real page
    is being refined locally. Gated by the `sponsors_page_under_development`
    setting in Frontend\SponsorController. Flip the setting off in Admin →
    Sponsors to publish the live sponsors page.
--}}
@extends('frontend.layouts.app')

@section('title', 'Sponsors & Partners - Coming Soon - IESL WA')
@section('noindex', true)

@section('content')
<section class="relative overflow-hidden min-h-[70vh] flex items-center bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="absolute inset-0 bg-pattern-grid opacity-10" aria-hidden="true"></div>
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-accent-500/10 rounded-full blur-3xl" aria-hidden="true"></div>
    <div class="absolute -bottom-32 -left-24 w-96 h-96 bg-brand-500/10 rounded-full blur-3xl" aria-hidden="true"></div>

    <div class="container-custom relative z-10 py-20">
        <div class="max-w-2xl mx-auto text-center text-white animate-on-scroll">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-white/10 border border-white/15 mb-8">
                <i class="fas fa-tools text-4xl text-accent-400" aria-hidden="true"></i>
            </div>

            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-accent-500/15 border border-accent-400/30 text-accent-300 font-semibold text-xs uppercase tracking-wider mb-6">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-accent-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-accent-400"></span>
                </span>
                Under Development
            </span>

            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-bold leading-tight mb-6">
                Sponsors &amp; Partners
            </h1>
            <p class="text-lg md:text-xl text-white/80 leading-relaxed mb-2">
                We're putting the finishing touches on this page.
            </p>
            <p class="text-base text-white/60 leading-relaxed mb-10 max-w-xl mx-auto">
                Our Sponsors &amp; Partners showcase is being refined and will be available very soon. Thank you for your patience as we work to bring you the best experience.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 px-7 py-3.5 bg-accent-500 hover:bg-accent-400 text-brand-950 font-semibold rounded-xl transition-all duration-300 hover:-translate-y-0.5 shadow-lg w-full sm:w-auto justify-center">
                    <i class="fas fa-home" aria-hidden="true"></i>
                    Back to Home
                </a>
                <a href="{{ route('contact') }}"
                   class="inline-flex items-center gap-2 px-7 py-3.5 bg-white/10 hover:bg-white/15 border border-white/20 text-white font-semibold rounded-xl transition-all duration-300 w-full sm:w-auto justify-center">
                    <i class="fas fa-envelope" aria-hidden="true"></i>
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

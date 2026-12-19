@extends('frontend.layouts.app')

@section('title', 'Thank You - IESL WA Partnerships')
@section('noindex', true)

@section('content')
<section class="relative py-20 md:py-28 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="absolute inset-0 bg-pattern-grid opacity-10" aria-hidden="true"></div>
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-accent-500/15 rounded-full blur-3xl" aria-hidden="true"></div>
    <div class="container-custom relative z-10">
        <div class="max-w-2xl mx-auto text-center text-white">
            <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-accent-500/20 border border-accent-400/40 flex items-center justify-center">
                <i class="fas fa-check text-3xl text-accent-300" aria-hidden="true"></i>
            </div>
            <span class="text-accent-300 font-semibold text-sm uppercase tracking-wider">Enquiry Received</span>
            <h1 class="text-4xl md:text-5xl font-display font-bold mt-2 mb-5">Thank You</h1>
            <p class="text-lg md:text-xl text-white/80 leading-relaxed mb-9">
                Your partnership enquiry has been submitted successfully. A member of the IESL WA committee will review it and get in touch with you shortly. A confirmation email is on its way — please check your inbox.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('sponsors.index') }}"
                   class="inline-flex items-center gap-2 px-7 py-3.5 bg-accent-500 hover:bg-accent-400 text-brand-950 font-semibold rounded-xl transition-all duration-300 hover:-translate-y-0.5 shadow-lg w-full sm:w-auto justify-center">
                    <i class="fas fa-handshake" aria-hidden="true"></i>
                    Back to Sponsors
                </a>
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 px-7 py-3.5 bg-white/10 hover:bg-white/15 border border-white/25 text-white font-semibold rounded-xl transition-all duration-300 w-full sm:w-auto justify-center">
                    <i class="fas fa-home" aria-hidden="true"></i>
                    Back to Home
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

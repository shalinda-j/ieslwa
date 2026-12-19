@extends('frontend.layouts.app')

@section('title', 'FAQ - Frequently Asked Questions | IESL WA')
@section('seo_title', 'FAQs - Frequently Asked Questions')
@section('seo_description', 'Find answers to common questions about IESL WA membership, events, engineering services, and professional development in Western Australia.')
@section('seo_keywords', 'IESL FAQ, engineering questions, membership FAQs, Sri Lankan engineers Australia, IESL WA help')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="absolute inset-0 bg-pattern-grid opacity-10"></div>
    <div class="container-custom relative z-10">
        <div class="text-center text-white">
            <span class="text-accent-300 font-semibold text-sm uppercase tracking-wider">Help Center</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-bold mt-2 mb-4">
                Frequently Asked Questions
            </h1>
            <p class="text-xl text-white/80 max-w-3xl mx-auto">
                Find answers to common questions about IESL WA
            </p>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="section bg-white">
    <div class="container-custom">
        <div class="max-w-4xl mx-auto">
            @forelse($faqs as $category => $categoryFaqs)
                <!-- Category Section -->
                <div class="mb-12">
                    @if($category)
                        <h2 class="text-2xl font-display font-bold text-gray-900 mb-6 flex items-center">
                            <span class="w-1 h-8 bg-brand-500 mr-3 rounded"></span>
                            {{ $category }}
                        </h2>
                    @endif

                    <!-- FAQ Accordion -->
                    <div class="space-y-4">
                        @foreach($categoryFaqs as $faq)
                        <div class="card hover-lift">
                            <div x-data="{ open: false }" class="border-b border-gray-100 last:border-0">
                                <!-- Question -->
                                <button @click="open = !open"
                                        class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                                    <span class="font-display font-semibold text-lg text-gray-900 pr-8">
                                        {{ $faq->question }}
                                    </span>
                                    <i class="fas fa-chevron-down text-brand-500 transition-transform duration-300"
                                       :class="{ 'rotate-180': open }"></i>
                                </button>

                                <!-- Answer -->
                                <div x-show="open"
                                     x-collapse
                                     class="px-6 pb-5">
                                    <div class="prose prose-lg max-w-none text-gray-600">
                                        {!! nl2br(e($faq->answer)) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <!-- No FAQs -->
                <div class="text-center py-16">
                    <i class="fas fa-question-circle text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-2xl font-display font-bold text-gray-700 mb-2">No FAQs Available</h3>
                    <p class="text-gray-500">Check back soon for frequently asked questions.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="section bg-gradient-to-br from-gray-50 to-white">
    <div class="container-custom">
        <div class="max-w-3xl mx-auto text-center">
            <div class="card-luxury p-12">
                <div class="w-20 h-20 bg-gradient-to-br from-brand-500 to-brand-700 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <i class="fas fa-envelope text-4xl text-white"></i>
                </div>
                <h2 class="text-3xl font-display font-bold text-gray-900 mb-4">
                    Still Have Questions?
                </h2>
                <p class="text-lg text-gray-600 mb-8">
                    Can't find what you're looking for? Our team is here to help!
                </p>
                <a href="{{ route('contact') }}" class="btn btn-primary text-lg px-8 py-4 inline-block">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

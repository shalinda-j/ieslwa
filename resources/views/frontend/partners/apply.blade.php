@extends('frontend.layouts.app')

@section('title', 'Become a Partner - IESL WA')
@section('seo_title', 'Become a Partner')
@section('seo_description', 'Partner with the Institution of Engineers Sri Lanka Western Australia Chapter. Submit a partnership enquiry and our committee will be in touch.')
@section('seo_keywords', 'IESL WA sponsor, partner with IESL, engineering sponsorship Western Australia, Perth sponsorship')

@section('content')
<!-- Hero -->
<section class="relative py-20 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="absolute inset-0 bg-pattern-grid opacity-10" aria-hidden="true"></div>
    <div class="container-custom relative z-10">
        <div class="text-center text-white">
            <span class="text-accent-300 font-semibold text-sm uppercase tracking-wider">Partnerships</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-bold mt-2 mb-4">Become a Partner</h1>
            <p class="text-xl text-white/80 max-w-3xl mx-auto">
                Align your organisation with engineering excellence across Western Australia. Tell us about your company and we'll be in touch to explore a partnership.
            </p>
        </div>
    </div>
</section>

<!-- Form -->
<section class="section bg-gradient-to-br from-gray-50 to-white">
    <div class="container-custom">
        <div class="max-w-3xl mx-auto">
            @if(session('error'))
            <div class="bg-red-50 border border-red-200 rounded-xl p-5 mb-8 text-red-700">
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            </div>
            @endif

            <div class="card-luxury p-8 md:p-10" x-data="{ loading: false }">
                <h2 class="font-display font-bold text-2xl mb-2">Partnership Enquiry</h2>
                <p class="text-gray-500 mb-8">Fields marked <span class="text-red-500">*</span> are required. We'll review your enquiry and respond within a few business days.</p>

                <form action="{{ route('partners.store') }}" method="POST" @submit="loading = true">
                    @csrf
                    <x-spam-protection />

                    <!-- Organisation -->
                    <div class="mb-6">
                        <label for="organization_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Organisation Name <span class="text-red-500" aria-label="required field">*</span>
                        </label>
                        <input type="text" id="organization_name" name="organization_name" value="{{ old('organization_name') }}" required
                               autocomplete="organization" aria-required="true" placeholder="Your company or organisation"
                               class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('organization_name') border-red-500 @enderror">
                        @error('organization_name')<p class="text-red-500 text-sm mt-1" role="alert">{{ $message }}</p>@enderror
                    </div>

                    <!-- Contact name + email -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="contact_name" class="block text-sm font-medium text-gray-700 mb-2">
                                Contact Person <span class="text-red-500" aria-label="required field">*</span>
                            </label>
                            <input type="text" id="contact_name" name="contact_name" value="{{ old('contact_name') }}" required
                                   autocomplete="name" aria-required="true" placeholder="Full name"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('contact_name') border-red-500 @enderror">
                            @error('contact_name')<p class="text-red-500 text-sm mt-1" role="alert">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email Address <span class="text-red-500" aria-label="required field">*</span>
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                   autocomplete="email" aria-required="true" placeholder="you@company.com"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('email') border-red-500 @enderror">
                            @error('email')<p class="text-red-500 text-sm mt-1" role="alert">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <!-- Phone + website -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                Phone <span class="text-gray-400 text-xs">(optional)</span>
                            </label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                   autocomplete="tel" placeholder="e.g., +61 412 345 678"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('phone') border-red-500 @enderror">
                            @error('phone')<p class="text-red-500 text-sm mt-1" role="alert">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="website_url" class="block text-sm font-medium text-gray-700 mb-2">
                                Website <span class="text-gray-400 text-xs">(optional)</span>
                            </label>
                            <input type="url" id="website_url" name="website_url" value="{{ old('website_url') }}"
                                   autocomplete="url" placeholder="https://"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('website_url') border-red-500 @enderror">
                            @error('website_url')<p class="text-red-500 text-sm mt-1" role="alert">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <!-- Tier of interest -->
                    <div class="mb-6">
                        <label for="tier_of_interest" class="block text-sm font-medium text-gray-700 mb-2">
                            Partnership Tier of Interest <span class="text-gray-400 text-xs">(optional)</span>
                        </label>
                        <select id="tier_of_interest" name="tier_of_interest"
                                class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-white text-gray-700 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('tier_of_interest') border-red-500 @enderror">
                            <option value="" {{ old('tier_of_interest') === '' ? 'selected' : '' }}>Not sure yet — let's discuss</option>
                            <option value="platinum" {{ old('tier_of_interest') === 'platinum' ? 'selected' : '' }}>Platinum</option>
                            <option value="gold" {{ old('tier_of_interest') === 'gold' ? 'selected' : '' }}>Gold</option>
                            <option value="silver" {{ old('tier_of_interest') === 'silver' ? 'selected' : '' }}>Silver</option>
                            <option value="bronze" {{ old('tier_of_interest') === 'bronze' ? 'selected' : '' }}>Bronze</option>
                            <option value="partner" {{ old('tier_of_interest') === 'partner' ? 'selected' : '' }}>Partner</option>
                        </select>
                        @error('tier_of_interest')<p class="text-red-500 text-sm mt-1" role="alert">{{ $message }}</p>@enderror
                    </div>

                    <!-- Message -->
                    <div class="mb-8">
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                            Message <span class="text-gray-400 text-xs">(optional)</span>
                        </label>
                        <div x-data="characterCounter(2000)">
                            <textarea id="message" name="message" rows="5"
                                      maxlength="2000"
                                      placeholder="Tell us about your organisation and what kind of partnership you're interested in..."
                                      class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                            <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                                {{ strlen(old('message')) }}/2000
                            </span>
                        </div>
                        @error('message')<p class="text-red-500 text-sm mt-1" role="alert">{{ $message }}</p>@enderror
                    </div>

                    <x-recaptcha />

                    <button type="submit" class="btn btn-primary w-full py-4 text-lg" :disabled="loading">
                        <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                        <i class="fas fa-paper-plane mr-2" x-show="!loading" aria-hidden="true"></i>
                        <span x-show="!loading">Submit Enquiry</span>
                        <span x-show="loading" style="display: none;">Submitting...</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

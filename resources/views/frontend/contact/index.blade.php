@extends('frontend.layouts.app')

@section('title', 'Contact Us - IESL WA')
@section('seo_title', 'Contact Us')
@section('seo_description', 'Get in touch with IESL Western Australia Chapter. Contact us for membership inquiries, event information, sponsorship opportunities, and general questions.')
@section('seo_keywords', 'IESL WA contact, contact IESL, engineering association contact, Perth engineers contact')

@section('content')
<section class="relative py-20 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="container-custom relative z-10">
        <div class="text-center text-white">
            <h1 class="text-4xl md:text-5xl font-display font-bold mt-2 mb-4">Contact Us</h1>
            <p class="text-xl text-white/80 max-w-3xl mx-auto">Get in touch with IESL Western Australia Chapter</p>
        </div>
    </div>
</section>

<section class="section bg-gradient-to-br from-gray-50 to-white">
    <div class="container-custom">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                @if(session('success'))
                <div class="bg-green-50 border border-green-200 rounded-xl p-6 mb-8">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i><span class="text-green-700">{{ session('success') }}</span>
                </div>
                @endif

                <div class="card-luxury p-8" x-data="{ loading: false }">
                    <h2 class="font-display font-bold text-2xl mb-6">Send us a Message</h2>
                    <form action="{{ route('contact.store') }}" method="POST" @submit="loading = true; $el.querySelector('button[type=submit]').disabled = true">
                        @csrf
                        <x-spam-protection />
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Your Name <span class="text-red-500" aria-label="required field">*</span>
                                </label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                       autocomplete="name"
                                       aria-required="true"
                                       placeholder="Enter your full name"
                                       class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('name') border-red-500 @enderror">
                                @error('name')<p class="text-red-500 text-sm mt-1" role="alert">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email Address <span class="text-red-500" aria-label="required field">*</span>
                                </label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                       autocomplete="email"
                                       aria-required="true"
                                       placeholder="Enter your email address"
                                       class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('email') border-red-500 @enderror">
                                @error('email')<p class="text-red-500 text-sm mt-1" role="alert">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    Phone <span class="text-gray-400 text-xs">(optional)</span>
                                </label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                       autocomplete="tel"
                                       maxlength="20"
                                       pattern="\+?[\d\s\-\(\)]{6,}"
                                       title="Phone may only contain digits, spaces, +, -, ( ) and be 7–20 characters."
                                       placeholder="e.g., +61 412 345 678"
                                       class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('phone') border-red-500 @enderror">
                                @error('phone')<p class="text-red-500 text-sm mt-1" role="alert">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="inquiry_type" class="block text-sm font-medium text-gray-700 mb-2">
                                    Inquiry Type <span class="text-red-500" aria-label="required field">*</span>
                                </label>
                                <select id="inquiry_type" name="inquiry_type" required
                                        aria-required="true"
                                        class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-white text-gray-700 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('inquiry_type') border-red-500 @enderror">
                                    <option value="" disabled selected class="text-gray-400">Select an option</option>
                                    <option value="general_message" {{ old('inquiry_type') == 'general_message' ? 'selected' : '' }}>General Message</option>
                                    <option value="sponsorship" {{ old('inquiry_type') == 'sponsorship' ? 'selected' : '' }}>Sponsorship Inquiry</option>
                                    <option value="membership" {{ old('inquiry_type') == 'membership' ? 'selected' : '' }}>Membership Query</option>
                                </select>
                                @error('inquiry_type')<p class="text-red-500 text-sm mt-1" role="alert">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="mb-6">
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                                Subject <span class="text-red-500" aria-label="required field">*</span>
                            </label>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required
                                   placeholder="Brief subject of your message"
                                   aria-required="true"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('subject') border-red-500 @enderror">
                            @error('subject')<p class="text-red-500 text-sm mt-1" role="alert">{{ $message }}</p>@enderror
                        </div>
                        <div class="mb-6">
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                                Message <span class="text-red-500" aria-label="required field">*</span>
                            </label>
                            <div x-data="characterCounter(1000)">
                                <textarea id="message" name="message" rows="5" required
                                          maxlength="1000"
                                          aria-required="true"
                                          placeholder="Write your message here..."
                                          class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                                <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                                    {{ strlen(old('message')) }}/1000
                                </span>
                            </div>
                            @error('message')<p class="text-red-500 text-sm mt-1" role="alert">{{ $message }}</p>@enderror
                        </div>
                        <x-recaptcha form="contact" />

                        <button type="submit"
                                @if(\App\Services\RecaptchaService::isEnabled('contact') && \App\Services\RecaptchaService::getSiteKey()) disabled data-recaptcha-submit aria-disabled="true" @endif
                                class="btn btn-primary w-full py-4 text-lg disabled:opacity-60 disabled:cursor-not-allowed">
                            <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                            <i class="fas fa-paper-plane mr-2" x-show="!loading" aria-hidden="true"></i>
                            <span x-show="!loading">Send Message</span>
                            <span x-show="loading" style="display: none;">Sending...</span>
                        </button>
                    </form>
                </div>
            </div>

            <div>
                <div class="card-luxury p-8 mb-6">
                    <h3 class="font-display font-bold text-xl mb-6">Contact Information</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-brand-50 rounded-lg flex items-center justify-center mr-4 shrink-0"><i class="fas fa-envelope text-brand-600"></i></div>
                            <div>
                                <p class="text-sm text-gray-500">Email</p>
                                <a href="mailto:{{ $settings['contact_email'] ?? 'info@ieslwa.org' }}" class="font-semibold text-brand-600 break-all">{{ $settings['contact_email'] ?? 'info@ieslwa.org' }}</a>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-brand-50 rounded-lg flex items-center justify-center mr-4 shrink-0"><i class="fas fa-phone text-brand-600"></i></div>
                            <div>
                                <p class="text-sm text-gray-500">Phone</p>
                                <a href="tel:{{ $settings['contact_phone'] ?? '' }}" class="font-semibold text-gray-700">{{ $settings['contact_phone'] ?? '+61 412 345 678' }}</a>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-brand-50 rounded-lg flex items-center justify-center mr-4 shrink-0"><i class="fas fa-map-marker-alt text-brand-600"></i></div>
                            <div>
                                <p class="text-sm text-gray-500">Address</p>
                                <p class="font-semibold text-gray-700">{{ $settings['contact_address'] ?? 'Perth, Western Australia' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-luxury p-8">
                    <h3 class="font-display font-bold text-xl mb-4">Follow Us</h3>
                    <div class="flex space-x-3">
                        @if(!empty($settings['social_facebook']))
                        <a href="{{ $settings['social_facebook'] }}" target="_blank" class="w-10 h-10 bg-brand-50 text-brand-600 hover:bg-accent-500 hover:text-white rounded-lg flex items-center justify-center transition-all hover:scale-110 shadow-sm"><i class="fab fa-facebook-f"></i></a>
                        @endif
                        @if(!empty($settings['social_twitter']))
                        <a href="{{ $settings['social_twitter'] }}" target="_blank" class="w-10 h-10 bg-brand-50 text-brand-600 hover:bg-accent-500 hover:text-white rounded-lg flex items-center justify-center transition-all hover:scale-110 shadow-sm"><i class="fab fa-twitter"></i></a>
                        @endif
                        @if(!empty($settings['social_linkedin']))
                        <a href="{{ $settings['social_linkedin'] }}" target="_blank" class="w-10 h-10 bg-brand-50 text-brand-600 hover:bg-accent-500 hover:text-white rounded-lg flex items-center justify-center transition-all hover:scale-110 shadow-sm"><i class="fab fa-linkedin-in"></i></a>
                        @endif
                        @if(!empty($settings['social_youtube']))
                        <a href="{{ $settings['social_youtube'] }}" target="_blank" class="w-10 h-10 bg-brand-50 text-brand-600 hover:bg-blue-600 hover:text-white rounded-lg flex items-center justify-center transition-all hover:scale-110 shadow-sm"><i class="fab fa-youtube"></i></a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Maps Section -->
<section class="section bg-white pt-0">
    <div class="container-custom">
        <div class="text-center mb-8">
            <h2 class="font-display font-bold text-3xl text-gray-900 mb-2">Find Us on the Map</h2>
            <p class="text-gray-600">Visit us at our location</p>
        </div>
        @php
            $mapEmbedUrl = \App\Models\Setting::googleMapsEmbedUrl($settings['contact_map_embed'] ?? null)
                ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d432740.8548742666!2d115.69116039453125!3d-31.953005!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2a32966cdb47733d%3A0x304f0b535df55d0!2sPerth%20WA%2C%20Australia!5e0!3m2!1sen!2slk!4v1704000000000!5m2!1sen!2slk';
        @endphp
        <div class="rounded-2xl overflow-hidden shadow-xl border border-gray-100">
            <iframe
                src="{{ $mapEmbedUrl }}"
                width="100%"
                height="450"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                class="w-full"
                title="IESL WA location on Google Maps">
            </iframe>
        </div>
    </div>
</section>

@endsection

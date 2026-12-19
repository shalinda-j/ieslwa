@extends('super-admin.layouts.app')

@section('title', 'SEO & Discoverability')
@section('page-title', 'SEO & Discoverability')

@section('content')
@php
    // value helper: old() → saved setting → config default
    $val = fn ($k) => old($k, $settings[$k] ?? ($defaults[$k] ?? ''));
    $on  = fn ($k) => (string) old($k, $settings[$k] ?? ($defaults[$k] ?? '0')) === '1';
    $input = 'w-full px-3 py-2.5 border border-slate-200 rounded-lg text-sm text-slate-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition';
    $label = 'block text-sm font-medium text-slate-700 mb-1.5';
    $help  = 'mt-1.5 text-xs text-slate-400';
@endphp

<div class="mb-6">
    <h2 class="text-2xl font-display font-bold text-slate-800">SEO &amp; Discoverability</h2>
    <p class="text-slate-500 text-sm mt-1">Control how IESL WA appears in Google, AI answer engines (ChatGPT, Gemini, Perplexity), voice search and on social shares. Blank fields are simply omitted — never faked.</p>
</div>

{{-- Tabs --}}
<div class="flex flex-wrap gap-2 mb-6 border-b border-slate-200">
    <a href="{{ route('super-admin.settings.index') }}"
       class="px-4 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700 border-b-2 border-transparent -mb-px">
        <i class="fas fa-envelope mr-1.5"></i> Email / SMTP
    </a>
    <a href="{{ route('super-admin.seo.index') }}"
       class="px-4 py-2.5 text-sm font-semibold text-red-600 border-b-2 border-red-500 -mb-px">
        <i class="fas fa-magnifying-glass-chart mr-1.5"></i> SEO &amp; Discoverability
    </a>
    @php $maintOn = ($siteSettings['maintenance_mode_enabled'] ?? '0') === '1'; @endphp
    <a href="{{ route('super-admin.site-status.index') }}"
       class="px-4 py-2.5 text-sm font-medium {{ $maintOn ? 'text-red-600' : 'text-slate-500' }} hover:text-slate-700 border-b-2 border-transparent -mb-px">
        <i class="fas fa-tools mr-1.5"></i> Site Status
        @if($maintOn)
            <span class="ml-1 inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700 align-middle">ON</span>
        @endif
    </a>
</div>

@if($errors->any())
<div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 text-sm text-red-700 mb-6">
    <ul class="list-disc list-inside space-y-1">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('super-admin.seo.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- ═══ General Meta (SEO) ═══ --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
            <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center"><i class="fas fa-globe text-red-600 text-sm"></i></div>
            <h3 class="font-display font-bold text-slate-800">General Meta (Search Engines)</h3>
        </div>
        <div class="grid grid-cols-1 gap-5">
            <div>
                <label for="seo_default_title" class="{{ $label }}">Default Page Title</label>
                <input type="text" id="seo_default_title" name="seo_default_title" value="{{ $val('seo_default_title') }}" class="{{ $input }}">
                <p class="{{ $help }}">Shown in the browser tab &amp; search results when a page has no title of its own. Aim for under 60 characters.</p>
            </div>
            <div>
                <label for="seo_default_description" class="{{ $label }}">Default Meta Description</label>
                <textarea id="seo_default_description" name="seo_default_description" rows="3" class="{{ $input }}">{{ $val('seo_default_description') }}</textarea>
                <p class="{{ $help }}">The snippet under the title in Google. Keep it 150–160 characters, benefit-led.</p>
            </div>
            <div>
                <label for="seo_default_keywords" class="{{ $label }}">Keywords</label>
                <textarea id="seo_default_keywords" name="seo_default_keywords" rows="2" class="{{ $input }}">{{ $val('seo_default_keywords') }}</textarea>
                <p class="{{ $help }}">Comma-separated. Minor ranking weight today, but harmless and used by some engines.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="seo_twitter_handle" class="{{ $label }}">Twitter / X Handle</label>
                    <input type="text" id="seo_twitter_handle" name="seo_twitter_handle" value="{{ $val('seo_twitter_handle') }}" placeholder="@ieslwa" class="{{ $input }}">
                </div>
                <div>
                    <label class="{{ $label }}">Social Share Image (Open Graph)</label>
                    <div class="flex items-center gap-3">
                        @php $ogImg = $settings['seo_og_image'] ?? null; @endphp
                        <div class="w-20 h-12 rounded-lg overflow-hidden border border-slate-200 bg-slate-50 flex-shrink-0">
                            <img src="{{ $ogImg ? asset('storage/' . $ogImg) : asset('images/og-default.jpg') }}" alt="Current share image" class="w-full h-full object-cover" onerror="this.style.display='none'">
                        </div>
                        <input type="file" name="seo_og_image" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-red-50 file:text-red-700 hover:file:bg-red-100 cursor-pointer">
                    </div>
                    <p class="{{ $help }}">Recommended 1200×630px. Used when the site is shared on Facebook, LinkedIn, WhatsApp, etc.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ Organisation & Contact (GEO) ═══ --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
            <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center"><i class="fas fa-building text-red-600 text-sm"></i></div>
            <h3 class="font-display font-bold text-slate-800">Organisation &amp; Contact</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label for="seo_org_name" class="{{ $label }}">Organisation Name</label>
                <input type="text" id="seo_org_name" name="seo_org_name" value="{{ $val('seo_org_name') }}" class="{{ $input }}">
            </div>
            <div class="md:col-span-2">
                <label for="seo_org_legal_name" class="{{ $label }}">Organisation Legal Name</label>
                <input type="text" id="seo_org_legal_name" name="seo_org_legal_name" value="{{ $val('seo_org_legal_name') }}" class="{{ $input }}">
            </div>
            <div>
                <label for="seo_org_email" class="{{ $label }}">Public Email</label>
                <input type="email" id="seo_org_email" name="seo_org_email" value="{{ $val('seo_org_email') }}" class="{{ $input }}">
            </div>
            <div>
                <label for="seo_org_phone" class="{{ $label }}">Public Phone <span class="text-slate-400 font-normal">(verified only)</span></label>
                <input type="text" id="seo_org_phone" name="seo_org_phone" value="{{ $val('seo_org_phone') }}" placeholder="leave blank if none" class="{{ $input }}">
                <p class="{{ $help }}">Left blank, no phone number is published in the structured data.</p>
            </div>
            <div>
                <label for="seo_org_founding_year" class="{{ $label }}">Founding Year</label>
                <input type="text" id="seo_org_founding_year" name="seo_org_founding_year" value="{{ $val('seo_org_founding_year') }}" placeholder="2020" class="{{ $input }}">
            </div>
            <div>
                <label for="seo_org_member_count" class="{{ $label }}">Approx. Member Count <span class="text-slate-400 font-normal">(verified only)</span></label>
                <input type="number" id="seo_org_member_count" name="seo_org_member_count" value="{{ $val('seo_org_member_count') }}" min="0" placeholder="leave blank if unsure" class="{{ $input }}">
            </div>
        </div>
    </div>

    {{-- ═══ Location (LEO – Local SEO) ═══ --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
            <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center"><i class="fas fa-location-dot text-red-600 text-sm"></i></div>
            <h3 class="font-display font-bold text-slate-800">Location <span class="text-xs font-normal text-slate-400">(Local SEO)</span></h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label for="seo_street_address" class="{{ $label }}">Street Address <span class="text-slate-400 font-normal">(verified only)</span></label>
                <input type="text" id="seo_street_address" name="seo_street_address" value="{{ $val('seo_street_address') }}" placeholder="leave blank if none" class="{{ $input }}">
            </div>
            <div>
                <label for="seo_locality" class="{{ $label }}">City / Suburb</label>
                <input type="text" id="seo_locality" name="seo_locality" value="{{ $val('seo_locality') }}" class="{{ $input }}">
            </div>
            <div>
                <label for="seo_region" class="{{ $label }}">State / Region</label>
                <input type="text" id="seo_region" name="seo_region" value="{{ $val('seo_region') }}" class="{{ $input }}">
            </div>
            <div>
                <label for="seo_postal_code" class="{{ $label }}">Postal Code</label>
                <input type="text" id="seo_postal_code" name="seo_postal_code" value="{{ $val('seo_postal_code') }}" class="{{ $input }}">
            </div>
            <div>
                <label for="seo_country" class="{{ $label }}">Country Code</label>
                <input type="text" id="seo_country" name="seo_country" value="{{ $val('seo_country') }}" placeholder="AU" class="{{ $input }}">
            </div>
            <div>
                <label for="seo_geo_lat" class="{{ $label }}">Latitude</label>
                <input type="text" id="seo_geo_lat" name="seo_geo_lat" value="{{ $val('seo_geo_lat') }}" class="{{ $input }}">
            </div>
            <div>
                <label for="seo_geo_lng" class="{{ $label }}">Longitude</label>
                <input type="text" id="seo_geo_lng" name="seo_geo_lng" value="{{ $val('seo_geo_lng') }}" class="{{ $input }}">
            </div>
            <div>
                <label for="seo_geo_radius" class="{{ $label }}">Service Radius (km)</label>
                <input type="number" id="seo_geo_radius" name="seo_geo_radius" value="{{ $val('seo_geo_radius') }}" min="0" class="{{ $input }}">
            </div>
            <div>
                <label for="seo_price_range" class="{{ $label }}">Price Range</label>
                <input type="text" id="seo_price_range" name="seo_price_range" value="{{ $val('seo_price_range') }}" placeholder="$" class="{{ $input }}">
            </div>
            <div>
                <label for="seo_open_time" class="{{ $label }}">Opens</label>
                <input type="time" id="seo_open_time" name="seo_open_time" value="{{ $val('seo_open_time') }}" class="{{ $input }}">
            </div>
            <div>
                <label for="seo_close_time" class="{{ $label }}">Closes</label>
                <input type="time" id="seo_close_time" name="seo_close_time" value="{{ $val('seo_close_time') }}" class="{{ $input }}">
            </div>
        </div>
    </div>

    {{-- ═══ Social Profiles (sameAs) ═══ --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
            <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center"><i class="fas fa-share-nodes text-red-600 text-sm"></i></div>
            <h3 class="font-display font-bold text-slate-800">Verified Social Profiles</h3>
        </div>
        <p class="text-xs text-slate-500 mb-4">Full URLs only (e.g. <code>https://www.linkedin.com/company/iesl-wa</code>). These feed schema.org <code>sameAs</code> and help search/AI engines confirm your identity. Leave blank any you don't have — unverified guesses hurt more than they help.</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach([
                'seo_social_facebook' => ['Facebook', 'fa-facebook'],
                'seo_social_linkedin' => ['LinkedIn', 'fa-linkedin'],
                'seo_social_twitter'  => ['Twitter / X', 'fa-x-twitter'],
                'seo_social_instagram'=> ['Instagram', 'fa-instagram'],
                'seo_social_youtube'  => ['YouTube', 'fa-youtube'],
            ] as $k => [$lbl, $icon])
            <div>
                <label for="{{ $k }}" class="{{ $label }}"><i class="fab {{ $icon }} mr-1 text-slate-400"></i> {{ $lbl }}</label>
                <input type="url" id="{{ $k }}" name="{{ $k }}" value="{{ $val($k) }}" placeholder="https://" class="{{ $input }}">
            </div>
            @endforeach
        </div>
    </div>

    {{-- ═══ AI & Answer Engines (GEO / AEO) ═══ --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
            <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center"><i class="fas fa-robot text-red-600 text-sm"></i></div>
            <h3 class="font-display font-bold text-slate-800">AI &amp; Answer Engines <span class="text-xs font-normal text-slate-400">(GEO / AEO)</span></h3>
        </div>
        <div class="grid grid-cols-1 gap-5">
            <div>
                <label for="seo_ai_summary" class="{{ $label }}">One-paragraph Summary for AI</label>
                <textarea id="seo_ai_summary" name="seo_ai_summary" rows="3" class="{{ $input }}">{{ $val('seo_ai_summary') }}</textarea>
                <p class="{{ $help }}">A clear, factual description AI engines can quote directly. Also used at the top of <code>/llms.txt</code>.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="seo_knows_about" class="{{ $label }}">Areas of Expertise</label>
                    <textarea id="seo_knows_about" name="seo_knows_about" rows="5" class="{{ $input }}">{{ $val('seo_knows_about') }}</textarea>
                    <p class="{{ $help }}">One per line (or comma-separated). Feeds <code>knowsAbout</code> in the Organization schema.</p>
                </div>
                <div>
                    <label for="seo_knows_language" class="{{ $label }}">Languages</label>
                    <input type="text" id="seo_knows_language" name="seo_knows_language" value="{{ $val('seo_knows_language') }}" class="{{ $input }}">
                    <p class="{{ $help }}">Comma-separated, e.g. English, Sinhala, Tamil.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ Ratings (anti-spam: only emitted when set) ═══ --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
            <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center"><i class="fas fa-star text-red-600 text-sm"></i></div>
            <h3 class="font-display font-bold text-slate-800">Aggregate Rating <span class="text-xs font-normal text-slate-400">(optional)</span></h3>
        </div>
        <div class="bg-amber-50 border border-amber-200 rounded-lg px-4 py-3 text-xs text-amber-800 mb-4">
            <i class="fas fa-triangle-exclamation mr-1"></i> Only enter a rating backed by <strong>real reviews</strong>. Fabricated ratings violate Google's spam policy and can get the site penalised. Leave both blank to publish no rating.
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="seo_rating_value" class="{{ $label }}">Rating Value (0–5)</label>
                <input type="number" step="0.1" min="0" max="5" id="seo_rating_value" name="seo_rating_value" value="{{ $val('seo_rating_value') }}" class="{{ $input }}">
            </div>
            <div>
                <label for="seo_rating_count" class="{{ $label }}">Number of Reviews</label>
                <input type="number" min="0" id="seo_rating_count" name="seo_rating_count" value="{{ $val('seo_rating_count') }}" class="{{ $input }}">
            </div>
        </div>
    </div>

    {{-- ═══ Discoverability toggles ═══ --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
            <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center"><i class="fas fa-sliders text-red-600 text-sm"></i></div>
            <h3 class="font-display font-bold text-slate-800">Discoverability Controls</h3>
        </div>
        <div class="space-y-4">
            @foreach([
                'seo_search_indexing' => ['Allow search engines to index this site', 'Turn OFF only on staging. When off, every page sends <code>noindex, nofollow</code>.'],
                'seo_enable_llms_txt' => ['Serve <code>/llms.txt</code> for AI crawlers', 'Publishes a clean Markdown summary at <code>/llms.txt</code> (Generative Engine Optimization standard).'],
                'seo_enable_speakable'=> ['Emit Speakable schema for voice search', 'Marks key content as speakable for Google Assistant / Siri / Alexa (Answer Engine Optimization).'],
            ] as $k => [$lbl, $desc])
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" name="{{ $k }}" value="1" {{ $on($k) ? 'checked' : '' }}
                       class="mt-0.5 w-5 h-5 rounded border-slate-300 text-red-600 focus:ring-red-500">
                <span>
                    <span class="block text-sm font-medium text-slate-700">{!! $lbl !!}</span>
                    <span class="block text-xs text-slate-400">{!! $desc !!}</span>
                </span>
            </label>
            @endforeach
        </div>
    </div>

    <div class="flex items-center justify-between">
        <div class="flex flex-wrap gap-3 text-xs">
            <a href="{{ url('/llms.txt') }}" target="_blank" class="text-slate-500 hover:text-red-600"><i class="fas fa-arrow-up-right-from-square mr-1"></i> View /llms.txt</a>
            <a href="{{ url('/sitemap.xml') }}" target="_blank" class="text-slate-500 hover:text-red-600"><i class="fas fa-arrow-up-right-from-square mr-1"></i> View /sitemap.xml</a>
            <a href="https://search.google.com/test/rich-results?url={{ urlencode(url('/')) }}" target="_blank" class="text-slate-500 hover:text-red-600"><i class="fas fa-arrow-up-right-from-square mr-1"></i> Test Rich Results</a>
        </div>
        <button type="submit" class="inline-flex items-center px-6 py-3 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-red-600/20 transition-all focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
            <i class="fas fa-save mr-2"></i> Save SEO Settings
        </button>
    </div>
</form>
@endsection

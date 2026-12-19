@extends('admin.layouts.app')

@section('title', 'Settings')
@section('page-title', 'Site Settings')

@section('content')
<div class="max-w-4xl">
    @if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6 shadow-sm">
        <div class="flex items-start space-x-3">
            <i class="fas fa-exclamation-circle text-red-500 mt-0.5 flex-shrink-0" aria-hidden="true"></i>
            <div>
                <h4 class="font-bold text-sm">Please correct the following errors:</h4>
                <ul class="list-disc pl-5 mt-1 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <!-- Site Information -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 mb-6" x-data="{ loading: false }">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" @submit="loading = true">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-800">Site Information</h3>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition text-sm disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                    <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                    <i class="fas fa-save mr-2" x-show="!loading" aria-hidden="true"></i>
                    <span x-show="!loading">Save</span>
                    <span x-show="loading" style="display: none;">Saving...</span>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Site Name
                        <x-help-tip title="Site Name" text="Your organisation's name. Appears in the browser tab, header and across the site." />
                    </label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'IESL WA' }}" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tagline</label>
                    <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Site Logo
                        <x-help-tip title="Site Logo" text="Shown in the header and footer. Use a transparent PNG; a wide landscape shape works best." />
                    </label>
                    <div class="border-2 border-dashed border-slate-200 rounded-lg p-4 text-center hover:border-blue-400 transition cursor-pointer" onclick="document.getElementById('site_logo').click()">
                        <input type="file" name="site_logo" id="site_logo" accept="image/*" class="hidden" onchange="previewImage(this, 'logoPreview', 'logoPreviewImg', 'logoUploadPlaceholder')">
                        <div id="logoPreview" class="hidden mb-3">
                            <img id="logoPreviewImg" src="" alt="Logo Preview" class="max-h-12 mx-auto">
                            <button type="button" onclick="clearLogoPreview()" class="mt-2 text-red-500 text-sm hover:text-red-700">
                                <i class="fas fa-times mr-1" aria-hidden="true"></i>Remove
                            </button>
                        </div>
                        <div id="logoUploadPlaceholder">
                            @if(isset($settings['site_logo']))
                            <img src="{{ asset('storage/' . $settings['site_logo']) }}" class="h-12 mb-2" alt="Current Logo">
                            @else
                            <i class="fas fa-cloud-upload-alt text-3xl text-slate-300 mb-2" aria-hidden="true"></i>
                            @endif
                            <p class="text-slate-500 text-sm">{{ isset($settings['site_logo']) ? 'Click to replace logo' : 'Click to upload logo' }}</p>
                        </div>
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Site Favicon</label>
                    <div class="border-2 border-dashed border-slate-200 rounded-lg p-4 text-center hover:border-blue-400 transition cursor-pointer" onclick="document.getElementById('site_favicon').click()">
                        <input type="file" name="site_favicon" id="site_favicon" accept="image/*,.ico" class="hidden" onchange="previewImage(this, 'faviconPreview', 'faviconPreviewImg', 'faviconUploadPlaceholder')">
                        <div id="faviconPreview" class="hidden mb-3">
                            <img id="faviconPreviewImg" src="" alt="Favicon Preview" class="max-h-8 mx-auto">
                            <button type="button" onclick="clearFaviconPreview()" class="mt-2 text-red-500 text-sm hover:text-red-700">
                                <i class="fas fa-times mr-1" aria-hidden="true"></i>Remove
                            </button>
                        </div>
                        <div id="faviconUploadPlaceholder">
                            @if(isset($settings['site_favicon']))
                            <img src="{{ asset('storage/' . $settings['site_favicon']) }}" class="h-8 w-8 mb-2 mx-auto" alt="Current Favicon">
                            @else
                            <i class="fas fa-cloud-upload-alt text-3xl text-slate-300 mb-2" aria-hidden="true"></i>
                            @endif
                            <p class="text-slate-500 text-sm">{{ isset($settings['site_favicon']) ? 'Click to replace favicon' : 'Click to upload favicon' }}</p>
                            <p class="text-xs text-slate-400 mt-1">Recommended size: 32x32px or 16x16px. Formats: ICO, PNG, JPG.</p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Org Settings -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 mb-6" x-data="{ loading: false }">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" @submit="loading = true">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-800">Org Settings</h3>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition text-sm disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                    <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                    <i class="fas fa-save mr-2" x-show="!loading" aria-hidden="true"></i>
                    <span x-show="!loading">Save</span>
                    <span x-show="loading" style="display: none;">Saving...</span>
                </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Enable/Disable switch -->
                <div class="md:col-span-2 flex items-center gap-3 bg-slate-50 p-4 rounded-lg border border-slate-100">
                    <input type="hidden" name="home_accreditation_enabled" value="0">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="home_accreditation_enabled" value="1" class="sr-only peer" {{ ($settings['home_accreditation_enabled'] ?? '1') == '1' ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        <span class="ms-3 text-sm font-medium text-slate-700">Enable Accreditation Banner on Homepage</span>
                    </label>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Eyebrow Text</label>
                    <input type="text" name="home_accreditation_eyebrow" value="{{ $settings['home_accreditation_eyebrow'] ?? 'PROUDLY ACCREDITED BY' }}" placeholder="PROUDLY ACCREDITED BY" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Accreditation Title</label>
                    <input type="text" name="home_accreditation_title" value="{{ $settings['home_accreditation_title'] ?? 'Engineers Australia' }}" placeholder="Engineers Australia" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Accreditation Subtitle</label>
                    <input type="text" name="home_accreditation_subtitle" value="{{ $settings['home_accreditation_subtitle'] ?? 'Accredited member organisation' }}" placeholder="Accredited member organisation" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Accreditation Link (MOU)</label>
                    <input type="url" name="home_accreditation_link" value="{{ $settings['home_accreditation_link'] ?? '' }}" placeholder="https://example.com/mou-document" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Accreditation Logo</label>
                    <div class="border-2 border-dashed border-slate-200 rounded-lg p-4 text-center hover:border-blue-400 transition cursor-pointer" onclick="if(!event.target.closest('button')) document.getElementById('home_accreditation_logo').click()">
                        <input type="file" name="home_accreditation_logo" id="home_accreditation_logo" accept="image/*" class="hidden" onchange="previewImage(this, 'accreditationPreview', 'accreditationPreviewImg', 'accreditationUploadPlaceholder')">
                        <div id="accreditationPreview" class="hidden mb-3">
                            <img id="accreditationPreviewImg" src="" alt="Accreditation Logo Preview" class="max-h-12 mx-auto">
                            <button type="button" onclick="clearAccreditationPreview(event)" class="mt-2 text-red-500 text-sm hover:text-red-700">
                                <i class="fas fa-times mr-1" aria-hidden="true"></i>Remove
                            </button>
                        </div>
                        <div id="accreditationUploadPlaceholder">
                            @if(isset($settings['home_accreditation_logo']) && $settings['home_accreditation_logo'])
                            <img src="{{ asset('storage/' . $settings['home_accreditation_logo']) }}" class="h-12 mb-2 mx-auto" alt="Current Accreditation Logo">
                            @else
                            <i class="fas fa-cloud-upload-alt text-3xl text-slate-300 mb-2" aria-hidden="true"></i>
                            @endif
                            <p class="text-slate-500 text-sm">{{ isset($settings['home_accreditation_logo']) && $settings['home_accreditation_logo'] ? 'Click to replace logo' : 'Click to upload logo' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Home Page Content -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 mb-6" x-data="{ loading: false }">
        <form action="{{ route('admin.settings.update') }}" method="POST" @submit="loading = true">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-800">Home Page Content</h3>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition text-sm disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                    <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                    <i class="fas fa-save mr-2" x-show="!loading" aria-hidden="true"></i>
                    <span x-show="!loading">Save</span>
                    <span x-show="loading" style="display: none;">Saving...</span>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <h4 class="font-medium text-slate-600 mb-2 border-b border-slate-200 pb-1">Welcome Section (Fallback)</h4>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Title</label>
                    <input type="text" name="home_welcome_title" value="{{ $settings['home_welcome_title'] ?? '' }}" placeholder="Welcome to IESL WA" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Subtitle</label>
                    <input type="text" name="home_welcome_subtitle" value="{{ $settings['home_welcome_subtitle'] ?? '' }}" placeholder="Institution of Engineers..." class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                    <div x-data="characterCounter(500)">
                        <textarea name="home_welcome_desc" rows="2" maxlength="500" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">{{ $settings['home_welcome_desc'] ?? '' }}</textarea>
                        <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                            {{ strlen($settings['home_welcome_desc'] ?? '') }}/500
                        </span>
                    </div>
                </div>

                <div class="md:col-span-2 mt-2">
                    <h4 class="font-medium text-slate-600 mb-2 border-b border-slate-200 pb-1">Stats Section</h4>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Active Members Count</label>
                    <input type="text" name="home_stats_members" value="{{ $settings['home_stats_members'] ?? '500+' }}" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Events Hosted Count</label>
                    <input type="text" name="home_stats_events" value="{{ $settings['home_stats_events'] ?? '100+' }}" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Years of Excellence</label>
                    <input type="text" name="home_stats_years" value="{{ $settings['home_stats_years'] ?? '25+' }}" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Network Reach</label>
                    <input type="text" name="home_stats_global" value="{{ $settings['home_stats_global'] ?? 'Global' }}" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="md:col-span-2 mt-2">
                    <h4 class="font-medium text-slate-600 mb-2 border-b border-slate-200 pb-1">About Section Excerpt</h4>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Title</label>
                    <input type="text" name="home_about_title" value="{{ $settings['home_about_title'] ?? '' }}" placeholder="Empowering Engineers..." class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Subtitle</label>
                    <input type="text" name="home_about_subtitle" value="{{ $settings['home_about_subtitle'] ?? '' }}" placeholder="Building the Future" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Content Excerpt</label>
                    <div x-data="characterCounter(500)">
                        <textarea name="home_about_excerpt" rows="3" maxlength="500" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">{{ $settings['home_about_excerpt'] ?? '' }}</textarea>
                        <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                            {{ strlen($settings['home_about_excerpt'] ?? '') }}/500
                        </span>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">External Link Text (Optional)</label>
                    <input type="text" name="home_about_external_link_text" value="{{ $settings['home_about_external_link_text'] ?? '' }}" placeholder="e.g. Read Our History" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">External Link URL (Optional)</label>
                    <input type="url" name="home_about_external_link" value="{{ $settings['home_about_external_link'] ?? '' }}" placeholder="https://example.com/history" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="md:col-span-2 mt-2">
                    <h4 class="font-medium text-slate-600 mb-2 border-b border-slate-200 pb-1">CTA Section (Bottom)</h4>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Title</label>
                    <input type="text" name="home_cta_title" value="{{ $settings['home_cta_title'] ?? '' }}" placeholder="Ready to Join?" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                    <input type="text" name="home_cta_desc" value="{{ $settings['home_cta_desc'] ?? '' }}" placeholder="Become part of a vibrant community..." class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </form>
    </div>

    <!-- Footer Content -->
     <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 mb-6" x-data="{ loading: false }">
        <form action="{{ route('admin.settings.update') }}" method="POST" @submit="loading = true">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-800">Footer Content</h3>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition text-sm disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                    <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                    <i class="fas fa-save mr-2" x-show="!loading" aria-hidden="true"></i>
                    <span x-show="!loading">Save</span>
                    <span x-show="loading" style="display: none;">Saving...</span>
                </button>
            </div>
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Footer About Text</label>
                    <div x-data="characterCounter(500)">
                        <textarea name="footer_about" rows="3" maxlength="500" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">{{ $settings['footer_about'] ?? '' }}</textarea>
                        <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                            {{ strlen($settings['footer_about'] ?? '') }}/500
                        </span>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Contact Information -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 mb-6" x-data="{ loading: false }">
        <form action="{{ route('admin.settings.update') }}" method="POST" @submit="loading = true">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-800">Contact Information</h3>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition text-sm disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                    <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                    <i class="fas fa-save mr-2" x-show="!loading" aria-hidden="true"></i>
                    <span x-show="!loading">Save</span>
                    <span x-show="loading" style="display: none;">Saving...</span>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email
                        <x-help-tip title="Contact Email" text="The public address shown on the Contact page. Messages from the contact form are also delivered here." />
                    </label>
                    <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Membership Applications — Notify Email
                        <x-help-tip title="Notify Email" text="New membership applications are emailed here, e.g. the President. Falls back to the contact email if left blank." />
                    </label>
                    <input type="email" name="membership_notification_email" value="{{ $settings['membership_notification_email'] ?? '' }}" placeholder="president@ieslwa.org" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <p class="text-xs text-slate-400 mt-1">New membership applications are emailed here (e.g. the President). Falls back to the contact email if left blank.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
                    <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Address</label>
                    <div x-data="characterCounter(300)">
                        <textarea name="contact_address" rows="2" maxlength="300" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ $settings['contact_address'] ?? '' }}</textarea>
                        <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                            {{ strlen($settings['contact_address'] ?? '') }}/300
                        </span>
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Map Embed Code (Iframe)
                        <x-help-tip title="Map Embed" text="In Google Maps, click Share then Embed a map, and paste the full iframe code here to show a map on the Contact page." />
                    </label>
                    <div x-data="characterCounter(2000)">
                        <textarea name="contact_map_embed" rows="4" maxlength="2000" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent font-mono text-xs">{{ $settings['contact_map_embed'] ?? '' }}</textarea>
                        <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                            {{ strlen($settings['contact_map_embed'] ?? '') }}/2000
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">Paste the Google Maps embed HTML code here.</p>
                </div>
            </div>
        </form>
    </div>

    <!-- Social Media -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 mb-6" x-data="{ loading: false }">
        <form action="{{ route('admin.settings.update') }}" method="POST" @submit="loading = true">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-800">Social Media</h3>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition text-sm disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                    <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                    <i class="fas fa-save mr-2" x-show="!loading" aria-hidden="true"></i>
                    <span x-show="!loading">Save</span>
                    <span x-show="loading" style="display: none;">Saving...</span>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1"><i class="fab fa-facebook text-blue-600 mr-2"></i>Facebook URL
                        <x-help-tip title="Social Links" text="Paste the full link to your page, e.g. https://facebook.com/yourpage. Leave a field blank to hide that icon in the footer." />
                    </label>
                    <input type="url" name="social_facebook" value="{{ $settings['social_facebook'] ?? '' }}" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1"><i class="fab fa-twitter text-sky-500 mr-2"></i>Twitter URL</label>
                    <input type="url" name="social_twitter" value="{{ $settings['social_twitter'] ?? '' }}" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1"><i class="fab fa-linkedin text-blue-700 mr-2"></i>LinkedIn URL</label>
                    <input type="url" name="social_linkedin" value="{{ $settings['social_linkedin'] ?? '' }}" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1"><i class="fab fa-youtube text-red-600 mr-2"></i>YouTube URL</label>
                    <input type="url" name="social_youtube" value="{{ $settings['social_youtube'] ?? '' }}" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>
        </form>
    </div>


</div>

@push('scripts')
<script>
function clearLogoPreview() {
    const input = document.getElementById('site_logo');
    const previewContainer = document.getElementById('logoPreview');
    const placeholder = document.getElementById('logoUploadPlaceholder');
    const previewImg = document.getElementById('logoPreviewImg');

    input.value = '';
    previewContainer.classList.add('hidden');
    placeholder.classList.remove('hidden');
    previewImg.src = '';
}

function clearFaviconPreview() {
    const input = document.getElementById('site_favicon');
    const previewContainer = document.getElementById('faviconPreview');
    const placeholder = document.getElementById('faviconUploadPlaceholder');
    const previewImg = document.getElementById('faviconPreviewImg');

    input.value = '';
    previewContainer.classList.add('hidden');
    placeholder.classList.remove('hidden');
    previewImg.src = '';
}

function clearAccreditationPreview(event) {
    if (event) {
        event.stopPropagation();
    }
    const input = document.getElementById('home_accreditation_logo');
    const previewContainer = document.getElementById('accreditationPreview');
    const placeholder = document.getElementById('accreditationUploadPlaceholder');
    const previewImg = document.getElementById('accreditationPreviewImg');

    input.value = '';
    previewContainer.classList.add('hidden');
    placeholder.classList.remove('hidden');
    previewImg.src = '';
}
</script>
@endpush
@endsection
@extends('admin.layouts.app')

@section('title', 'Sponsors')
@section('page-title', 'Sponsor Management')

@section('content')
@php
    use App\Models\Sponsor;

    // Editable copy for the public /sponsors page (mirrors PAGE_DEFAULTS).
    $fieldGroups = [
        'Section heading (top of the /sponsors page)' => [
            'sponsors_hero_title'    => ['label' => 'Heading', 'type' => 'text'],
            'sponsors_hero_subtitle' => ['label' => 'Subtitle', 'type' => 'textarea'],
        ],
        '"Become a Sponsor" call-to-action' => [
            'sponsors_cta_title'    => ['label' => 'CTA title', 'type' => 'text'],
            'sponsors_cta_subtitle' => ['label' => 'CTA subtitle', 'type' => 'textarea'],
            'sponsors_cta_button'   => ['label' => 'Button label', 'type' => 'text'],
            'sponsors_cta_link'     => ['label' => 'Button link (leave blank for the Contact page)', 'type' => 'text'],
        ],
    ];

    $tierOrder = array_keys(Sponsor::TIER_ORDER);
    $presentTiers = collect($tierOrder)->filter(fn ($t) => isset($sponsors[$t]) && $sponsors[$t]->isNotEmpty())->values();
@endphp

{{-- ── DISPLAY SETTINGS ── --}}
<div class="mb-6">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-4">
        <form action="{{ route('admin.sponsors.settings.update') }}" method="POST" class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            @csrf
            <div class="flex flex-col gap-3">
                <label class="flex items-center gap-3 cursor-pointer select-none">
                    <input type="checkbox" name="sponsor_strip_enabled" value="1" {{ in_array((string) $stripEnabled, ['1', 'true'], true) ? 'checked' : '' }} class="rounded text-brand-600 focus:ring-brand-400 w-5 h-5">
                    <span>
                        <span class="block text-sm font-semibold text-slate-700">
                            Show sponsor logo strip at the bottom of every page
                            <x-help-tip title="Sponsor strip" text="While ticked, an auto-scrolling strip of your active sponsor logos appears at the bottom of every public page. Untick and Save to hide it everywhere." placement="bottom" />
                        </span>
                        <span class="block text-xs text-slate-500">Auto-scrolling logo carousel shown site-wide. Uses your active sponsors below.</span>
                    </span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer select-none">
                    <input type="checkbox" name="sponsors_page_under_development" value="1" {{ in_array((string) $pageUnderDevelopment, ['1', 'true'], true) ? 'checked' : '' }} class="rounded text-amber-500 focus:ring-amber-400 w-5 h-5">
                    <span>
                        <span class="block text-sm font-semibold text-slate-700">
                            Show &ldquo;Under Development&rdquo; page for /sponsors
                            <x-help-tip title="Under Development" text="While ticked, the public /sponsors page shows a 'Coming Soon' message instead of the live page. Untick and Save to publish." placement="bottom" />
                        </span>
                        <span class="block text-xs text-slate-500">Temporarily hides the live sponsors page behind a 'Coming Soon' screen.</span>
                    </span>
                </label>
                <label class="flex flex-col gap-1.5 pt-1">
                    <span class="text-sm font-semibold text-slate-700">
                        Partner enquiry notifications go to
                        <x-help-tip title="Partner notification email" text="Where 'Become a Partner' enquiry notifications are sent. Leave blank to fall back to the membership notify address, then the general contact email." placement="bottom" />
                    </span>
                    <input type="email" name="partner_notification_email" value="{{ old('partner_notification_email', $partnerNotificationEmail) }}"
                           placeholder="info@ieslwa.org"
                           class="rounded border border-slate-300 px-3 py-1.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 sm:w-80">
                </label>
            </div>
            <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-1.5 rounded-md text-xs font-medium transition whitespace-nowrap shadow-sm flex items-center gap-1.5">
                <i class="fas fa-save" aria-hidden="true"></i> Save
            </button>
        </form>
    </div>
</div>

{{-- ── PAGE CONTENT (editable copy for /sponsors) ── --}}
<div class="bg-white rounded-xl shadow-sm border border-slate-100 mb-8 overflow-hidden" x-data="{ open: {{ $errors->any() ? 'true' : 'false' }} }">
    <button type="button" @click="open = !open" class="w-full flex justify-between items-center px-6 py-4 text-left hover:bg-slate-50 transition">
        <span class="text-base font-semibold text-slate-800 flex items-center gap-2">
            <i class="fas fa-file-alt text-amber-500 text-lg" aria-hidden="true"></i>
            Sponsors Page Content
            <span class="ml-1 text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full font-medium">/sponsors page</span>
        </span>
        <i class="fas text-slate-400 transition-transform" :class="open ? 'fa-chevron-up' : 'fa-chevron-down'" aria-hidden="true"></i>
    </button>

    <div x-show="open" x-cloak class="border-t border-slate-100 p-6">
        <form action="{{ route('admin.sponsors.page-settings.update') }}" method="POST" class="space-y-7">
            @csrf
            @foreach($fieldGroups as $groupTitle => $fields)
            <fieldset>
                <legend class="text-sm font-semibold text-slate-700 mb-3 pb-1 border-b border-slate-100 w-full">{{ $groupTitle }}</legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($fields as $key => $cfg)
                    @php $value = old($key, $pageSettings[$key] ?? ''); @endphp
                    <div class="{{ $cfg['type'] === 'textarea' ? 'md:col-span-2' : '' }}">
                        <label for="{{ $key }}" class="block text-xs font-medium text-slate-600 mb-1">{{ $cfg['label'] }}</label>
                        @if($cfg['type'] === 'textarea')
                        <textarea id="{{ $key }}" name="{{ $key }}" rows="2"
                                  class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">{{ $value }}</textarea>
                        @else
                        <input type="text" id="{{ $key }}" name="{{ $key }}" value="{{ $value }}"
                               class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                        @endif
                    </div>
                    @endforeach
                </div>
            </fieldset>
            @endforeach

            <div class="flex justify-end pt-2 border-t border-slate-100">
                <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white px-5 py-2 rounded-lg transition flex items-center text-sm font-medium">
                    <i class="fas fa-save mr-2" aria-hidden="true"></i> Save Page Content
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── SPONSORS LIST (grouped + filterable by tier) ── --}}
<div x-data="{ tier: 'all' }">
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
        <p class="text-slate-600">Manage sponsors — grouped by tier. Use <span class="font-medium">Order</span> to sort within a tier.</p>
        <a href="{{ route('admin.sponsors.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition flex items-center self-start sm:self-auto">
            <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add Sponsor
        </a>
    </div>

    @if($presentTiers->isEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 px-6 py-12 text-center text-slate-400">
            <i class="fas fa-handshake text-4xl mb-3 block" aria-hidden="true"></i>
            No sponsors yet. <a href="{{ route('admin.sponsors.create') }}" class="text-blue-600 hover:underline">Add your first sponsor</a>
        </div>
    @else
        {{-- Filter pills --}}
        <div class="flex flex-wrap gap-2 mb-5">
            <button type="button" @click="tier = 'all'" :class="tier === 'all' ? 'bg-blue-600 text-white' : 'bg-white text-slate-600 border border-slate-200'" class="px-3 py-1.5 rounded-full text-xs font-medium transition">All</button>
            @foreach($presentTiers as $t)
            <button type="button" @click="tier = '{{ $t }}'" :class="tier === '{{ $t }}' ? 'bg-blue-600 text-white' : 'bg-white text-slate-600 border border-slate-200'" class="px-3 py-1.5 rounded-full text-xs font-medium transition">
                {{ Sponsor::tierLabel($t) }} ({{ $sponsors[$t]->count() }})
            </button>
            @endforeach
        </div>

        @foreach($presentTiers as $t)
        <div x-show="tier === 'all' || tier === '{{ $t }}'" class="mb-6">
            <h3 class="text-sm font-semibold text-slate-700 mb-2 flex items-center gap-2">
                <span class="text-xs px-2 py-0.5 rounded-full {{ ($sponsors[$t]->first())->tier_color }}">{{ Sponsor::tierLabel($t) }}</span>
            </h3>
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-600">Logo</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-600">Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-600">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-600">Order</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-slate-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($sponsors[$t] as $sponsor)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4">
                                <img src="{{ $sponsor->getLogoUrl() }}" class="h-10 w-auto max-w-24 object-contain bg-gray-50 rounded p-1" alt="{{ $sponsor->name }}">
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-800">{{ $sponsor->name }}</p>
                                @if($sponsor->website_url)
                                <a href="{{ $sponsor->website_url }}" target="_blank" class="text-xs text-blue-500 hover:underline">{{ Str::limit($sponsor->website_url, 30) }}</a>
                                @endif
                                @if($sponsor->description)
                                <p class="text-xs text-slate-400 mt-0.5">{{ Str::limit($sponsor->description, 60) }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($sponsor->is_active)
                                <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Active</span>
                                @else
                                <span class="bg-slate-100 text-slate-600 text-xs px-2 py-1 rounded-full">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $sponsor->sort_order }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <form action="{{ route('admin.sponsors.toggle', $sponsor->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-slate-500 hover:text-blue-600 mr-2" aria-label="Toggle status for {{ $sponsor->name }}" title="Toggle Status">
                                        <i class="fas fa-power-off" aria-hidden="true"></i>
                                    </button>
                                </form>
                                <a href="{{ route('admin.sponsors.edit', $sponsor->id) }}" class="text-blue-600 hover:text-blue-800 mr-3" aria-label="Edit {{ $sponsor->name }}">
                                    <i class="fas fa-edit" aria-hidden="true"></i>
                                </a>
                                <form action="{{ route('admin.sponsors.destroy', $sponsor->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this sponsor?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" aria-label="Delete {{ $sponsor->name }}">
                                        <i class="fas fa-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endforeach
    @endif
</div>
@endsection

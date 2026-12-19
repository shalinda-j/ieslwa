@extends('admin.layouts.app')

@section('title', 'Add Sponsor')
@section('page-title', 'Add New Sponsor')

@section('content')
<div class="max-w-2xl" x-data="{ loading: false }">
    <div class="mb-6">
        <a href="{{ route('admin.sponsors.index') }}" class="text-slate-600 hover:text-blue-600 transition">
            <i class="fas fa-arrow-left mr-2"></i>Back to Sponsors
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
        <form action="{{ route('admin.sponsors.store') }}" method="POST" enctype="multipart/form-data" @submit="loading = true">
            @csrf

            <div class="space-y-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Sponsor Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('name') border-red-500 @enderror"
                           placeholder="Enter sponsor name" required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Logo Upload -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Logo
                        <x-help-tip title="Logo" text="Optional. Use a transparent PNG or SVG so it sits cleanly on the page (max 2MB). When empty, the card shows a tier-coloured star placeholder." tone="warn" />
                    </label>
                    <x-image-dropzone name="logo" label="sponsor logo" help="PNG, JPG, SVG or WebP (max 2MB) — optional" />
                    @error('logo')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Website URL -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Website URL
                        <x-help-tip text="The card links here in a new tab. Use the full address starting with https://." />
                    </label>
                    <input type="url" name="website_url" value="{{ old('website_url') }}"
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="https://example.com">
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Description
                        <x-help-tip text="Optional short blurb. Shown beside the logo for the Principal sponsor's spotlight card." />
                    </label>
                    <textarea name="description" rows="3"
                              class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                              placeholder="A short line about this sponsor (mainly used by the Principal sponsor).">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tier -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Sponsor Tier *
                        <x-help-tip title="Tier" text="Principal is the single headline sponsor shown in the spotlight at the top. Higher tiers (Platinum, Gold) appear larger and earlier; choose General for general supporters." />
                    </label>
                    <select name="tier" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" required>
                        <option value="principal" {{ old('tier') == 'principal' ? 'selected' : '' }}>Principal Sponsor (headline)</option>
                        <option value="platinum" {{ old('tier') == 'platinum' ? 'selected' : '' }}>Platinum</option>
                        <option value="gold" {{ old('tier') == 'gold' ? 'selected' : '' }}>Gold</option>
                        <option value="silver" {{ old('tier') == 'silver' ? 'selected' : '' }}>Silver</option>
                        <option value="bronze" {{ old('tier') == 'bronze' ? 'selected' : '' }}>Bronze</option>
                        <option value="general" {{ old('tier', 'general') == 'general' ? 'selected' : '' }}>General</option>
                    </select>
                </div>

                <!-- Sort Order -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Sort Order
                        <x-help-tip text="Lower numbers show first within the same tier. Use it to fine-tune the order." />
                    </label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}"
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           min="0">
                </div>

                <!-- Active Status -->
                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                               class="w-5 h-5 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                        <span class="ml-3 text-sm font-medium text-slate-700">Active</span>
                    </label>
                    <x-help-tip class="ml-1" text="Only active sponsors appear on the public site. Untick to hide without deleting." placement="left" tone="warn" />
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-slate-100">
                <a href="{{ route('admin.sponsors.index') }}" class="px-6 py-2.5 border border-slate-200 text-slate-600 rounded-lg hover:bg-slate-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                    <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                    <i class="fas fa-save mr-2" x-show="!loading"></i>
                    <span x-show="!loading">Add Sponsor</span>
                    <span x-show="loading" style="display: none;">Adding...</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
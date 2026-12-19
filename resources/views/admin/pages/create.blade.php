@extends('admin.layouts.app')

@section('title', 'Create Page')
@section('page-title', 'Create New Page')

@section('content')
<div class="max-w-4xl" x-data="{ loading: false }">
    <form action="{{ route('admin.pages.store') }}" method="POST" class="space-y-6" @submit="loading = true">
        @csrf

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Page Details</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Title *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        placeholder="Page title">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Slug
                        <x-help-tip title="Slug" text="The web address for this page, e.g. /privacy-policy. Use lowercase words separated by hyphens. Leave blank to auto-generate from the title." />
                    </label>
                    <input type="text" name="slug" value="{{ old('slug') }}"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        placeholder="page-url-slug (auto-generated if empty)">
                    @error('slug')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Parent Page</label>
                    <select name="parent_id" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">No Parent (Root Page)</option>
                        @foreach($parentPages as $parent)
                            <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                {{ $parent->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Content</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Excerpt</label>
                    <textarea name="excerpt" rows="2"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        placeholder="Short description of the page">{{ old('excerpt') }}</textarea>
                </div>

                <div>
                    <label for="content" class="block text-sm font-medium text-slate-700 mb-2">Content</label>
                    <textarea name="content" id="content" rows="10"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        placeholder="Page content...">{{ old('content') }}</textarea>

                    <x-ocr-uploader target="content" label="Auto-fill page content from a document, scan, or PDF" />
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">SEO & Settings</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Meta Title
                        <x-help-tip title="Meta Title" text="The title search engines and browser tabs show. Keep it under 60 characters. Defaults to the page title if blank." />
                    </label>
                    <input type="text" name="meta_title" value="{{ old('meta_title') }}"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        placeholder="SEO title">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Template</label>
                    <select name="template" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="default" {{ old('template') == 'default' ? 'selected' : '' }}>Default</option>
                        <option value="full-width" {{ old('template') == 'full-width' ? 'selected' : '' }}>Full Width</option>
                        <option value="sidebar" {{ old('template') == 'sidebar' ? 'selected' : '' }}>With Sidebar</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Meta Description
                        <x-help-tip title="Meta Description" text="The short summary search engines show under the page title. Aim for 150-160 characters." />
                    </label>
                    <div x-data="characterCounter(160)">
                        <textarea name="meta_description" rows="2" maxlength="160"
                            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            placeholder="SEO description">{{ old('meta_description') }}</textarea>
                        <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                            {{ strlen(old('meta_description')) }}/160
                        </span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Meta Keywords</label>
                    <input type="text" name="meta_keywords" value="{{ old('meta_keywords') }}"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        placeholder="keyword1, keyword2, keyword3">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Status *
                        <x-help-tip title="Status" text="Draft keeps the page hidden while you work on it. Published makes it live on the public site." tone="warn" />
                    </label>
                    <select name="status" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.pages.index') }}" class="px-6 py-2 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                <span x-show="!loading">Create Page</span>
                <span x-show="loading" style="display: none;">Creating...</span>
            </button>
        </div>
    </form>
</div>
@endsection

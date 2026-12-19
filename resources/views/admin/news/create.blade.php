@extends('admin.layouts.app')

@section('title', 'Create News Article')
@section('page-title', 'Create News Article')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6" x-data="{ loading: false }">
    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" @submit="loading = true">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-slate-700 mb-2">Title *</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter article title">
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Summary -->
                <div>
                    <label for="summary" class="block text-sm font-medium text-slate-700 mb-2">Summary
                        <x-help-tip text="A short teaser shown in article lists and link previews. Keep it to one or two sentences." />
                    </label>
                    <div x-data="characterCounter(300)">
                        <textarea name="summary" id="summary" rows="3" maxlength="300"
                            class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Brief summary of the article">{{ old('summary') }}</textarea>
                        <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                            {{ strlen(old('summary')) }}/300
                        </span>
                    </div>
                    @error('summary')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Content -->
                <div>
                    <label for="content" class="block text-sm font-medium text-slate-700 mb-2">Content *</label>
                    <textarea name="content" id="content" rows="12" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Write your article content here...">{{ old('content') }}</textarea>
                    @error('content')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    <x-ocr-uploader target="content" label="Auto-fill article content from a document, scan, or PDF" />
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Status -->
                <div class="bg-slate-50 p-4 rounded-lg">
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-2">Status *
                        <x-help-tip title="Status" text="Only Published articles appear on the public site. Use Draft while you are still writing." />
                    </label>
                    <select name="status" id="status" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>

                <!-- Category -->
                <div class="bg-slate-50 p-4 rounded-lg">
                    <label for="category_id" class="block text-sm font-medium text-slate-700 mb-2">Category</label>
                    <select name="category_id" id="category_id"
                        class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">No Category</option>
                        @foreach($categories ?? [] as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Featured Image -->
                <div class="bg-slate-50 p-4 rounded-lg">
                    <label for="featured_image" class="block text-sm font-medium text-slate-700 mb-2">Featured Image
                        <x-help-tip text="Shown as the article banner and in link previews. Use a landscape image under 5MB." tone="warn" />
                    </label>
                    <div class="border-2 border-dashed border-slate-200 rounded-lg p-4 text-center hover:border-blue-400 transition cursor-pointer" onclick="document.getElementById('featured_image').click()">
                        <input type="file" name="featured_image" id="featured_image" accept="image/*"
                            class="hidden" onchange="previewImage(this, 'newsImagePreview', 'newsPreviewImg', 'newsUploadPlaceholder')">
                        <div id="newsImagePreview" class="hidden mb-3">
                            <img id="newsPreviewImg" src="" alt="Preview" class="max-h-32 mx-auto rounded-lg object-cover">
                            <button type="button" onclick="clearNewsImagePreview()" class="mt-2 text-red-500 text-sm hover:text-red-700">
                                <i class="fas fa-times mr-1"></i>Remove
                            </button>
                        </div>
                        <div id="newsUploadPlaceholder">
                            <i class="fas fa-cloud-upload-alt text-3xl text-slate-300 mb-2"></i>
                            <p class="text-slate-500 text-sm">Click to upload featured image</p>
                            <p class="text-slate-400 text-xs">JPEG, PNG, JPG, WEBP (max 5MB)</p>
                        </div>
                    </div>
                    @error('featured_image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Featured Checkbox -->
                <div class="bg-slate-50 p-4 rounded-lg">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                        <span class="ml-2 text-sm text-slate-700">Mark as Featured</span>
                    </label>
                    <x-help-tip class="ml-1" text="Featured articles are highlighted on the homepage and at the top of the news page." placement="left" />
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-slate-200">
            <a href="{{ route('admin.news.index') }}" class="px-6 py-3 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                <i class="fas fa-save mr-2" x-show="!loading"></i>
                <span x-show="!loading">Save Article</span>
                <span x-show="loading" style="display: none;">Saving...</span>
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function clearNewsImagePreview() {
    const input = document.getElementById('featured_image');
    const previewContainer = document.getElementById('newsImagePreview');
    const placeholder = document.getElementById('newsUploadPlaceholder');
    const previewImg = document.getElementById('newsPreviewImg');

    input.value = '';
    previewContainer.classList.add('hidden');
    placeholder.classList.remove('hidden');
    previewImg.src = '';
}
</script>
@endpush
@endsection
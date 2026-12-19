@extends('admin.layouts.app')

@section('title', 'Edit Carousel Slide')
@section('page-title', 'Edit Carousel Slide')

@section('content')
<div class="max-w-4xl" x-data="{ loading: false }">
    <div class="mb-6">
        <a href="{{ route('admin.carousel.index') }}" class="text-slate-600 hover:text-blue-600 transition">
            <i class="fas fa-arrow-left mr-2"></i>Back to Carousel
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
        <form action="{{ route('admin.carousel.update', $carousel->id) }}" method="POST" enctype="multipart/form-data" @submit="loading = true">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Title -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Title *</label>
                    <input type="text" name="title" value="{{ old('title', $carousel->title) }}"
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('title') border-red-500 @enderror"
                           placeholder="Enter slide title" required>
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Subtitle -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Subtitle</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $carousel->subtitle) }}"
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="Enter slide subtitle">
                    @error('subtitle')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Description</label>
                    <div x-data="characterCounter(300)">
                        <textarea name="description" rows="3" maxlength="300"
                                  class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                  placeholder="Enter slide description">{{ old('description', $carousel->description) }}</textarea>
                        <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                            {{ strlen(old('description', $carousel->description)) }}/300
                        </span>
                    </div>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Current Image -->
                @if($carousel->image_path)
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Current Image</label>
                    <div class="bg-slate-50 rounded-lg p-4">
                        <img src="{{ asset('storage/' . $carousel->image_path) }}" alt="{{ $carousel->title }}" class="max-h-48 rounded-lg">
                    </div>
                </div>
                @endif

                <!-- New Image -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">{{ $carousel->image_path ? 'Replace Image' : 'Image *' }}
                        <x-help-tip title="Slide Image" text="Upload a new file only if you want to replace the current one. Use a wide landscape image under 5MB." tone="warn" />
                    </label>
                    <div class="border-2 border-dashed border-slate-200 rounded-lg p-6 text-center hover:border-blue-400 transition cursor-pointer" onclick="document.getElementById('image').click()">
                        <input type="file" name="image" id="image" accept="image/*" class="hidden" onchange="previewCarouselImage(this)">
                        <div id="imagePreview" class="hidden mb-4">
                            <img id="preview" src="" alt="Preview" class="max-h-48 mx-auto rounded-lg">
                            <button type="button" onclick="clearCarouselImagePreview()" class="mt-2 text-red-500 text-sm hover:text-red-700">
                                <i class="fas fa-times mr-1"></i>Remove
                            </button>
                        </div>
                        <div id="uploadPlaceholder">
                            <i class="fas fa-cloud-upload-alt text-4xl text-slate-300 mb-3"></i>
                            <p class="text-slate-500">Click to upload new image</p>
                            <p class="text-slate-400 text-sm">JPEG, PNG, JPG, WEBP (max 5MB)</p>
                        </div>
                    </div>
                    @error('image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Opacity -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Image Opacity (0-100%)
                        <x-help-tip text="Lower the opacity to darken the image so the title and buttons stay readable on top." />
                    </label>
                    <div class="flex items-center gap-4">
                        <input type="range" name="opacity" min="0" max="100" value="{{ old('opacity', $carousel->opacity) }}"
                               class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer"
                               oninput="document.getElementById('opacityValue').textContent = this.value + '%'">
                        <span id="opacityValue" class="text-sm font-medium text-slate-700 min-w-[3rem]">{{ old('opacity', $carousel->opacity) }}%</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Adjust the transparency of the carousel image.</p>
                </div>

                <!-- Button 1 -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Button Text</label>
                    <input type="text" name="button_text" value="{{ old('button_text', $carousel->button_text) }}"
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="e.g., Learn More">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Button Link
                        <x-help-tip text="Use an internal path like /about or /contact, or a full https:// address for external sites." tone="warn" />
                    </label>
                    <input type="text" name="button_link" value="{{ old('button_link', $carousel->button_link) }}"
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="e.g., /about">
                </div>

                <!-- Button 2 -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Button 2 Text</label>
                    <input type="text" name="button2_text" value="{{ old('button2_text', $carousel->button_text_secondary) }}"
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="e.g., Contact Us">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Button 2 Link</label>
                    <input type="text" name="button2_link" value="{{ old('button2_link', $carousel->button_link_secondary) }}"
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="e.g., /contact">
                </div>

                <!-- Sort Order -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Sort Order
                        <x-help-tip text="Lower numbers show first. Use this to control the order slides appear in the carousel." />
                    </label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $carousel->order) }}"
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="0">
                </div>

                <!-- Active Status -->
                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $carousel->is_active) ? 'checked' : '' }}
                               class="w-5 h-5 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                        <span class="ml-3 text-sm font-medium text-slate-700">Active</span>
                    </label>
                    <x-help-tip class="ml-1" text="Only active slides appear in the homepage carousel. Untick to hide this slide without deleting it." placement="left" tone="warn" />
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-slate-100">
                <a href="{{ route('admin.carousel.index') }}" class="px-6 py-2.5 border border-slate-200 text-slate-600 rounded-lg hover:bg-slate-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                    <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                    <i class="fas fa-save mr-2" x-show="!loading"></i>
                    <span x-show="!loading">Update Slide</span>
                    <span x-show="loading" style="display: none;">Updating...</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewCarouselImage(input) {
    previewImage(input, 'imagePreview', 'preview', 'uploadPlaceholder');
}

function clearCarouselImagePreview() {
    const input = document.getElementById('image');
    const previewContainer = document.getElementById('imagePreview');
    const placeholder = document.getElementById('uploadPlaceholder');
    const previewImg = document.getElementById('preview');

    input.value = '';
    previewContainer.classList.add('hidden');
    placeholder.classList.remove('hidden');
    previewImg.src = '';
}
</script>
@endpush
@endsection
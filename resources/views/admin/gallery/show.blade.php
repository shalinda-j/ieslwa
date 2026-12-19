@extends('admin.layouts.app')

@section('title', 'Album: ' . $gallery->name)
@section('page-title', $gallery->name)

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <a href="{{ route('admin.gallery.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">
            <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i> Back to Albums
        </a>
        <p class="text-slate-600 mt-1">{{ $gallery->description }}</p>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('admin.gallery.edit', $gallery->id) }}" class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded-lg transition">
            <i class="fas fa-edit mr-2" aria-hidden="true"></i> Edit Album
        </a>
        <button onclick="AccessibleModal.open('uploadModal', this)"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition"
                aria-haspopup="dialog">
            <i class="fas fa-upload mr-2" aria-hidden="true"></i> Upload Images
        </button>
    </div>
</div>

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-4 mb-6" role="status">
    <i class="fas fa-check-circle mr-1" aria-hidden="true"></i> {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-6" role="alert">
    <p class="font-semibold mb-1"><i class="fas fa-exclamation-triangle mr-1" aria-hidden="true"></i> Upload failed</p>
    <ul class="list-disc list-inside text-sm">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if($gallery->images->count() > 0)
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
    @foreach($gallery->images as $image)
    <div class="relative group bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <img src="{{ $image->getImageUrl() }}"
            class="w-full h-40 object-cover"
            alt="{{ $image->title ?: 'Gallery image' }}">
        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center space-x-2">
            <a href="{{ $image->getImageUrl() }}" target="_blank"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-slate-700 hover:text-blue-600"
                aria-label="View full size image">
                <i class="fas fa-expand" aria-hidden="true"></i>
            </a>
            <form action="{{ route('admin.gallery.images.delete', $image->id) }}" method="POST"
                class="inline" x-data="{ deleteLoading: false }" @submit.prevent="if (confirm('Delete this image?')) { deleteLoading = true; $el.submit(); }">
                @csrf @method('DELETE')
                <button type="submit" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-slate-700 hover:text-red-600 disabled:opacity-50 disabled:cursor-not-allowed" aria-label="Delete image" :disabled="deleteLoading">
                    <i class="fas fa-spinner fa-spin" x-show="deleteLoading" style="display: none;"></i>
                    <i class="fas fa-trash" x-show="!deleteLoading" aria-hidden="true"></i>
                </button>
            </form>
        </div>
        <div class="p-2">
            <p class="text-sm text-slate-600 truncate">{{ $image->title }}</p>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="bg-white rounded-xl shadow-sm border border-slate-100 p-12 text-center text-slate-400">
    <i class="fas fa-images text-5xl mb-4 block" aria-hidden="true"></i>
    <p class="mb-4">No images in this album yet.</p>
    <button onclick="AccessibleModal.open('uploadModal', this)" class="text-blue-600 hover:underline" aria-haspopup="dialog">
        Upload your first image
    </button>
</div>
@endif

<!-- Upload Modal -->
<div id="uploadModal"
     class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center modal-overlay"
     role="dialog"
     aria-modal="true"
     aria-labelledby="uploadModal-title"
     aria-hidden="true">
    <div class="bg-white rounded-xl w-full max-w-md p-6" role="document" x-on:click.stop x-data="{ uploadLoading: false }">
        <h3 id="uploadModal-title" class="text-lg font-bold text-slate-800 mb-4">Upload Images</h3>
        <form action="{{ route('admin.gallery.images.upload', $gallery->id) }}" method="POST" enctype="multipart/form-data" @submit="uploadLoading = true">
            @csrf
            <div class="mb-4">
                <label for="uploadImages" class="block text-sm font-medium text-slate-700 mb-2">Select Images</label>
                <div class="border-2 border-dashed border-slate-200 rounded-lg p-4 text-center hover:border-blue-400 transition cursor-pointer" onclick="document.getElementById('uploadImages').click()">
                    <input type="file" id="uploadImages" name="images[]" multiple accept="image/*" required
                        class="hidden"
                        aria-required="true"
                        aria-describedby="uploadImagesHelp"
                        onchange="previewMultipleImages(this, 'multiImagePreview')">
                    <div id="multiImagePreview" class="hidden mb-3">
                        <p id="imageCount" class="text-sm text-slate-600 mb-2"></p>
                        <div id="imageThumbnails" class="flex flex-wrap justify-center gap-2"></div>
                    </div>
                    <div id="galleryUploadPlaceholder">
                        <i class="fas fa-cloud-upload-alt text-4xl text-slate-300 mb-3"></i>
                        <p class="text-slate-500">Click to select images</p>
                        <p class="text-slate-400 text-sm">You can select multiple images</p>
                    </div>
                </div>
                <p id="uploadImagesHelp" class="text-xs text-slate-500 mt-1">JPEG, PNG, JPG, WEBP. Max 15MB each.</p>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="AccessibleModal.close('uploadModal'); clearGalleryPreview();"
                    class="px-4 py-2 text-slate-600 hover:text-slate-800 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                    Cancel
                </button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed" :disabled="uploadLoading">
                    <i class="fas fa-spinner fa-spin mr-1" x-show="uploadLoading" style="display: none;"></i>
                    <i class="fas fa-upload mr-1" x-show="!uploadLoading" aria-hidden="true"></i>
                    <span x-show="!uploadLoading">Upload</span>
                    <span x-show="uploadLoading" style="display: none;">Uploading...</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewMultipleImages(input, previewContainerId) {
    const previewContainer = document.getElementById(previewContainerId);
    const placeholder = document.getElementById('galleryUploadPlaceholder');
    const thumbnailsContainer = document.getElementById('imageThumbnails');
    const countEl = document.getElementById('imageCount');

    if (!previewContainer || !input.files) return;

    // Clear existing thumbnails
    thumbnailsContainer.innerHTML = '';

    const files = Array.from(input.files);
    // Only governs whether we render an inline thumbnail — NOT whether a file counts or uploads.
    // The server accepts every selected image; oversized ones just get a placeholder tile.
    const previewMaxSize = 25 * 1024 * 1024;
    let validCount = 0;

    files.forEach((file, index) => {
        if (!file.type.startsWith('image/')) return;

        // Count every selected image so multi-select reflects the true selection.
        validCount++;

        const badge = document.createElement('span');
        badge.className = 'absolute -top-1 -right-1 bg-blue-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center';
        badge.textContent = index + 1;

        // Skip generating a base64 thumbnail for very large files to avoid browser memory
        // pressure; the file is still selected, counted and uploaded.
        if (file.size > previewMaxSize) {
            const wrapper = document.createElement('div');
            wrapper.className = 'relative inline-block';
            const ph = document.createElement('div');
            ph.className = 'w-20 h-20 flex items-center justify-center text-center rounded-lg border border-slate-200 bg-slate-50 text-slate-400 text-[10px] px-1';
            ph.textContent = 'Image ' + (index + 1);
            wrapper.appendChild(ph);
            wrapper.appendChild(badge);
            thumbnailsContainer.appendChild(wrapper);
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            const wrapper = document.createElement('div');
            wrapper.className = 'relative inline-block';

            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'w-20 h-20 object-cover rounded-lg border border-slate-200';

            wrapper.appendChild(img);
            wrapper.appendChild(badge);
            thumbnailsContainer.appendChild(wrapper);
        };
        reader.readAsDataURL(file);
    });

    // Show container with count info
    if (validCount > 0) {
        previewContainer.classList.remove('hidden');
        placeholder.classList.add('hidden');
        countEl.textContent = validCount + ' image(s) selected';
    } else {
        previewContainer.classList.add('hidden');
        placeholder.classList.remove('hidden');
    }
}

function clearGalleryPreview() {
    const input = document.getElementById('uploadImages');
    const previewContainer = document.getElementById('multiImagePreview');
    const placeholder = document.getElementById('galleryUploadPlaceholder');
    const thumbnailsContainer = document.getElementById('imageThumbnails');
    const countEl = document.getElementById('imageCount');

    if (input) input.value = '';
    if (previewContainer) previewContainer.classList.add('hidden');
    if (placeholder) placeholder.classList.remove('hidden');
    if (thumbnailsContainer) thumbnailsContainer.innerHTML = '';
    if (countEl) countEl.textContent = '';
}

@if($errors->any())
// Re-open the upload modal automatically so the user sees why the upload failed.
document.addEventListener('DOMContentLoaded', function () {
    if (window.AccessibleModal) {
        AccessibleModal.open('uploadModal');
    }
});
@endif
</script>
@endpush
@endsection
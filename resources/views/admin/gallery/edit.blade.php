@extends('admin.layouts.app')

@section('title', 'Edit Album')
@section('page-title', 'Edit Album')

@section('content')
<div class="max-w-2xl" x-data="{ loading: false, deleteLoading: false }">
    <a href="{{ route('admin.gallery.index') }}" class="text-blue-600 hover:text-blue-800 text-sm mb-4 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Back to Albums
    </a>

    <form action="{{ route('admin.gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6" @submit="loading = true">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Album Details</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Album Name *</label>
                    <input type="text" name="name" value="{{ old('name', $gallery->name) }}" required
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        placeholder="Enter album name">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Description</label>
                    <div x-data="characterCounter(300)">
                        <textarea name="description" rows="3" maxlength="300"
                            class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            placeholder="Optional description for this album">{{ old('description', $gallery->description) }}</textarea>
                        <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                            {{ strlen(old('description', $gallery->description)) }}/300
                        </span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Cover Image
                        <x-help-tip title="Cover Image" text="The thumbnail shown for this album on the public gallery. Use a clear, landscape photo. Leave blank to keep the current one." />
                    </label>
                    @if($gallery->cover_image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $gallery->cover_image) }}" class="h-32 w-auto rounded-lg object-cover" alt="Current cover">
                        <p class="text-xs text-slate-500 mt-1">Current cover image</p>
                    </div>
                    @endif
                    <div class="border-2 border-dashed border-slate-200 rounded-lg p-4 text-center hover:border-blue-400 transition cursor-pointer" onclick="document.getElementById('cover_image').click()">
                        <input type="file" id="cover_image" name="cover_image" accept="image/*" class="hidden" onchange="previewImage(this, 'coverImagePreview', 'coverPreviewImg', 'coverUploadPlaceholder')">
                        <div id="coverImagePreview" class="hidden mb-3">
                            <img id="coverPreviewImg" src="" alt="Preview" class="max-h-32 mx-auto rounded-lg object-cover">
                            <button type="button" onclick="clearCoverImagePreview()" class="mt-2 text-red-500 text-sm hover:text-red-700">
                                <i class="fas fa-times mr-1"></i>Remove
                            </button>
                        </div>
                        <div id="coverUploadPlaceholder">
                            <i class="fas fa-cloud-upload-alt text-3xl text-slate-300 mb-2"></i>
                            <p class="text-slate-500 text-sm">Click to upload new cover image</p>
                            <p class="text-slate-400 text-xs">Leave empty to keep current cover. Max 5MB.</p>
                        </div>
                    </div>
                    @error('cover_image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                        {{ old('is_active', $gallery->is_active) ? 'checked' : '' }}
                        class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                    <label for="is_active" class="ml-2 text-sm text-slate-700">Active (visible on website)</label>
                    <x-help-tip class="ml-1" text="Untick to hide this album from the public gallery without deleting it." placement="left" tone="warn" />
                </div>
            </div>
        </div>

        <div class="flex justify-between items-center">
            {{-- The delete control submits the separate #deleteAlbumForm below (forms must not be nested
                 inside the update form, or the browser collapses them and the Save button breaks). --}}
            <button type="submit" form="deleteAlbumForm" class="text-red-600 hover:text-red-800 text-sm disabled:opacity-50 disabled:cursor-not-allowed" :disabled="deleteLoading">
                <i class="fas fa-spinner fa-spin mr-1" x-show="deleteLoading" style="display: none;"></i>
                <i class="fas fa-trash mr-1" x-show="!deleteLoading"></i>
                <span x-show="!deleteLoading">Delete Album</span>
                <span x-show="deleteLoading" style="display: none;">Deleting...</span>
            </button>
            <div class="flex gap-4">
                <a href="{{ route('admin.gallery.index') }}" class="px-6 py-2 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                    <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                    <span x-show="!loading">Update Album</span>
                    <span x-show="loading" style="display: none;">Updating...</span>
                </button>
            </div>
        </div>
    </form>

    {{-- Standalone delete form (sibling of the update form, never nested) submitted by the
         "Delete Album" button above via its form="deleteAlbumForm" attribute. --}}
    <form id="deleteAlbumForm" action="{{ route('admin.gallery.destroy', $gallery->id) }}" method="POST"
        class="hidden" onsubmit="return confirm('Are you sure you want to delete this album and all its images?')" @submit="deleteLoading = true">
        @csrf
        @method('DELETE')
    </form>
</div>
@push('scripts')
<script>
function clearCoverImagePreview() {
    const input = document.getElementById('cover_image');
    const previewContainer = document.getElementById('coverImagePreview');
    const placeholder = document.getElementById('coverUploadPlaceholder');
    const previewImg = document.getElementById('coverPreviewImg');

    input.value = '';
    previewContainer.classList.add('hidden');
    placeholder.classList.remove('hidden');
    previewImg.src = '';
}
</script>
@endpush
@endsection
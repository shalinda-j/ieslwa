@extends('admin.layouts.app')

@section('title', 'Add Committee Member')
@section('page-title', 'Add Committee Member')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.committee.index') }}" class="text-slate-600 hover:text-slate-800 flex items-center">
        <i class="fas fa-arrow-left mr-2"></i> Back to Members
    </a>
</div>

<div class="max-w-3xl" x-data="{ loading: false }">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
            <h3 class="font-semibold text-slate-800">Member Information</h3>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.committee.store') }}" method="POST" enctype="multipart/form-data" @submit="loading = true">
                @csrf

                <div class="space-y-6">
                    <!-- Basic Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700 mb-2">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name"
                                class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 @error('name') border-red-500 @enderror"
                                value="{{ old('name') }}" required placeholder="Enter full name">
                            @error('name')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="role" class="block text-sm font-medium text-slate-700 mb-2">
                                Role / Designation
                                <x-help-tip text="Title shown under the member's name, e.g. Chairman or Secretary." />
                            </label>
                            <input type="text" name="role" id="role"
                                class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 @error('role') border-red-500 @enderror"
                                value="{{ old('role') }}" placeholder="e.g., Chairman, Secretary">
                            @error('role')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-slate-700 mb-2">
                            Category <span class="text-red-500">*</span>
                            <x-help-tip text="Which group the member is listed under on the public Committees page." />
                        </label>
                        <select name="category" id="category"
                            class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 @error('category') border-red-500 @enderror" required>
                            <option value="executive" {{ old('category') == 'executive' ? 'selected' : '' }}>Executive Committee</option>
                            <option value="council" {{ old('category') == 'council' ? 'selected' : '' }}>Council Member</option>
                            <option value="staff" {{ old('category') == 'staff' ? 'selected' : '' }}>Staff</option>
                        </select>
                        @error('category')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="bio" class="block text-sm font-medium text-slate-700 mb-2">
                            Bio / Description
                        </label>
                        <textarea name="bio" id="bio" rows="4"
                            class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 @error('bio') border-red-500 @enderror"
                            placeholder="Brief description about the member">{{ old('bio') }}</textarea>
                        @error('bio')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="image" class="block text-sm font-medium text-slate-700 mb-2">
                            Profile Image
                            <x-help-tip text="Headshot shown on the member card. A square image of at least 200x200 px works best." />
                        </label>
                        <div class="border-2 border-dashed border-slate-200 rounded-lg p-4 text-center hover:border-brand-400 transition cursor-pointer" onclick="document.getElementById('image').click()">
                            <input type="file" name="image" id="image" accept="image/*"
                                class="hidden"
                                onchange="previewImage(this, 'committeeImagePreview', 'committeePreviewImg', 'committeeUploadPlaceholder')">
                            <div id="committeeImagePreview" class="hidden mb-3">
                                <img id="committeePreviewImg" src="" alt="Preview" class="w-24 h-24 mx-auto rounded-full object-cover border-2 border-slate-200">
                                <button type="button" onclick="clearCommitteeImagePreview()" class="mt-2 text-red-500 text-sm hover:text-red-700">
                                    <i class="fas fa-times mr-1"></i>Remove
                                </button>
                            </div>
                            <div id="committeeUploadPlaceholder">
                                <i class="fas fa-user-circle text-4xl text-slate-300 mb-3"></i>
                                <p class="text-slate-500">Click to upload profile image</p>
                                <p class="text-slate-400 text-sm">Square image recommended, at least 200x200 pixels</p>
                            </div>
                        </div>
                        @error('image')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contact Info -->
                    <div class="border-t border-slate-200 pt-6">
                        <h4 class="text-sm font-semibold text-slate-800 mb-4">Contact Information (Optional)</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                                    Email
                                </label>
                                <input type="email" name="email" id="email"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                                    value="{{ old('email') }}" placeholder="email@example.com">
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-slate-700 mb-2">
                                    Phone
                                </label>
                                <input type="text" name="phone" id="phone"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                                    value="{{ old('phone') }}" placeholder="+61 400 000 000">
                            </div>
                        </div>

                        <div class="mt-6">
                            <label for="linkedin" class="block text-sm font-medium text-slate-700 mb-2">
                                LinkedIn URL
                            </label>
                            <input type="url" name="linkedin" id="linkedin"
                                class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                                value="{{ old('linkedin') }}" placeholder="https://linkedin.com/in/username">
                        </div>
                    </div>

                    <!-- Settings -->
                    <div class="border-t border-slate-200 pt-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="order" class="block text-sm font-medium text-slate-700 mb-2">
                                    Sort Order
                                    <x-help-tip text="Controls the order members appear in their group; lower numbers appear first." />
                                </label>
                                <input type="number" name="order" id="order"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                                    value="{{ old('order', 0) }}" min="0">
                                <p class="mt-1 text-sm text-slate-500">Lower numbers appear first</p>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active"
                                    class="w-5 h-5 text-brand-600 border-slate-300 rounded focus:ring-brand-500"
                                    value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label for="is_active" class="ml-3 text-sm text-slate-700">
                                    Active (visible on website)
                                </label>
                                <x-help-tip class="ml-1" text="Untick to hide this member from the public page without deleting them." placement="left" tone="warn" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex items-center gap-4">
                    <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white px-6 py-3 rounded-lg font-medium transition flex items-center disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                        <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                        <i class="fas fa-save mr-2" x-show="!loading"></i>
                        <span x-show="!loading">Add Member</span>
                        <span x-show="loading" style="display: none;">Adding...</span>
                    </button>
                    <a href="{{ route('admin.committee.index') }}" class="text-slate-600 hover:text-slate-800 px-6 py-3">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
function clearCommitteeImagePreview() {
    const input = document.getElementById('image');
    const previewContainer = document.getElementById('committeeImagePreview');
    const placeholder = document.getElementById('committeeUploadPlaceholder');
    const previewImg = document.getElementById('committeePreviewImg');

    input.value = '';
    previewContainer.classList.add('hidden');
    placeholder.classList.remove('hidden');
    previewImg.src = '';
}
</script>
@endpush
@endsection
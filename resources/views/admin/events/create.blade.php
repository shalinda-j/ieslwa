@extends('admin.layouts.app')

@section('title', 'Create Event')
@section('page-title', 'Create New Event')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Event Details</h3>
                <p class="text-sm text-slate-500">Fill in the information to create a new event</p>
            </div>
            <a href="{{ route('admin.events.index') }}" class="text-slate-600 hover:text-slate-800 text-sm font-medium flex items-center transition">
                <i class="fas fa-arrow-left mr-2" aria-hidden="true"></i> Back to Events
            </a>
        </div>

        <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="p-6" x-data="{ loading: false }" @submit="loading = true">
            @csrf

            <div class="grid grid-cols-1 gap-6 mb-8">
                <!-- Title & Description -->
                <div>
                    <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Event Title <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required
                        class="w-full border-slate-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 transition duration-150 @error('title') border-red-500 @enderror">
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                    <div x-data="characterCounter(500)">
                        <textarea id="description" name="description" rows="5" maxlength="500"
                            class="w-full border-slate-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 transition duration-150 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                        <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                            {{ strlen(old('description')) }}/500
                        </span>
                    </div>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror

                    {{-- Browser-side OCR: upload a flyer/PDF/scan, text auto-fills the description above --}}
                    <x-ocr-uploader target="description" label="Auto-fill description from a flyer, scan, or PDF" />
                </div>
            </div>

            <!-- Classification -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label for="event_type" class="block text-sm font-medium text-slate-700 mb-1">Event Type <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select id="event_type" name="event_type" required
                            class="w-full appearance-none border-slate-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 transition duration-150 @error('event_type') border-red-500 @enderror">
                            <option value="">Select Type</option>
                            <option value="webinar" {{ old('event_type') == 'webinar' ? 'selected' : '' }}>Webinar</option>
                            <option value="seminar" {{ old('event_type') == 'seminar' ? 'selected' : '' }}>Seminar</option>
                            <option value="workshop" {{ old('event_type') == 'workshop' ? 'selected' : '' }}>Workshop</option>
                            <option value="conference" {{ old('event_type') == 'conference' ? 'selected' : '' }}>Conference</option>
                            <option value="cpd_course" {{ old('event_type') == 'cpd_course' ? 'selected' : '' }}>CPD Course</option>
                            <option value="other" {{ old('event_type') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                            <i class="fas fa-chevron-down text-xs" aria-hidden="true"></i>
                        </div>
                    </div>
                    @error('event_type')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label for="category_id" class="block text-sm font-medium text-slate-700">Category</label>
                        <button type="button" onclick="AccessibleModal.open('addCategoryModal', this)" class="text-xs text-blue-600 hover:text-blue-800 font-semibold flex items-center" aria-haspopup="dialog">
                            <i class="fas fa-plus-circle mr-1"></i> Add New
                        </button>
                    </div>
                    <div class="relative">
                        <select id="category_id" name="category_id"
                            class="w-full appearance-none border-slate-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 transition duration-150 @error('category_id') border-red-500 @enderror">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                            <i class="fas fa-chevron-down text-xs" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Date & Time Section -->
            <div class="mb-8">
                <h4 class="text-sm font-semibold text-slate-900 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Date & Time</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-slate-700 mb-1">Start Date <span class="text-red-500">*</span></label>
                        <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" required
                            class="w-full border-slate-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('start_date') border-red-500 @enderror">
                    </div>
                    <div>
                        <label for="start_time" class="block text-sm font-medium text-slate-700 mb-1">Start Time</label>
                        <input type="time" id="start_time" name="start_time" value="{{ old('start_time') }}"
                            class="w-full border-slate-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-slate-700 mb-1">End Date</label>
                        <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}"
                            class="w-full border-slate-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="end_time" class="block text-sm font-medium text-slate-700 mb-1">End Time</label>
                        <input type="time" id="end_time" name="end_time" value="{{ old('end_time') }}"
                            class="w-full border-slate-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Venue Section -->
            <div class="mb-8">
                <h4 class="text-sm font-semibold text-slate-900 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Venue & Location</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="venue_type" class="block text-sm font-medium text-slate-700 mb-1">Venue Type <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="venue_type" name="venue_type" required onchange="toggleVenueFields()"
                                class="w-full appearance-none border-slate-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('venue_type') border-red-500 @enderror">
                                <option value="physical" {{ old('venue_type') == 'physical' ? 'selected' : '' }}>Physical</option>
                                <option value="online" {{ old('venue_type') == 'online' ? 'selected' : '' }}>Online</option>
                                <option value="hybrid" {{ old('venue_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                                <i class="fas fa-chevron-down text-xs" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <label for="venue" class="block text-sm font-medium text-slate-700 mb-1">Venue Name / Address</label>
                        <input type="text" id="venue" name="venue" value="{{ old('venue') }}" placeholder="e.g. Shangri-La Hotel, Colombo"
                            class="w-full border-slate-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div class="md:col-span-3">
                        <label for="online_link" class="block text-sm font-medium text-slate-700 mb-1">Online Meeting Link</label>
                        <div class="relative rounded-lg shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 pl-3 flex items-center">
                                <i class="fas fa-link text-slate-400" aria-hidden="true"></i>
                            </div>
                            <input type="url" id="online_link" name="online_link" value="{{ old('online_link') }}" placeholder="https://zoom.us/..."
                                class="pl-10 w-full border-slate-300 rounded-lg focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registration Section -->
            <div class="mb-8">
                <h4 class="text-sm font-semibold text-slate-900 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Registration & Fees</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="max_participants" class="block text-sm font-medium text-slate-700 mb-1">Max Participants</label>
                        <input type="number" id="max_participants" name="max_participants" value="{{ old('max_participants') }}" min="1"
                            class="w-full border-slate-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                </div>
            </div>

            <!-- Status & Organizers -->
            <div class="mb-8">
                <h4 class="text-sm font-semibold text-slate-900 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Organization & Status</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="organizer" class="block text-sm font-medium text-slate-700 mb-1">Organizer</label>
                        <input type="text" id="organizer" name="organizer" value="{{ old('organizer') }}"
                            class="w-full border-slate-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="contact_person" class="block text-sm font-medium text-slate-700 mb-1">Contact Person</label>
                        <input type="text" id="contact_person" name="contact_person" value="{{ old('contact_person') }}"
                            class="w-full border-slate-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Status <span class="text-red-500">*</span>
                            <x-help-tip title="Status" text="Only Published events appear on the public site. Use Draft while you are still preparing the event." />
                        </label>
                        <div class="relative">
                            <select id="status" name="status" required
                                class="w-full appearance-none border-slate-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                                <i class="fas fa-chevron-down text-xs" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Visibility</label>
                        <div class="flex items-center mt-2">
                            <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_featured" class="ml-2 block text-sm text-slate-700">
                                Feature this event (Display on Home Page)
                            </label>
                            <x-help-tip class="ml-1" title="Featured event" text="Tick this to also show the event in the featured area on the home page. It still needs Status = Published to be visible." placement="left" tone="warn" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Featured Image -->
            <div>
                <h4 class="text-sm font-semibold text-slate-900 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Event Image</h4>
                <x-image-dropzone name="featured_image" />
                @error('featured_image')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Form Actions -->
            <div class="mt-8 pt-6 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('admin.events.index') }}" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 font-medium transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium shadow-sm transition transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none" :disabled="loading">
                    <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                    <i class="fas fa-save mr-2" x-show="!loading" aria-hidden="true"></i>
                    <span x-show="!loading">Create Event</span>
                    <span x-show="loading" style="display: none;">Creating...</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Add Category Modal -->
<div id="addCategoryModal"
     class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100] flex items-center justify-center modal-overlay"
     role="dialog"
     aria-modal="true"
     aria-labelledby="addCategoryModal-title"
     aria-hidden="true">
    <div class="bg-white rounded-xl w-full max-w-md p-6 shadow-xl border border-slate-100 transform transition-all" role="document" x-on:click.stop>
        <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
            <h3 id="addCategoryModal-title" class="text-lg font-bold text-slate-800">Add New Category</h3>
            <button type="button" onclick="AccessibleModal.close('addCategoryModal')" class="text-slate-400 hover:text-slate-600 transition">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>
        
        <form onsubmit="submitNewCategory(event)">
            <!-- Error message container -->
            <div id="newCategoryErrors" class="hidden mb-4 p-3 bg-red-50 border border-red-200 text-red-600 text-sm rounded-lg"></div>

            <div class="mb-4">
                <label for="newCategoryName" class="block text-sm font-medium text-slate-700 mb-1">Category Name <span class="text-red-500">*</span></label>
                <input type="text" id="newCategoryName" required
                       class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
                       placeholder="e.g. Technical Seminar">
            </div>

            <div class="mb-4">
                <label for="newCategoryDescription" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                <textarea id="newCategoryDescription" rows="2" maxlength="300"
                          class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
                          placeholder="Brief description of the category..."></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label for="newCategoryColor" class="block text-sm font-medium text-slate-700 mb-1">Theme Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" id="newCategoryColor" value="#2c5aa0"
                               class="w-10 h-10 border border-slate-300 rounded-lg cursor-pointer p-0.5">
                        <span class="text-xs text-slate-500">Pick a color</span>
                    </div>
                </div>
                <div>
                    <label for="newCategoryIcon" class="block text-sm font-medium text-slate-700 mb-1">Icon (FontAwesome)</label>
                    <input type="text" id="newCategoryIcon" value="fas fa-tag"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
                           placeholder="fas fa-tag">
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="AccessibleModal.close('addCategoryModal')"
                        class="px-4 py-2 text-sm text-slate-600 hover:text-slate-800 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                    Cancel
                </button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition shadow-sm">
                    Add Category
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function toggleVenueFields() {
        // Optional: Add logic to show/hide Physical Address or Online Link based on selection
    }

    function clearEventImagePreview() {
        const input = document.getElementById('featured_image');
        const previewContainer = document.getElementById('eventImagePreview');
        const placeholder = document.getElementById('eventUploadPlaceholder');
        const previewImg = document.getElementById('eventPreviewImg');

        input.value = '';
        previewContainer.classList.add('hidden');
        placeholder.classList.remove('hidden');
        previewImg.src = '';
    }

    async function submitNewCategory(event) {
        event.preventDefault();
        const form = event.target;
        const submitBtn = form.querySelector('button[type="submit"]');
        const nameInput = document.getElementById('newCategoryName');
        const descInput = document.getElementById('newCategoryDescription');
        const colorInput = document.getElementById('newCategoryColor');
        const iconInput = document.getElementById('newCategoryIcon');
        
        const errorContainer = document.getElementById('newCategoryErrors');
        errorContainer.classList.add('hidden');
        errorContainer.innerHTML = '';

        // Disable button & show spinner
        submitBtn.disabled = true;
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Saving...';

        try {
            const response = await fetch('{{ route('admin.event-categories.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    name: nameInput.value,
                    description: descInput.value,
                    color: colorInput.value,
                    icon: iconInput.value
                })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                // Append option to select and select it
                const categorySelect = document.getElementById('category_id');
                const newOption = new Option(data.category.name, data.category.id, true, true);
                categorySelect.add(newOption);
                
                // Trigger select change just in case
                categorySelect.dispatchEvent(new Event('change'));

                // Clear form
                form.reset();

                // Close modal
                AccessibleModal.close('addCategoryModal');
            } else {
                // Show errors
                let errorMsg = 'Failed to create category.';
                if (data.errors && data.errors.name) {
                    errorMsg = data.errors.name[0];
                } else if (data.message) {
                    errorMsg = data.message;
                }
                
                errorContainer.textContent = errorMsg;
                errorContainer.classList.remove('hidden');
            }
        } catch (error) {
            console.error(error);
            errorContainer.textContent = 'An unexpected error occurred. Please try again.';
            errorContainer.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    }
</script>
@endpush
@endsection
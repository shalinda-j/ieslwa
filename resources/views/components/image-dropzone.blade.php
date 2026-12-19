@props([
    'name' => 'image',
    'current' => null,        // existing stored path (relative to storage/), shown on edit forms
    'label' => 'event image',
    'help' => 'PNG, JPG, GIF or WebP',
])

{{--
    Reusable image upload box with WORKING drag-&-drop + an explicit upload button.
    - Drag a file onto the box, OR click "Choose Image", OR click the box.
    - Dropped files are assigned to the real <input type=file> via DataTransfer so they submit.
    - Live preview (full image, object-contain — never cropped) + Remove.
    - Keyboard accessible.
--}}
<div x-data="imageDropzone(@js($current ? asset('storage/' . $current) : null), @js($help))">
    <div role="button" tabindex="0" aria-label="Upload {{ $label }}: click, use the button, or drag and drop an image"
         @click="$refs.fileInput.click()"
         @keydown.enter.prevent="$refs.fileInput.click()"
         @keydown.space.prevent="$refs.fileInput.click()"
         @dragover.prevent="dragging = true"
         @dragleave.prevent="dragging = false"
         @drop.prevent="handleDrop($event)"
         :class="dragging ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-200' : 'border-slate-300 bg-slate-50/60 hover:border-blue-400 hover:bg-slate-50'"
         class="border-2 border-dashed rounded-lg p-6 text-center cursor-pointer transition-colors focus:outline-none focus:ring-2 focus:ring-blue-400">

        {{-- Preview (shown when there is a current or newly-selected image) --}}
        <div x-show="preview" x-cloak class="mb-4">
            <img :src="preview" alt="Image preview" class="max-h-56 w-auto max-w-full mx-auto rounded-lg object-contain bg-white">
            <p x-show="fileName" x-text="'Selected: ' + fileName" class="text-xs text-blue-700 font-medium mt-2"></p>
        </div>

        {{-- Placeholder (shown only when no image at all) --}}
        <div x-show="!preview">
            <i class="fas fa-image text-4xl text-slate-300 mb-3" aria-hidden="true"></i>
            <p class="text-slate-500">Drag &amp; drop an image here, or click to browse</p>
            <p class="text-slate-400 text-sm">{{ $help }}</p>
        </div>

        {{-- Explicit action buttons --}}
        <div class="mt-4 flex items-center justify-center gap-3" @click.stop>
            <button type="button" @click="$refs.fileInput.click()"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                <i class="fas fa-upload mr-2" aria-hidden="true"></i>
                <span x-text="preview ? 'Change Image' : 'Choose Image'">Choose Image</span>
            </button>
            <button type="button" x-show="hasNew" @click="clear()"
                    class="inline-flex items-center px-3 py-2 text-red-600 hover:text-red-800 text-sm font-medium">
                <i class="fas fa-times mr-1" aria-hidden="true"></i> Remove
            </button>
        </div>

        <input type="file" x-ref="fileInput" name="{{ $name }}" id="{{ $name }}" accept="image/*"
               class="hidden" @change="setFile($event.target.files)">
    </div>
</div>

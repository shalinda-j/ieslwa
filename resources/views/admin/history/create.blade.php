@extends('admin.layouts.app')

@section('title', $type === 'value_card' ? 'Add Value Card' : 'Add Timeline Item')
@section('page-title', $type === 'value_card' ? 'Add Value Card' : 'Add Timeline Item')

@section('content')
<form action="{{ route('admin.history.store') }}" method="POST" enctype="multipart/form-data"
      x-data="historyForm()" @submit="loading = true">
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ── MAIN FORM ── --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-6">

                @if($type === 'timeline')
                {{-- Year / Period --}}
                <div>
                    <label for="year_label" class="block text-sm font-medium text-slate-700 mb-2">
                        Year / Period
                        <x-help-tip text="The year or era this milestone belongs to; shown on the public history timeline." />
                    </label>
                    <input type="text" name="year_label" id="year_label"
                           value="{{ old('year_label') }}"
                           x-model="year"
                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="e.g. 1906, Present Day, Late 1990s">
                    @error('year_label')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                @endif

                {{-- Title --}}
                <div>
                    <label for="title" class="block text-sm font-medium text-slate-700 mb-2">
                        Title <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" id="title"
                           value="{{ old('title') }}"
                           x-model="title"
                           required
                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Enter title">
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700 mb-2">
                        Description
                    </label>
                    <textarea name="description" id="description" rows="4"
                              x-model="description"
                              class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Brief description of this milestone or value">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Icon --}}
                <div>
                    <label for="icon" class="block text-sm font-medium text-slate-700 mb-2">
                        Icon <span class="text-red-500">*</span>
                        <x-help-tip text="FontAwesome icon shown in the timeline node. Use the quick picker on the right." />
                    </label>
                    <input type="text" name="icon" id="icon"
                           value="{{ old('icon', 'fa-star') }}"
                           x-model="icon"
                           required
                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="fa-flag">
                    <p class="text-xs text-slate-400 mt-1.5">
                        Enter a FontAwesome 5 icon class, e.g. <code class="bg-slate-100 px-1 rounded">fa-flag</code>,
                        <code class="bg-slate-100 px-1 rounded">fa-star</code>,
                        <code class="bg-slate-100 px-1 rounded">fa-building</code>.
                        Browse at <a href="https://fontawesome.com/icons" target="_blank" class="text-blue-600 hover:underline">fontawesome.com/icons</a>.
                    </p>
                    @error('icon')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Icon Colour --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Icon Colour <span class="text-red-500">*</span>
                    </label>
                    <div class="flex flex-wrap gap-3 mt-1">
                        @foreach(App\Models\HistoryItem::allColorOptions() as $key => $opts)
                        <label class="cursor-pointer">
                            <input type="radio" name="icon_color" value="{{ $key }}"
                                   class="sr-only peer"
                                   {{ old('icon_color', 'brand') === $key ? 'checked' : '' }}
                                   x-on:change="selectedColor = '{{ $key }}'">
                            <span class="flex items-center gap-2 px-3 py-2 rounded-lg border-2 border-transparent
                                         peer-checked:border-brand-500 peer-checked:bg-brand-50
                                         hover:bg-slate-50 transition text-sm font-medium text-slate-700 select-none">
                                <span class="w-5 h-5 rounded-full {{ $opts['node'] }} inline-block flex-shrink-0"></span>
                                {{ $opts['label'] }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                    @error('icon_color')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Sort Order + Active --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-slate-700 mb-2">
                            Sort Order
                            <x-help-tip text="Controls the order items appear in the timeline; lower numbers appear first." />
                        </label>
                        <input type="number" name="sort_order" id="sort_order"
                               value="{{ old('sort_order', 0) }}"
                               min="0"
                               class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-xs text-slate-400 mt-1">Lower numbers appear first</p>
                        @error('sort_order')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex items-end pb-1">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1"
                                   {{ old('is_active', true) ? 'checked' : '' }}
                                   class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                            <span class="text-sm font-medium text-slate-700">Active (visible on site)</span>
                            <x-help-tip class="ml-1" text="Untick to hide this item from the public timeline without deleting it." placement="left" tone="warn" />
                        </label>
                    </div>
                </div>

                {{-- Image Upload --}}
                <div>
                    <label for="image" class="block text-sm font-medium text-slate-700 mb-2">
                        Optional Photo
                        <span class="text-xs text-slate-400 font-normal ml-1">(shown alongside the icon)</span>
                        <x-help-tip text="Optional image displayed beside this timeline item. JPEG, PNG or WebP, max 2 MB." />
                    </label>
                    <input type="file" name="image" id="image"
                           accept="image/jpeg,image/png,image/jpg,image/webp"
                           class="w-full text-sm text-slate-600 border border-slate-200 rounded-lg px-3 py-2.5
                                  file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm
                                  file:font-medium file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 cursor-pointer"
                           x-on:change="previewImageFile($event)">
                    <p class="text-xs text-slate-400 mt-1">JPEG, PNG, WebP — max 2 MB</p>
                    @error('image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    <div x-show="imagePreviewUrl" class="mt-3">
                        <img :src="imagePreviewUrl" alt="Preview"
                             class="rounded-xl max-h-40 object-cover border border-slate-200">
                    </div>
                </div>

            </div>{{-- /card --}}
        </div>

        {{-- ── PREVIEW SIDEBAR ── --}}
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sticky top-24">
                <h3 class="font-bold text-slate-800 mb-4 text-xs uppercase tracking-wider text-slate-500">Live Preview</h3>

                {{-- Icon node --}}
                <div class="flex justify-center mb-4">
                    <div class="w-14 h-14 rounded-full border-4 border-white shadow-lg flex items-center justify-center"
                         :class="nodeColorClass">
                        <i class="fas text-white text-lg" :class="iconClass"></i>
                    </div>
                </div>

                <p class="text-brand-600 font-semibold text-center text-sm min-h-[1.25rem]" x-text="year"></p>
                <h4 class="font-display font-bold text-center text-base mt-1 min-h-[1.5rem]" x-text="title || 'Title preview'"></h4>
                <p class="text-gray-500 text-xs text-center mt-1 line-clamp-3 min-h-[2.5rem]" x-text="description"></p>
            </div>

            {{-- Quick icon hints --}}
            <div class="bg-slate-50 rounded-xl border border-slate-200 p-4">
                <p class="text-xs font-semibold text-slate-600 mb-3 uppercase tracking-wider">Common Icons</p>
                <div class="flex flex-wrap gap-2">
                    @foreach(['fa-flag','fa-star','fa-building','fa-users','fa-award','fa-landmark','fa-laptop','fa-heart','fa-handshake','fa-seedling','fa-chart-line','fa-graduation-cap'] as $hint)
                    <button type="button"
                            class="w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center text-slate-500 hover:bg-brand-50 hover:text-brand-600 hover:border-brand-300 transition text-xs"
                            title="{{ $hint }}"
                            x-on:click="icon = '{{ $hint }}'">
                        <i class="fas {{ $hint }}" aria-hidden="true"></i>
                    </button>
                    @endforeach
                </div>
            </div>
        </div>

    </div>{{-- /grid --}}

    {{-- Actions --}}
    <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-slate-200">
        <a href="{{ route('admin.history.index') }}"
           class="px-6 py-3 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition">
            Cancel
        </a>
        <button type="submit"
                class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                :disabled="loading">
            <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display:none;"></i>
            <i class="fas fa-save mr-2" x-show="!loading" aria-hidden="true"></i>
            <span x-show="!loading">
                {{ $type === 'value_card' ? 'Add Value Card' : 'Add Timeline Item' }}
            </span>
            <span x-show="loading" style="display:none;">Saving...</span>
        </button>
    </div>
</form>

@push('scripts')
<script>
// Color-to-node-class map (mirrors PHP model)
const historyColorNodeMap = {
    brand:   'bg-brand-500',
    emerald: 'bg-luxury-emerald',
    accent:  'bg-accent-500',
    purple:  'bg-luxury-purple',
    rose:    'bg-rose-500',
    sky:     'bg-sky-500',
};

function historyForm() {
    return {
        loading: false,
        title: '{{ old('title', '') }}',
        year: '{{ old('year_label', '') }}',
        description: '{{ old('description', '') }}',
        icon: '{{ old('icon', 'fa-star') }}',
        selectedColor: '{{ old('icon_color', 'brand') }}',
        imagePreviewUrl: null,

        get iconClass() {
            const ic = this.icon.trim();
            return ic.startsWith('fa-') ? ic : 'fa-star';
        },

        get nodeColorClass() {
            return historyColorNodeMap[this.selectedColor] ?? 'bg-brand-500';
        },

        previewImageFile(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => { this.imagePreviewUrl = e.target.result; };
                reader.readAsDataURL(file);
            }
        },
    };
}
</script>
@endpush
@endsection

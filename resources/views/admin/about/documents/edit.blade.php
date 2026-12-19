@extends('admin.layouts.app')

@section('title', 'Edit Document')
@section('page-title', 'Edit Document')

@section('content')
<form action="{{ route('admin.about-page.documents.update', $document) }}" method="POST" enctype="multipart/form-data"
      x-data="aboutItemForm(@js(old('icon', $document->icon)), '{{ old('icon_color', $document->icon_color) }}')">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ── MAIN FORM ── --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-6">

                <div>
                    <label for="title" class="block text-sm font-medium text-slate-700 mb-2">
                        Title <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" id="title"
                           value="{{ old('title', $document->title) }}"
                           x-model="title"
                           required
                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                           placeholder="e.g. IESL WA Constitution">
                    @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="subtitle" class="block text-sm font-medium text-slate-700 mb-2">Subtitle</label>
                    <input type="text" name="subtitle" id="subtitle"
                           value="{{ old('subtitle', $document->subtitle) }}"
                           x-model="description"
                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                           placeholder="e.g. Amended 2016">
                    @error('subtitle')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Link or File --}}
                <div class="bg-slate-50 rounded-lg p-4 space-y-4 border border-slate-200">
                    <p class="text-sm font-semibold text-slate-700">Link or File <span class="text-xs font-normal text-slate-400">(link_url takes priority over file if both set)</span></p>

                    <div>
                        <label for="link_url" class="block text-sm font-medium text-slate-700 mb-2">
                            Direct URL <span class="text-xs font-normal text-slate-400">(external link or route URL)</span>
                            <x-help-tip text="Link the document opens. If set, this is used instead of an uploaded file." />
                        </label>
                        <input type="url" name="link_url" id="link_url"
                               value="{{ old('link_url', $document->link_url) }}"
                               class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 bg-white"
                               placeholder="https://example.com/document.pdf">
                        @error('link_url')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex items-center gap-3 text-slate-400 text-sm">
                        <div class="flex-1 border-t border-slate-200"></div>
                        <span>OR</span>
                        <div class="flex-1 border-t border-slate-200"></div>
                    </div>

                    {{-- Current file --}}
                    @if($document->file_path)
                    <div class="p-3 bg-white rounded-lg border border-slate-200">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-file text-emerald-600 mt-0.5 flex-shrink-0" aria-hidden="true"></i>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-slate-600 font-medium mb-0.5">Current file</p>
                                <p class="text-xs text-slate-400 truncate">{{ $document->file_path }}</p>
                                <label class="flex items-center gap-2 mt-2 cursor-pointer">
                                    <input type="checkbox" name="remove_file" value="1"
                                           class="w-4 h-4 text-red-600 border-slate-300 rounded focus:ring-red-500">
                                    <span class="text-xs text-red-600 font-medium">Remove current file</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div>
                        <label for="file" class="block text-sm font-medium text-slate-700 mb-2">
                            {{ $document->file_path ? 'Replace File' : 'Upload File' }}
                            <span class="text-xs font-normal text-slate-400">(PDF, DOC, DOCX — max 10 MB)</span>
                            <x-help-tip text="Upload a PDF, DOC or DOCX (max 10 MB). A new file replaces the current one. Ignored if a Direct URL is set." />
                        </label>
                        <input type="file" name="file" id="file"
                               accept=".pdf,.doc,.docx"
                               class="w-full text-sm text-slate-600 border border-slate-200 rounded-lg px-3 py-2.5
                                      file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm
                                      file:font-medium file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 cursor-pointer bg-white">
                        @error('file')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="icon" class="block text-sm font-medium text-slate-700 mb-2">
                        Icon <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="icon" id="icon"
                           value="{{ old('icon', $document->icon) }}"
                           x-model="icon"
                           required
                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                           placeholder="fa-file-pdf">
                    <p class="text-xs text-slate-400 mt-1.5">
                        FontAwesome 5 icon class.
                        Browse at <a href="https://fontawesome.com/icons" target="_blank" class="text-blue-600 hover:underline">fontawesome.com/icons</a>.
                    </p>
                    @error('icon')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Icon Colour <span class="text-red-500">*</span>
                    </label>
                    <div class="flex flex-wrap gap-3 mt-1">
                        @foreach(App\Models\AboutDocument::allColorOptions() as $key => $opts)
                        <label class="cursor-pointer">
                            <input type="radio" name="icon_color" value="{{ $key }}"
                                   class="sr-only peer"
                                   {{ old('icon_color', $document->icon_color) === $key ? 'checked' : '' }}
                                   x-on:change="selectedColor = '{{ $key }}'">
                            <span class="flex items-center gap-2 px-3 py-2 rounded-lg border-2 border-transparent
                                         peer-checked:border-brand-500 peer-checked:bg-brand-50
                                         hover:bg-slate-50 transition text-sm font-medium text-slate-700 select-none">
                                <span class="w-5 h-5 rounded-full bg-gradient-to-br {{ $opts['gradient'] }} inline-block flex-shrink-0"></span>
                                {{ $opts['label'] }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                    @error('icon_color')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-slate-700 mb-2">Sort Order
                            <x-help-tip text="Controls the order documents are listed in; lower numbers appear first." />
                        </label>
                        <input type="number" name="sort_order" id="sort_order"
                               value="{{ old('sort_order', $document->sort_order) }}"
                               min="0"
                               class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                        <p class="text-xs text-slate-400 mt-1">Lower numbers appear first</p>
                        @error('sort_order')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex items-end pb-1">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1"
                                   {{ old('is_active', $document->is_active) ? 'checked' : '' }}
                                   class="w-4 h-4 text-brand-600 border-slate-300 rounded focus:ring-brand-500">
                            <span class="text-sm font-medium text-slate-700">Active (visible on site)</span>
                            <x-help-tip class="ml-1" text="Untick to hide this document from the public page without deleting it." placement="left" tone="warn" />
                        </label>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── PREVIEW SIDEBAR ── --}}
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sticky top-24">
                <h3 class="text-xs uppercase tracking-wider text-slate-500 font-semibold mb-4">Live Preview</h3>
                <div class="card p-6 flex items-center">
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center mr-4 flex-shrink-0"
                         :class="gradientClass">
                        <i class="fas text-2xl text-white" :class="iconClass"></i>
                    </div>
                    <div>
                        <h3 class="font-display font-bold text-lg" x-text="title || 'Document Title'"></h3>
                        <p class="text-gray-500 text-sm" x-text="description || 'Subtitle'"></p>
                    </div>
                </div>
            </div>

            <div class="bg-slate-50 rounded-xl border border-slate-200 p-4">
                <p class="text-xs font-semibold text-slate-600 mb-3 uppercase tracking-wider">Common Icons</p>
                <div class="flex flex-wrap gap-2">
                    @foreach(['fa-file-pdf','fa-file-word','fa-file-alt','fa-award','fa-newspaper','fa-book','fa-clipboard-list','fa-scroll','fa-file-contract','fa-id-card','fa-certificate','fa-folder-open'] as $hint)
                    <button type="button"
                            class="w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center text-slate-500 hover:bg-brand-50 hover:text-brand-600 hover:border-brand-300 transition text-xs"
                            title="{{ $hint }}"
                            x-on:click="icon = '{{ $hint }}'">
                        <i class="fas {{ $hint }}" aria-hidden="true"></i>
                    </button>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-red-100 p-4">
                <p class="text-xs font-semibold text-red-600 mb-3 uppercase tracking-wider">Danger Zone</p>
                <button type="submit"
                        form="delete-document-form"
                        onclick="return confirm('Permanently delete this document? This cannot be undone.')"
                        class="w-full px-4 py-2 bg-red-50 text-red-700 border border-red-200 rounded-lg hover:bg-red-100 transition text-sm font-medium flex items-center justify-center gap-2">
                    <i class="fas fa-trash" aria-hidden="true"></i> Delete This Document
                </button>
            </div>
        </div>
    </div>

    <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-slate-200">
        <a href="{{ route('admin.about-page.index') }}"
           class="px-6 py-3 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition">
            Cancel
        </a>
        <button type="submit"
                class="px-6 py-3 bg-brand-600 text-white rounded-lg hover:bg-brand-700 transition font-medium">
            <i class="fas fa-save mr-2" aria-hidden="true"></i> Save Changes
        </button>
    </div>
</form>

<form id="delete-document-form"
      action="{{ route('admin.about-page.documents.destroy', $document) }}"
      method="POST"
      class="hidden">
    @csrf
    @method('DELETE')
</form>

@push('scripts')
<script>
const aboutGradientMap = {
    brand:   'bg-gradient-to-br from-brand-500 to-brand-700',
    emerald: 'bg-gradient-to-br from-luxury-emerald to-luxury-teal',
    accent:  'bg-gradient-to-br from-accent-500 to-accent-700',
    purple:  'bg-gradient-to-br from-luxury-pink to-luxury-purple',
    rose:    'bg-gradient-to-br from-rose-500 to-rose-700',
    sky:     'bg-gradient-to-br from-sky-500 to-sky-700',
};

function aboutItemForm(initialIcon, initialColor) {
    return {
        loading: false,
        icon: initialIcon,
        selectedColor: initialColor,
        title: @js(old('title', $document->title)),
        description: @js(old('subtitle', $document->subtitle ?? '')),
        statValue: '',

        get iconClass() {
            const ic = this.icon.trim();
            return ic.startsWith('fa-') ? ic : 'fa-file-pdf';
        },

        get gradientClass() {
            return aboutGradientMap[this.selectedColor] ?? aboutGradientMap.brand;
        },
    };
}
</script>
@endpush
@endsection

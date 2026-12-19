@extends('admin.layouts.app')

@section('title', 'Edit Sub-Committee')
@section('page-title', 'Edit Sub-Committee')

@section('content')
<form action="{{ route('admin.sub-committees.update', $subCommittee) }}" method="POST"
      x-data="subCommitteeForm()">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ── MAIN FORM ── --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-6">

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-2">
                        Sub-Committee Name <span class="text-red-500">*</span>
                        <x-help-tip text="Name shown on the sub-committee card in the Sub-Committees section of the public page." />
                    </label>
                    <input type="text" name="name" id="name"
                           value="{{ old('name', $subCommittee->name) }}"
                           x-model="name"
                           required
                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                           placeholder="e.g. Events Committee">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700 mb-2">
                        Description
                    </label>
                    <textarea name="description" id="description" rows="3"
                              x-model="description"
                              maxlength="1000"
                              class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                              placeholder="Brief description of this sub-committee's focus and responsibilities">{{ old('description', $subCommittee->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Chairperson --}}
                <div>
                    <label for="chair_name" class="block text-sm font-medium text-slate-700 mb-2">
                        Chairperson Full Name
                        <x-help-tip text="Person leading this sub-committee; shown as Chair on the public card." />
                    </label>
                    <input type="text" name="chair_name" id="chair_name"
                           value="{{ old('chair_name', $subCommittee->chair_name) }}"
                           x-model="chairName"
                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                           placeholder="e.g. Eng. David Lee">
                    @error('chair_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Icon --}}
                <div>
                    <label for="icon" class="block text-sm font-medium text-slate-700 mb-2">
                        Icon <span class="text-red-500">*</span>
                        <x-help-tip text="FontAwesome icon shown on the sub-committee card. Use the quick picker on the right." />
                    </label>
                    <input type="text" name="icon" id="icon"
                           value="{{ old('icon', $subCommittee->icon) }}"
                           x-model="icon"
                           required
                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                           placeholder="fa-users">
                    <p class="text-xs text-slate-400 mt-1.5">
                        FontAwesome 5 class e.g. <code class="bg-slate-100 px-1 rounded">fa-users</code>,
                        <code class="bg-slate-100 px-1 rounded">fa-calendar-alt</code>,
                        <code class="bg-slate-100 px-1 rounded">fa-graduation-cap</code>.
                        Browse at <a href="https://fontawesome.com/icons" target="_blank" class="text-blue-600 hover:underline">fontawesome.com/icons</a>.
                    </p>
                    @error('icon')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Icon Colour --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Colour Theme <span class="text-red-500">*</span>
                    </label>
                    <div class="flex flex-wrap gap-3 mt-1">
                        @foreach($colorOptions as $key => $opts)
                        <label class="cursor-pointer">
                            <input type="radio" name="icon_color" value="{{ $key }}"
                                   class="sr-only peer"
                                   {{ old('icon_color', $subCommittee->icon_color) === $key ? 'checked' : '' }}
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
                    @error('icon_color')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Sort Order + Active --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-slate-700 mb-2">Sort Order
                            <x-help-tip text="Controls the order sub-committees appear in; lower numbers appear first." />
                        </label>
                        <input type="number" name="sort_order" id="sort_order"
                               value="{{ old('sort_order', $subCommittee->sort_order) }}"
                               min="0"
                               class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                        <p class="text-xs text-slate-400 mt-1">Lower numbers appear first</p>
                    </div>
                    <div class="flex items-end pb-1">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1"
                                   {{ old('is_active', $subCommittee->is_active) ? 'checked' : '' }}
                                   class="w-4 h-4 text-brand-600 border-slate-300 rounded focus:ring-brand-500">
                            <span class="text-sm font-medium text-slate-700">Active (visible on site)</span>
                            <x-help-tip class="ml-1" text="Untick to hide this sub-committee from the public page without deleting it." placement="left" tone="warn" />
                        </label>
                    </div>
                </div>

            </div>
        </div>

        {{-- ── PREVIEW SIDEBAR ── --}}
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sticky top-24">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-4">Live Preview</h3>

                <div class="card p-6">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br flex items-center justify-center mb-5 shadow-sm"
                         :class="gradientClass">
                        <i class="fas text-white text-2xl" :class="iconClass"></i>
                    </div>
                    <h3 class="font-display font-bold text-xl mb-2 min-h-[1.75rem]" x-text="name || 'Sub-Committee Name'"></h3>
                    <p class="text-gray-600 text-sm mb-3 min-h-[2.5rem] line-clamp-3" x-text="description || 'Description will appear here...'"></p>
                    <p class="text-sm text-gray-500" x-show="chairName">
                        <strong class="text-gray-700">Chair:</strong> <span x-text="chairName"></span>
                    </p>
                </div>
            </div>

            {{-- Common icons --}}
            <div class="bg-slate-50 rounded-xl border border-slate-200 p-4">
                <p class="text-xs font-semibold text-slate-600 mb-3 uppercase tracking-wider">Common Icons</p>
                <div class="flex flex-wrap gap-2">
                    @foreach(['fa-users','fa-calendar-alt','fa-graduation-cap','fa-bullhorn','fa-rocket','fa-industry','fa-handshake','fa-chart-line','fa-laptop','fa-heart','fa-globe','fa-cogs'] as $hint)
                    <button type="button"
                            class="w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center text-slate-500 hover:bg-brand-50 hover:text-brand-600 hover:border-brand-300 transition text-xs"
                            title="{{ $hint }}"
                            x-on:click="icon = '{{ $hint }}'">
                        <i class="fas {{ $hint }}" aria-hidden="true"></i>
                    </button>
                    @endforeach
                </div>
            </div>

            {{-- Danger zone --}}
            <div class="bg-white rounded-xl shadow-sm border border-red-100 p-4">
                <p class="text-xs font-semibold text-red-600 mb-3 uppercase tracking-wider">Danger Zone</p>
                <button type="submit" form="delete-sub-committee-form"
                        onclick="return confirm('Permanently delete this sub-committee?')"
                        class="w-full px-4 py-2 bg-red-50 text-red-700 border border-red-200 rounded-lg hover:bg-red-100 transition text-sm font-medium flex items-center justify-center gap-2">
                    <i class="fas fa-trash" aria-hidden="true"></i> Delete This Sub-Committee
                </button>
            </div>
        </div>

    </div>

    {{-- Actions --}}
    <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-slate-200">
        <a href="{{ route('admin.committee.index') }}"
           class="px-6 py-3 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition font-medium">
            Cancel
        </a>
        <button type="submit"
                class="px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition font-medium">
            <i class="fas fa-save mr-2" aria-hidden="true"></i> Save Changes
        </button>
    </div>
</form>

{{-- Delete form — outside the update form to avoid nesting --}}
<form id="delete-sub-committee-form"
      action="{{ route('admin.sub-committees.destroy', $subCommittee) }}"
      method="POST"
      class="hidden">
    @csrf
    @method('DELETE')
</form>

@push('scripts')
<script>
const subCommitteeGradientMap = {
    brand:   'from-brand-500 to-brand-700',
    emerald: 'from-luxury-emerald to-luxury-teal',
    accent:  'from-accent-500 to-accent-700',
    purple:  'from-luxury-pink to-luxury-purple',
    rose:    'from-rose-500 to-rose-700',
    sky:     'from-sky-500 to-sky-700',
};

function subCommitteeForm() {
    return {
        name:          @js(old('name', $subCommittee->name)),
        description:   @js(old('description', $subCommittee->description ?? '')),
        chairName:     @js(old('chair_name', $subCommittee->chair_name ?? '')),
        icon:          @js(old('icon', $subCommittee->icon)),
        selectedColor: @js(old('icon_color', $subCommittee->icon_color)),

        get iconClass() {
            const ic = this.icon.trim();
            return ic.startsWith('fa-') ? ic : 'fa-users';
        },

        get gradientClass() {
            return subCommitteeGradientMap[this.selectedColor] ?? 'from-brand-500 to-brand-700';
        },
    };
}
</script>
@endpush
@endsection

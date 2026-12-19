@extends('admin.layouts.app')

@section('title', 'Edit Membership Type')
@section('page-title', 'Edit Membership Type — ' . $type->name)

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
    <form action="{{ route('admin.membership-types.update', $type->id) }}" method="POST"
          x-data="{ dirty: false }"
          @input.once="dirty = true"
          @change.once="dirty = true"
          @submit="dirty = false"
          @beforeunload.window="if (dirty) $event.preventDefault()">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Tier Name *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $type->name) }}" required maxlength="100"
                        class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700 mb-2">Short Description</label>
                    <textarea name="description" id="description" rows="2" maxlength="1000"
                        class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">{{ old('description', $type->description) }}</textarea>
                    @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="benefits" class="block text-sm font-medium text-slate-700 mb-2">
                        Benefits <span class="text-slate-400 font-normal">(one per line)</span>
                        <x-help-tip title="Benefits" text="Each line becomes a bullet on the public Membership page. Blank lines are ignored." />
                    </label>
                    <textarea name="benefits" id="benefits" rows="10"
                        class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 font-mono text-sm"
                        placeholder="Networking with industry professionals&#10;Access to CPD events and workshops&#10;Student-focused mentorship">{{ old('benefits', is_array($type->benefits) ? implode("\n", $type->benefits) : '') }}</textarea>
                    <p class="text-xs text-slate-500 mt-1">Each line becomes a bullet on the public Membership page. Blank lines are ignored.</p>
                    @error('benefits') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="requirements" class="block text-sm font-medium text-slate-700 mb-2">Requirements</label>
                    <textarea name="requirements" id="requirements" rows="4" maxlength="2000"
                        class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">{{ old('requirements', $type->requirements) }}</textarea>
                    @error('requirements') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-slate-50 p-4 rounded-xl">
                    <label for="sort_order" class="block text-sm font-medium text-slate-700 mb-2">Sort Order</label>
                    <input type="number" min="0" name="sort_order" id="sort_order"
                        value="{{ old('sort_order', $type->sort_order) }}"
                        class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                    <p class="text-xs text-slate-500 mt-1">Lower numbers appear first.</p>
                </div>

                <div class="bg-slate-50 p-4 rounded-xl">
                    <label class="flex items-center">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $type->is_active) ? 'checked' : '' }}
                            class="w-4 h-4 text-brand-600 border-slate-300 rounded focus:ring-brand-500">
                        <span class="ml-2 text-sm text-slate-700">Active (visible on public site)</span>
                    </label>
                    <x-help-tip class="ml-1" title="Active" text="Only active tiers appear to applicants. Uncheck to hide without deleting." tone="warn" />
                </div>

                <div class="bg-slate-50 p-4 rounded-xl text-xs text-slate-500 space-y-1">
                    <p><strong>Slug:</strong> <span class="font-mono">{{ $type->slug }}</span></p>
                    <p><strong>Created:</strong> {{ $type->created_at?->format('M d, Y') }}</p>
                    <p><strong>Updated:</strong> {{ $type->updated_at?->format('M d, Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="flex justify-end space-x-3 mt-8 pt-6 border-t border-slate-200">
            <a href="{{ route('admin.membership-types.index') }}"
               class="px-6 py-3 bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 transition">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-3 bg-brand-600 text-white rounded-xl hover:bg-brand-700 transition focus:outline-none focus:ring-2 focus:ring-brand-500/40">
                <i class="fas fa-save mr-2"></i> Save Changes
            </button>
        </div>
    </form>
</div>
@endsection

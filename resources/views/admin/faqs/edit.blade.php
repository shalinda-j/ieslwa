@extends('admin.layouts.app')

@section('title', 'Edit FAQ')
@section('page-title', 'Edit FAQ')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.faqs.index') }}" class="text-slate-600 hover:text-slate-800 flex items-center">
        <i class="fas fa-arrow-left mr-2"></i> Back to FAQs
    </a>
</div>

<div class="max-w-3xl" x-data="{ loading: false }">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
            <h3 class="font-semibold text-slate-800">Edit FAQ Details</h3>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.faqs.update', $faq) }}" method="POST" @submit="loading = true">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label for="question" class="block text-sm font-medium text-slate-700 mb-2">
                            Question <span class="text-red-500">*</span>
                        </label>
                        <div x-data="characterCounter(500)">
                            <textarea name="question" id="question" maxlength="500"
                                class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 @error('question') border-red-500 @enderror"
                                rows="3" required>{{ old('question', $faq->question) }}</textarea>
                            <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                                {{ strlen(old('question', $faq->question)) }}/500
                            </span>
                        </div>
                        @error('question')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="answer" class="block text-sm font-medium text-slate-700 mb-2">
                            Answer <span class="text-red-500">*</span>
                        </label>
                        <div x-data="characterCounter(1000)">
                            <textarea name="answer" id="answer" maxlength="1000"
                                class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 @error('answer') border-red-500 @enderror"
                                rows="6" required>{{ old('answer', $faq->answer) }}</textarea>
                            <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                                {{ strlen(old('answer', $faq->answer)) }}/1000
                            </span>
                        </div>
                        @error('answer')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="category" class="block text-sm font-medium text-slate-700 mb-2">
                                Category
                                <x-help-tip title="Category" text="Optional grouping label, e.g. Membership or Events. FAQs sharing a category are grouped together on the site." />
                            </label>
                            <input type="text" name="category" id="category"
                                class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 @error('category') border-red-500 @enderror"
                                value="{{ old('category', $faq->category) }}"
                                placeholder="e.g., Membership, Events">
                            <p class="mt-1 text-sm text-slate-500">Optional: Group FAQs by category</p>
                            @error('category')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="order" class="block text-sm font-medium text-slate-700 mb-2">
                                Display Order <span class="text-red-500">*</span>
                                <x-help-tip title="Display Order" text="Sets where this FAQ appears in the list. Lower numbers show first." />
                            </label>
                            <input type="number" name="order" id="order"
                                class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 @error('order') border-red-500 @enderror"
                                value="{{ old('order', $faq->order) }}" min="0" required>
                            <p class="mt-1 text-sm text-slate-500">Lower numbers appear first</p>
                            @error('order')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active"
                            class="w-5 h-5 text-brand-600 border-slate-300 rounded focus:ring-brand-500"
                            value="1" {{ old('is_active', $faq->is_active) ? 'checked' : '' }}>
                        <label for="is_active" class="ml-3 text-sm text-slate-700">
                            Active (visible on frontend)
                        </label>
                        <x-help-tip class="ml-1" text="Untick to hide this FAQ from the public site without deleting it." placement="left" tone="warn" />
                    </div>
                </div>

                <div class="mt-8 flex items-center gap-4">
                    <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white px-6 py-3 rounded-lg font-medium transition flex items-center disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                        <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                        <i class="fas fa-save mr-2" x-show="!loading"></i>
                        <span x-show="!loading">Update FAQ</span>
                        <span x-show="loading" style="display: none;">Updating...</span>
                    </button>
                    <a href="{{ route('admin.faqs.index') }}" class="text-slate-600 hover:text-slate-800 px-6 py-3">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
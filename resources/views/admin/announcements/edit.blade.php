@extends('admin.layouts.app')

@section('title', 'Edit Announcement')
@section('page-title', 'Edit Announcement')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6" x-data="{ loading: false }">
    <form action="{{ route('admin.announcements.update', $announcement) }}" method="POST" @submit="loading = true">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-slate-700 mb-2">Title *</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $announcement->title) }}" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter announcement title">
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Content -->
                <div>
                    <label for="content" class="block text-sm font-medium text-slate-700 mb-2">Content *</label>
                    <div x-data="characterCounter(1000)">
                        <textarea name="content" id="content" rows="6" required maxlength="1000"
                            class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Enter announcement content">{{ old('content', $announcement->content) }}</textarea>
                        <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                            {{ strlen(old('content', $announcement->content)) }}/1000
                        </span>
                    </div>

                    <x-ocr-uploader target="content" label="Auto-fill announcement from a document, scan, or PDF" />

                    @error('content')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Start Date -->
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-slate-700 mb-2">Start Date
                            <x-help-tip text="The announcement stays hidden until this date. Leave blank to show it immediately." />
                        </label>
                        <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $announcement->start_date?->format('Y-m-d')) }}"
                            class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('start_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- End Date -->
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-slate-700 mb-2">End Date
                            <x-help-tip text="The announcement is hidden after this date. Leave blank to keep it showing indefinitely." tone="warn" />
                        </label>
                        <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $announcement->end_date?->format('Y-m-d')) }}"
                            class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('end_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Status -->
                <div class="bg-slate-50 p-4 rounded-lg space-y-4">
                     <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $announcement->is_active) ? 'checked' : '' }}
                                class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                            <span class="ml-2 text-sm text-slate-700">Active</span>
                        </label>
                        <x-help-tip class="ml-1" text="Untick to hide this announcement everywhere without deleting it." placement="left" tone="warn" />
                    </div>
                     <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="show_on_homepage" value="1" {{ old('show_on_homepage', $announcement->show_on_homepage) ? 'checked' : '' }}
                                class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                            <span class="ml-2 text-sm text-slate-700">Show on Homepage</span>
                        </label>
                        <x-help-tip class="ml-1" text="Also features this in the homepage announcement banner, not just the announcements list." placement="left" />
                    </div>
                </div>

                <!-- Type -->
                <div class="bg-slate-50 p-4 rounded-lg">
                    <label for="announcement_type" class="block text-sm font-medium text-slate-700 mb-2">Type *
                        <x-help-tip title="Type" text="Sets the colour and icon shown to visitors. Use Urgent sparingly so it keeps its impact." />
                    </label>
                    <select name="announcement_type" id="announcement_type" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="general" {{ old('announcement_type', $announcement->announcement_type) === 'general' ? 'selected' : '' }}>General</option>
                        <option value="urgent" {{ old('announcement_type', $announcement->announcement_type) === 'urgent' ? 'selected' : '' }}>Urgent</option>
                        <option value="event" {{ old('announcement_type', $announcement->announcement_type) === 'event' ? 'selected' : '' }}>Event</option>
                        <option value="membership" {{ old('announcement_type', $announcement->announcement_type) === 'membership' ? 'selected' : '' }}>Membership</option>
                    </select>
                </div>

                <!-- Link Target (optional) -->
                <div class="bg-slate-50 p-4 rounded-lg space-y-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-700">Link Target (optional)</p>
                        <p class="text-xs text-slate-500 mt-1">Pick ONE: if multiple are set, priority is Event &rarr; News &rarr; Custom URL. If none, clicking opens the announcement detail page.</p>
                    </div>

                    <div>
                        <label for="event_id" class="block text-xs font-medium text-slate-600 mb-1">Linked Event</label>
                        <select name="event_id" id="event_id"
                            class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">— None —</option>
                            @foreach($events ?? [] as $event)
                            <option value="{{ $event->id }}" {{ (string) old('event_id', $announcement->event_id) === (string) $event->id ? 'selected' : '' }}>
                                {{ $event->title }} ({{ \Carbon\Carbon::parse($event->start_date)->format('d M Y') }})
                            </option>
                            @endforeach
                        </select>
                        @error('event_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="news_id" class="block text-xs font-medium text-slate-600 mb-1">Linked News Article</label>
                        <select name="news_id" id="news_id"
                            class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">— None —</option>
                            @foreach($newsItems ?? [] as $item)
                            <option value="{{ $item->id }}" {{ (string) old('news_id', $announcement->news_id) === (string) $item->id ? 'selected' : '' }}>
                                {{ $item->title }} ({{ optional($item->published_at)->format('d M Y') }})
                            </option>
                            @endforeach
                        </select>
                        @error('news_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="link_url" class="block text-xs font-medium text-slate-600 mb-1">Custom URL
                            <x-help-tip text="Use the full address starting with https:// — only used if no Event or News is linked above." tone="warn" />
                        </label>
                        <input type="url" name="link_url" id="link_url" value="{{ old('link_url', $announcement->link_url) }}"
                            placeholder="https://"
                            class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('link_url')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Priority -->
                <div class="bg-slate-50 p-4 rounded-lg">
                    <label for="priority" class="block text-sm font-medium text-slate-700 mb-2">Priority *</label>
                    <select name="priority" id="priority" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="low" {{ old('priority', $announcement->priority) === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority', $announcement->priority) === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority', $announcement->priority) === 'high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>

                <!-- Target Audience -->
                <div class="bg-slate-50 p-4 rounded-lg">
                    <label for="target_audience" class="block text-sm font-medium text-slate-700 mb-2">Target Audience *
                        <x-help-tip title="Audience" text="Controls who sees this: everyone, logged-in members only, or public visitors only." />
                    </label>
                    <select name="target_audience" id="target_audience" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="all" {{ old('target_audience', $announcement->target_audience) === 'all' ? 'selected' : '' }}>All</option>
                        <option value="members" {{ old('target_audience', $announcement->target_audience) === 'members' ? 'selected' : '' }}>Members Only</option>
                        <option value="public" {{ old('target_audience', $announcement->target_audience) === 'public' ? 'selected' : '' }}>Public Only</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-slate-200">
            <a href="{{ route('admin.announcements.index') }}" class="px-6 py-3 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                <i class="fas fa-save mr-2" x-show="!loading"></i>
                <span x-show="!loading">Update Announcement</span>
                <span x-show="loading" style="display: none;">Updating...</span>
            </button>
        </div>
    </form>
</div>
@endsection
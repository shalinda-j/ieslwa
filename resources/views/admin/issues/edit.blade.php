@extends('admin.layouts.app')

@section('title', 'Edit Issue')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">Edit Issue: {{ $issue->title }}</h1>
</div>

<div class="bg-white rounded-lg shadow border border-slate-200 p-6" x-data="{ loading: false }">
    <form method="POST" action="{{ route('admin.issues.update', $issue) }}" @submit="loading = true">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                <input type="text" name="title" value="{{ old('title', $issue->title) }}" class="w-full rounded-md border-gray-300 shadow-sm" required>
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <div x-data="characterCounter(1000)">
                    <textarea name="description" rows="4" maxlength="1000" class="w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $issue->description) }}</textarea>
                    <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                        {{ strlen(old('description', $issue->description)) }}/1000
                    </span>
                </div>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-md border-gray-300 shadow-sm" required>
                    <option value="open" {{ old('status', $issue->status) == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ old('status', $issue->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ old('status', $issue->status) == 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="closed" {{ old('status', $issue->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Priority</label>
                <select name="priority" class="w-full rounded-md border-gray-300 shadow-sm" required>
                    <option value="low" {{ old('priority', $issue->priority) == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ old('priority', $issue->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ old('priority', $issue->priority) == 'high' ? 'selected' : '' }}>High</option>
                    <option value="critical" {{ old('priority', $issue->priority) == 'critical' ? 'selected' : '' }}>Critical</option>
                </select>
                @error('priority')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <input type="text" name="category" value="{{ old('category', $issue->category) }}" class="w-full rounded-md border-gray-300 shadow-sm">
                @error('category')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Assign To</label>
                <select name="assigned_to" class="w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">Unassigned</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('assigned_to', $issue->assigned_to) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('assigned_to')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex items-center gap-4">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                <span x-show="!loading">Update Issue</span>
                <span x-show="loading" style="display: none;">Updating...</span>
            </button>
            <a href="{{ route('admin.issues.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Cancel</a>
        </div>
    </form>
</div>
@endsection
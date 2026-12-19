@extends('admin.layouts.app')

@section('title', 'Issue Details')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-gray-900">Issue Details</h1>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.issues.edit', $issue) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Edit</a>
            <a href="{{ route('admin.issues.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Back to List</a>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden border border-slate-200">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900">{{ $issue->title }}</h2>
    </div>

    <div class="px-6 py-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Status & Priority -->
            <div>
                <table class="w-full">
                    <tr class="border-b border-slate-200">
                        <td class="py-2 font-medium text-gray-700 w-1/3">Status</td>
                        <td class="py-2">
                            @php
                                $statusColors = [
                                    'open' => 'bg-yellow-100 text-yellow-800',
                                    'in_progress' => 'bg-blue-100 text-blue-800',
                                    'resolved' => 'bg-green-100 text-green-800',
                                    'closed' => 'bg-gray-100 text-gray-800',
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusColors[$issue->status] ?? 'bg-gray-100' }}">
                                {{ ucfirst(str_replace('_', ' ', $issue->status)) }}
                            </span>
                        </td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="py-2 font-medium text-gray-700">Priority</td>
                        <td class="py-2">
                            @php
                                $priorityColors = [
                                    'low' => 'bg-gray-100 text-gray-800',
                                    'medium' => 'bg-blue-100 text-blue-800',
                                    'high' => 'bg-orange-100 text-orange-800',
                                    'critical' => 'bg-red-100 text-red-800',
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $priorityColors[$issue->priority] ?? 'bg-gray-100' }}">
                                {{ ucfirst($issue->priority) }}
                            </span>
                        </td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="py-2 font-medium text-gray-700">Category</td>
                        <td class="py-2 text-gray-900">{{ $issue->category ?? '-' }}</td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="py-2 font-medium text-gray-700">UUID</td>
                        <td class="py-2 text-gray-500 text-sm">{{ $issue->uuid }}</td>
                    </tr>
                </table>
            </div>

            <!-- People -->
            <div>
                <table class="w-full">
                    <tr class="border-b border-slate-200">
                        <td class="py-2 font-medium text-gray-700 w-1/3">Reporter</td>
                        <td class="py-2 text-gray-900">{{ $issue->reporter->name ?? '-' }}</td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="py-2 font-medium text-gray-700">Assigned To</td>
                        <td class="py-2 text-gray-900">{{ $issue->assignee->name ?? 'Unassigned' }}</td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="py-2 font-medium text-gray-700">Created</td>
                        <td class="py-2 text-gray-500">{{ $issue->created_at->format('M d, Y H:i') }}</p>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="py-2 font-medium text-gray-700">Updated</td>
                        <td class="py-2 text-gray-500">{{ $issue->updated_at->format('M d, Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Description -->
        <div class="mt-6">
            <h3 class="text-sm font-medium text-gray-700 mb-2">Description</h3>
            <div class="bg-gray-50 rounded-lg p-4 border border-slate-200">
                <p class="text-gray-900">{{ $issue->description ?? 'No description provided.' }}</p>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        <div class="flex items-center gap-4" x-data="{ resolveLoading: false, closeLoading: false, deleteLoading: false }">
            @if($issue->status == 'open')
                <form method="POST" action="{{ route('admin.issues.resolve', $issue) }}" @submit="resolveLoading = true">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed" :disabled="resolveLoading">
                        <i class="fas fa-spinner fa-spin mr-2" x-show="resolveLoading" style="display: none;"></i>
                        <span x-show="!resolveLoading">Mark Resolved</span>
                        <span x-show="resolveLoading" style="display: none;">Resolving...</span>
                    </button>
                </form>
            @endif
            @if($issue->status == 'resolved')
                <form method="POST" action="{{ route('admin.issues.close', $issue) }}" @submit="closeLoading = true">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed" :disabled="closeLoading">
                        <i class="fas fa-spinner fa-spin mr-2" x-show="closeLoading" style="display: none;"></i>
                        <span x-show="!closeLoading">Close Issue</span>
                        <span x-show="closeLoading" style="display: none;">Closing...</span>
                    </button>
                </form>
            @endif
            <form method="POST" action="{{ route('admin.issues.destroy', $issue) }}" @submit="deleteLoading = true">
                @csrf @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed" :disabled="deleteLoading" onclick="return confirm('Are you sure you want to delete this issue?')">
                    <i class="fas fa-spinner fa-spin mr-2" x-show="deleteLoading" style="display: none;"></i>
                    <span x-show="!deleteLoading">Delete</span>
                    <span x-show="deleteLoading" style="display: none;">Deleting...</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
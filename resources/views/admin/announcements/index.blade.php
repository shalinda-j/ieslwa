@extends('admin.layouts.app')

@section('title', 'Announcements')
@section('page-title', 'Announcements')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-slate-600">Manage homepage announcements</p>
    <a href="{{ route('admin.announcements.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition flex items-center">
        <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add Announcement
    </a>
</div>

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center" role="alert" aria-live="polite">
    <i class="fas fa-check-circle mr-2" aria-hidden="true"></i>
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Title</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Type</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Homepage</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Status</th>
                <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($announcements ?? [] as $announcement)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4">
                    <p class="font-medium text-slate-800">{{ $announcement->title }}</p>
                    <p class="text-sm text-slate-500">{{ Str::limit(strip_tags($announcement->content), 60) }}</p>
                    @if($announcement->event_id || $announcement->news_id || !empty($announcement->link_url))
                    <p class="text-xs text-blue-600 mt-1">
                        <i class="fas fa-link mr-1" aria-hidden="true"></i>
                        {{ $announcement->link_target_label }}
                    </p>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @if($announcement->announcement_type === 'urgent')
                    <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full">Urgent</span>
                    @elseif($announcement->announcement_type === 'event')
                    <span class="bg-purple-100 text-purple-700 text-xs px-2 py-1 rounded-full">Event</span>
                    @elseif($announcement->announcement_type === 'membership')
                    <span class="bg-amber-100 text-amber-700 text-xs px-2 py-1 rounded-full">Membership</span>
                    @else
                    <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">Info</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @if($announcement->show_on_homepage)
                    <span class="text-green-600"><i class="fas fa-check-circle" aria-hidden="true"></i></span>
                    @else
                    <span class="text-slate-300"><i class="fas fa-times-circle" aria-hidden="true"></i></span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @if($announcement->is_active)
                    <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Active</span>
                    @else
                    <span class="bg-slate-100 text-slate-600 text-xs px-2 py-1 rounded-full">Inactive</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.announcements.edit', $announcement->id) }}" class="text-blue-600 hover:text-blue-800 mr-3" aria-label="Edit {{ $announcement->title }}" title="Edit">
                        <i class="fas fa-edit" aria-hidden="true"></i>
                    </a>
                    <form action="{{ route('admin.announcements.destroy', $announcement->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this announcement?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800" aria-label="Delete {{ $announcement->title }}" title="Delete">
                            <i class="fas fa-trash" aria-hidden="true"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                    <i class="fas fa-bullhorn text-4xl mb-3 block" aria-hidden="true"></i>
                    No announcements. <a href="{{ route('admin.announcements.create') }}" class="text-blue-600 hover:underline">Create one</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($announcements ?? false)
<div class="mt-4">
    {{ $announcements->links() }}
</div>
@endif
@endsection

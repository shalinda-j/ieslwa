@extends('admin.layouts.app')

@section('title', 'Events')
@section('page-title', 'Events Management')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-slate-600">Manage upcoming and past events</p>
    <a href="{{ route('admin.events.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition flex items-center">
        <i class="fas fa-plus mr-2" aria-hidden="true"></i> Create Event
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Event</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Date</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Type</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Status</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Registrations</th>
                <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($events ?? [] as $event)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4">
                    <p class="font-medium text-slate-800">{{ Str::limit($event->title, 40) }}</p>
                    <p class="text-sm text-slate-500">{{ $event->venue }}</p>
                </td>
                <td class="px-6 py-4">
                    <p class="text-slate-800">{{ $event->start_date?->format('M d, Y') }}</p>
                    <p class="text-sm text-slate-500">{{ $event->start_time }}</p>
                </td>
                <td class="px-6 py-4">
                    <span class="bg-purple-100 text-purple-700 text-xs px-2 py-1 rounded-full">
                        {{ ucfirst(str_replace('_', ' ', $event->event_type)) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    @if($event->status === 'published')
                    <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Published</span>
                    @else
                    <span class="bg-amber-100 text-amber-700 text-xs px-2 py-1 rounded-full">Draft</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-slate-600">{{ $event->registrations_count ?? 0 }}</td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.events.show', $event->id) }}" class="text-slate-600 hover:text-slate-800 mr-2" aria-label="View {{ $event->title }}">
                        <i class="fas fa-eye" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('admin.events.edit', $event->id) }}" class="text-blue-600 hover:text-blue-800 mr-2" aria-label="Edit {{ $event->title }}">
                        <i class="fas fa-edit" aria-hidden="true"></i>
                    </a>
                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this event?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800" aria-label="Delete {{ $event->title }}">
                            <i class="fas fa-trash" aria-hidden="true"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                    <i class="fas fa-calendar-alt text-4xl mb-3 block" aria-hidden="true"></i>
                    No events yet. <a href="{{ route('admin.events.create') }}" class="text-blue-600 hover:underline">Create your first event</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
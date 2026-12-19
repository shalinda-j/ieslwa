@extends('admin.layouts.app')

@section('title', 'View Event')
@section('page-title', 'Event Details')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <a href="{{ route('admin.events.index') }}" class="text-slate-500 hover:text-slate-700 flex items-center transition">
        <i class="fas fa-arrow-left mr-2" aria-hidden="true"></i> Back to List
    </a>
    <div class="flex space-x-3">
        <a href="{{ route('admin.events.edit', $event->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm">
            <i class="fas fa-edit mr-2" aria-hidden="true"></i> Edit
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Main Info --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <div class="flex items-start justify-between gap-4 mb-4 border-b border-slate-100 pb-3">
                <h3 class="text-lg font-semibold text-slate-800">{{ $event->title }}</h3>
                @switch($event->status)
                    @case('published')
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-medium whitespace-nowrap">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span> Published
                        </span>
                        @break
                    @case('draft')
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-sm font-medium whitespace-nowrap">
                            <span class="w-2 h-2 bg-amber-500 rounded-full mr-2"></span> Draft
                        </span>
                        @break
                    @case('cancelled')
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm font-medium whitespace-nowrap">
                            <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span> Cancelled
                        </span>
                        @break
                    @case('completed')
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm font-medium whitespace-nowrap">
                            <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span> Completed
                        </span>
                        @break
                @endswitch
            </div>

            @if($event->featured_image)
                <img src="{{ asset('storage/' . $event->featured_image) }}"
                     class="w-full max-h-80 object-cover rounded-lg mb-6"
                     alt="{{ $event->title }}">
            @endif

            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Description</label>
            <p class="text-slate-800 whitespace-pre-line">{{ $event->description ?: 'No description provided.' }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4 border-b border-slate-100 pb-2">Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Type</label>
                    <p class="text-slate-800">{{ ucfirst(str_replace('_', ' ', $event->event_type)) }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Category</label>
                    <p class="text-slate-800">{{ $event->category->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Start</label>
                    <p class="text-slate-800">
                        {{ $event->start_date ? $event->start_date->format('M d, Y') : 'N/A' }}
                        {{ $event->start_time ? 'at ' . \Carbon\Carbon::parse($event->start_time)->format('g:i A') : '' }}
                    </p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">End</label>
                    <p class="text-slate-800">
                        {{ $event->end_date ? $event->end_date->format('M d, Y') : 'N/A' }}
                        {{ $event->end_time ? 'at ' . \Carbon\Carbon::parse($event->end_time)->format('g:i A') : '' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Sidebar Info --}}
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4 border-b border-slate-100 pb-2">Venue Information</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Type</label>
                    <p class="text-slate-800 capitalize">{{ $event->venue_type ?? 'N/A' }}</p>
                </div>
                @if($event->venue)
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Location</label>
                    <p class="text-slate-800">{{ $event->venue }}</p>
                </div>
                @endif
                @if($event->online_link)
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Online Link</label>
                    <a href="{{ $event->online_link }}" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:text-blue-800 break-all inline-flex items-center">
                        <i class="fas fa-video mr-2" aria-hidden="true"></i> Join Meeting
                    </a>
                </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4 border-b border-slate-100 pb-2">Registration Info</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Max Participants</label>
                    <p class="text-slate-800">{{ $event->max_participants ?? 'Unlimited' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">General Fee</label>
                    <p class="text-slate-800">{{ $event->registration_fee > 0 ? '$' . number_format($event->registration_fee, 2) : 'Free' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Member Fee</label>
                    <p class="text-slate-800">{{ $event->member_fee > 0 ? '$' . number_format($event->member_fee, 2) : 'Free' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4 border-b border-slate-100 pb-2">Organizer</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Name</label>
                    <p class="text-slate-800">{{ $event->organizer ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Contact</label>
                    <p class="text-slate-800">{{ $event->contact_person ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

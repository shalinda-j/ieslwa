@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Members - Primary/Focal Card -->
    <div class="bg-gradient-to-br from-brand-600 to-brand-700 rounded-2xl shadow-lg shadow-brand-600/20 p-6 border border-brand-500/30 hover:shadow-xl hover:shadow-brand-600/30 transition-all duration-300 lg:col-span-1 lg:scale-[1.02]">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-brand-100 text-sm font-medium uppercase tracking-wide">Total Members</p>
                <h3 class="text-4xl font-display font-bold text-white mt-1">{{ $stats['members'] ?? 0 }}</h3>
                <p class="text-xs text-emerald-300 mt-2 font-medium bg-white/10 inline-block px-2.5 py-1 rounded-full backdrop-blur-sm">
                    <i class="fas fa-arrow-up mr-1"></i>{{ $stats['new_members'] ?? 0 }} new this month
                </p>
            </div>
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center shadow-lg backdrop-blur-sm">
                <i class="fas fa-users text-white text-3xl"></i>
            </div>
        </div>
    </div>

    <!-- Events -->
    <div class="admin-card hover:shadow-lg transition-all duration-300 group">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Upcoming Events</p>
                    <h3 class="text-3xl font-display font-bold text-slate-800 mt-1">{{ $stats['events'] ?? 0 }}</h3>
                    <p class="text-xs text-slate-400 mt-2 font-medium bg-slate-50 inline-block px-2.5 py-1 rounded-full">Next 30 days</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-purple-500/20 group-hover:scale-110 transition-transform">
                    <i class="fas fa-calendar-alt text-white text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- News -->
    <div class="admin-card hover:shadow-lg transition-all duration-300 group">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Published News</p>
                    <h3 class="text-3xl font-display font-bold text-slate-800 mt-1">{{ $stats['news'] ?? 0 }}</h3>
                    <p class="text-xs text-slate-400 mt-2 font-medium bg-slate-50 inline-block px-2.5 py-1 rounded-full">Articles online</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl flex items-center justify-center shadow-lg shadow-amber-500/20 group-hover:scale-110 transition-transform">
                    <i class="fas fa-newspaper text-white text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Gallery -->
    <div class="admin-card hover:shadow-lg transition-all duration-300 group">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Gallery Images</p>
                    <h3 class="text-3xl font-display font-bold text-slate-800 mt-1">{{ $stats['gallery'] ?? 0 }}</h3>
                    <p class="text-xs text-slate-400 mt-2 font-medium bg-slate-50 inline-block px-2.5 py-1 rounded-full">In {{ $stats['albums'] ?? 0 }} albums</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/20 group-hover:scale-110 transition-transform">
                    <i class="fas fa-images text-white text-2xl"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="admin-card mb-8">
    <div class="admin-card-header">
        <h3 class="admin-card-title flex items-center gap-2">
            <i class="fas fa-bolt text-amber-500"></i> Quick Actions
        </h3>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            <a href="{{ route('admin.news.create') }}" class="flex flex-col items-center p-5 rounded-xl bg-gradient-to-br from-brand-50 to-white hover:from-brand-100 hover:-translate-y-1 transition-all duration-300 group border border-brand-100 hover:border-brand-200">
                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-3 shadow-sm group-hover:shadow-brand-200 transition-all text-brand-600">
                    <i class="fas fa-pen text-lg"></i>
                </div>
                <span class="text-sm text-slate-700 font-bold group-hover:text-brand-700">Write News</span>
            </a>
            <a href="{{ route('admin.events.create') }}" class="flex flex-col items-center p-5 rounded-xl bg-gradient-to-br from-purple-50 to-white hover:from-purple-100 hover:-translate-y-1 transition-all duration-300 group border border-purple-100 hover:border-purple-200">
                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-3 shadow-sm group-hover:shadow-purple-200 transition-all text-purple-600">
                    <i class="fas fa-calendar-plus text-lg"></i>
                </div>
                <span class="text-sm text-slate-700 font-bold group-hover:text-purple-700">Add Event</span>
            </a>
            <a href="{{ route('admin.carousel.create') }}" class="flex flex-col items-center p-5 rounded-xl bg-gradient-to-br from-amber-50 to-white hover:from-amber-100 hover:-translate-y-1 transition-all duration-300 group border border-amber-100 hover:border-amber-200">
                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-3 shadow-sm group-hover:shadow-amber-200 transition-all text-amber-600">
                    <i class="fas fa-image text-lg"></i>
                </div>
                <span class="text-sm text-slate-700 font-bold group-hover:text-amber-700">Add Slide</span>
            </a>
            <a href="{{ route('admin.gallery.index') }}" class="flex flex-col items-center p-5 rounded-xl bg-gradient-to-br from-emerald-50 to-white hover:from-emerald-100 hover:-translate-y-1 transition-all duration-300 group border border-emerald-100 hover:border-emerald-200">
                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-3 shadow-sm group-hover:shadow-emerald-200 transition-all text-emerald-600">
                    <i class="fas fa-upload text-lg"></i>
                </div>
                <span class="text-sm text-slate-700 font-bold group-hover:text-emerald-700">Upload</span>
            </a>
            <a href="{{ route('admin.members.index') }}" class="flex flex-col items-center p-5 rounded-xl bg-gradient-to-br from-rose-50 to-white hover:from-rose-100 hover:-translate-y-1 transition-all duration-300 group border border-rose-100 hover:border-rose-200">
                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-3 shadow-sm group-hover:shadow-rose-200 transition-all text-rose-600">
                    <i class="fas fa-user-check text-lg"></i>
                </div>
                <span class="text-sm text-slate-700 font-bold group-hover:text-rose-700">Members</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="flex flex-col items-center p-5 rounded-xl bg-gradient-to-br from-slate-50 to-white hover:from-slate-100 hover:-translate-y-1 transition-all duration-300 group border border-slate-100 hover:border-slate-200">
                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-3 shadow-sm transition-all text-slate-600">
                    <i class="fas fa-cog text-lg"></i>
                </div>
                <span class="text-sm text-slate-700 font-bold">Settings</span>
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Pending Actions -->
    <div class="admin-card h-full flex flex-col">
        <div class="admin-card-header">
            <h3 class="admin-card-title">Pending Approvals</h3>
            @if(count($pendingMembers ?? []) > 0)
                <span class="badge badge-warning">{{ count($pendingMembers ?? []) }} pending</span>
            @else
                <span class="badge badge-success"><i class="fas fa-check mr-1"></i> All done</span>
            @endif
        </div>
        <div class="divide-y divide-slate-100 flex-1 flex flex-col justify-center">
            @forelse($pendingMembers ?? [] as $member)
            <div class="p-5 flex items-center justify-between hover:bg-slate-50 transition-colors">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-brand-500 to-brand-600 rounded-xl flex items-center justify-center font-bold text-white shadow-md">
                        {{ substr($member->first_name ?? 'M', 0, 1) }}
                    </div>
                    <div>
                        <p class="font-bold text-slate-800">{{ $member->full_name ?? 'Member' }}</p>
                        <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">{{ $member->membershipType->name ?? 'Membership' }}</p>
                    </div>
                </div>
                <a href="{{ route('admin.members.show', $member->id) }}" class="btn-admin-edit">
                    <i class="fas fa-eye"></i> Review
                </a>
            </div>
            @empty
            <div class="empty-state">
                <div class="empty-state-icon bg-emerald-50">
                    <i class="fas fa-check text-2xl text-emerald-500"></i>
                </div>
                <h4 class="empty-state-title">All caught up!</h4>
                <p class="empty-state-desc">No pending membership approvals.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="admin-card h-full flex flex-col">
        <div class="admin-card-header">
            <h3 class="admin-card-title">Upcoming Events</h3>
        </div>
        <div class="divide-y divide-slate-100 flex-1 flex flex-col justify-center">
            @forelse($upcomingEvents ?? [] as $event)
            <div class="p-5 hover:bg-slate-50 transition-colors">
                <div class="flex items-start space-x-4">
                    <div class="text-center bg-brand-50 rounded-xl p-3 min-w-[60px] shadow-sm border border-brand-100">
                        <span class="block text-brand-600 font-bold text-xs uppercase tracking-wider">{{ $event->start_date?->format('M') }}</span>
                        <span class="block text-slate-800 font-black text-xl leading-none mt-1">{{ $event->start_date?->format('d') }}</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-lg mb-1">{{ $event->title }}</h4>
                        <p class="text-sm text-slate-500 flex items-center">
                            <i class="fas fa-map-marker-alt mr-2 text-slate-400"></i> {{ $event->venue }}
                        </p>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-calendar-times text-3xl text-slate-300"></i>
                </div>
                <h4 class="empty-state-title">No upcoming events</h4>
                <p class="empty-state-desc">Create a new event to get started.</p>
                <a href="{{ route('admin.events.create') }}" class="empty-state-action">
                    <i class="fas fa-plus"></i> Create Event
                </a>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

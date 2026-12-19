@extends('admin.layouts.app')

@section('title', 'Members')
@section('page-title', 'Members Management')

@section('content')
<div x-data="membersTable()" class="space-y-6">
    <!-- Flash Messages -->
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center" role="alert" aria-live="polite">
        <i class="fas fa-check-circle mr-2" aria-hidden="true"></i>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center" role="alert" aria-live="assertive">
        <i class="fas fa-exclamation-circle mr-2" aria-hidden="true"></i>
        {{ session('error') }}
    </div>
    @endif

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <p class="text-slate-600 text-sm">{{ ($showingApplications ?? false) ? 'Applications awaiting secretary approval — approve to create the member record.' : (($showingRejectedApplications ?? false) ? 'Rejected applications — preserved until permanently deleted.' : 'Manage member applications and profiles') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <button type="button" @click="showApplicationModal = true" class="btn-admin-primary text-xs">
                <i class="fas fa-user-plus" aria-hidden="true"></i>
                <span>New Application</span>
            </button>
        </div>
    </div>

    <!-- Status Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2 mb-4">
        <button @click="setStatusFilter('')"
                :class="(viewMode === '' && statusFilter === '') ? 'bg-brand-100 text-brand-700 border-brand-200' : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-brand-50'"
                class="px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
            All Members
        </button>
        <button @click="showPendingApplications()"
                :class="viewMode === 'pending_applications' ? 'bg-amber-100 text-amber-700 border-amber-200' : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-amber-50'"
                class="px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
            <i class="fas fa-clock mr-1.5" aria-hidden="true"></i>
            Pending
            <span class="ml-1.5 px-1.5 py-0.5 rounded-full text-xs bg-amber-200" x-text="pendingCount"></span>
        </button>
        <button @click="setStatusFilter('approved')"
                :class="(viewMode === '' && statusFilter === 'approved') ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-emerald-50'"
                class="px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
            <i class="fas fa-check-circle mr-1.5" aria-hidden="true"></i>
            Approved
        </button>
        <button @click="showRejectedApplications()"
                :class="viewMode === 'rejected_applications' ? 'bg-red-100 text-red-700 border-red-200' : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-red-50'"
                class="px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
            <i class="fas fa-times-circle mr-1.5" aria-hidden="true"></i>
            Rejected
        </button>
    </div>

    @if(($showingApplications ?? false))
    <!-- Pending Applications Queue -->
    <div class="admin-card">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between flex-wrap gap-2">
            <div class="flex items-center gap-2 text-sm text-slate-600">
                <i class="fas fa-user-clock text-amber-500" aria-hidden="true"></i>
                <span>Applications awaiting approval</span>
            </div>
            <span class="text-xs text-slate-400">Approve to create the member record</span>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th scope="col" class="px-6 py-3">Applicant</th>
                        <th scope="col" class="px-6 py-3">Type</th>
                        <th scope="col" class="px-6 py-3">Submitted</th>
                        <th scope="col" class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse(($applications ?? collect()) as $application)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-600 rounded-full flex items-center justify-center font-bold text-white shadow-sm">
                                    {{ substr($application->applicant_name ?? 'A', 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $application->applicant_name }}</p>
                                    <p class="text-sm text-slate-500">{{ $application->applicant_email }}</p>
                                    <p class="text-xs text-slate-400">{{ $application->applicant_phone }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="bg-brand-50 text-brand-700 text-xs px-2.5 py-1 rounded-full">{{ ucfirst($application->membership_type ?? 'Standard') }}</span>
                            @if($application->cv_path)
                            <i class="fas fa-paperclip text-slate-300 ml-1" aria-hidden="true" title="CV attached"></i>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-slate-600 text-sm">{{ $application->created_at?->format('M d, Y') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="table-action-group">
                                <a href="{{ route('admin.applications.show', $application->id) }}" class="table-action-btn table-action-btn-view" aria-label="View application details" title="View details">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </a>
                                <form action="{{ route('admin.applications.approve', $application->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="table-action-btn table-action-btn-edit" aria-label="Approve application" title="Approve" onclick="return confirm('Approve this application? A member record will be created.')">
                                        <i class="fas fa-check" aria-hidden="true"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.applications.reject', $application->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="table-action-btn table-action-btn-delete" aria-label="Reject application" title="Reject" onclick="return confirm('Reject this application?')">
                                        <i class="fas fa-times" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-16">
                            <div class="empty-state">
                                <div class="empty-state-icon bg-slate-100">
                                    <i class="fas fa-user-check text-4xl text-slate-300" aria-hidden="true"></i>
                                </div>
                                <h4 class="empty-state-title">No pending applications</h4>
                                <p class="empty-state-desc">All caught up. New applications will appear here for approval.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(($applications ?? null) && method_exists($applications, 'hasPages') && $applications->hasPages())
        <div class="pagination-container">
            <div class="pagination-info">
                Showing {{ $applications->firstItem() ?? 0 }} to {{ $applications->lastItem() ?? 0 }} of {{ $applications->total() ?? 0 }} applications
            </div>
            <div class="pagination-links">
                {{ $applications->links('partials.pagination', ['paginator' => $applications]) }}
            </div>
        </div>
        @endif
    </div>
    @elseif(($showingRejectedApplications ?? false))
    <!-- Rejected Applications (preserved — not deleted) -->
    <div class="admin-card">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between flex-wrap gap-2">
            <div class="flex items-center gap-2 text-sm text-slate-600">
                <i class="fas fa-user-times text-red-500" aria-hidden="true"></i>
                <span>Rejected applications — preserved for your records</span>
            </div>
            <span class="text-xs text-slate-400">Use the trash icon to permanently remove one</span>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th scope="col" class="px-6 py-3">Applicant</th>
                        <th scope="col" class="px-6 py-3">Type</th>
                        <th scope="col" class="px-6 py-3">Rejected On</th>
                        <th scope="col" class="px-6 py-3">Reason</th>
                        <th scope="col" class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse(($rejectedApplications ?? collect()) as $application)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-red-400 to-red-600 rounded-full flex items-center justify-center font-bold text-white shadow-sm">
                                    {{ substr($application->applicant_name ?? 'A', 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $application->applicant_name }}</p>
                                    <p class="text-sm text-slate-500">{{ $application->applicant_email }}</p>
                                    <p class="text-xs text-slate-400">{{ $application->applicant_phone }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="bg-brand-50 text-brand-700 text-xs px-2.5 py-1 rounded-full">{{ ucfirst($application->membership_type ?? 'Standard') }}</span>
                            @if($application->cv_path)
                            <a href="{{ route('admin.applications.cv', $application->id) }}" class="text-slate-400 hover:text-brand-600 ml-1 inline-flex items-center" title="Download CV" aria-label="Download CV">
                                <i class="fas fa-paperclip" aria-hidden="true"></i>
                            </a>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-slate-600 text-sm">{{ $application->updated_at?->format('M d, Y') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($application->rejection_reason)
                            <span class="text-slate-600 text-sm line-clamp-2 max-w-xs block">{{ $application->rejection_reason }}</span>
                            @else
                            <span class="text-slate-300 text-sm italic">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="table-action-group">
                                <a href="{{ route('admin.applications.show', $application->id) }}" class="table-action-btn table-action-btn-view" aria-label="View application details" title="View details">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </a>
                                {{-- Permanently delete: the ONLY path that removes the row.
                                     Gated server-side to REJECTED/CANCELLED applications only. --}}
                                <form action="{{ route('admin.applications.destroy', $application->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('PERMANENTLY DELETE the rejected application from {{ addslashes($application->applicant_name ?? '') }}?\n\nThis removes the record for good and cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="table-action-btn table-action-btn-delete" aria-label="Permanently delete application" title="Permanently delete">
                                        <i class="fas fa-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16">
                            <div class="empty-state">
                                <div class="empty-state-icon bg-slate-100">
                                    <i class="fas fa-user-slash text-4xl text-slate-300" aria-hidden="true"></i>
                                </div>
                                <h4 class="empty-state-title">No rejected applications</h4>
                                <p class="empty-state-desc">Rejected applications are kept here and stay until you permanently delete them.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(($rejectedApplications ?? null) && method_exists($rejectedApplications, 'hasPages') && $rejectedApplications->hasPages())
        <div class="pagination-container">
            <div class="pagination-info">
                Showing {{ $rejectedApplications->firstItem() ?? 0 }} to {{ $rejectedApplications->lastItem() ?? 0 }} of {{ $rejectedApplications->total() ?? 0 }} rejected applications
            </div>
            <div class="pagination-links">
                {{ $rejectedApplications->links('partials.pagination', ['paginator' => $rejectedApplications]) }}
            </div>
        </div>
        @endif
    </div>
    @else
    <!-- Search and Actions Bar -->
    <div class="admin-card">
        <div class="p-4 flex flex-col sm:flex-row items-stretch sm:items-center gap-4 border-b border-slate-100">
            <!-- Search Input -->
            <div class="relative flex-1">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
                <input type="text"
                       x-model="searchQuery"
                       @input.debounce.300ms="search()"
                       placeholder="Search by name, email, or membership number..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-200 bg-white text-slate-700 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100 outline-none transition"
                       aria-label="Search members">
                <template x-if="searchQuery">
                    <button @click="clearSearch()" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" aria-label="Clear search">
                        <i class="fas fa-times" aria-hidden="true"></i>
                    </button>
                </template>
            </div>

            <!-- Per Page Selector -->
            <div class="flex items-center gap-2">
                <label for="perPage" class="text-xs text-slate-500">Show:</label>
                <select id="perPage" x-model="perPage" @change="changePerPage()" class="px-3 py-2 rounded-lg border border-slate-200 bg-white text-slate-700 text-sm focus:border-brand-500 outline-none">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>

            <!-- Export Button -->
            <button @click="exportData()" class="btn-admin-secondary text-xs" :disabled="loading">
                <i class="fas fa-download" aria-hidden="true"></i>
                <span>Export</span>
            </button>
        </div>

        <!-- Bulk Actions Bar (visible when items selected) -->
        <div x-show="selectedItems.length > 0" x-transition class="p-4 bg-brand-50 flex items-center justify-between">
            <span class="text-sm text-brand-700">
                <span x-text="selectedItems.length"></span> items selected
            </span>
            <div class="flex items-center gap-2">
                <button @click="bulkApprove()" class="btn-admin-success text-xs" :disabled="loading">
                    <i class="fas fa-check-double" aria-hidden="true"></i>
                    Approve Selected
                </button>
                <button @click="clearSelection()" class="btn-admin-secondary text-xs">
                    <i class="fas fa-times" aria-hidden="true"></i>
                    Clear
                </button>
            </div>
        </div>

        <!-- Data Table -->
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <!-- Checkbox Column -->
                        <th scope="col" class="w-12 px-4 py-3">
                            <input type="checkbox"
                                   @change="toggleSelectAll($event)"
                                   :checked="isAllSelected()"
                                   class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500 cursor-pointer"
                                   aria-label="Select all members">
                        </th>
                        <!-- Sortable Columns -->
                        <th scope="col" class="px-6 py-3 cursor-pointer hover:bg-slate-100 transition" @click="sortBy('name')">
                            <div class="flex items-center gap-2">
                                <span>Member</span>
                                <i class="fas fa-sort text-slate-300" :class="getSortIcon('name')" aria-hidden="true"></i>
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3">
                            <span>Type</span>
                        </th>
                        <th scope="col" class="px-6 py-3 cursor-pointer hover:bg-slate-100 transition" @click="sortBy('status')">
                            <div class="flex items-center gap-2">
                                <span>Status</span>
                                <i class="fas fa-sort text-slate-300" :class="getSortIcon('status')" aria-hidden="true"></i>
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3 cursor-pointer hover:bg-slate-100 transition" @click="sortBy('created_at')">
                            <div class="flex items-center gap-2">
                                <span>Applied</span>
                                <i class="fas fa-sort text-slate-300" :class="getSortIcon('created_at')" aria-hidden="true"></i>
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($members ?? [] as $member)
                    <tr class="hover:bg-slate-50 transition group"
                        :class="isSelected({{ $member->id }}) ? 'bg-brand-50' : ''">
                        <!-- Checkbox -->
                        <td class="px-4 py-4">
                            <input type="checkbox"
                                   :value="{{ $member->id }}"
                                   x-model="selectedItems"
                                   class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500 cursor-pointer"
                                   :aria-label="'Select ' + '{{ $member->full_name ?? 'Member' }}'">
                        </td>
                        <!-- Member Info -->
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-brand-500 to-brand-600 rounded-full flex items-center justify-center font-bold text-white shadow-sm">
                                    {{ substr($member->first_name ?? 'M', 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800 group-hover:text-brand-600 transition">{{ $member->full_name ?? 'Member' }}</p>
                                    <p class="text-sm text-slate-500">{{ $member->email }}</p>
                                    @if($member->membership_number)
                                    <p class="text-xs text-slate-400 mt-0.5">
                                        <i class="fas fa-id-badge mr-1" aria-hidden="true"></i>{{ $member->membership_number }}
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <!-- Type -->
                        <td class="px-6 py-4">
                            <span class="text-slate-600">{{ $member->membershipType->name ?? 'Standard' }}</span>
                        </td>
                        <!-- Status -->
                        <td class="px-6 py-4">
                            @if($member->status === 'approved')
                            <span class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-700 text-xs px-2.5 py-1.5 rounded-full font-semibold">
                                <span class="status-dot status-active"></span>
                                Approved
                            </span>
                            @elseif($member->status === 'pending')
                            <span class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-700 text-xs px-2.5 py-1.5 rounded-full font-semibold animate-pulse-subtle">
                                <span class="status-dot status-pending"></span>
                                Pending
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1.5 bg-red-100 text-red-700 text-xs px-2.5 py-1.5 rounded-full font-semibold">
                                <span class="status-dot status-rejected"></span>
                                Rejected
                            </span>
                            @endif
                        </td>
                        <!-- Applied Date -->
                        <td class="px-6 py-4">
                            <span class="text-slate-600 text-sm">{{ $member->created_at?->format('M d, Y') }}</span>
                        </td>
                        <!-- Actions -->
                        <td class="px-6 py-4">
                            <div class="table-action-group">
                                <a href="{{ route('admin.members.show', $member->id) }}"
                                   class="table-action-btn table-action-btn-view"
                                   aria-label="View {{ $member->full_name ?? 'Member' }} details"
                                   title="View details">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </a>
                                @if($member->status === 'pending')
                                <form action="{{ route('admin.members.approve', $member->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="table-action-btn table-action-btn-edit"
                                            aria-label="Approve {{ $member->full_name ?? 'Member' }}"
                                            title="Approve"
                                            onclick="return confirm('Approve this member?')">
                                        <i class="fas fa-check" aria-hidden="true"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.members.reject', $member->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="table-action-btn table-action-btn-delete"
                                            aria-label="Reject {{ $member->full_name ?? 'Member' }}"
                                            title="Reject"
                                            onclick="return confirm('Reject this member?')">
                                        <i class="fas fa-times" aria-hidden="true"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16">
                            <div class="empty-state">
                                <div class="empty-state-icon bg-slate-100">
                                    <i class="fas fa-users text-4xl text-slate-300" aria-hidden="true"></i>
                                </div>
                                <h4 class="empty-state-title">No members found</h4>
                                <p class="empty-state-desc">
                                    <template x-if="searchQuery">
                                        <span>No results for "<span x-text="searchQuery"></span>". Try a different search term.</span>
                                    </template>
                                    <template x-if="!searchQuery">
                                        <span>No members in this category yet.</span>
                                    </template>
                                </p>
                                <template x-if="searchQuery">
                                    <button @click="clearSearch()" class="empty-state-action">
                                        <i class="fas fa-times mr-1.5" aria-hidden="true"></i>
                                        Clear Search
                                    </button>
                                </template>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        @if(($members ?? []) instanceof \Illuminate\Pagination\Paginator || ($members ?? []) instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="pagination-container">
            <div class="pagination-info">
                Showing {{ $members->firstItem() ?? 0 }} to {{ $members->lastItem() ?? 0 }} of {{ $members->total() ?? 0 }} members
            </div>
            <div class="pagination-links">
                @if($members->hasPages())
                    {{ $members->links('partials.pagination', ['paginator' => $members]) }}
                @endif
            </div>
        </div>
        @endif
    </div>
    @endif

    <!-- New Application Modal -->
    <div x-show="showApplicationModal" x-cloak x-transition.opacity
         class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100] flex items-center justify-center p-4 modal-overlay"
         @click="showApplicationModal = false"
         @keydown.escape.window="showApplicationModal = false"
         role="dialog" aria-modal="true" aria-labelledby="new-application-title">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto" @click.stop x-transition.scale.origin.center>
            <form action="{{ route('admin.members.store-application') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 sticky top-0 bg-white rounded-t-2xl">
                    <h3 id="new-application-title" class="font-semibold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-user-plus text-brand-500" aria-hidden="true"></i>
                        New Membership Application
                    </h3>
                    <button type="button" @click="showApplicationModal = false" class="text-slate-400 hover:text-slate-600 p-2 rounded-lg hover:bg-slate-100" aria-label="Close dialog">
                        <i class="fas fa-times" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="p-6 space-y-4">
                    @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-lg" role="alert">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                    @endif
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="app-name" class="block text-xs font-medium text-slate-600 mb-1">Full Name <span class="text-red-500">*</span></label>
                            <input type="text" id="app-name" name="name" value="{{ old('name') }}" required class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100 outline-none">
                        </div>
                        <div>
                            <label for="app-email" class="block text-xs font-medium text-slate-600 mb-1">Email <span class="text-red-500">*</span></label>
                            <input type="email" id="app-email" name="email" value="{{ old('email') }}" required class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100 outline-none">
                        </div>
                        <div>
                            <label for="app-phone" class="block text-xs font-medium text-slate-600 mb-1">Phone <span class="text-red-500">*</span></label>
                            <input type="tel" id="app-phone" name="phone" value="{{ old('phone') }}" required class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100 outline-none">
                        </div>
                        <div>
                            <label for="app-type" class="block text-xs font-medium text-slate-600 mb-1">Membership Type <span class="text-red-500">*</span></label>
                            <select id="app-type" name="membership_type" required class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100 outline-none bg-white">
                                <option value="" disabled selected>Select type…</option>
                                @foreach($membershipTypes as $type)
                                <option value="{{ $type->name }}" @selected(old('membership_type') === $type->name)>{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="app-qual" class="block text-xs font-medium text-slate-600 mb-1">Qualifications <span class="text-red-500">*</span></label>
                        <textarea id="app-qual" name="qualifications" rows="3" required class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100 outline-none resize-none">{{ old('qualifications') }}</textarea>
                    </div>
                    <div>
                        <label for="app-exp" class="block text-xs font-medium text-slate-600 mb-1">Experience <span class="text-red-500">*</span></label>
                        <textarea id="app-exp" name="experience" rows="3" required class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100 outline-none resize-none">{{ old('experience') }}</textarea>
                    </div>
                    <div>
                        <label for="app-cv" class="block text-xs font-medium text-slate-600 mb-1">CV / Resume <span class="text-slate-400 font-normal">(optional)</span></label>
                        <input type="file" id="app-cv" name="cv" accept=".pdf,.doc,.docx" class="w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:font-medium hover:file:bg-brand-100">
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-slate-100 bg-slate-50 rounded-b-2xl sticky bottom-0">
                    <button type="button" @click="showApplicationModal = false" class="btn-admin-secondary text-xs">Cancel</button>
                    <button type="submit" class="btn-admin-primary text-xs">
                        <i class="fas fa-paper-plane" aria-hidden="true"></i>
                        Submit Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function membersTable() {
    return {
        searchQuery: '',
        statusFilter: '{{ request('status') }}',
        viewMode: '{{ ($showingApplications ?? false) ? 'pending_applications' : (($showingRejectedApplications ?? false) ? 'rejected_applications' : '') }}',
        showApplicationModal: false,
        sortColumn: 'created_at',
        sortDirection: 'desc',
        perPage: '{{ request('per_page', 25) }}',
        selectedItems: [],
        loading: false,
        pendingCount: {{ $pendingCount ?? 0 }},

        search() {
            // In real implementation, this would make an AJAX call or navigate
            // For now, we'll use URL navigation
            if (this.searchQuery.length >= 2 || this.searchQuery.length === 0) {
                this.applyFilters();
            }
        },

        clearSearch() {
            this.searchQuery = '';
            this.applyFilters();
        },

        setStatusFilter(status) {
            this.viewMode = '';
            this.statusFilter = status;
            this.applyFilters();
        },

        showPendingApplications() {
            this.viewMode = 'pending_applications';
            this.statusFilter = '';
            this.applyFilters();
        },

        showRejectedApplications() {
            this.viewMode = 'rejected_applications';
            this.statusFilter = '';
            this.applyFilters();
        },

        sortBy(column) {
            if (this.sortColumn === column) {
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortColumn = column;
                this.sortDirection = 'asc';
            }
            this.applyFilters();
        },

        getSortIcon(column) {
            if (this.sortColumn !== column) return '';
            return this.sortDirection === 'asc' ? 'fa-sort-up text-brand-500' : 'fa-sort-down text-brand-500';
        },

        changePerPage() {
            this.applyFilters();
        },

        applyFilters() {
            // Pending Applications tab — drop member filters, go to the queue.
            if (this.viewMode === 'pending_applications') {
                window.location.href = '{{ route('admin.members.index') }}?view=pending_applications';
                return;
            }

            // Rejected Applications tab — rejected (preserved) applications.
            if (this.viewMode === 'rejected_applications') {
                window.location.href = '{{ route('admin.members.index') }}?view=rejected_applications';
                return;
            }

            // Build URL with member filters
            const params = new URLSearchParams();
            if (this.searchQuery) params.set('search', this.searchQuery);
            if (this.statusFilter) params.set('status', this.statusFilter);
            if (this.sortColumn) params.set('sort', this.sortColumn);
            if (this.sortDirection) params.set('direction', this.sortDirection);
            params.set('per_page', this.perPage);

            // Navigate to filtered URL
            window.location.href = '{{ route('admin.members.index') }}?' + params.toString();
        },

        toggleSelectAll(event) {
            if (event.target.checked) {
                // Select all visible items (in real implementation, get IDs from current page)
                this.selectedItems = []; // Would be populated from current page data
            } else {
                this.selectedItems = [];
            }
        },

        isAllSelected() {
            return this.selectedItems.length > 0; // Would compare with total visible items
        },

        isSelected(id) {
            return this.selectedItems.includes(id);
        },

        clearSelection() {
            this.selectedItems = [];
        },

        bulkApprove() {
            if (this.selectedItems.length === 0) return;
            if (!confirm('Approve ' + this.selectedItems.length + ' selected members?')) return;

            // Would make AJAX call to bulk approve endpoint
            this.loading = true;
            // Implementation would use fetch/axios
        },

        exportData() {
            // Would trigger CSV/PDF export
            const params = new URLSearchParams();
            if (this.statusFilter) params.set('status', this.statusFilter);
            if (this.searchQuery) params.set('search', this.searchQuery);
            params.set('export', 'csv');

            window.location.href = '{{ route('admin.members.index') }}?' + params.toString();
        }
    };
}
</script>
@endpush
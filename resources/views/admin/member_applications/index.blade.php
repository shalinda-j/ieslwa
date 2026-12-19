@extends('admin.layouts.app')

@section('title', 'Member Applications')
@section('page-title', 'Member Applications')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-slate-600">Review and manage membership applications</p>
</div>

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center" role="alert" aria-live="polite">
    <i class="fas fa-check-circle mr-2" aria-hidden="true"></i>
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center" role="alert" aria-live="assertive">
    <i class="fas fa-exclamation-circle mr-2" aria-hidden="true"></i>
    {{ session('error') }}
</div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
        <h3 class="font-semibold text-slate-800">Applications List</h3>
    </div>

    @if($applications->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">ID</th>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Applicant</th>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Email</th>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Type</th>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Status</th>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Date</th>
                    <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($applications as $application)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4 text-slate-600">#{{ $application->id }}</td>
                    <td class="px-6 py-4">
                        <p class="font-medium text-slate-800">
                            {{ $application->applicant_name }}
                            @if($application->cv_path)
                            <i class="fas fa-paperclip text-slate-400 ml-1" aria-hidden="true" title="Document attached"></i>
                            @endif
                        </p>
                        <p class="text-sm text-slate-500">{{ $application->applicant_phone }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $application->applicant_email }}</td>
                    <td class="px-6 py-4">
                        <span class="bg-brand-50 text-brand-700 text-xs px-2 py-1 rounded-full">
                            {{ ucfirst($application->membership_type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($application->status == 'APPROVED')
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Approved</span>
                        @elseif($application->status == 'REJECTED')
                        <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full">Rejected</span>
                        @elseif($application->status == 'PENDING_SECRETARY_APPROVAL')
                        <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded-full">Pending Approval</span>
                        @elseif($application->status == 'PENDING_VERIFICATION')
                        <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">Pending Verification</span>
                        @else
                        <span class="bg-slate-100 text-slate-600 text-xs px-2 py-1 rounded-full">{{ Str::title(str_replace('_', ' ', $application->status)) }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $application->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.applications.show', $application->id) }}" class="text-blue-600 hover:text-blue-800 mr-3" aria-label="View details for {{ $application->applicant_name }}" title="View Details">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </a>
                        @if($application->status == 'PENDING_SECRETARY_APPROVAL')
                        <form action="{{ route('admin.applications.approve', $application->id) }}" method="POST" class="inline" onsubmit="return confirm('Approve this application?')">
                            @csrf
                            <button type="submit" class="text-green-600 hover:text-green-800 mr-3" aria-label="Approve application for {{ $application->applicant_name }}" title="Approve">
                                <i class="fas fa-check" aria-hidden="true"></i>
                            </button>
                        </form>
                        <form action="{{ route('admin.applications.reject', $application->id) }}" method="POST" class="inline" onsubmit="return confirm('Reject this application?')">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800" aria-label="Reject application for {{ $application->applicant_name }}" title="Reject">
                                <i class="fas fa-times" aria-hidden="true"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($applications->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $applications->links() }}
    </div>
    @endif
    @else
    <div class="px-6 py-12 text-center text-slate-400">
        <i class="fas fa-inbox text-4xl mb-3 block" aria-hidden="true"></i>
        <p>No membership applications found.</p>
    </div>
    @endif
</div>
@endsection
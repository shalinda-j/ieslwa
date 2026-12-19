@extends('admin.layouts.app')

@section('title', 'Member Details')
@section('page-title', 'Member Application Details')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <a href="{{ route('admin.members.index') }}" class="text-slate-500 hover:text-slate-700 flex items-center transition">
        <i class="fas fa-arrow-left mr-2"></i> Back to List
    </a>
    <div class="flex space-x-3">
        @if($member->status === 'pending')
            <form action="{{ route('admin.members.approve', $member->id) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm">
                    <i class="fas fa-check mr-2"></i> Approve
                </button>
            </form>
            <form action="{{ route('admin.members.reject', $member->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to reject this application?');">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm">
                    <i class="fas fa-times mr-2"></i> Reject
                </button>
            </form>
        @endif
        
        <a href="{{ route('admin.members.edit', $member->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm">
            <i class="fas fa-edit mr-2"></i> Edit
        </a>
        
        <button onclick="window.print()" class="bg-slate-700 hover:bg-slate-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm">
            <i class="fas fa-print mr-2"></i> Print / PDF
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Info -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4 border-b border-slate-100 pb-2">Personal Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Full Name</label>
                    <p class="text-slate-800 font-medium">{{ $member->full_name }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Email</label>
                    <p class="text-slate-800">{{ $member->email }}</p>
                    @if($member->email_verified_at)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 mt-1">
                            <i class="fas fa-check-circle mr-1"></i> Verified
                        </span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-800 mt-1">
                            <i class="fas fa-exclamation-circle mr-1"></i> Unverified
                        </span>
                    @endif
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Phone / Mobile</label>
                    <p class="text-slate-800">{{ $member->phone }} / {{ $member->mobile }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Date of Birth</label>
                    <p class="text-slate-800">{{ $member->date_of_birth?->format('F d, Y') ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Gender</label>
                    <p class="text-slate-800 capitalize">{{ $member->gender ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Nationality</label>
                    <p class="text-slate-800">{{ $member->nationality ?? 'N/A' }}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Address</label>
                    <p class="text-slate-800">
                        {{ $member->address }}<br>
                        {{ $member->city ? $member->city . ', ' : '' }}{{ $member->state }} {{ $member->postal_code }}<br>
                        {{ $member->country }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4 border-b border-slate-100 pb-2">Professional Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                 <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Qualification</label>
                    <p class="text-slate-800">{{ $member->qualification ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Institution</label>
                    <p class="text-slate-800">{{ $member->institution ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Graduation Year</label>
                    <p class="text-slate-800">{{ $member->year_of_graduation ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Current Employer</label>
                    <p class="text-slate-800">{{ $member->current_employer ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Job Title</label>
                    <p class="text-slate-800">{{ $member->job_title ?? 'N/A' }}</p>
                </div>
                 <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Experience</label>
                    <p class="text-slate-800 whitespace-pre-line">{{ $member->professional_experience ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4 border-b border-slate-100 pb-2">Application Status</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Status
                        <x-help-tip title="Status" text="Approving issues a membership number. Use Approve / Reject at the top of this page." />
                    </label>
                    @if($member->status === 'approved')
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-medium">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span> Approved
                        </span>
                    @elseif($member->status === 'pending')
                         <span class="inline-flex items-center px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-sm font-medium">
                            <span class="w-2 h-2 bg-amber-500 rounded-full mr-2"></span> Pending
                        </span>
                    @else
                         <span class="inline-flex items-center px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm font-medium">
                            <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span> Rejected
                        </span>
                    @endif
                </div>
                
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Membership Type</label>
                    <p class="text-slate-800 font-medium">{{ $member->membershipType->name ?? 'Standard' }}</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Applied On</label>
                    <p class="text-slate-800">{{ $member->created_at->format('F d, Y h:i A') }}</p>
                </div>

                @if($member->status === 'approved')
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Approved Date</label>
                    <p class="text-slate-800">{{ $member->approval_date?->format('F d, Y') ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Approved By</label>
                    <p class="text-slate-800">{{ $member->approver->name ?? 'Admin' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Membership No
                        <x-help-tip title="Membership Number" text="Auto-generated on approval. This is the member's unique IESL reference." />
                    </label>
                    <p class="text-slate-800 font-mono bg-slate-100 px-2 py-1 rounded inline-block">{{ $member->membership_number }}</p>
                </div>
                @endif
            </div>
        </div>

        @if($member->notes)
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4 border-b border-slate-100 pb-2">Admin Notes</h3>
            <p class="text-slate-700 whitespace-pre-line">{{ $member->notes }}</p>
        </div>
        @endif
    </div>
</div>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #app, #app * {
            visibility: visible;
        }
        #app {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        /* Hide buttons and sidebar/nav during print */
        .flex.justify-between.items-center, nav, aside, footer, header {
            display: none !important;
        }
        /* Ensure layout is printable */
        .grid {
            display: block !important;
        }
        .lg\:col-span-2 {
            width: 100% !important;
        }
    }
</style>
@endsection

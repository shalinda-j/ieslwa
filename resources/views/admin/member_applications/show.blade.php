@extends('admin.layouts.app')

@section('title', 'Application Details')
@section('page-title', 'Application Details')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.applications.index') }}" class="text-slate-600 hover:text-slate-800 flex items-center">
        <i class="fas fa-arrow-left mr-2"></i> Back to Applications
    </a>
</div>

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center">
    <i class="fas fa-check-circle mr-2"></i>
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Application Status Card -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                <h3 class="font-semibold text-slate-800">Application Status</h3>
            </div>
            <div class="p-6">
                <div class="text-center mb-6">
                    @if($application->status == 'APPROVED')
                    <span class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-3">
                        <i class="fas fa-check text-green-600 text-2xl"></i>
                    </span>
                    <p class="text-green-600 font-semibold">Approved</p>
                    @elseif($application->status == 'REJECTED')
                    <span class="inline-flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mb-3">
                        <i class="fas fa-times text-red-600 text-2xl"></i>
                    </span>
                    <p class="text-red-600 font-semibold">Rejected</p>
                    @elseif($application->status == 'PENDING_SECRETARY_APPROVAL')
                    <span class="inline-flex items-center justify-center w-16 h-16 bg-yellow-100 rounded-full mb-3">
                        <i class="fas fa-clock text-yellow-600 text-2xl"></i>
                    </span>
                    <p class="text-yellow-600 font-semibold">Pending Approval</p>
                    @elseif($application->status == 'PENDING_VERIFICATION')
                    <span class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-3">
                        <i class="fas fa-envelope text-blue-600 text-2xl"></i>
                    </span>
                    <p class="text-blue-600 font-semibold">Pending Verification</p>
                    @else
                    <span class="inline-flex items-center justify-center w-16 h-16 bg-slate-100 rounded-full mb-3">
                        <i class="fas fa-question text-slate-600 text-2xl"></i>
                    </span>
                    <p class="text-slate-600 font-semibold">{{ Str::Title(str_replace('_', ' ', $application->status)) }}</p>
                    @endif
                </div>

                <div class="space-y-4 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Application ID:</span>
                        <span class="font-medium text-slate-800">#{{ $application->id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Submitted:</span>
                        <span class="font-medium text-slate-800">{{ $application->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Email Verified:</span>
                        <span class="font-medium {{ $application->email_verified_at ? 'text-green-600' : 'text-yellow-600' }}">
                            {{ $application->email_verified_at ? 'Yes' : 'No' }}
                        </span>
                    </div>
                </div>

                @if($application->status == 'PENDING_SECRETARY_APPROVAL')
                <div class="mt-6 space-y-3">
                    <p class="text-xs text-slate-500 mb-2 flex items-center">Decision
                        <x-help-tip class="ml-1" title="Approve / Reject" text="Approve emails the applicant and creates their member record. Reject notifies them the application was declined. This cannot be undone." tone="warn" />
                    </p>
                    <form action="{{ route('admin.applications.approve', $application->id) }}" method="POST" x-data="{ approveLoading: false }" @submit="approveLoading = true">
                        @csrf
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-lg font-medium transition flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed" :disabled="approveLoading">
                            <i class="fas fa-spinner fa-spin mr-2" x-show="approveLoading" style="display: none;"></i>
                            <i class="fas fa-check mr-2" x-show="!approveLoading"></i>
                            <span x-show="!approveLoading">Approve Application</span>
                            <span x-show="approveLoading" style="display: none;">Approving...</span>
                        </button>
                    </form>
                    <form action="{{ route('admin.applications.reject', $application->id) }}" method="POST" x-data="{ rejectLoading: false }" @submit="rejectLoading = true">
                        @csrf
                        <label for="reject_reason" class="block text-xs text-slate-500 mb-1">Reason for rejection <span class="text-slate-400">(optional, shared with applicant)</span></label>
                        <textarea id="reject_reason" name="reason" rows="2" maxlength="500"
                                  placeholder="e.g. Application incomplete — missing qualification details."
                                  class="w-full mb-2 px-3 py-2 text-sm rounded-lg border border-slate-200 focus:ring-2 focus:ring-red-400 focus:border-red-400 transition @error('reason') border-red-500 @enderror">{{ old('reason') }}</textarea>
                        @error('reason')<p class="text-red-500 text-xs mb-2">{{ $message }}</p>@enderror
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-3 rounded-lg font-medium transition flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed" :disabled="rejectLoading">
                            <i class="fas fa-spinner fa-spin mr-2" x-show="rejectLoading" style="display: none;"></i>
                            <i class="fas fa-times mr-2" x-show="!rejectLoading"></i>
                            <span x-show="!rejectLoading">Reject Application</span>
                            <span x-show="rejectLoading" style="display: none;">Rejecting...</span>
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Applicant Information -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                <h3 class="font-semibold text-slate-800">Applicant Information</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm text-slate-500 mb-1">Full Name</label>
                        <p class="font-medium text-slate-800">{{ $application->applicant_name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm text-slate-500 mb-1">Email Address</label>
                        <p class="font-medium text-slate-800">{{ $application->applicant_email }}</p>
                    </div>
                    <div>
                        <label class="block text-sm text-slate-500 mb-1">Phone Number</label>
                        <p class="font-medium text-slate-800">{{ $application->applicant_phone }}</p>
                    </div>
                    <div>
                        <label class="block text-sm text-slate-500 mb-1">Membership Type
                            <x-help-tip title="Membership Type" text="The tier the applicant requested. Confirm it matches their qualifications before approving." />
                        </label>
                        <p class="font-medium text-slate-800">{{ ucfirst($application->membership_type) }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if(!empty($application->qualifications) || !empty($application->experience))
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                <h3 class="font-semibold text-slate-800">Qualifications & Experience</h3>
            </div>
            <div class="p-6">
                <div class="space-y-6">
                    @if(!empty($application->qualifications))
                    <div>
                        <label class="block text-sm text-slate-500 mb-2">Qualifications
                            <x-help-tip title="Qualifications" text="Self-reported by the applicant. Verify against any attached documents before deciding." />
                        </label>
                        <div class="bg-slate-50 rounded-lg p-4 text-slate-700">
                            {{ $application->qualifications }}
                        </div>
                    </div>
                    @endif
                    @if(!empty($application->experience))
                    <div>
                        <label class="block text-sm text-slate-500 mb-2">Experience</label>
                        <div class="bg-slate-50 rounded-lg p-4 text-slate-700">
                            {{ $application->experience }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Documents -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                <h3 class="font-semibold text-slate-800">Documents</h3>
            </div>
            <div class="p-6">
                @if($application->cv_path)
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div class="flex items-center">
                        <span class="inline-flex items-center justify-center w-12 h-12 bg-red-50 rounded-lg mr-4">
                            <i class="fas fa-file-pdf text-red-500 text-xl" aria-hidden="true"></i>
                        </span>
                        <div>
                            <p class="font-medium text-slate-800">CV / Resume</p>
                            <p class="text-sm text-slate-500">
                                {{ Illuminate\Support\Str::afterLast($application->cv_path, '/') }}
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('admin.applications.cv', $application->id) }}"
                       class="inline-flex items-center bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg font-medium text-sm transition">
                        <i class="fas fa-download mr-2" aria-hidden="true"></i> Download
                    </a>
                </div>
                @else
                <div class="flex items-center text-slate-400">
                    <i class="fas fa-file-slash mr-3 text-xl" aria-hidden="true"></i>
                    <span>No document was uploaded with this application.</span>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
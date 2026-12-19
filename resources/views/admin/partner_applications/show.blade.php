@extends('admin.layouts.app')

@section('title', 'Partner Enquiry')
@section('page-title', 'Partner Enquiry')

@section('content')
@php
    $badgeMap = [
        'PENDING' => 'bg-blue-100 text-blue-700',
        'REVIEWING' => 'bg-amber-100 text-amber-700',
        'APPROVED' => 'bg-green-100 text-green-700',
        'REJECTED' => 'bg-red-100 text-red-700',
    ];
@endphp

<div class="max-w-4xl">
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('admin.partner-applications.index') }}" class="text-slate-600 hover:text-blue-600 transition">
            <i class="fas fa-arrow-left mr-2"></i>Back to Partner Applications
        </a>
        <span class="text-xs px-2 py-1 rounded-full font-medium {{ $badgeMap[$application->status->value] ?? 'bg-slate-100 text-slate-600' }}">
            {{ $application->status->label() }}
        </span>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg px-4 py-3 mb-4 text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 md:p-8 mb-6">
        <div class="flex items-start justify-between mb-6 pb-6 border-b border-slate-100">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">{{ $application->organization_name }}</h2>
                <p class="text-sm text-slate-500 mt-1">Reference: {{ $application->reference }} · Received {{ $application->created_at->format('d M Y, g:ia') }}</p>
            </div>
            @if($application->website_url)
            <a href="{{ $application->website_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-sm text-blue-600 hover:text-blue-800 whitespace-nowrap">
                <i class="fas fa-external-link-alt text-xs"></i> Visit website
            </a>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400 font-semibold mb-1">Contact Person</p>
                <p class="text-slate-800">{{ $application->contact_name }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400 font-semibold mb-1">Email</p>
                <a href="mailto:{{ $application->email }}" class="text-brand-600 hover:underline break-all">{{ $application->email }}</a>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400 font-semibold mb-1">Phone</p>
                <p class="text-slate-800">{{ $application->phone ?: '—' }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400 font-semibold mb-1">Website</p>
                <p class="text-slate-800 break-all">{{ $application->website_url ?: '—' }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400 font-semibold mb-1">Tier of Interest</p>
                <p class="text-slate-800">{{ $application->tier_of_interest ? ucfirst($application->tier_of_interest) : 'Not specified' }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400 font-semibold mb-1">Submitted From IP</p>
                <p class="text-slate-800 font-mono text-sm">{{ $application->ip_address ?: '—' }}</p>
            </div>
        </div>

        @if($application->message)
        <div class="mt-6">
            <p class="text-xs uppercase tracking-wide text-slate-400 font-semibold mb-2">Message</p>
            <div class="bg-slate-50 border border-slate-100 rounded-lg p-4 text-slate-700 whitespace-pre-wrap">{{ $application->message }}</div>
        </div>
        @endif

        @if($application->reviewed_at)
        <p class="mt-6 text-xs text-slate-400">
            Reviewed {{ $application->reviewed_at->format('d M Y, g:ia') }}@if($application->reviewer) by {{ $application->reviewer->name }}@endif.
        </p>
        @endif
    </div>

    {{-- Actions --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex flex-wrap items-center gap-4">
        @if($application->status->isOpen())
        @if($application->status === \App\Enums\PartnerApplicationStatus::PENDING)
        <form action="{{ route('admin.partner-applications.reviewing', $application) }}" method="POST">
            @csrf
            <button type="submit" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                <i class="fas fa-hourglass-half" aria-hidden="true"></i> Mark Reviewing
            </button>
        </form>
        @endif
        <form action="{{ route('admin.partner-applications.approve', $application) }}" method="POST" onsubmit="return confirm('Mark this enquiry as approved?')">
            @csrf
            <button type="submit" class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                <i class="fas fa-check" aria-hidden="true"></i> Approve
            </button>
        </form>
        <form action="{{ route('admin.partner-applications.reject', $application) }}" method="POST" onsubmit="return confirm('Mark this enquiry as rejected?')">
            @csrf
            <button type="submit" class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                <i class="fas fa-times" aria-hidden="true"></i> Reject
            </button>
        </form>
        @else
        <p class="text-sm text-slate-500">This enquiry has been {{ strtolower($application->status->label()) }}.</p>
        @endif

        <div class="ml-auto">
            <a href="mailto:{{ $application->email }}" class="inline-flex items-center gap-2 border border-slate-300 hover:bg-slate-50 text-slate-700 px-4 py-2.5 rounded-lg text-sm font-medium transition mr-2">
                <i class="fas fa-reply" aria-hidden="true"></i> Reply by Email
            </a>
            <form action="{{ route('admin.partner-applications.destroy', $application) }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this enquiry? This cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 text-red-600 hover:text-red-800 px-3 py-2.5 rounded-lg text-sm font-medium transition">
                    <i class="fas fa-trash" aria-hidden="true"></i> Delete
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

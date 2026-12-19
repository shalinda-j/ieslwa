@extends('admin.layouts.app')

@section('title', 'Partner Applications')
@section('page-title', 'Partner Applications')

@section('content')
@php
    $badgeMap = [
        'PENDING' => 'bg-blue-100 text-blue-700',
        'REVIEWING' => 'bg-amber-100 text-amber-700',
        'APPROVED' => 'bg-green-100 text-green-700',
        'REJECTED' => 'bg-red-100 text-red-700',
    ];
    $tabs = [
        '' => 'All',
        'PENDING' => 'Pending',
        'REVIEWING' => 'Reviewing',
        'APPROVED' => 'Approved',
        'REJECTED' => 'Rejected',
    ];
@endphp

<div class="mb-6">
    <p class="text-slate-600">Partnership enquiries submitted through the public "Become a Partner" form.</p>
</div>

{{-- Flash messages --}}
@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 rounded-lg px-4 py-3 mb-4 text-sm">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 mb-4 text-sm">{{ session('error') }}</div>
@endif

{{-- Status filter tabs --}}
<div class="flex flex-wrap gap-2 mb-6">
    @foreach($tabs as $value => $label)
    @php $count = $value === '' ? ($counts['all'] ?? 0) : ($counts[$value] ?? 0); @endphp
    <a href="{{ route('admin.partner-applications.index', $value !== '' ? ['status' => $value] : []) }}"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium border transition {{ ($status === $value || ($status === null && $value === '')) ? 'bg-brand-600 text-white border-brand-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
        {{ $label }}
        <span class="text-xs font-bold {{ ($status === $value || ($status === null && $value === '')) ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }} rounded-full px-1.5 py-0.5 leading-none">{{ $count }}</span>
    </a>
    @endforeach
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Organisation</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Contact</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Tier</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Status</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Received</th>
                <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($applications as $application)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4">
                    <p class="font-medium text-slate-800">{{ $application->organization_name }}</p>
                    @if($application->website_url)
                    <a href="{{ $application->website_url }}" target="_blank" rel="noopener" class="text-xs text-blue-500 hover:underline">{{ Str::limit($application->website_url, 32) }}</a>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <p class="text-slate-700">{{ $application->contact_name }}</p>
                    <a href="mailto:{{ $application->email }}" class="text-xs text-slate-500 hover:text-brand-600">{{ $application->email }}</a>
                </td>
                <td class="px-6 py-4 text-slate-600 text-sm">{{ $application->tier_of_interest ? ucfirst($application->tier_of_interest) : '—' }}</td>
                <td class="px-6 py-4">
                    <span class="text-xs px-2 py-1 rounded-full font-medium {{ $badgeMap[$application->status->value] ?? 'bg-slate-100 text-slate-600' }}">
                        {{ $application->status->label() }}
                    </span>
                </td>
                <td class="px-6 py-4 text-slate-500 text-sm">{{ $application->created_at->format('d M Y, g:ia') }}</td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.partner-applications.show', $application) }}" class="text-blue-600 hover:text-blue-800" aria-label="View {{ $application->organization_name }}">
                        <i class="fas fa-eye" aria-hidden="true"></i>
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                    <i class="fas fa-handshake text-4xl mb-3 block" aria-hidden="true"></i>
                    No partnership enquiries {{ $status ? 'in this status' : 'yet' }}.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $applications->links() }}
</div>
@endsection

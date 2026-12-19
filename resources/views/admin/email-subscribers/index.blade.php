@extends('admin.layouts.app')

@section('title', 'Email subscribers')
@section('page-title', 'Email subscribers')

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Stats cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @php
            $cards = [
                ['Total',        $stats['total'],        'fa-users',                'brand'],
                ['Active',       $stats['active'],       'fa-check-circle',         'emerald'],
                ['Unsubscribed', $stats['unsubscribed'], 'fa-times-circle',         'slate'],
                ['Bounced',      $stats['bounced'],      'fa-exclamation-triangle', 'amber'],
            ];
        @endphp
        @foreach($cards as [$label, $count, $icon, $color])
            <div class="admin-card p-5">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-{{ $color }}-100 text-{{ $color }}-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas {{ $icon }}" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500 font-semibold">{{ $label }}</p>
                        <p class="text-2xl font-display font-bold text-slate-800 leading-none mt-0.5">{{ number_format($count) }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Add new subscriber --}}
        <div class="lg:col-span-1">
            <div class="admin-card p-6">
                <h3 class="admin-card-title mb-3">Add subscriber</h3>
                <p class="text-xs text-slate-500 mb-4">Add someone to the newsletter list manually.</p>
                <form action="{{ route('admin.email-subscribers.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <div class="form-group !mb-0">
                        <label class="form-label" for="add_email">Email <span class="text-red-500">*</span></label>
                        <input type="email" id="add_email" name="email" required
                               class="form-input @error('email') form-input-error @enderror"
                               placeholder="member@example.com">
                        @error('email') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group !mb-0">
                        <label class="form-label form-label-optional" for="add_name">Name</label>
                        <input type="text" id="add_name" name="name" maxlength="255"
                               class="form-input"
                               placeholder="Optional display name">
                    </div>
                    <button type="submit" class="btn-admin-primary w-full justify-center">
                        <i class="fas fa-plus"></i> Add subscriber
                    </button>
                </form>

                <div class="mt-5 pt-5 border-t border-slate-100">
                    <a href="{{ route('admin.email-subscribers.export') }}" class="btn-admin-secondary w-full justify-center">
                        <i class="fas fa-file-export"></i> Export as CSV
                    </a>
                </div>
            </div>
        </div>

        {{-- Subscriber list --}}
        <div class="lg:col-span-2">
            <div class="admin-card">
                <div class="p-4 border-b border-slate-100">
                    <form method="GET" action="{{ route('admin.email-subscribers.index') }}" class="flex flex-wrap gap-2">
                        <div class="flex items-center bg-slate-50 border border-slate-200 rounded-lg pl-3 pr-1 flex-1 min-w-[200px]">
                            <i class="fas fa-search text-slate-400 text-sm mr-2"></i>
                            <input type="search" name="q" value="{{ $search }}"
                                   placeholder="Search email or name…"
                                   class="bg-transparent border-none outline-none text-sm w-full focus:ring-0 py-2">
                        </div>
                        <select name="status" class="form-select !py-2 !w-auto" onchange="this.form.submit()">
                            <option value="all"          {{ $status === 'all' ? 'selected' : '' }}>All statuses</option>
                            <option value="active"       {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="unsubscribed" {{ $status === 'unsubscribed' ? 'selected' : '' }}>Unsubscribed</option>
                            <option value="bounced"      {{ $status === 'bounced' ? 'selected' : '' }}>Bounced</option>
                        </select>
                        <button type="submit" class="btn-admin-secondary">Filter</button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    @if($subscribers->isEmpty())
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="fas fa-envelope text-3xl text-slate-300"></i></div>
                            <h4 class="empty-state-title">No subscribers</h4>
                            <p class="empty-state-desc">
                                @if($search || $status !== 'all')
                                    No matches for those filters.
                                @else
                                    Add your first subscriber using the form on the left.
                                @endif
                            </p>
                        </div>
                    @else
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Email</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subscribers as $sub)
                                    <tr>
                                        <td class="font-mono text-xs text-slate-700">{{ $sub->email }}</td>
                                        <td class="text-slate-600">{{ $sub->name ?: '—' }}</td>
                                        <td>
                                            @switch($sub->status)
                                                @case('active')       <span class="badge badge-success">Active</span> @break
                                                @case('unsubscribed') <span class="badge badge-neutral">Unsubscribed</span> @break
                                                @case('bounced')      <span class="badge badge-warning">Bounced</span> @break
                                            @endswitch
                                        </td>
                                        <td class="text-xs text-slate-500">
                                            {{ optional($sub->subscribed_at ?: $sub->created_at)->format('M d, Y') }}
                                        </td>
                                        <td>
                                            <div class="table-action-group">
                                                @if($sub->status === 'active')
                                                    <form action="{{ route('admin.email-subscribers.update', $sub) }}" method="POST" class="inline">
                                                        @csrf @method('PUT')
                                                        <input type="hidden" name="action" value="unsubscribe">
                                                        <button type="submit" class="table-action-btn table-action-btn-edit" title="Unsubscribe"><i class="fas fa-user-slash"></i></button>
                                                    </form>
                                                @else
                                                    <form action="{{ route('admin.email-subscribers.update', $sub) }}" method="POST" class="inline">
                                                        @csrf @method('PUT')
                                                        <input type="hidden" name="action" value="subscribe">
                                                        <button type="submit" class="table-action-btn table-action-btn-edit" title="Reactivate"><i class="fas fa-user-check"></i></button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('admin.email-subscribers.destroy', $sub) }}" method="POST" class="inline" onsubmit="return confirm('Permanently remove this subscriber?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="table-action-btn table-action-btn-delete" title="Delete"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
                @if($subscribers->hasPages())
                    <div class="px-4 py-3 border-t border-slate-100">
                        {{ $subscribers->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@extends('admin.layouts.app')

@section('title', $emailTemplate->name)
@section('page-title', 'Preview — ' . $emailTemplate->name)

@php
    // Generate sample data for preview
    $sampleData = [];
    foreach (($emailTemplate->variables ?? []) as $var) {
        $sampleData[$var] = '[sample ' . $var . ']';
    }
    $rendered = $emailTemplate->render($sampleData);
@endphp

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <a href="{{ route('admin.email-templates.index') }}" class="text-sm text-slate-500 hover:text-brand-600 inline-flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Back to templates
        </a>
        <a href="{{ route('admin.email-templates.edit', $emailTemplate) }}" class="btn-admin-primary">
            <i class="fas fa-edit"></i> Edit template
        </a>
    </div>

    <div class="admin-card p-6 mb-5">
        <h3 class="admin-card-title mb-3">Template details</h3>
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2 text-sm">
            <div><dt class="text-slate-500 inline">Name:</dt> <dd class="inline font-medium">{{ $emailTemplate->name }}</dd></div>
            <div><dt class="text-slate-500 inline">Type:</dt> <dd class="inline"><span class="badge badge-info">{{ ucwords(str_replace('_', ' ', $emailTemplate->type)) }}</span></dd></div>
            <div><dt class="text-slate-500 inline">Status:</dt> <dd class="inline">@if($emailTemplate->is_active)<span class="badge badge-success">Active</span>@else<span class="badge badge-neutral">Inactive</span>@endif</dd></div>
            <div><dt class="text-slate-500 inline">Variables:</dt> <dd class="inline font-mono text-xs">{{ $emailTemplate->variables ? implode(', ', $emailTemplate->variables) : '—' }}</dd></div>
        </dl>
    </div>

    <div class="admin-card p-6 mb-5">
        <h3 class="admin-card-title mb-3">Subject (preview)</h3>
        <p class="text-base font-semibold text-slate-800">{{ $rendered['subject'] }}</p>
    </div>

    <div class="admin-card p-6 mb-5">
        <h3 class="admin-card-title mb-3">Body preview (rendered HTML)</h3>
        <div class="border border-slate-200 rounded-xl bg-white p-5 prose max-w-none">
            {!! $rendered['body'] !!}
        </div>
        <details class="mt-4">
            <summary class="text-xs text-slate-500 cursor-pointer hover:text-brand-600">Show raw HTML source</summary>
            <pre class="mt-2 bg-slate-900 text-slate-200 p-4 rounded-xl overflow-auto text-xs"><code>{{ $emailTemplate->body }}</code></pre>
        </details>
    </div>

    <div class="admin-card p-6">
        <h3 class="admin-card-title mb-3">Send a test</h3>
        <p class="text-sm text-slate-500 mb-3">Sends a one-off rendered copy of this template (with sample data for any variables) to the address below. Useful to verify formatting before going live.</p>
        <form action="{{ route('admin.email-templates.test', $emailTemplate) }}" method="POST" class="flex flex-wrap gap-2">
            @csrf
            <input type="email" name="recipient" required
                   placeholder="your@email.com"
                   value="{{ auth()->user()->email ?? '' }}"
                   class="form-input flex-1 min-w-[260px]">
            <button type="submit" class="btn-admin-primary">
                <i class="fas fa-paper-plane"></i> Send test
            </button>
        </form>
    </div>
</div>
@endsection

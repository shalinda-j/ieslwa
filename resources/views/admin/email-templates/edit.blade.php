@extends('admin.layouts.app')

@section('title', 'Edit ' . $emailTemplate->name)
@section('page-title', 'Edit template — ' . $emailTemplate->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <a href="{{ route('admin.email-templates.index') }}" class="text-sm text-slate-500 hover:text-brand-600 inline-flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Back to templates
        </a>
        <a href="{{ route('admin.email-templates.show', $emailTemplate) }}" class="btn-admin-secondary">
            <i class="fas fa-eye"></i> Preview
        </a>
    </div>

    @include('admin.email-templates._form', ['template' => $emailTemplate])
</div>
@endsection

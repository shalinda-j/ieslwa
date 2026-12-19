@extends('admin.layouts.app')

@section('title', 'Create email template')
@section('page-title', 'New email template')

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('admin.email-templates.index') }}" class="text-sm text-slate-500 hover:text-brand-600 inline-flex items-center gap-2 mb-4">
        <i class="fas fa-arrow-left"></i> Back to templates
    </a>

    @php $template = new \App\Models\EmailTemplate(); @endphp
    @include('admin.email-templates._form', ['template' => $template])
</div>
@endsection

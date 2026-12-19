@extends('admin.layouts.app')

@section('title', 'Email Templates')
@section('page-title', 'Email Templates')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <p class="text-slate-600">Reusable email templates with <code class="bg-slate-100 px-1.5 py-0.5 rounded text-xs">@{{variable}}</code> placeholders. Used by the welcome, contact-response, news-alert, and event-notification flows.</p>
        </div>
        <a href="{{ route('admin.email-templates.create') }}" class="btn-admin-primary">
            <i class="fas fa-plus" aria-hidden="true"></i> New template
        </a>
    </div>

    <div class="admin-card">
        <div class="overflow-x-auto">
            @if($templates->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="fas fa-envelope-open-text text-3xl text-slate-300"></i></div>
                    <h4 class="empty-state-title">No templates yet</h4>
                    <p class="empty-state-desc">Create your first email template to start using IESL's templated mail.</p>
                    <a href="{{ route('admin.email-templates.create') }}" class="empty-state-action">
                        <i class="fas fa-plus"></i> Create template
                    </a>
                </div>
            @else
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Updated</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($templates as $template)
                            <tr>
                                <td class="font-semibold text-slate-800">{{ $template->name }}</td>
                                <td><span class="badge badge-info">{{ ucwords(str_replace('_', ' ', $template->type)) }}</span></td>
                                <td class="text-slate-600">{{ Str::limit($template->subject, 60) }}</td>
                                <td>
                                    @if($template->is_active)
                                        <span class="badge badge-success"><span class="status-dot status-active mr-1.5"></span> Active</span>
                                    @else
                                        <span class="badge badge-neutral"><span class="status-dot status-inactive mr-1.5"></span> Inactive</span>
                                    @endif
                                </td>
                                <td class="text-xs text-slate-500">{{ optional($template->updated_at)->diffForHumans() }}</td>
                                <td>
                                    <div class="table-action-group">
                                        <a href="{{ route('admin.email-templates.show', $template) }}" class="table-action-btn table-action-btn-view" title="Preview"><i class="fas fa-eye"></i></a>
                                        <a href="{{ route('admin.email-templates.edit', $template) }}" class="table-action-btn table-action-btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('admin.email-templates.destroy', $template) }}" method="POST" class="inline" onsubmit="return confirm('Delete this template? This cannot be undone.');">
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
    </div>
</div>
@endsection

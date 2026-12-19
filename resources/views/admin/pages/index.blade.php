@extends('admin.layouts.app')

@section('title', 'Pages')
@section('page-title', 'Pages Management')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-slate-600">Manage static pages content</p>
    <a href="{{ route('admin.pages.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition flex items-center">
        <i class="fas fa-plus mr-2" aria-hidden="true"></i> Create Page
    </a>
</div>

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center" role="alert" aria-live="polite">
    <i class="fas fa-check-circle mr-2" aria-hidden="true"></i>
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Page</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Slug</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Status</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Modified</th>
                <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($pages ?? [] as $page)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4">
                    <p class="font-medium text-slate-800">{{ $page->title }}</p>
                </td>
                <td class="px-6 py-4">
                    <code class="text-sm bg-slate-100 px-2 py-1 rounded text-slate-600">/{{ $page->slug }}</code>
                </td>
                <td class="px-6 py-4">
                    @if($page->status === 'published')
                    <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Published</span>
                    @else
                    <span class="bg-amber-100 text-amber-700 text-xs px-2 py-1 rounded-full">Draft</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-slate-600 text-sm">{{ $page->updated_at?->format('M d, Y') }}</td>
                <td class="px-6 py-4 text-right">
                    @if($page->status === 'published')
                    <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="text-green-600 hover:text-green-800 mr-3" aria-label="View {{ $page->title }} page" title="View Page">
                        <i class="fas fa-external-link-alt" aria-hidden="true"></i>
                    </a>
                    @else
                    <span class="text-slate-300 mr-3" title="Page not published">
                        <i class="fas fa-external-link-alt" aria-hidden="true"></i>
                    </span>
                    @endif
                    <a href="{{ route('admin.pages.edit', $page->id) }}" class="text-blue-600 hover:text-blue-800 mr-3" aria-label="Edit {{ $page->title }}" title="Edit">
                        <i class="fas fa-edit" aria-hidden="true"></i>
                    </a>
                    <form action="{{ route('admin.pages.destroy', $page->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this page?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800" aria-label="Delete {{ $page->title }}" title="Delete">
                            <i class="fas fa-trash" aria-hidden="true"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                    <i class="fas fa-file-alt text-4xl mb-3 block" aria-hidden="true"></i>
                    No pages yet. <a href="{{ route('admin.pages.create') }}" class="text-blue-600 hover:underline">Create one</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

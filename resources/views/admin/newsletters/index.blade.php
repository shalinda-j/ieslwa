@extends('admin.layouts.app')

@section('title', 'Newsletters')
@section('page-title', 'Newsletters')

@section('content')
<div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-6">
    <p class="text-slate-600">Upload and manage IESL WA newsletter PDFs</p>
    <div class="flex items-center gap-3">
        <form method="GET" action="{{ route('admin.newsletters.index') }}" class="flex items-center gap-2">
            <label for="year-filter" class="text-sm text-slate-600">Year</label>
            <select id="year-filter" name="year" onchange="this.form.submit()" class="border border-slate-200 rounded-lg px-3 py-2 text-sm">
                <option value="">All</option>
                @foreach($years as $year)
                    <option value="{{ $year }}" @selected(request('year') == $year)>{{ $year }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('admin.newsletters.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition flex items-center">
            <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add Newsletter
        </a>
    </div>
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
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Title</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Year</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Month</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Size</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Status</th>
                <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($newsletters as $newsletter)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4">
                    <p class="font-medium text-slate-800">{{ $newsletter->title }}</p>
                    @if($newsletter->description)
                        <p class="text-sm text-slate-500">{{ Str::limit($newsletter->description, 80) }}</p>
                    @endif
                </td>
                <td class="px-6 py-4 text-sm text-slate-700">{{ $newsletter->year }}</td>
                <td class="px-6 py-4 text-sm text-slate-700">{{ $newsletter->month }}</td>
                <td class="px-6 py-4 text-sm text-slate-500">{{ $newsletter->getFileSizeFormatted() }}</td>
                <td class="px-6 py-4">
                    @if($newsletter->is_active)
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Active</span>
                    @else
                        <span class="bg-slate-100 text-slate-600 text-xs px-2 py-1 rounded-full">Inactive</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right">
                    @if($newsletter->getViewerUrl())
                        <a href="{{ route('newsletters.show', $newsletter) }}" target="_blank" class="text-slate-600 hover:text-slate-800 mr-3" title="Preview">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </a>
                    @endif
                    <a href="{{ route('admin.newsletters.edit', $newsletter) }}" class="text-blue-600 hover:text-blue-800 mr-3" title="Edit">
                        <i class="fas fa-edit" aria-hidden="true"></i>
                    </a>
                    <form action="{{ route('admin.newsletters.destroy', $newsletter) }}" method="POST" class="inline" onsubmit="return confirm('Delete this newsletter? The PDF file will be removed.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
                            <i class="fas fa-trash" aria-hidden="true"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                    <i class="fas fa-file-pdf text-4xl mb-3 block" aria-hidden="true"></i>
                    No newsletters yet. <a href="{{ route('admin.newsletters.create') }}" class="text-blue-600 hover:underline">Upload one</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $newsletters->links() }}
</div>
@endsection

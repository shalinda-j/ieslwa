@extends('admin.layouts.app')

@section('title', 'Add Newsletter')
@section('page-title', 'Add Newsletter')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.newsletters.index') }}" class="text-slate-500 hover:text-slate-700 text-sm mb-4 inline-block">
        <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i> Back to newsletters
    </a>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.newsletters.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 space-y-5">
        @csrf

        <div>
            <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Title <span class="text-red-500">*</span></label>
            <input id="title" name="title" type="text" value="{{ old('title') }}" required maxlength="255" class="w-full border border-slate-200 rounded-lg px-3 py-2">
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <textarea id="description" name="description" rows="3" maxlength="2000" class="w-full border border-slate-200 rounded-lg px-3 py-2">{{ old('description') }}</textarea>

            <x-ocr-uploader target="description" label="Auto-fill description from a flyer, scan, or PDF" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="year" class="block text-sm font-medium text-slate-700 mb-1">Year <span class="text-red-500">*</span>
                    <x-help-tip title="Year" text="Used to group newsletters into yearly sections on the public archive." />
                </label>
                <select id="year" name="year" required class="w-full border border-slate-200 rounded-lg px-3 py-2">
                    @foreach($years as $year)
                        <option value="{{ $year }}" @selected(old('year', now()->year) == $year)>{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="month" class="block text-sm font-medium text-slate-700 mb-1">Month <span class="text-red-500">*</span></label>
                <select id="month" name="month" required class="w-full border border-slate-200 rounded-lg px-3 py-2">
                    @foreach($months as $num => $name)
                        <option value="{{ $name }}" @selected(old('month', $months[(int) now()->month]) === $name)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="published_date" class="block text-sm font-medium text-slate-700 mb-1">Published Date</label>
                <input id="published_date" name="published_date" type="date" value="{{ old('published_date') }}" class="w-full border border-slate-200 rounded-lg px-3 py-2">
            </div>
        </div>

        <div>
            <label for="pdf_file" class="block text-sm font-medium text-slate-700 mb-1">PDF File <span class="text-red-500">*</span>
                <x-help-tip title="PDF File" text="The newsletter document members download. PDF only, max 20 MB." />
            </label>
            <input id="pdf_file" name="pdf_file" type="file" accept="application/pdf" required class="w-full border border-slate-200 rounded-lg px-3 py-2 bg-white">
            <p class="text-xs text-slate-500 mt-1">PDF only. Max 20 MB.</p>
        </div>

        <div class="flex items-center">
            <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', '1')) class="rounded border-slate-300 text-blue-600">
            <label for="is_active" class="ml-2 text-sm text-slate-700">Publish immediately</label>
            <x-help-tip class="ml-1" title="Publish" text="When checked, the newsletter is visible on the public archive right away. Uncheck to save as a draft." placement="left" tone="warn" />
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.newsletters.index') }}" class="px-4 py-2 text-slate-600 hover:text-slate-800">Cancel</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">Upload Newsletter</button>
        </div>
    </form>
</div>
@endsection

@extends('admin.layouts.app')

@section('title', 'About Page Management')
@section('page-title', 'About Page Management')

@section('content')

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center" role="alert" aria-live="polite">
    <i class="fas fa-check-circle mr-2" aria-hidden="true"></i>
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6" role="alert">
    <ul class="list-disc list-inside text-sm">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <p class="text-slate-600 text-sm">Manage all dynamic content on the About page — text, stats, values, activities, and documents.</p>
    <a href="{{ route('about.index') }}" target="_blank"
       class="text-sm text-brand-600 hover:text-brand-800 font-medium flex items-center gap-1">
        <i class="fas fa-external-link-alt text-xs" aria-hidden="true"></i> View About Page
    </a>
</div>

{{-- ── SECTION 0: PAGE TEXT SETTINGS ── --}}
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
            <i class="fas fa-text-width text-brand-500 text-lg" aria-hidden="true"></i>
            Page Text &amp; Hero Settings
        </h2>
    </div>
    <form action="{{ route('admin.about-page.settings') }}" method="POST" class="p-6 space-y-5">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="about_hero_title" class="block text-sm font-medium text-slate-700 mb-2">Hero Title
                    <x-help-tip text="The large headline in the banner at the top of the public About page." />
                </label>
                <input type="text" name="about_hero_title" id="about_hero_title"
                       value="{{ old('about_hero_title', $settings['about_hero_title'] ?? '') }}"
                       class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                       placeholder="Institution of Engineers, Sri Lanka - WA Chapter">
            </div>
            <div>
                <label for="about_intro_title" class="block text-sm font-medium text-slate-700 mb-2">Intro Section Title
                    <x-help-tip text="Heading of the introduction section just below the About page banner." />
                </label>
                <input type="text" name="about_intro_title" id="about_intro_title"
                       value="{{ old('about_intro_title', $settings['about_intro_title'] ?? '') }}"
                       class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                       placeholder="A Premier Professional Engineering Body">
            </div>
        </div>
        <div>
            <label for="about_hero_subtitle" class="block text-sm font-medium text-slate-700 mb-2">Hero Subtitle
                <x-help-tip text="Short supporting line shown under the Hero Title in the About page banner." />
            </label>
            <textarea name="about_hero_subtitle" id="about_hero_subtitle" rows="2"
                      class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                      placeholder="Empowering engineers, fostering innovation...">{{ old('about_hero_subtitle', $settings['about_hero_subtitle'] ?? '') }}</textarea>
        </div>
        <div>
            <label for="about_intro_body_1" class="block text-sm font-medium text-slate-700 mb-2">Intro Paragraph 1
                <x-help-tip text="First body paragraph of the intro section on the public About page." />
            </label>
            <textarea name="about_intro_body_1" id="about_intro_body_1" rows="3"
                      class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                      placeholder="The Institution of Engineers, Sri Lanka (IESL)...">{{ old('about_intro_body_1', $settings['about_intro_body_1'] ?? '') }}</textarea>
        </div>
        <div>
            <label for="about_intro_body_2" class="block text-sm font-medium text-slate-700 mb-2">Intro Paragraph 2</label>
            <textarea name="about_intro_body_2" id="about_intro_body_2" rows="3"
                      class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500"
                      placeholder="We are committed to maintaining the highest standards...">{{ old('about_intro_body_2', $settings['about_intro_body_2'] ?? '') }}</textarea>
        </div>
        <div class="flex justify-end">
            <button type="submit"
                    class="px-6 py-2.5 bg-brand-600 text-white rounded-lg hover:bg-brand-700 transition text-sm font-medium flex items-center gap-2">
                <i class="fas fa-save" aria-hidden="true"></i> Save Text Settings
            </button>
        </div>
    </form>
</div>

{{-- ── SECTION 1: STATS ── --}}
<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
            <i class="fas fa-chart-bar text-brand-500 text-lg" aria-hidden="true"></i>
            Stats (Mission &amp; Vision Cards)
            <span class="ml-2 text-xs bg-brand-100 text-brand-700 px-2 py-0.5 rounded-full font-medium">{{ $stats->count() }}</span>
        </h2>
        <a href="{{ route('admin.about-page.stats.create') }}"
           class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg transition flex items-center text-sm font-medium">
            <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add Stat
        </a>
    </div>

    @if($stats->isEmpty())
    <div class="px-6 py-12 text-center text-slate-400">
        <i class="fas fa-chart-bar text-4xl mb-3 block" aria-hidden="true"></i>
        <p class="mb-3 text-sm">No stats yet.</p>
        <a href="{{ route('admin.about-page.stats.create') }}" class="text-brand-600 hover:underline text-sm">Add the first stat</a>
    </div>
    @else
    <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-12">Sort</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Icon</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Value &amp; Label</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Color</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Status</th>
                <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($stats as $stat)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4 text-slate-500 text-sm font-medium">{{ $stat->sort_order }}</td>
                <td class="px-6 py-4">
                    <div class="w-11 h-11 bg-gradient-to-br {{ $stat->getGradientClass() }} rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm">
                        <i class="fas {{ $stat->icon }} text-white text-base" aria-hidden="true"></i>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <p class="font-semibold text-slate-800 text-base">{{ $stat->value }}</p>
                    <p class="text-sm text-slate-500 mt-0.5">{{ $stat->label }}</p>
                </td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center gap-1.5 text-sm text-slate-600 font-medium bg-slate-100 px-2.5 py-1 rounded-full">
                        <span class="w-3.5 h-3.5 rounded-full bg-gradient-to-br {{ $stat->getGradientClass() }} flex-shrink-0"></span>
                        {{ $stat->getColorLabel() }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    @if($stat->is_active)
                    <span class="bg-green-100 text-green-700 text-sm px-3 py-1 rounded-full font-medium">Active</span>
                    @else
                    <span class="bg-slate-100 text-slate-600 text-sm px-3 py-1 rounded-full font-medium">Inactive</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-4">
                        <form action="{{ route('admin.about-page.stats.toggle', $stat) }}" method="POST" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="{{ $stat->is_active ? 'text-green-600 hover:text-green-800' : 'text-slate-400 hover:text-slate-600' }} text-lg"
                                    title="{{ $stat->is_active ? 'Deactivate' : 'Activate' }}">
                                <i class="fas fa-power-off" aria-hidden="true"></i>
                            </button>
                        </form>
                        <a href="{{ route('admin.about-page.stats.edit', $stat) }}"
                           class="text-blue-600 hover:text-blue-800 text-lg" title="Edit">
                            <i class="fas fa-edit" aria-hidden="true"></i>
                        </a>
                        <form action="{{ route('admin.about-page.stats.destroy', $stat) }}" method="POST" class="inline"
                              onsubmit="return confirm('Delete this stat?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-lg" title="Delete">
                                <i class="fas fa-trash" aria-hidden="true"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

{{-- ── SECTION 2: CORE VALUES ── --}}
<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
            <i class="fas fa-star text-emerald-500 text-lg" aria-hidden="true"></i>
            Core Values
            <span class="ml-2 text-xs bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full font-medium">{{ $values->count() }}</span>
        </h2>
        <a href="{{ route('admin.about-page.values.create') }}"
           class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg transition flex items-center text-sm font-medium">
            <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add Value
        </a>
    </div>

    @if($values->isEmpty())
    <div class="px-6 py-12 text-center text-slate-400">
        <i class="fas fa-star text-4xl mb-3 block" aria-hidden="true"></i>
        <p class="mb-3 text-sm">No core values yet.</p>
        <a href="{{ route('admin.about-page.values.create') }}" class="text-brand-600 hover:underline text-sm">Add the first core value</a>
    </div>
    @else
    <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Icon</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Title &amp; Description</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Color</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Status</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Sort</th>
                <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($values as $value)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4">
                    <div class="w-11 h-11 bg-gradient-to-br {{ $value->getGradientClass() }} rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm">
                        <i class="fas {{ $value->icon }} text-white text-base" aria-hidden="true"></i>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <p class="font-semibold text-slate-800 text-base">{{ $value->title }}</p>
                    @if($value->description)
                    <p class="text-sm text-slate-500 mt-0.5">{{ Str::limit($value->description, 70) }}</p>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center gap-1.5 text-sm text-slate-600 font-medium bg-slate-100 px-2.5 py-1 rounded-full">
                        <span class="w-3.5 h-3.5 rounded-full bg-gradient-to-br {{ $value->getGradientClass() }} flex-shrink-0"></span>
                        {{ $value->getColorLabel() }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    @if($value->is_active)
                    <span class="bg-green-100 text-green-700 text-sm px-3 py-1 rounded-full font-medium">Active</span>
                    @else
                    <span class="bg-slate-100 text-slate-600 text-sm px-3 py-1 rounded-full font-medium">Inactive</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-slate-600 text-sm font-medium">{{ $value->sort_order }}</td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-4">
                        <form action="{{ route('admin.about-page.values.toggle', $value) }}" method="POST" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="{{ $value->is_active ? 'text-green-600 hover:text-green-800' : 'text-slate-400 hover:text-slate-600' }} text-lg"
                                    title="{{ $value->is_active ? 'Deactivate' : 'Activate' }}">
                                <i class="fas fa-power-off" aria-hidden="true"></i>
                            </button>
                        </form>
                        <a href="{{ route('admin.about-page.values.edit', $value) }}"
                           class="text-blue-600 hover:text-blue-800 text-lg" title="Edit">
                            <i class="fas fa-edit" aria-hidden="true"></i>
                        </a>
                        <form action="{{ route('admin.about-page.values.destroy', $value) }}" method="POST" class="inline"
                              onsubmit="return confirm('Delete this core value?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-lg" title="Delete">
                                <i class="fas fa-trash" aria-hidden="true"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

{{-- ── SECTION 3: ACTIVITIES ── --}}
<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
            <i class="fas fa-tasks text-purple-500 text-lg" aria-hidden="true"></i>
            What We Do / Activities
            <span class="ml-2 text-xs bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full font-medium">{{ $activities->count() }}</span>
        </h2>
        <a href="{{ route('admin.about-page.activities.create') }}"
           class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition flex items-center text-sm font-medium">
            <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add Activity
        </a>
    </div>

    @if($activities->isEmpty())
    <div class="px-6 py-12 text-center text-slate-400">
        <i class="fas fa-tasks text-4xl mb-3 block" aria-hidden="true"></i>
        <p class="mb-3 text-sm">No activities yet.</p>
        <a href="{{ route('admin.about-page.activities.create') }}" class="text-brand-600 hover:underline text-sm">Add the first activity</a>
    </div>
    @else
    <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Icon</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Title &amp; Description</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Color</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Status</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Sort</th>
                <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($activities as $activity)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4">
                    <div class="w-11 h-11 bg-gradient-to-br {{ $activity->getGradientClass() }} rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm">
                        <i class="fas {{ $activity->icon }} text-white text-base" aria-hidden="true"></i>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <p class="font-semibold text-slate-800 text-base">{{ $activity->title }}</p>
                    @if($activity->description)
                    <p class="text-sm text-slate-500 mt-0.5">{{ Str::limit($activity->description, 70) }}</p>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center gap-1.5 text-sm text-slate-600 font-medium bg-slate-100 px-2.5 py-1 rounded-full">
                        <span class="w-3.5 h-3.5 rounded-full bg-gradient-to-br {{ $activity->getGradientClass() }} flex-shrink-0"></span>
                        {{ $activity->getColorLabel() }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    @if($activity->is_active)
                    <span class="bg-green-100 text-green-700 text-sm px-3 py-1 rounded-full font-medium">Active</span>
                    @else
                    <span class="bg-slate-100 text-slate-600 text-sm px-3 py-1 rounded-full font-medium">Inactive</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-slate-600 text-sm font-medium">{{ $activity->sort_order }}</td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-4">
                        <form action="{{ route('admin.about-page.activities.toggle', $activity) }}" method="POST" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="{{ $activity->is_active ? 'text-green-600 hover:text-green-800' : 'text-slate-400 hover:text-slate-600' }} text-lg"
                                    title="{{ $activity->is_active ? 'Deactivate' : 'Activate' }}">
                                <i class="fas fa-power-off" aria-hidden="true"></i>
                            </button>
                        </form>
                        <a href="{{ route('admin.about-page.activities.edit', $activity) }}"
                           class="text-blue-600 hover:text-blue-800 text-lg" title="Edit">
                            <i class="fas fa-edit" aria-hidden="true"></i>
                        </a>
                        <form action="{{ route('admin.about-page.activities.destroy', $activity) }}" method="POST" class="inline"
                              onsubmit="return confirm('Delete this activity?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-lg" title="Delete">
                                <i class="fas fa-trash" aria-hidden="true"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

{{-- ── SECTION 4: DOCUMENTS ── --}}
<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
            <i class="fas fa-file-pdf text-accent-600 text-lg" aria-hidden="true"></i>
            Important Documents
            <span class="ml-2 text-xs bg-accent-100 text-accent-700 px-2 py-0.5 rounded-full font-medium">{{ $documents->count() }}</span>
        </h2>
        <a href="{{ route('admin.about-page.documents.create') }}"
           class="bg-accent-600 hover:bg-accent-700 text-white px-4 py-2 rounded-lg transition flex items-center text-sm font-medium">
            <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add Document
        </a>
    </div>

    @if($documents->isEmpty())
    <div class="px-6 py-12 text-center text-slate-400">
        <i class="fas fa-file-pdf text-4xl mb-3 block" aria-hidden="true"></i>
        <p class="mb-3 text-sm">No documents yet.</p>
        <a href="{{ route('admin.about-page.documents.create') }}" class="text-brand-600 hover:underline text-sm">Add the first document</a>
    </div>
    @else
    <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Icon</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Title &amp; Subtitle</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">URL / File</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Color</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Status</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Sort</th>
                <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($documents as $document)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4">
                    <div class="w-11 h-11 bg-gradient-to-br {{ $document->getGradientClass() }} rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm">
                        <i class="fas {{ $document->icon }} text-white text-base" aria-hidden="true"></i>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <p class="font-semibold text-slate-800 text-base">{{ $document->title }}</p>
                    @if($document->subtitle)
                    <p class="text-sm text-slate-500 mt-0.5">{{ $document->subtitle }}</p>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @if($document->link_url)
                    <span class="text-xs text-blue-600 font-medium bg-blue-50 px-2 py-1 rounded">
                        <i class="fas fa-link mr-1" aria-hidden="true"></i>Link URL
                    </span>
                    @elseif($document->file_path)
                    <span class="text-xs text-emerald-700 font-medium bg-emerald-50 px-2 py-1 rounded">
                        <i class="fas fa-file mr-1" aria-hidden="true"></i>{{ basename($document->file_path) }}
                    </span>
                    @else
                    <span class="text-xs text-slate-400">—</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center gap-1.5 text-sm text-slate-600 font-medium bg-slate-100 px-2.5 py-1 rounded-full">
                        <span class="w-3.5 h-3.5 rounded-full bg-gradient-to-br {{ $document->getGradientClass() }} flex-shrink-0"></span>
                        {{ $document->getColorLabel() }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    @if($document->is_active)
                    <span class="bg-green-100 text-green-700 text-sm px-3 py-1 rounded-full font-medium">Active</span>
                    @else
                    <span class="bg-slate-100 text-slate-600 text-sm px-3 py-1 rounded-full font-medium">Inactive</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-slate-600 text-sm font-medium">{{ $document->sort_order }}</td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-4">
                        <form action="{{ route('admin.about-page.documents.toggle', $document) }}" method="POST" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="{{ $document->is_active ? 'text-green-600 hover:text-green-800' : 'text-slate-400 hover:text-slate-600' }} text-lg"
                                    title="{{ $document->is_active ? 'Deactivate' : 'Activate' }}">
                                <i class="fas fa-power-off" aria-hidden="true"></i>
                            </button>
                        </form>
                        <a href="{{ route('admin.about-page.documents.edit', $document) }}"
                           class="text-blue-600 hover:text-blue-800 text-lg" title="Edit">
                            <i class="fas fa-edit" aria-hidden="true"></i>
                        </a>
                        <form action="{{ route('admin.about-page.documents.destroy', $document) }}" method="POST" class="inline"
                              onsubmit="return confirm('Delete this document?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-lg" title="Delete">
                                <i class="fas fa-trash" aria-hidden="true"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

@endsection

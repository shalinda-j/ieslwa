@extends('admin.layouts.app')

@section('title', 'Committee Members')
@section('page-title', 'Committee Management')

@section('content')

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center" role="alert" aria-live="polite">
    <i class="fas fa-check-circle mr-2" aria-hidden="true"></i>
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6" role="alert">
    <p class="font-semibold mb-1"><i class="fas fa-exclamation-triangle mr-1" aria-hidden="true"></i> Please fix the following:</p>
    <ul class="list-disc list-inside text-sm">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- ── PUBLIC PAGE HEADINGS (editable section titles on /committees) ── --}}
@php
    $defaults = \App\Http\Controllers\Admin\CommitteeMemberController::HEADING_DEFAULTS;
    $headingGroups = [
        'Hero Section (top banner)' => [
            'committee_hero_badge' => ['label' => 'Badge (small label above title)', 'type' => 'text'],
            'committee_hero_title' => ['label' => 'Title', 'type' => 'text'],
            'committee_hero_subtitle' => ['label' => 'Subtitle', 'type' => 'textarea'],
        ],
        'Committee Team Photo' => [
            'committee_team_badge' => ['label' => 'Badge', 'type' => 'text'],
            'committee_team_title' => ['label' => 'Title', 'type' => 'text'],
        ],
        'Executive Committee' => [
            'committee_exec_badge' => ['label' => 'Badge', 'type' => 'text'],
            'committee_exec_title' => ['label' => 'Title', 'type' => 'text'],
            'committee_exec_subtitle' => ['label' => 'Subtitle', 'type' => 'textarea'],
        ],
        'Sub-Committees' => [
            'committee_sub_badge' => ['label' => 'Badge', 'type' => 'text'],
            'committee_sub_title' => ['label' => 'Title', 'type' => 'text'],
            'committee_sub_subtitle' => ['label' => 'Subtitle', 'type' => 'textarea'],
        ],
        'Call-to-Action (bottom banner)' => [
            'committee_cta_title' => ['label' => 'Title', 'type' => 'text'],
            'committee_cta_subtitle' => ['label' => 'Subtitle', 'type' => 'textarea'],
        ],
    ];
@endphp

<div class="bg-white rounded-xl shadow-sm border border-slate-100 mb-10 overflow-hidden" x-data="{ open: {{ $errors->any() ? 'true' : 'false' }} }">
    <button type="button" @click="open = !open"
            class="w-full flex justify-between items-center px-6 py-4 text-left hover:bg-slate-50 transition"
            :aria-expanded="open.toString()">
        <span class="text-base font-semibold text-slate-800 flex items-center gap-2">
            <i class="fas fa-heading text-amber-500 text-lg" aria-hidden="true"></i>
            Page Headings
            <span class="ml-1 text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full font-medium">Our Committees page</span>
        </span>
        <i class="fas text-slate-400" :class="open ? 'fa-chevron-up' : 'fa-chevron-down'" aria-hidden="true"></i>
    </button>

    <div x-show="open" x-cloak class="border-t border-slate-100 p-6">
        <p class="text-sm text-slate-500 mb-6">
            Edit the section titles shown on the public
            <a href="{{ route('committees.index') }}" target="_blank" class="text-brand-600 hover:underline">Our Committees</a>
            page. Members, sub-committees and the team photo are managed separately below.
        </p>

        <form action="{{ route('admin.committee.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            @foreach($headingGroups as $groupTitle => $fields)
            <fieldset>
                <legend class="text-sm font-semibold text-slate-700 mb-3 pb-1 border-b border-slate-100 w-full">{{ $groupTitle }}
                    <x-help-tip text="These fields set the headings for this section on the public Our Committees page." />
                </legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($fields as $key => $cfg)
                    @php $value = old($key, $headings[$key] ?? ($defaults[$key] ?? '')); @endphp
                    <div class="{{ $cfg['type'] === 'textarea' ? 'md:col-span-2' : '' }}">
                        <label for="{{ $key }}" class="block text-xs font-medium text-slate-600 mb-1">{{ $cfg['label'] }}</label>
                        @if($cfg['type'] === 'textarea')
                        <textarea id="{{ $key }}" name="{{ $key }}" rows="2"
                                  class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">{{ $value }}</textarea>
                        @else
                        <input type="text" id="{{ $key }}" name="{{ $key }}" value="{{ $value }}"
                               class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                        @endif
                    </div>
                    @endforeach
                </div>
            </fieldset>
            @endforeach

            {{-- Committee Team Photo image (the large landscape photo on the public page) --}}
            @php $teamImage = $headings['committee_team_image'] ?? null; @endphp
            <fieldset
                x-data="{
                    preview: null,
                    fileName: '',
                    dragging: false,
                    setFile(fileList) {
                        if (! fileList || ! fileList.length) return;
                        const f = fileList[0];
                        if (! f.type.startsWith('image/')) {
                            alert('Please choose an image file (JPG, PNG or WebP).');
                            return;
                        }
                        // Push the dropped/selected file into the real <input type=file> so it submits with the form.
                        const dt = new DataTransfer();
                        dt.items.add(f);
                        this.$refs.fileInput.files = dt.files;
                        this.preview = URL.createObjectURL(f);
                        this.fileName = f.name;
                    }
                }">
                <legend class="text-sm font-semibold text-slate-700 mb-3 pb-1 border-b border-slate-100 w-full">Committee Team Photo (image)
                    <x-help-tip text="The large group photo shown on the public Committees page. A wide landscape image works best." />
                </legend>
                <div class="flex flex-col sm:flex-row items-start gap-5">
                    <div class="w-full sm:w-64 flex-shrink-0">
                        <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50 aspect-video">
                            <img x-show="preview" :src="preview" alt="New team photo preview" class="w-full h-full object-cover">
                            <img x-show="!preview"
                                 src="{{ $teamImage ? asset('storage/' . $teamImage) : asset('storage/committee/committee 2024-25.jpg') }}"
                                 alt="Current committee team photo" class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="flex-1 w-full">
                        <span class="block text-xs font-medium text-slate-600 mb-1">Replace team photo
                            <x-help-tip text="Leave empty to keep the current photo; uploading replaces it after you click Save Headings." tone="warn" />
                        </span>

                        {{-- Drag & drop zone — click also opens the file browser --}}
                        <div role="button" tabindex="0" aria-label="Upload committee team photo: click or drag and drop an image"
                             @click="$refs.fileInput.click()"
                             @keydown.enter.prevent="$refs.fileInput.click()"
                             @keydown.space.prevent="$refs.fileInput.click()"
                             @dragover.prevent="dragging = true"
                             @dragleave.prevent="dragging = false"
                             @drop.prevent="dragging = false; setFile($event.dataTransfer.files)"
                             :class="dragging ? 'border-brand-500 bg-brand-50 ring-2 ring-brand-200' : 'border-slate-300 bg-slate-50/60 hover:bg-slate-50'"
                             class="cursor-pointer border-2 border-dashed rounded-xl px-4 py-8 text-center transition-colors focus:outline-none focus:ring-2 focus:ring-brand-400">
                            <i class="fas fa-cloud-arrow-up text-2xl text-brand-500 mb-2" aria-hidden="true"></i>
                            <p class="text-sm text-slate-600">
                                <span class="font-medium text-brand-700">Click to upload</span> or drag &amp; drop an image here
                            </p>
                            <p class="text-xs text-slate-400 mt-1">JPG, PNG or WebP. A wide landscape image works best.</p>
                            <p x-show="fileName" x-text="'Selected: ' + fileName" class="text-xs text-brand-700 font-medium mt-2" x-cloak></p>
                        </div>

                        {{-- Real file input (hidden) — keeps the existing backend contract unchanged --}}
                        <input type="file" x-ref="fileInput" id="committee_team_image" name="committee_team_image" accept="image/*"
                               class="hidden" @change="setFile($event.target.files)">

                        <p class="text-xs text-slate-400 mt-2">Leave empty to keep the current photo. The new image replaces the large team photo on the public Committees page after you click <span class="font-medium">Save Headings</span>.</p>
                    </div>
                </div>
            </fieldset>

            <div class="flex justify-end pt-2 border-t border-slate-100">
                <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white px-5 py-2 rounded-lg transition flex items-center text-sm font-medium">
                    <i class="fas fa-save mr-2" aria-hidden="true"></i> Save Headings
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── COMMITTEE MEMBERS ── --}}
<div class="flex justify-between items-center mb-5">
    <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
        <i class="fas fa-users text-brand-500 text-lg" aria-hidden="true"></i>
        Committee Members
        <span class="ml-1 text-xs bg-brand-100 text-brand-700 px-2 py-0.5 rounded-full font-medium">{{ $members->total() }}</span>
    </h2>
    <a href="{{ route('admin.committee.create') }}" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg transition flex items-center text-sm font-medium">
        <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add Member
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden mb-10">
    @if($members->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Order</th>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-20">Photo</th>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Name</th>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Role</th>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-32">Category</th>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-24">Status</th>
                    <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600 w-32">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($members as $member)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center justify-center w-8 h-8 bg-slate-100 text-slate-600 rounded-lg text-sm font-medium">
                            {{ $member->order }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($member->image)
                        <img src="{{ asset('storage/' . $member->image) }}" alt="{{ $member->name }}"
                             class="w-12 h-12 rounded-full object-cover border-2 border-slate-200">
                        @else
                        <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center">
                            <i class="fas fa-user text-slate-400" aria-hidden="true"></i>
                        </div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-800 text-base">{{ $member->name }}</p>
                        @if($member->email)
                        <p class="text-sm text-slate-500">{{ $member->email }}</p>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-slate-600 text-sm">{{ $member->role ?? '-' }}</p>
                    </td>
                    <td class="px-6 py-4">
                        @if($member->category == 'executive')
                        <span class="bg-brand-50 text-brand-700 text-xs px-2 py-1 rounded-full font-medium">Executive</span>
                        @elseif($member->category == 'council')
                        <span class="bg-purple-50 text-purple-700 text-xs px-2 py-1 rounded-full font-medium">Council</span>
                        @elseif($member->category == 'staff')
                        <span class="bg-blue-50 text-blue-700 text-xs px-2 py-1 rounded-full font-medium">Staff</span>
                        @else
                        <span class="bg-slate-100 text-slate-600 text-xs px-2 py-1 rounded-full font-medium">{{ ucfirst($member->category) }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($member->is_active)
                        <span class="bg-green-100 text-green-700 text-sm px-3 py-1 rounded-full font-medium">Active</span>
                        @else
                        <span class="bg-slate-100 text-slate-600 text-sm px-3 py-1 rounded-full font-medium">Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('admin.committee.edit', $member->id) }}" class="text-blue-600 hover:text-blue-800 text-lg" aria-label="Edit {{ $member->name }}" title="Edit">
                                <i class="fas fa-edit" aria-hidden="true"></i>
                            </a>
                            <form action="{{ route('admin.committee.destroy', $member->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this member?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-lg" aria-label="Delete {{ $member->name }}" title="Delete">
                                    <i class="fas fa-trash" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($members->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $members->links() }}
    </div>
    @endif
    @else
    <div class="px-6 py-12 text-center text-slate-400">
        <i class="fas fa-users text-4xl mb-3 block" aria-hidden="true"></i>
        <p class="mb-2">No committee members found.</p>
        <a href="{{ route('admin.committee.create') }}" class="text-brand-600 hover:underline text-sm">Add your first member</a>
    </div>
    @endif
</div>

{{-- ── SUB-COMMITTEES ── --}}
<div class="flex justify-between items-center mb-5">
    <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
        <i class="fas fa-sitemap text-emerald-500 text-lg" aria-hidden="true"></i>
        Sub-Committees
        <span class="ml-1 text-xs bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full font-medium">{{ $subCommittees->count() }}</span>
    </h2>
    <a href="{{ route('admin.sub-committees.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg transition flex items-center text-sm font-medium">
        <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add Sub-Committee
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
    @if($subCommittees->isEmpty())
    <div class="px-6 py-12 text-center text-slate-400">
        <i class="fas fa-sitemap text-4xl mb-3 block text-emerald-200" aria-hidden="true"></i>
        <p class="mb-2">No sub-committees yet.</p>
        <a href="{{ route('admin.sub-committees.create') }}" class="text-emerald-600 hover:underline text-sm">Add your first sub-committee</a>
    </div>
    @else
    <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Icon</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Name</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Chairperson</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Color</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-24">Status</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Sort</th>
                <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600 w-36">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($subCommittees as $sub)
            <tr class="hover:bg-slate-50 transition">
                {{-- Icon --}}
                <td class="px-6 py-4">
                    <div class="w-11 h-11 bg-gradient-to-br {{ $sub->getGradientClass() }} rounded-xl flex items-center justify-center shadow-sm flex-shrink-0">
                        <i class="fas {{ $sub->icon }} text-white text-base" aria-hidden="true"></i>
                    </div>
                </td>
                {{-- Name + description --}}
                <td class="px-6 py-4">
                    <p class="font-semibold text-slate-800 text-base">{{ $sub->name }}</p>
                    @if($sub->description)
                    <p class="text-sm text-slate-500 mt-0.5">{{ Str::limit($sub->description, 70) }}</p>
                    @endif
                </td>
                {{-- Chairperson --}}
                <td class="px-6 py-4">
                    @if($sub->chair_name)
                    <p class="text-sm text-slate-600 font-medium">{{ $sub->chair_name }}</p>
                    @else
                    <span class="text-slate-400 text-sm">—</span>
                    @endif
                </td>
                {{-- Color --}}
                <td class="px-6 py-4">
                    <span class="inline-flex items-center gap-1.5 text-sm text-slate-600 font-medium bg-slate-100 px-2.5 py-1 rounded-full">
                        <span class="w-3.5 h-3.5 rounded-full bg-gradient-to-br {{ $sub->getGradientClass() }} flex-shrink-0"></span>
                        {{ $sub->getColorLabel() }}
                    </span>
                </td>
                {{-- Status --}}
                <td class="px-6 py-4">
                    @if($sub->is_active)
                    <span class="bg-green-100 text-green-700 text-sm px-3 py-1 rounded-full font-medium">Active</span>
                    @else
                    <span class="bg-slate-100 text-slate-600 text-sm px-3 py-1 rounded-full font-medium">Inactive</span>
                    @endif
                </td>
                {{-- Sort --}}
                <td class="px-6 py-4 text-slate-600 text-sm font-medium">{{ $sub->sort_order }}</td>
                {{-- Actions --}}
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-4">
                        {{-- Toggle --}}
                        <form action="{{ route('admin.sub-committees.toggle', $sub->id) }}" method="POST" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="{{ $sub->is_active ? 'text-green-600 hover:text-green-800' : 'text-slate-400 hover:text-slate-600' }} text-lg"
                                    title="{{ $sub->is_active ? 'Deactivate' : 'Activate' }}">
                                <i class="fas fa-power-off" aria-hidden="true"></i>
                            </button>
                        </form>
                        {{-- Edit --}}
                        <a href="{{ route('admin.sub-committees.edit', $sub->id) }}"
                           class="text-blue-600 hover:text-blue-800 text-lg" title="Edit">
                            <i class="fas fa-edit" aria-hidden="true"></i>
                        </a>
                        {{-- Delete --}}
                        <form action="{{ route('admin.sub-committees.destroy', $sub->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Delete this sub-committee?')">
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

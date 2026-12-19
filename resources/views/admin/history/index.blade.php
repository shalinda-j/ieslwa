@extends('admin.layouts.app')

@section('title', 'Our History')
@section('page-title', 'Our History')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <p class="text-slate-600 text-sm">Manage the history timeline and value cards shown on the Our History page</p>
    <div class="flex items-center gap-3 flex-wrap">
        <a href="{{ route('about.history') }}" target="_blank"
           class="text-sm text-brand-600 hover:text-brand-800 font-medium flex items-center gap-1">
            <i class="fas fa-external-link-alt text-xs" aria-hidden="true"></i> View History Page
        </a>
        <a href="{{ route('admin.history.create', ['type' => 'value_card']) }}"
           class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg transition flex items-center text-sm font-medium">
            <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add Value Card
        </a>
        <a href="{{ route('admin.history.create', ['type' => 'timeline']) }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition flex items-center text-sm font-medium">
            <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add Timeline Item
        </a>
    </div>
</div>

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

{{-- ── TIMELINE ITEMS ── --}}
<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
            <i class="fas fa-stream text-brand-500 text-lg" aria-hidden="true"></i>
            Timeline Items
            <span class="ml-2 text-xs bg-brand-100 text-brand-700 px-2 py-0.5 rounded-full font-medium">
                {{ $timelineItems->count() }}
            </span>
        </h2>
    </div>

    @if($timelineItems->isEmpty())
    <div class="px-6 py-12 text-center text-slate-400">
        <i class="fas fa-stream text-4xl mb-3 block" aria-hidden="true"></i>
        <p class="mb-3 text-sm">No timeline items yet.</p>
        <a href="{{ route('admin.history.create', ['type' => 'timeline']) }}"
           class="text-blue-600 hover:underline text-sm">Add the first timeline item</a>
    </div>
    @else
    <div class="overflow-x-auto">
    <table class="w-full min-w-[720px]">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-12">#</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Icon</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Year</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Title</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Color</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Status</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Sort</th>
                <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($timelineItems as $item)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4 text-slate-500 text-sm">{{ $loop->iteration }}</td>
                <td class="px-6 py-4">
                    {{-- Larger circle: w-11 h-11, icon text-base --}}
                    <div class="w-11 h-11 {{ $item->getNodeColorClass() }} rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                        <i class="fas {{ $item->icon }} text-white text-base" aria-hidden="true"></i>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="text-brand-600 font-bold text-base">{{ $item->year_label ?? '—' }}</span>
                </td>
                <td class="px-6 py-4">
                    <p class="font-semibold text-slate-800 text-base">{{ $item->title }}</p>
                    @if($item->description)
                    <p class="text-sm text-slate-500 mt-0.5">{{ Str::limit($item->description, 70) }}</p>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center gap-1.5 text-sm text-slate-600 font-medium bg-slate-100 px-2.5 py-1 rounded-full">
                        <span class="w-3.5 h-3.5 rounded-full {{ $item->getNodeColorClass() }} flex-shrink-0"></span>
                        {{ $item->getColorLabel() }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    @if($item->is_active)
                    <span class="bg-green-100 text-green-700 text-sm px-3 py-1 rounded-full font-medium">Active</span>
                    @else
                    <span class="bg-slate-100 text-slate-600 text-sm px-3 py-1 rounded-full font-medium">Inactive</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-slate-600 text-sm font-medium">{{ $item->sort_order }}</td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-4">
                        {{-- Toggle status --}}
                        <form action="{{ route('admin.history.toggle', $item->id) }}" method="POST" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="{{ $item->is_active ? 'text-green-600 hover:text-green-800' : 'text-slate-400 hover:text-slate-600' }} text-lg"
                                    aria-label="{{ $item->is_active ? 'Deactivate' : 'Activate' }} {{ $item->title }}"
                                    title="{{ $item->is_active ? 'Deactivate' : 'Activate' }}">
                                <i class="fas fa-power-off" aria-hidden="true"></i>
                            </button>
                        </form>
                        {{-- Edit --}}
                        <a href="{{ route('admin.history.edit', $item->id) }}"
                           class="text-blue-600 hover:text-blue-800 text-lg"
                           aria-label="Edit {{ $item->title }}" title="Edit">
                            <i class="fas fa-edit" aria-hidden="true"></i>
                        </a>
                        {{-- Delete --}}
                        <form action="{{ route('admin.history.destroy', $item->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Delete this timeline item?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-lg"
                                    aria-label="Delete {{ $item->title }}" title="Delete">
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
    @endif
</div>

{{-- ── VALUE CARDS ── --}}
<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
            <i class="fas fa-th-large text-emerald-500 text-lg" aria-hidden="true"></i>
            Value Cards
            <span class="ml-2 text-xs bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full font-medium">
                {{ $valueCards->count() }}
            </span>
        </h2>
    </div>

    @if($valueCards->isEmpty())
    <div class="px-6 py-12 text-center text-slate-400">
        <i class="fas fa-th-large text-4xl mb-3 block" aria-hidden="true"></i>
        <p class="mb-3 text-sm">No value cards yet.</p>
        <a href="{{ route('admin.history.create', ['type' => 'value_card']) }}"
           class="text-blue-600 hover:underline text-sm">Add the first value card</a>
    </div>
    @else
    <div class="overflow-x-auto">
    <table class="w-full min-w-[640px]">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-12">#</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Icon</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Title</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Color</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Status</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Sort</th>
                <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($valueCards as $card)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4 text-slate-500 text-sm">{{ $loop->iteration }}</td>
                <td class="px-6 py-4">
                    {{-- Larger circle: w-11 h-11, icon text-base --}}
                    <div class="w-11 h-11 {{ $card->getNodeColorClass() }} rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                        <i class="fas {{ $card->icon }} text-white text-base" aria-hidden="true"></i>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <p class="font-semibold text-slate-800 text-base">{{ $card->title }}</p>
                    @if($card->description)
                    <p class="text-sm text-slate-500 mt-0.5">{{ Str::limit($card->description, 70) }}</p>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center gap-1.5 text-sm text-slate-600 font-medium bg-slate-100 px-2.5 py-1 rounded-full">
                        <span class="w-3.5 h-3.5 rounded-full {{ $card->getNodeColorClass() }} flex-shrink-0"></span>
                        {{ $card->getColorLabel() }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    @if($card->is_active)
                    <span class="bg-green-100 text-green-700 text-sm px-3 py-1 rounded-full font-medium">Active</span>
                    @else
                    <span class="bg-slate-100 text-slate-600 text-sm px-3 py-1 rounded-full font-medium">Inactive</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-slate-600 text-sm font-medium">{{ $card->sort_order }}</td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-4">
                        {{-- Toggle status --}}
                        <form action="{{ route('admin.history.toggle', $card->id) }}" method="POST" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="{{ $card->is_active ? 'text-green-600 hover:text-green-800' : 'text-slate-400 hover:text-slate-600' }} text-lg"
                                    aria-label="{{ $card->is_active ? 'Deactivate' : 'Activate' }} {{ $card->title }}"
                                    title="{{ $card->is_active ? 'Deactivate' : 'Activate' }}">
                                <i class="fas fa-power-off" aria-hidden="true"></i>
                            </button>
                        </form>
                        {{-- Edit --}}
                        <a href="{{ route('admin.history.edit', $card->id) }}"
                           class="text-blue-600 hover:text-blue-800 text-lg"
                           aria-label="Edit {{ $card->title }}" title="Edit">
                            <i class="fas fa-edit" aria-hidden="true"></i>
                        </a>
                        {{-- Delete --}}
                        <form action="{{ route('admin.history.destroy', $card->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Delete this value card?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-lg"
                                    aria-label="Delete {{ $card->title }}" title="Delete">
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
    @endif
</div>
@endsection

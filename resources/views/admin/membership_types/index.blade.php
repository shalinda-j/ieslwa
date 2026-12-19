@extends('admin.layouts.app')

@section('title', 'Membership Types')
@section('page-title', 'Membership Types')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-slate-600">Edit the benefits shown on the public Membership page for each tier.</p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Tier</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Slug</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Benefits</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Active</th>
                    <th class="px-6 py-4 text-right text-sm font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($types as $type)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4">
                        <p class="font-medium text-slate-800">{{ $type->name }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">Sort #{{ $type->sort_order }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-600 font-mono text-xs">{{ $type->slug }}</td>
                    <td class="px-6 py-4 text-slate-600 text-sm">
                        {{ is_array($type->benefits) ? count($type->benefits) : 0 }} item(s)
                    </td>
                    <td class="px-6 py-4">
                        @if($type->is_active)
                            <span class="bg-emerald-100 text-emerald-700 text-xs px-2 py-1 rounded-full">Active</span>
                        @else
                            <span class="bg-slate-200 text-slate-600 text-xs px-2 py-1 rounded-full">Hidden</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.membership-types.edit', $type->id) }}"
                           aria-label="Edit {{ $type->name }}"
                           class="inline-flex items-center justify-center w-8 h-8 text-brand-600 hover:bg-brand-50 rounded-lg focus-visible:ring-2 focus-visible:ring-brand-500 focus:outline-none transition-colors">
                            <i class="fas fa-edit" aria-hidden="true"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                        <i class="fas fa-id-card text-4xl mb-3 block"></i>
                        No membership types defined yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

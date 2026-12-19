@extends('admin.layouts.app')

@section('title', 'Carousel')
@section('page-title', 'Carousel Management')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-slate-600">Manage the homepage carousel slides</p>
    <a href="{{ route('admin.carousel.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition flex items-center">
        <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add Slide
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Image</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Title</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Status</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Order</th>
                <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($slides ?? [] as $slide)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4">
                    <img src="{{ asset('storage/' . $slide->image_path) }}" class="w-24 h-14 object-cover rounded-lg" alt="{{ $slide->title ?? 'Carousel slide' }}">
                </td>
                <td class="px-6 py-4">
                    <p class="font-medium text-slate-800">{{ $slide->title }}</p>
                    <p class="text-sm text-slate-500">{{ Str::limit($slide->subtitle, 40) }}</p>
                </td>
                <td class="px-6 py-4">
                    @if($slide->is_active)
                    <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Active</span>
                    @else
                    <span class="bg-slate-100 text-slate-600 text-xs px-2 py-1 rounded-full">Inactive</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-slate-600">{{ $slide->order }}</td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.carousel.edit', $slide->id) }}" class="text-blue-600 hover:text-blue-800 mr-3" aria-label="Edit {{ $slide->title ?? 'slide' }}">
                        <i class="fas fa-edit" aria-hidden="true"></i>
                    </a>
                    <form action="{{ route('admin.carousel.destroy', $slide->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this slide?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800" aria-label="Delete {{ $slide->title ?? 'slide' }}">
                            <i class="fas fa-trash" aria-hidden="true"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                    <i class="fas fa-images text-4xl mb-3 block" aria-hidden="true"></i>
                    No carousel slides yet. <a href="{{ route('admin.carousel.create') }}" class="text-blue-600 hover:underline">Add your first slide</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
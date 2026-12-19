@extends('admin.layouts.app')

@section('title', 'FAQs')
@section('page-title', 'FAQ Management')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <p class="text-slate-600">Manage frequently asked questions displayed on the website</p>
    </div>
    <a href="{{ route('admin.faqs.create') }}" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg transition flex items-center">
        <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add FAQ
    </a>
</div>

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center" role="alert" aria-live="polite">
    <i class="fas fa-check-circle mr-2" aria-hidden="true"></i>
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
    @if($faqs->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-16">Order</th>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Question</th>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Answer</th>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-32">Category</th>
                    <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600 w-24">Status</th>
                    <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600 w-32">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($faqs as $faq)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center justify-center w-8 h-8 bg-slate-100 text-slate-600 rounded-lg text-sm font-medium">
                            {{ $faq->order }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-medium text-slate-800">{{ Str::limit($faq->question, 60) }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-slate-500 text-sm">{{ Str::limit(strip_tags($faq->answer), 80) }}</p>
                    </td>
                    <td class="px-6 py-4">
                        @if($faq->category)
                        <span class="bg-slate-100 text-slate-600 text-xs px-2 py-1 rounded-full">{{ $faq->category }}</span>
                        @else
                        <span class="text-slate-400 text-sm">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($faq->is_active)
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Active</span>
                        @else
                        <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded-full">Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.faqs.edit', $faq) }}" class="text-blue-600 hover:text-blue-800 mr-3" aria-label="Edit FAQ: {{ $faq->question }}" title="Edit">
                            <i class="fas fa-edit" aria-hidden="true"></i>
                        </a>
                        <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" class="inline" onsubmit="return confirm('Delete this FAQ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800" aria-label="Delete FAQ: {{ $faq->question }}" title="Delete">
                                <i class="fas fa-trash" aria-hidden="true"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="px-6 py-12 text-center text-slate-400">
        <i class="fas fa-question-circle text-4xl mb-3 block" aria-hidden="true"></i>
        <p>No FAQs found.</p>
        <a href="{{ route('admin.faqs.create') }}" class="text-brand-600 hover:underline mt-2 inline-block">Add your first FAQ</a>
    </div>
    @endif
</div>
@endsection
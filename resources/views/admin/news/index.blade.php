@extends('admin.layouts.app')

@section('title', 'News')
@section('page-title', 'News Management')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-slate-600">Manage news articles and publications</p>
    <a href="{{ route('admin.news.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition flex items-center">
        <i class="fas fa-plus mr-2" aria-hidden="true"></i> Write Article
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Article</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Category</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Status</th>
                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Published</th>
                <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($news ?? [] as $article)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4">
                    <div class="flex items-center space-x-3">
                        @if($article->featured_image)
                        <img src="{{ asset('storage/' . $article->featured_image) }}" class="w-12 h-12 object-cover rounded-lg" alt="{{ $article->title }} thumbnail">
                        @else
                        <div class="w-12 h-12 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400" role="img" aria-label="No image available">
                            <i class="fas fa-newspaper" aria-hidden="true"></i>
                        </div>
                        @endif
                        <div>
                            <p class="font-medium text-slate-800">{{ Str::limit($article->title, 50) }}</p>
                            <p class="text-sm text-slate-500">{{ $article->views ?? 0 }} views</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-slate-600">{{ $article->category->name ?? 'Uncategorized' }}</td>
                <td class="px-6 py-4">
                    @if($article->status === 'published')
                    <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Published</span>
                    @else
                    <span class="bg-amber-100 text-amber-700 text-xs px-2 py-1 rounded-full">Draft</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-slate-600 text-sm">{{ $article->published_at?->format('M d, Y') ?? '-' }}</td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.news.edit', $article->id) }}" class="text-blue-600 hover:text-blue-800 mr-3" aria-label="Edit {{ $article->title }}">
                        <i class="fas fa-edit" aria-hidden="true"></i>
                    </a>
                    <form action="{{ route('admin.news.destroy', $article->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this article?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800" aria-label="Delete {{ $article->title }}">
                            <i class="fas fa-trash" aria-hidden="true"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                    <i class="fas fa-newspaper text-4xl mb-3 block" aria-hidden="true"></i>
                    No news articles yet. <a href="{{ route('admin.news.create') }}" class="text-blue-600 hover:underline">Write your first article</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

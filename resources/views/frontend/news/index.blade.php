@extends('frontend.layouts.app')

@section('title', 'News & Updates - IESL WA')

@section('content')
<section class="relative py-20 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="container-custom relative z-10">
        <div class="text-center text-white">
            <h1 class="text-4xl md:text-5xl font-display font-bold mt-2 mb-4">News & Updates</h1>
            <p class="text-xl text-white/80 max-w-3xl mx-auto">Stay informed with the latest from IESL WA</p>
        </div>
    </div>
</section>

<section class="bg-white border-b border-gray-100 py-6" aria-label="News filters">
    <div class="container-custom">
        <form action="{{ route('news.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 justify-between items-center">
            <div class="flex flex-wrap gap-2">
                <label for="news-category" class="sr-only">Filter by category</label>
                <select id="news-category" name="category" aria-label="Filter news by category" class="px-4 py-2 rounded-lg border border-gray-200 bg-white text-gray-700 focus:ring-2 focus:ring-brand-500">
                    <option value="all">All Categories</option>
                    @foreach($categories ?? [] as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <label for="news-search" class="sr-only">Search news articles</label>
                <input id="news-search" type="search" name="search" value="{{ request('search') }}" placeholder="Search articles..." aria-label="Search news articles" class="px-4 py-2 rounded-lg border border-gray-200 bg-white text-gray-700 focus:ring-2 focus:ring-brand-500">
                <button type="submit" class="btn btn-primary" aria-label="Apply search filter">Search</button>
            </div>
        </form>
        <div aria-live="polite" aria-atomic="true" class="mt-4 text-sm text-gray-500">
            <span id="results-count">Showing {{ ($news ?? collect())->count() }} articles</span>
        </div>
    </div>
</section>

<section class="section bg-gradient-to-br from-gray-50 to-white">
    <div class="container-custom">
        @if(($news ?? collect())->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($news as $article)
            <div class="card hover-lift group">
                @if($article->featured_image)
                <div class="relative overflow-hidden h-48">
                    <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
                @endif
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <i class="fas fa-clock mr-2 text-brand-500"></i>
                        {{ $article->published_at ? $article->published_at->format('M d, Y') : 'Draft' }}
                    </div>
                    <h3 class="font-display font-bold text-xl mb-3 group-hover:text-brand-600 transition-colors">{{ $article->title }}</h3>
                    <p class="text-gray-600 mb-4 line-clamp-3">{{ Str::limit($article->summary, 120) }}</p>
                    <a href="{{ route('news.show', $article->slug) }}" class="text-brand-600 font-semibold">Read More <i class="fas fa-arrow-right ml-2"></i></a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-12">{{ $news->withQueryString()->links() }}</div>
        @else
        <div class="text-center py-16" role="status" aria-label="No news articles found">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4" aria-hidden="true">
                <i class="fas fa-newspaper text-3xl text-gray-300"></i>
            </div>
            <h3 class="font-display font-bold text-2xl text-gray-700">No Updates Available</h3>
            <p class="text-gray-500 mb-4">No articles match your search criteria. Try selecting "All Categories" or check back later.</p>
            <a href="{{ route('news.index') }}" class="btn btn-outline">View All Articles</a>
        </div>
        @endif
    </div>
</section>

@endsection

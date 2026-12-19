<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display the news listing page
     */
    public function index(Request $request)
    {
        $query = News::with('category')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->orderBy('id', 'desc');

        // Filter by category
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category_id', $request->category);
        }

        // Search by title
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->search.'%')
                    ->orWhere('summary', 'like', '%'.$request->search.'%');
            });
        }

        $news = $query->paginate(9);

        // Get categories for filter
        $categories = NewsCategory::orderBy('name')->get();

        return view('frontend.news.index', compact('news', 'categories'));
    }

    /**
     * Display a single news article with SEO schema
     */
    public function show($slug)
    {
        $article = News::with('category', 'author')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Increment views
        $article->incrementViews();

        // Prepare Article schema data for GEO/AEO optimization
        $articleSchemaData = [
            'schema_type' => 'NewsArticle',
            'title' => $article->title,
            'description' => $article->summary ?? '',
            'image' => $article->featured_image ? asset('storage/'.$article->featured_image) : asset('images/og-default.jpg'),
            'published_at' => $article->published_at ? $article->published_at->toIso8601String() : $article->created_at->toIso8601String(),
            'updated_at' => $article->updated_at->toIso8601String(),
            'category' => $article->category?->name ?? 'News',
        ];

        // Get related news from same category
        $relatedNews = News::with('category')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('id', '!=', $article->id)
            ->where('category_id', $article->category_id)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        // Get recent news
        $recentNews = News::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('id', '!=', $article->id)
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        return view('frontend.news.show', compact('article', 'relatedNews', 'recentNews', 'articleSchemaData'));
    }
}

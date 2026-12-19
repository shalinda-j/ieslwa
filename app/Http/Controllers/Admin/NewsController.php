<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Display a listing of news articles.
     */
    public function index()
    {
        $news = News::with('category')
            ->latest()
            ->paginate(15);

        return view('admin.news.index', compact('news'));
    }

    /**
     * Show the form for creating a new article.
     */
    public function create()
    {
        $categories = NewsCategory::orderBy('name')->get();

        return view('admin.news.create', compact('categories'));
    }

    /**
     * Store a newly created article.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string|max:500',
            'content' => 'required|string',
            'category_id' => 'nullable|exists:news_categories,id',
            'featured_image' => 'nullable|image|max:1048576',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
        ]);

        // Generate a guaranteed-unique slug (replaces fragile time()-suffix that races)
        $validated['slug'] = $this->uniqueSlug($validated['title']);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('news', 'public');
        }

        // Set published date if publishing
        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        // Set author
        $validated['author_id'] = \App\Support\AdminActor::id();

        News::create($validated);

        \Illuminate\Support\Facades\Cache::forget('latest_news');

        return redirect()->route('admin.news.index')
            ->with('success', 'News article created successfully!');
    }

    /**
     * Slug that is unique across the news table.
     */
    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'article';
        $slug = $base;
        $i = 1;
        while (News::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $i++;
            $slug = $base.'-'.$i;
        }

        return $slug;
    }

    public function show(News $news)
    {
        return redirect()->route('admin.news.edit', $news);
    }

    /**
     * Show the form for editing an article.
     */
    public function edit(News $news)
    {
        $categories = NewsCategory::orderBy('name')->get();

        return view('admin.news.edit', compact('news', 'categories'));
    }

    /**
     * Update the specified article.
     */
    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string|max:500',
            'content' => 'required|string',
            'category_id' => 'nullable|exists:news_categories,id',
            'featured_image' => 'nullable|image|max:1048576',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($news->featured_image) {
                Storage::disk('public')->delete($news->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('news', 'public');
        }

        // Set published date if publishing for first time, or use provided date
        if ($validated['status'] === 'published') {
            if ($request->filled('published_at')) {
                $validated['published_at'] = $request->published_at;
            } elseif ($news->status !== 'published') {
                $validated['published_at'] = now();
            }
        }

        $news->update($validated);

        \Illuminate\Support\Facades\Cache::forget('latest_news');

        return redirect()->route('admin.news.index')
            ->with('success', 'News article updated successfully!');
    }

    /**
     * Remove the specified article.
     */
    public function destroy(News $news)
    {
        // Delete featured image
        if ($news->featured_image) {
            Storage::disk('public')->delete($news->featured_image);
        }

        $news->update(['slug' => Str::limit($news->slug, 220, '').'-deleted-'.$news->id]);
        $news->delete();

        \Illuminate\Support\Facades\Cache::forget('latest_news');

        return redirect()->route('admin.news.index')
            ->with('success', 'News article deleted successfully!');
    }
}

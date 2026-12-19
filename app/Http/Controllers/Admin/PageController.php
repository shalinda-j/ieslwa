<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::orderBy('sort_order', 'asc')->get();

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        $parentPages = Page::whereNull('parent_id')->get();

        return view('admin.pages.create', compact('parentPages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug',
            'parent_id' => 'nullable|exists:pages,id',
            'content' => 'nullable|string',
            'excerpt' => 'nullable|string|max:500',
            'template' => 'nullable|string|max:50',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'status' => 'required|in:draft,published',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = $this->uniqueSlug($validated['title']);
        }

        $validated['sort_order'] = $validated['sort_order'] ?? Page::max('sort_order') + 1;
        $validated['created_by'] = \App\Support\AdminActor::id();
        $validated['updated_by'] = \App\Support\AdminActor::id();

        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        Page::create($validated);

        // Clear published pages cache
        Cache::forget('published_pages_status');

        return redirect()->route('admin.pages.index')->with('success', 'Page created successfully!');
    }

    public function show(Page $page)
    {
        return redirect()->route('admin.pages.edit', $page);
    }

    public function edit(Page $page)
    {
        $parentPages = Page::whereNull('parent_id')->where('id', '!=', $page->id)->get();

        return view('admin.pages.edit', compact('page', 'parentPages'));
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug,'.$page->id,
            'parent_id' => 'nullable|exists:pages,id',
            'content' => 'nullable|string',
            'excerpt' => 'nullable|string|max:500',
            'template' => 'nullable|string|max:50',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'status' => 'required|in:draft,published',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = $this->uniqueSlug($validated['title'], $page->id);
        }

        $validated['updated_by'] = \App\Support\AdminActor::id();

        if ($validated['status'] === 'published' && ! $page->published_at) {
            $validated['published_at'] = now();
        }

        $page->update($validated);

        // Clear published pages cache
        Cache::forget('published_pages_status');

        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully!');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'page';
        $slug = $base;
        $i = 1;
        while (Page::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $i++;
            $slug = $base.'-'.$i;
        }

        return $slug;
    }

    public function destroy(Page $page)
    {
        $page->update(['slug' => Str::limit($page->slug, 220, '').'-deleted-'.$page->id]);
        $page->delete();

        // Clear published pages cache
        Cache::forget('published_pages_status');

        return redirect()->route('admin.pages.index')->with('success', 'Page deleted successfully!');
    }
}

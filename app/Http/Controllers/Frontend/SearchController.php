<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\News;
use App\Models\Newsletter;
use App\Models\Page;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    private const MAX_PER_GROUP = 8;

    private const MIN_QUERY_LENGTH = 2;

    public function index(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        $hasQuery = mb_strlen($q) >= self::MIN_QUERY_LENGTH;

        $results = [
            'events' => collect(),
            'news' => collect(),
            'newsletters' => collect(),
            'announcements' => collect(),
            'pages' => collect(),
        ];
        $total = 0;

        if ($hasQuery) {
            $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $q).'%';

            $results['events'] = Event::where('status', 'published')
                ->where(function ($qb) use ($like) {
                    $qb->where('title', 'like', $like)
                        ->orWhere('description', 'like', $like)
                        ->orWhere('venue', 'like', $like);
                })
                ->orderByDesc('start_date')
                ->limit(self::MAX_PER_GROUP)
                ->get();

            $results['news'] = News::where('status', 'published')
                ->whereNotNull('published_at')
                ->where(function ($qb) use ($like) {
                    $qb->where('title', 'like', $like)
                        ->orWhere('summary', 'like', $like)
                        ->orWhere('content', 'like', $like);
                })
                ->orderByDesc('published_at')
                ->limit(self::MAX_PER_GROUP)
                ->get();

            $results['newsletters'] = Newsletter::where('is_active', true)
                ->where(function ($qb) use ($like) {
                    $qb->where('title', 'like', $like)
                        ->orWhere('description', 'like', $like);
                })
                ->orderByDesc('year')
                ->orderByDesc('published_date')
                ->limit(self::MAX_PER_GROUP)
                ->get();

            $results['announcements'] = Announcement::where('is_active', true)
                ->where(function ($qb) use ($like) {
                    $qb->where('title', 'like', $like)
                        ->orWhere('content', 'like', $like);
                })
                ->orderByDesc('created_at')
                ->limit(self::MAX_PER_GROUP)
                ->get();

            $results['pages'] = Page::where('status', 'published')
                ->where(function ($qb) use ($like) {
                    $qb->where('title', 'like', $like)
                        ->orWhere('content', 'like', $like)
                        ->orWhere('excerpt', 'like', $like);
                })
                ->orderBy('title')
                ->limit(self::MAX_PER_GROUP)
                ->get();

            $total = collect($results)->sum(fn ($c) => $c->count());
        }

        return view('frontend.search.index', [
            'q' => $q,
            'hasQuery' => $hasQuery,
            'results' => $results,
            'total' => $total,
            'minLength' => self::MIN_QUERY_LENGTH,
        ]);
    }
}

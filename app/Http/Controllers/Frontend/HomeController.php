<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Carousel;
use App\Models\Event;
use App\Models\Member;
use App\Models\News;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        // Get active carousel slides (cache for 1 hour)
        $carouselSlides = Cache::remember('carousel_slides', 3600, function () {
            return Carousel::active()->ordered()->get();
        });

        // Get total members count (cache for 10 minutes)
        $totalMembers = Cache::remember('members_count', 600, function () {
            return Member::where('status', 'approved')->count();
        });

        // Get total events count (cache for 10 minutes)
        $totalEvents = Cache::remember('events_count', 600, function () {
            return Event::count();
        });

        // Get upcoming events (cache for 5 minutes, with eager loading for category)
        $upcomingEvents = Cache::remember('upcoming_events', 300, function () {
            return Event::with(['category'])
                ->where('start_date', '>=', now())
                ->where('status', 'published')
                ->orderBy('start_date', 'asc')
                ->take(3)
                ->get();
        });

        // Get latest news (cache for 5 minutes, with eager loading for category)
        $latestNews = Cache::remember('latest_news', 300, function () {
            return News::with(['category'])
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->orderBy('published_at', 'desc')
                ->take(3)
                ->get();
        });

        // Get active homepage announcements (cache for 5 minutes).
        // Cache key varies by audience so members and public visitors see the right set.
        $isMember = auth()->check() && auth()->user()->hasRole('Member');
        $cacheKey = $isMember ? 'home_announcements_member' : 'home_announcements_public';
        $announcements = Cache::remember($cacheKey, 300, function () use ($isMember) {
            return Announcement::with('event')
                ->active()
                ->homepage()
                ->forAudience($isMember)
                ->orderBy('priority', 'desc')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        });

        return view('frontend.home', compact(
            'carouselSlides',
            'totalMembers',
            'totalEvents',
            'upcomingEvents',
            'latestNews',
            'announcements'
        ));
    }
}

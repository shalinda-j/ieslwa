<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use App\Models\Member;
use App\Models\News;

class DashboardController extends Controller
{
    /**
     * Display the unified admin dashboard.
     */
    public function index()
    {
        // Authorization check - only Admin/Super Admin can access
        if (! auth()->user()?->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin'])) {
            abort(403, 'Unauthorized access to admin dashboard.');
        }

        // Dashboard Stats — `new_members` is the count for THIS month of THIS year
        // (the previous whereMonth-only query was returning the same month across
        // every year, inflating the number).
        $stats = [
            'members' => Member::count(),
            'new_members' => Member::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count(),
            'events' => Event::where('start_date', '>=', now())->count(),
            'news' => News::where('status', 'published')->count(),
            'gallery' => GalleryImage::count(),
            'albums' => GalleryAlbum::count(),
        ];

        // Pending Member Approvals
        $pendingMembers = Member::where('status', 'pending')
            ->with('membershipType')
            ->take(5)
            ->get();

        // Upcoming Events
        $upcomingEvents = Event::where('start_date', '>=', now())
            ->orderBy('start_date')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingMembers', 'upcomingEvents'));
    }
}

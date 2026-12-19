<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class AnnouncementController extends Controller
{
    private function authorizeAdmin(): void
    {
        if (! auth()->user()?->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin'])) {
            abort(403, 'Unauthorized access.');
        }
    }

    private function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'announcement_type' => 'required|in:general,urgent,event,membership',
            'priority' => 'required|in:low,medium,high',
            'event_id' => 'nullable|integer|exists:events,id',
            'news_id' => 'nullable|integer|exists:news,id',
            'link_url' => 'nullable|string|max:500|url',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'boolean',
            'show_on_homepage' => 'boolean',
            'target_audience' => 'required|in:all,members,public',
        ];
    }

    private function eventOptions()
    {
        return Event::where('status', 'published')
            ->orderBy('start_date', 'desc')
            ->get(['id', 'title', 'start_date']);
    }

    private function newsOptions()
    {
        return News::where('status', 'published')
            ->whereNotNull('published_at')
            ->orderBy('published_at', 'desc')
            ->get(['id', 'title', 'published_at']);
    }

    private function clearCaches(): void
    {
        Cache::forget('home_announcements');
        Cache::forget('home_announcements_public');
        Cache::forget('home_announcements_member');
    }

    public function index()
    {
        $this->authorizeAdmin();
        $announcements = Announcement::with(['event', 'news'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        $events = $this->eventOptions();
        $newsItems = $this->newsOptions();

        return view('admin.announcements.create', compact('events', 'newsItems'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();
        $validated = $request->validate($this->rules());

        $validated['is_active'] = $request->has('is_active');
        $validated['show_on_homepage'] = $request->has('show_on_homepage');
        $validated['created_by'] = \App\Support\AdminActor::id();

        Announcement::create($validated);
        $this->clearCaches();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement created successfully.');
    }

    public function show(Announcement $announcement)
    {
        $this->authorizeAdmin();

        return redirect()->route('admin.announcements.edit', $announcement);
    }

    public function edit(Announcement $announcement)
    {
        $this->authorizeAdmin();
        $events = $this->eventOptions();
        $newsItems = $this->newsOptions();

        return view('admin.announcements.edit', compact('announcement', 'events', 'newsItems'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $this->authorizeAdmin();
        $validated = $request->validate($this->rules());

        $validated['is_active'] = $request->has('is_active');
        $validated['show_on_homepage'] = $request->has('show_on_homepage');

        $announcement->update($validated);
        $this->clearCaches();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement)
    {
        $this->authorizeAdmin();
        $announcement->delete();
        $this->clearCaches();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement deleted successfully.');
    }

    public function toggleStatus(Announcement $announcement)
    {
        $this->authorizeAdmin();
        $announcement->update(['is_active' => ! $announcement->is_active]);
        $this->clearCaches();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement status updated.');
    }
}

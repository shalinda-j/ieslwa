<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of events.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Event::class);
        $query = Event::with(['category', 'creator']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by event type
        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Search
        if ($request->filled('search')) {
            // Escape special LIKE wildcard characters to prevent injection
            $search = str_replace(['%', '_'], ['\%', '\_'], $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $events = $query->latest()->paginate(20);
        $categories = EventCategory::active()->get();

        return view('admin.events.index', compact('events', 'categories'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        $this->authorize('create', Event::class);
        $categories = EventCategory::active()->get();

        return view('admin.events.create', compact('categories'));
    }

    /**
     * Store a newly created event.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Event::class);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_type' => 'required|in:webinar,seminar,workshop,conference,cpd_course,other',
            'category_id' => 'nullable|exists:event_categories,id',
            'venue' => 'nullable|string|max:255',
            'venue_type' => 'required|in:physical,online,hybrid',
            'online_link' => 'nullable|url|max:500',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'registration_deadline' => 'nullable|date',
            'max_participants' => 'nullable|integer|min:1',
            'registration_fee' => 'nullable|numeric|min:0',
            'member_fee' => 'nullable|numeric|min:0',
            'featured_image' => 'nullable|image',
            'status' => 'required|in:draft,published,cancelled,completed',
            'is_featured' => 'boolean',
            'cpd_points' => 'nullable|numeric|min:0',
            'organizer' => 'nullable|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
        ]);

        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated['created_by'] = \App\Support\AdminActor::id();
        // Checkboxes send nothing when unchecked — normalise to an explicit boolean.
        $validated['is_featured'] = $request->boolean('is_featured');

        // Handle image upload
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('events', 'public');
        }

        $event = Event::create($validated);

        $this->syncFeaturedAnnouncement($event);

        Cache::forget('upcoming_events');
        Cache::forget('events_count');

        return redirect()->route('admin.events.index')
            ->with('success', 'Event created successfully.');
    }

    /**
     * Build a slug for an event title that is unique across the events table.
     * Appends -2, -3, ... if the base slug collides. $ignoreId lets update()
     * keep its own slug without bumping the suffix.
     */
    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'event';
        $slug = $base;
        $i = 1;
        while (Event::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $i++;
            $slug = $base.'-'.$i;
        }

        return $slug;
    }

    /**
     * Display the specified event.
     */
    public function show(Event $event)
    {
        $this->authorize('view', $event);

        $event->load(['category', 'creator', 'registrations']);

        return view('admin.events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Event $event)
    {
        $this->authorize('update', $event);
        $categories = EventCategory::active()->get();

        return view('admin.events.edit', compact('event', 'categories'));
    }

    /**
     * Update the specified event.
     */
    public function update(Request $request, Event $event)
    {
        $this->authorize('update', $event);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_type' => 'required|in:webinar,seminar,workshop,conference,cpd_course,other',
            'category_id' => 'nullable|exists:event_categories,id',
            'venue' => 'nullable|string|max:255',
            'venue_type' => 'required|in:physical,online,hybrid',
            'online_link' => 'nullable|url|max:500',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'registration_deadline' => 'nullable|date',
            'max_participants' => 'nullable|integer|min:1',
            'registration_fee' => 'nullable|numeric|min:0',
            'member_fee' => 'nullable|numeric|min:0',
            'featured_image' => 'nullable|image',
            'status' => 'required|in:draft,published,cancelled,completed',
            'is_featured' => 'boolean',
            'cpd_points' => 'nullable|numeric|min:0',
            'organizer' => 'nullable|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
        ]);

        $validated['slug'] = $this->uniqueSlug($validated['title'], $event->id);
        // Checkboxes send nothing when unchecked — normalise to an explicit boolean
        // so unfeaturing on edit actually clears the flag.
        $validated['is_featured'] = $request->boolean('is_featured');

        // Handle image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($event->featured_image) {
                Storage::disk('public')->delete($event->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('events', 'public');
        }

        $event->update($validated);

        $this->syncFeaturedAnnouncement($event);

        Cache::forget('upcoming_events');
        Cache::forget('events_count');

        return redirect()->route('admin.events.index')
            ->with('success', 'Event updated successfully.');
    }

    /**
     * Remove the specified event.
     */
    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);
        // Delete image
        if ($event->featured_image) {
            Storage::disk('public')->delete($event->featured_image);
        }

        // Remove the auto-generated homepage announcement linked to this event.
        Announcement::where('event_id', $event->id)->delete();

        $event->update(['slug' => Str::limit($event->slug, 220, '').'-deleted-'.$event->id]);
        $event->delete();

        Cache::forget('upcoming_events');
        Cache::forget('events_count');
        $this->clearAnnouncementCaches();

        return redirect()->route('admin.events.index')
            ->with('success', 'Event deleted successfully.');
    }

    /**
     * Keep a homepage announcement in sync with an event's "Feature this event
     * (Display on Home Page)" flag. Featuring an event surfaces it in the home
     * page "Latest Announcements" feed (which is driven by the Announcement
     * model); unfeaturing it hides that entry again without destroying data.
     */
    private function syncFeaturedAnnouncement(Event $event): void
    {
        $announcement = Announcement::where('event_id', $event->id)->first();

        if ($event->is_featured && $event->status === 'published') {
            $content = $event->description
                ? Str::limit(trim(strip_tags($event->description)), 200)
                : 'Join us for '.$event->title.'.';

            $data = [
                'title' => $event->title,
                'content' => $content,
                'announcement_type' => 'event',
                'priority' => 'medium',
                'event_id' => $event->id,
                'show_on_homepage' => true,
                'is_active' => true,
                'target_audience' => 'all',
                'start_date' => null,
                'end_date' => null,
            ];

            if ($announcement) {
                $announcement->update($data);
            } else {
                $data['created_by'] = \App\Support\AdminActor::id();
                Announcement::create($data);
            }
        } elseif ($announcement) {
            // No longer featured — stop showing it without deleting the row.
            $announcement->update([
                'show_on_homepage' => false,
                'is_active' => false,
            ]);
        }

        $this->clearAnnouncementCaches();
    }

    /**
     * Forget the audience-scoped homepage announcement caches so the feed
     * reflects featured-event changes immediately.
     */
    private function clearAnnouncementCaches(): void
    {
        Cache::forget('home_announcements');
        Cache::forget('home_announcements_public');
        Cache::forget('home_announcements_member');
    }
}

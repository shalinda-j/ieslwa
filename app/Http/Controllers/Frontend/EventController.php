<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display the events listing page
     */
    public function index(Request $request)
    {
        $timeframe = $request->get('timeframe', 'upcoming');

        $query = Event::where('status', 'published');

        if ($timeframe === 'upcoming') {
            $query->where('start_date', '>=', today())
                ->orderBy('start_date', 'asc');
        } elseif ($timeframe === 'now') {
            // Happening now / ongoing today
            $query->where('start_date', '<=', today())
                ->where(function ($q) {
                    $q->where('end_date', '>=', today())
                        ->orWhere(function ($sq) {
                            $sq->whereNull('end_date')
                                ->where('start_date', today());
                        });
                })
                ->orderBy('start_date', 'asc');
        } elseif ($timeframe === 'past') {
            // Past events
            $query->where(function ($q) {
                $q->where('end_date', '<', today())
                    ->orWhere(function ($sq) {
                        $sq->whereNull('end_date')
                            ->where('start_date', '<', today());
                    });
            })
                ->orderBy('start_date', 'desc');
        } else {
            // 'all' or fallback
            $query->orderBy('start_date', 'desc');
        }

        // Filter by category
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category_id', $request->category);
        }

        // Filter by event type (retained as fallback)
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('event_type', $request->type);
        }

        // Search by title
        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }

        $events = $query->paginate(9);

        // Get categories for filter dropdown
        $categories = \App\Models\EventCategory::active()->get();

        // Get past events for archive (only if timeframe is not 'past')
        $pastEvents = collect();
        if ($timeframe !== 'past') {
            $pastEvents = Event::where('status', 'published')
                ->where(function ($q) {
                    $q->where('end_date', '<', today())
                        ->orWhere(function ($sq) {
                            $sq->whereNull('end_date')
                                ->where('start_date', '<', today());
                        });
                })
                ->orderBy('start_date', 'desc')
                ->take(6)
                ->get();
        }

        return view('frontend.events.index', compact('events', 'pastEvents', 'categories'));
    }

    /**
     * Display a single event with SEO schema
     */
    public function show($slug)
    {
        $event = Event::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Build ISO8601 start/end that include the actual time-of-day when set
        // (start_date/end_date are date-only; the time lives in start_time/end_time).
        $schemaStart = $event->start_date->copy();
        if ($event->start_time) {
            $schemaStart->setTimeFromTimeString($event->start_time);
        }
        $schemaEnd = ($event->end_date ?: $event->start_date)->copy();
        if ($event->end_time) {
            $schemaEnd->setTimeFromTimeString($event->end_time);
        } elseif ($event->start_time) {
            $schemaEnd->setTimeFromTimeString($event->start_time);
        }

        // Prepare Event schema data for GEO/AEO optimization
        $eventSchemaData = [
            'name' => $event->title,
            'description' => \Illuminate\Support\Str::limit(strip_tags((string) $event->description), 300),
            'start_date' => $schemaStart->toIso8601String(),
            'end_date' => $schemaEnd->toIso8601String(),
            'venue' => $event->venue ?? '',
            'venue_address' => '',
            'city' => 'Perth',
            'region' => 'WA',
            'price' => $event->registration_fee ?? $event->member_fee ?? 0,
            'offers_available' => $event->is_registration_open,
            'image' => $event->featured_image ? asset('storage/'.$event->featured_image) : asset('images/og-default.jpg'),
            'is_virtual' => in_array($event->venue_type, ['online', 'virtual'], true),
        ];

        // Get related events
        $relatedEvents = Event::where('status', 'published')
            ->where('id', '!=', $event->id)
            ->where('event_type', $event->event_type)
            ->where('start_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->take(3)
            ->get();

        return view('frontend.events.show', compact('event', 'relatedEvents', 'eventSchemaData'));
    }
}

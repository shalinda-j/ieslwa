<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function show(Announcement $announcement)
    {
        if (! $announcement->is_active) {
            abort(404);
        }

        if ($announcement->start_date && $announcement->start_date->isFuture()) {
            abort(404);
        }
        if ($announcement->end_date && $announcement->end_date->isPast()) {
            abort(404);
        }

        $isMember = Auth::check() && Auth::user()->hasRole('Member');
        $allowed = match ($announcement->target_audience) {
            'members' => $isMember,
            'public' => ! $isMember,
            default => true,
        };
        if (! $allowed) {
            abort(404);
        }

        if ($announcement->event_id) {
            $announcement->loadMissing('event');
            if ($announcement->event && $announcement->event->status === 'published' && $announcement->event->slug) {
                return redirect()->route('events.show', $announcement->event->slug);
            }
        }

        return view('frontend.announcements.show', compact('announcement'));
    }
}

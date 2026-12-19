<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function index(Request $request)
    {
        // Year → count map (used by the view to show per-year badges in the year strip).
        $yearCounts = Newsletter::active()
            ->selectRaw('year, COUNT(*) AS n')
            ->groupBy('year')
            ->orderByDesc('year')
            ->pluck('n', 'year')
            ->map(fn ($n) => (int) $n);

        $availableYears = $yearCounts->keys()
            ->map(fn ($y) => (int) $y)
            ->values();

        $selectedYear = (int) $request->input('year', $availableYears->first() ?? now()->year);

        $newsletters = Newsletter::active()
            ->where('year', $selectedYear)
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->get();

        return view('frontend.newsletters.index', compact(
            'newsletters',
            'availableYears',
            'yearCounts',
            'selectedYear'
        ));
    }

    public function show(Newsletter $newsletter)
    {
        abort_unless($newsletter->is_active, 404);

        $viewerUrl = $newsletter->getViewerUrl();
        abort_if($viewerUrl === '', 404);

        return view('frontend.newsletters.show', compact('newsletter', 'viewerUrl'));
    }
}

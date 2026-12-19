<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoryItem;
use App\Models\User;
use App\Services\FileReplacement;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index()
    {
        if (! (auth('super_admin')->check() || (auth()->user() instanceof User && auth()->user()->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin'])))) {
            abort(403);
        }

        $timelineItems = HistoryItem::timeline()->ordered()->get();
        $valueCards = HistoryItem::valueCards()->ordered()->get();
        $colorOptions = HistoryItem::allColorOptions();

        return view('admin.history.index', compact('timelineItems', 'valueCards', 'colorOptions'));
    }

    public function create()
    {
        if (! (auth('super_admin')->check() || (auth()->user() instanceof User && auth()->user()->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin'])))) {
            abort(403);
        }

        $colorOptions = HistoryItem::allColorOptions();
        $type = request('type', 'timeline');

        return view('admin.history.create', compact('colorOptions', 'type'));
    }

    public function store(Request $request)
    {
        if (! (auth('super_admin')->check() || (auth()->user() instanceof User && auth()->user()->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin'])))) {
            abort(403);
        }

        $validated = $request->validate([
            'type' => 'required|in:timeline,value_card',
            'year_label' => 'nullable|string|max:50',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'required|string|max:100',
            'icon_color' => 'required|in:brand,emerald,accent,purple,rose,sky',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240|dimensions:max_width=6000,max_height=6000',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data = [
            'type' => $validated['type'],
            'year_label' => $validated['year_label'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'icon' => ltrim($validated['icon'], ' '),
            'icon_color' => $validated['icon_color'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('image')) {
            FileReplacement::image(
                $request->file('image'),
                'history',
                fn (string $path) => HistoryItem::create(array_merge($data, ['image_path' => $path])),
                null,
                'public',
                800,
                82
            );
        } else {
            HistoryItem::create($data);
        }

        return redirect()->route('admin.history.index')
            ->with('success', 'History item added successfully!');
    }

    public function show(HistoryItem $history)
    {
        return redirect()->route('admin.history.edit', $history);
    }

    public function edit(HistoryItem $history)
    {
        if (! (auth('super_admin')->check() || (auth()->user() instanceof User && auth()->user()->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin'])))) {
            abort(403);
        }

        $colorOptions = HistoryItem::allColorOptions();

        return view('admin.history.edit', compact('history', 'colorOptions'));
    }

    public function update(Request $request, HistoryItem $history)
    {
        if (! (auth('super_admin')->check() || (auth()->user() instanceof User && auth()->user()->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin'])))) {
            abort(403);
        }

        $validated = $request->validate([
            'type' => 'required|in:timeline,value_card',
            'year_label' => 'nullable|string|max:50',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'required|string|max:100',
            'icon_color' => 'required|in:brand,emerald,accent,purple,rose,sky',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240|dimensions:max_width=6000,max_height=6000',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data = [
            'type' => $validated['type'],
            'year_label' => $validated['year_label'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'icon' => ltrim($validated['icon'], ' '),
            'icon_color' => $validated['icon_color'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('image')) {
            FileReplacement::image(
                $request->file('image'),
                'history',
                fn (string $path) => $history->update(array_merge($data, ['image_path' => $path])),
                $history->image_path,
                'public',
                800,
                82
            );
        } elseif ($request->boolean('remove_image') && $history->image_path) {
            FileReplacement::deleteAfterPersistence(
                $history->image_path,
                fn () => $history->update(array_merge($data, ['image_path' => null]))
            );
        } else {
            $history->update($data);
        }

        return redirect()->route('admin.history.index')
            ->with('success', 'History item updated successfully!');
    }

    public function destroy(HistoryItem $history)
    {
        if (! (auth('super_admin')->check() || (auth()->user() instanceof User && auth()->user()->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin'])))) {
            abort(403);
        }

        FileReplacement::deleteAfterPersistence(
            $history->image_path,
            fn () => $history->delete()
        );

        return redirect()->route('admin.history.index')
            ->with('success', 'History item deleted.');
    }

    public function toggleStatus(HistoryItem $history)
    {
        if (! (auth('super_admin')->check() || (auth()->user() instanceof User && auth()->user()->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin'])))) {
            abort(403);
        }

        $history->update(['is_active' => ! $history->is_active]);

        return redirect()->route('admin.history.index')
            ->with('success', 'Status updated.');
    }
}

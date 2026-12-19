<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventCategoryController extends Controller
{
    /**
     * Store a newly created event category via AJAX.
     */
    public function store(Request $request)
    {
        $this->authorize('create', EventCategory::class);

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:event_categories,name',
            'description' => 'nullable|string|max:300',
            'color' => 'nullable|string|max:7',
            'icon' => 'nullable|string|max:50',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        // Unique slug safeguard
        $baseSlug = $validated['slug'];
        $count = 1;
        while (EventCategory::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $baseSlug.'-'.$count;
            $count++;
        }

        $validated['color'] = $validated['color'] ?? '#2c5aa0';
        $validated['icon'] = $validated['icon'] ?? 'fas fa-tag';
        $validated['is_active'] = true;

        // Next sort order
        $validated['sort_order'] = EventCategory::max('sort_order') + 1;

        $category = EventCategory::create($validated);

        return response()->json([
            'success' => true,
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
            ],
        ]);
    }
}

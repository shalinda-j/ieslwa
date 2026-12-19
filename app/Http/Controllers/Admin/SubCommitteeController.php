<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubCommittee;
use Illuminate\Http\Request;

class SubCommitteeController extends Controller
{
    private function checkAccess(): void
    {
        if (! auth()->user()?->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin'])) {
            abort(403);
        }
    }

    public function create()
    {
        $this->checkAccess();
        $colorOptions = SubCommittee::allColorOptions();

        return view('admin.committee.sub-committees.create', compact('colorOptions'));
    }

    public function store(Request $request)
    {
        $this->checkAccess();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'chair_name' => 'nullable|string|max:255',
            'icon' => 'required|string|max:100',
            'icon_color' => 'required|in:brand,emerald,accent,purple,rose,sky',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        SubCommittee::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'chair_name' => $validated['chair_name'] ?? null,
            'icon' => ltrim($validated['icon'], ' '),
            'icon_color' => $validated['icon_color'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.committee.index')
            ->with('success', 'Sub-committee added successfully!');
    }

    public function edit(SubCommittee $subCommittee)
    {
        $this->checkAccess();
        $colorOptions = SubCommittee::allColorOptions();

        return view('admin.committee.sub-committees.edit', compact('subCommittee', 'colorOptions'));
    }

    public function update(Request $request, SubCommittee $subCommittee)
    {
        $this->checkAccess();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'chair_name' => 'nullable|string|max:255',
            'icon' => 'required|string|max:100',
            'icon_color' => 'required|in:brand,emerald,accent,purple,rose,sky',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $subCommittee->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'chair_name' => $validated['chair_name'] ?? null,
            'icon' => ltrim($validated['icon'], ' '),
            'icon_color' => $validated['icon_color'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.committee.index')
            ->with('success', 'Sub-committee updated successfully!');
    }

    public function destroy(SubCommittee $subCommittee)
    {
        $this->checkAccess();
        $subCommittee->delete();

        return redirect()->route('admin.committee.index')
            ->with('success', 'Sub-committee deleted.');
    }

    public function toggle(SubCommittee $subCommittee)
    {
        $this->checkAccess();
        $subCommittee->update(['is_active' => ! $subCommittee->is_active]);

        return redirect()->route('admin.committee.index')
            ->with('success', 'Sub-committee status updated.');
    }
}

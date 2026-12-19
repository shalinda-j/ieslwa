<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipType;
use Illuminate\Http\Request;

class MembershipTypeController extends Controller
{
    public function index()
    {
        $this->guardAdmin();

        $types = MembershipType::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.membership_types.index', compact('types'));
    }

    public function edit(MembershipType $membership_type)
    {
        $this->guardAdmin();

        return view('admin.membership_types.edit', ['type' => $membership_type]);
    }

    public function update(Request $request, MembershipType $membership_type)
    {
        $this->guardAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'benefits' => 'nullable|string',
            'requirements' => 'nullable|string|max:2000',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $benefitsList = collect(preg_split('/\r\n|\r|\n/', (string) ($validated['benefits'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter(fn ($line) => $line !== '')
            ->values()
            ->all();

        $membership_type->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'benefits' => $benefitsList,
            'requirements' => $validated['requirements'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $membership_type->sort_order,
            'is_active' => (bool) ($request->input('is_active', false)),
        ]);

        return redirect()->route('admin.membership-types.index')
            ->with('success', 'Membership type updated successfully.');
    }

    /**
     * Defensive role check mirrors the three-layer admin authorisation pattern
     * used across the panel; the resource has no Policy because membership tiers
     * are reference data, not user-owned.
     */
    private function guardAdmin(): void
    {
        $user = auth()->user();
        if (! $user || ! $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin'])) {
            abort(403);
        }
    }
}

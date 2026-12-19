<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommitteeMember;
use App\Models\Setting;
use App\Models\SubCommittee;
use App\Models\User;
use App\Services\FileReplacement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommitteeMemberController extends Controller
{
    /**
     * Editable section headings for the public "Our Committees" page, keyed by
     * Setting key with their built-in fallback copy. Single source of truth for
     * both the admin form and validation.
     */
    public const HEADING_DEFAULTS = [
        'committee_hero_badge' => 'Leadership',
        'committee_hero_title' => 'Our Committees',
        'committee_hero_subtitle' => 'Meet the dedicated team leading IESL WA towards excellence',
        'committee_team_badge' => 'Our Team',
        'committee_team_title' => 'IESL WA Committee 2024-2025',
        'committee_exec_badge' => 'Leadership Team',
        'committee_exec_title' => 'Executive Committee 2024/2025',
        'committee_exec_subtitle' => "Our elected leaders guiding the chapter's strategic direction",
        'committee_sub_badge' => 'Working Groups',
        'committee_sub_title' => 'Sub-Committees',
        'committee_sub_subtitle' => 'Specialized teams driving our programs and initiatives',
        'committee_cta_title' => 'Interested in Volunteering?',
        'committee_cta_subtitle' => "We're always looking for dedicated members to join our committees and contribute to IESL WA's success",
    ];

    public function index()
    {
        $members = CommitteeMember::orderBy('category')->orderBy('order')->paginate(20);
        $subCommittees = SubCommittee::ordered()->get();
        $headings = Setting::getByGroup('committee');

        return view('admin.committee.index', compact('members', 'subCommittees', 'headings'));
    }

    /**
     * Update the editable section headings shown on the public "Our Committees" page.
     */
    public function updateSettings(Request $request)
    {
        // Defensive role check (route already sits behind admin.access middleware).
        // Super Admins authenticate on a separate guard and have no Spatie roles —
        // calling hasAnyRole() on the SuperAdmin model 500s, so allow them explicitly.
        $user = auth()->user();
        $privileged = auth('super_admin')->check()
            || ($user instanceof User && $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin']));
        if (! $privileged) {
            abort(403);
        }

        $rules = [];
        foreach (array_keys(self::HEADING_DEFAULTS) as $key) {
            // Titles/badges short, subtitles longer; keep generous but bounded.
            $rules[$key] = str_contains($key, 'subtitle') ? 'nullable|string|max:500' : 'nullable|string|max:255';
        }
        // Optional replacement for the "Committee Team Photo" shown on the public page.
        $rules['committee_team_image'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240|dimensions:max_width=6000,max_height=6000';
        $request->validate($rules);

        DB::transaction(function () use ($request): void {
            foreach (self::HEADING_DEFAULTS as $key => $default) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key, $default), 'type' => 'text', 'group_name' => 'committee']
                );
            }

            if ($request->hasFile('committee_team_image')) {
                $existing = Setting::get('committee_team_image');
                FileReplacement::image(
                    $request->file('committee_team_image'),
                    'committee',
                    fn (string $path) => Setting::updateOrCreate(
                        ['key' => 'committee_team_image'],
                        ['value' => $path, 'type' => 'image', 'group_name' => 'committee']
                    ),
                    $existing
                );
            }
        });

        return redirect()->route('admin.committee.index')->with('success', 'Committee page headings updated successfully.');
    }

    public function create()
    {
        return view('admin.committee.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'category' => 'required|in:executive,council,staff',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240|dimensions:max_width=6000,max_height=6000',
            'order' => 'integer',
            'is_active' => 'boolean',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'linkedin' => 'nullable|url|max:255',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        if ($request->hasFile('image')) {
            FileReplacement::image(
                $request->file('image'),
                'committee',
                fn (string $path) => CommitteeMember::create(array_merge($validated, ['image' => $path]))
            );
        } else {
            CommitteeMember::create($validated);
        }

        return redirect()->route('admin.committee.index')->with('success', 'Committee member added successfully.');
    }

    public function show(CommitteeMember $committee)
    {
        return redirect()->route('admin.committee.edit', $committee);
    }

    public function edit(CommitteeMember $committee)
    {
        return view('admin.committee.edit', compact('committee'));
    }

    public function update(Request $request, CommitteeMember $committee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'category' => 'required|in:executive,council,staff',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240|dimensions:max_width=6000,max_height=6000',
            'order' => 'integer',
            'is_active' => 'boolean',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'linkedin' => 'nullable|url|max:255',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            FileReplacement::file(
                $request->file('image'),
                'committee',
                fn (string $path) => $committee->update(array_merge($validated, ['image' => $path])),
                $committee->image
            );
        } else {
            $committee->update($validated);
        }

        return redirect()->route('admin.committee.index')->with('success', 'Committee member updated successfully.');
    }

    public function destroy(CommitteeMember $committee)
    {
        FileReplacement::deleteAfterPersistence(
            $committee->image,
            fn () => $committee->delete()
        );

        return redirect()->route('admin.committee.index')->with('success', 'Committee member deleted successfully.');
    }
}

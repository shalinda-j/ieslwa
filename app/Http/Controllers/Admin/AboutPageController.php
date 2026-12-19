<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutActivity;
use App\Models\AboutCoreValue;
use App\Models\AboutDocument;
use App\Models\AboutStat;
use App\Models\Setting;
use App\Models\User;
use App\Services\FileReplacement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AboutPageController extends Controller
{
    private function checkAccess(): void
    {
        // Super Admins authenticate on a separate guard and carry no Spatie roles,
        // so auth()->user() (web guard) is null for them — allow that guard explicitly,
        // otherwise the null-safe hasAnyRole() check 403s every super admin here.
        if (! (auth('super_admin')->check() || (auth()->user() instanceof User && auth()->user()->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin'])))) {
            abort(403);
        }
    }

    // ──────────────────────────────────────────────
    // INDEX
    // ──────────────────────────────────────────────

    public function index()
    {
        $this->checkAccess();

        $stats = AboutStat::ordered()->get();
        $values = AboutCoreValue::ordered()->get();
        $activities = AboutActivity::ordered()->get();
        $documents = AboutDocument::ordered()->get();
        $settings = Setting::whereIn('key', [
            'about_hero_title',
            'about_hero_subtitle',
            'about_intro_title',
            'about_intro_body_1',
            'about_intro_body_2',
        ])->pluck('value', 'key');

        return view('admin.about.index', compact('stats', 'values', 'activities', 'documents', 'settings'));
    }

    // ──────────────────────────────────────────────
    // SETTINGS
    // ──────────────────────────────────────────────

    public function updateSettings(Request $request)
    {
        $this->checkAccess();

        $request->validate([
            'about_hero_title' => 'nullable|string|max:255',
            'about_hero_subtitle' => 'nullable|string|max:500',
            'about_intro_title' => 'nullable|string|max:255',
            'about_intro_body_1' => 'nullable|string',
            'about_intro_body_2' => 'nullable|string',
        ]);

        $keys = ['about_hero_title', 'about_hero_subtitle', 'about_intro_title', 'about_intro_body_1', 'about_intro_body_2'];

        foreach ($keys as $key) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $request->input($key, ''), 'type' => 'text', 'group_name' => 'about']
            );
        }

        Cache::forget('about_settings');

        return redirect()->route('admin.about-page.index')->with('success', 'About page text settings updated successfully.');
    }

    // ──────────────────────────────────────────────
    // STATS
    // ──────────────────────────────────────────────

    public function createStat()
    {
        $this->checkAccess();

        return view('admin.about.stats.create');
    }

    public function storeStat(Request $request)
    {
        $this->checkAccess();

        $validated = $request->validate([
            'value' => 'required|string|max:100',
            'label' => 'required|string|max:255',
            'icon' => 'required|string|max:100',
            'icon_color' => 'required|in:brand,emerald,accent,purple,rose,sky',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        AboutStat::create($validated);

        return redirect()->route('admin.about-page.index')->with('success', 'Stat added successfully.');
    }

    public function editStat(AboutStat $stat)
    {
        $this->checkAccess();

        return view('admin.about.stats.edit', compact('stat'));
    }

    public function updateStat(Request $request, AboutStat $stat)
    {
        $this->checkAccess();

        $validated = $request->validate([
            'value' => 'required|string|max:100',
            'label' => 'required|string|max:255',
            'icon' => 'required|string|max:100',
            'icon_color' => 'required|in:brand,emerald,accent,purple,rose,sky',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $stat->update($validated);

        return redirect()->route('admin.about-page.index')->with('success', 'Stat updated successfully.');
    }

    public function destroyStat(AboutStat $stat)
    {
        $this->checkAccess();

        $stat->delete();

        return redirect()->route('admin.about-page.index')->with('success', 'Stat deleted successfully.');
    }

    public function toggleStat(AboutStat $stat)
    {
        $this->checkAccess();

        $stat->update(['is_active' => ! $stat->is_active]);

        return redirect()->route('admin.about-page.index')->with('success', 'Stat status updated.');
    }

    // ──────────────────────────────────────────────
    // CORE VALUES
    // ──────────────────────────────────────────────

    public function createValue()
    {
        $this->checkAccess();

        return view('admin.about.values.create');
    }

    public function storeValue(Request $request)
    {
        $this->checkAccess();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'required|string|max:100',
            'icon_color' => 'required|in:brand,emerald,accent,purple,rose,sky',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        AboutCoreValue::create($validated);

        return redirect()->route('admin.about-page.index')->with('success', 'Core value added successfully.');
    }

    public function editValue(AboutCoreValue $value)
    {
        $this->checkAccess();

        return view('admin.about.values.edit', compact('value'));
    }

    public function updateValue(Request $request, AboutCoreValue $value)
    {
        $this->checkAccess();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'required|string|max:100',
            'icon_color' => 'required|in:brand,emerald,accent,purple,rose,sky',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $value->update($validated);

        return redirect()->route('admin.about-page.index')->with('success', 'Core value updated successfully.');
    }

    public function destroyValue(AboutCoreValue $value)
    {
        $this->checkAccess();

        $value->delete();

        return redirect()->route('admin.about-page.index')->with('success', 'Core value deleted successfully.');
    }

    public function toggleValue(AboutCoreValue $value)
    {
        $this->checkAccess();

        $value->update(['is_active' => ! $value->is_active]);

        return redirect()->route('admin.about-page.index')->with('success', 'Core value status updated.');
    }

    // ──────────────────────────────────────────────
    // ACTIVITIES
    // ──────────────────────────────────────────────

    public function createActivity()
    {
        $this->checkAccess();

        return view('admin.about.activities.create');
    }

    public function storeActivity(Request $request)
    {
        $this->checkAccess();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'required|string|max:100',
            'icon_color' => 'required|in:brand,emerald,accent,purple,rose,sky',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        AboutActivity::create($validated);

        return redirect()->route('admin.about-page.index')->with('success', 'Activity added successfully.');
    }

    public function editActivity(AboutActivity $activity)
    {
        $this->checkAccess();

        return view('admin.about.activities.edit', compact('activity'));
    }

    public function updateActivity(Request $request, AboutActivity $activity)
    {
        $this->checkAccess();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'required|string|max:100',
            'icon_color' => 'required|in:brand,emerald,accent,purple,rose,sky',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $activity->update($validated);

        return redirect()->route('admin.about-page.index')->with('success', 'Activity updated successfully.');
    }

    public function destroyActivity(AboutActivity $activity)
    {
        $this->checkAccess();

        $activity->delete();

        return redirect()->route('admin.about-page.index')->with('success', 'Activity deleted successfully.');
    }

    public function toggleActivity(AboutActivity $activity)
    {
        $this->checkAccess();

        $activity->update(['is_active' => ! $activity->is_active]);

        return redirect()->route('admin.about-page.index')->with('success', 'Activity status updated.');
    }

    // ──────────────────────────────────────────────
    // DOCUMENTS
    // ──────────────────────────────────────────────

    public function createDocument()
    {
        $this->checkAccess();

        return view('admin.about.documents.create');
    }

    public function storeDocument(Request $request)
    {
        $this->checkAccess();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'icon' => 'required|string|max:100',
            'icon_color' => 'required|in:brand,emerald,accent,purple,rose,sky',
            'link_url' => 'nullable|url|max:500',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:20480',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')->store('documents', 'public');
        }

        unset($validated['file']);

        AboutDocument::create($validated);

        return redirect()->route('admin.about-page.index')->with('success', 'Document added successfully.');
    }

    public function editDocument(AboutDocument $document)
    {
        $this->checkAccess();

        return view('admin.about.documents.edit', compact('document'));
    }

    public function updateDocument(Request $request, AboutDocument $document)
    {
        $this->checkAccess();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'icon' => 'required|string|max:100',
            'icon_color' => 'required|in:brand,emerald,accent,purple,rose,sky',
            'link_url' => 'nullable|url|max:500',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:20480',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
            'remove_file' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        unset($validated['file'], $validated['remove_file']);

        if ($request->hasFile('file')) {
            FileReplacement::file(
                $request->file('file'),
                'documents',
                fn (string $path) => $document->update(array_merge($validated, ['file_path' => $path])),
                $document->file_path
            );
        } elseif ($request->boolean('remove_file') && $document->file_path) {
            FileReplacement::deleteAfterPersistence(
                $document->file_path,
                fn () => $document->update(array_merge($validated, ['file_path' => null]))
            );
        } else {
            $document->update($validated);
        }

        return redirect()->route('admin.about-page.index')->with('success', 'Document updated successfully.');
    }

    public function destroyDocument(AboutDocument $document)
    {
        $this->checkAccess();

        FileReplacement::deleteAfterPersistence(
            $document->file_path,
            fn () => $document->delete()
        );

        return redirect()->route('admin.about-page.index')->with('success', 'Document deleted successfully.');
    }

    public function toggleDocument(AboutDocument $document)
    {
        $this->checkAccess();

        $document->update(['is_active' => ! $document->is_active]);

        return redirect()->route('admin.about-page.index')->with('success', 'Document status updated.');
    }
}

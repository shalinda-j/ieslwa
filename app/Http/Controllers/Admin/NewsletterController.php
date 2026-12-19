<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use App\Services\FileReplacement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NewsletterController extends Controller
{
    private const ROLES = ['Admin', 'Super Admin', 'admin', 'super-admin', 'super_admin'];

    private const MONTHS = [
        1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
        5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
        9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
    ];

    public function index(Request $request)
    {
        $this->authorize('viewAny', Newsletter::class);
        $this->guardRole();

        $query = Newsletter::orderByDesc('year')->orderByDesc('published_date');

        if ($request->filled('year')) {
            $query->where('year', $request->integer('year'));
        }

        $newsletters = $query->paginate(20)->withQueryString();
        $years = $this->yearRange();

        return view('admin.newsletters.index', compact('newsletters', 'years'));
    }

    public function create()
    {
        $this->authorize('create', Newsletter::class);
        $this->guardRole();

        return view('admin.newsletters.create', [
            'years' => $this->yearRange(),
            'months' => self::MONTHS,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Newsletter::class);
        $this->guardRole();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'year' => ['required', 'integer', Rule::in($this->yearRange())],
            'month' => ['required', Rule::in(array_values(self::MONTHS))],
            'published_date' => 'nullable|date',
            'is_active' => 'boolean',
            'pdf_file' => 'required|file|mimes:pdf|max:20480',
        ]);

        $size = $request->file('pdf_file')->getSize();

        FileReplacement::file(
            $request->file('pdf_file'),
            'newsletters',
            fn (string $path) => Newsletter::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'file_path' => $path,
                'file_size' => $size,
                'year' => $validated['year'],
                'month' => $validated['month'],
                'published_date' => $validated['published_date'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ])
        );

        return redirect()->route('admin.newsletters.index')
            ->with('success', 'Newsletter uploaded successfully.');
    }

    public function show(Newsletter $newsletter)
    {
        $this->authorize('update', $newsletter);
        $this->guardRole();

        return redirect()->route('admin.newsletters.edit', $newsletter);
    }

    public function edit(Newsletter $newsletter)
    {
        $this->authorize('update', $newsletter);
        $this->guardRole();

        return view('admin.newsletters.edit', [
            'newsletter' => $newsletter,
            'years' => $this->yearRange(),
            'months' => self::MONTHS,
        ]);
    }

    public function update(Request $request, Newsletter $newsletter)
    {
        $this->authorize('update', $newsletter);
        $this->guardRole();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'year' => ['required', 'integer', Rule::in($this->yearRange())],
            'month' => ['required', Rule::in(array_values(self::MONTHS))],
            'published_date' => 'nullable|date',
            'is_active' => 'boolean',
            'pdf_file' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'year' => $validated['year'],
            'month' => $validated['month'],
            'published_date' => $validated['published_date'] ?? null,
            'is_active' => $request->boolean('is_active', false),
        ];

        if ($request->hasFile('pdf_file')) {
            $size = $request->file('pdf_file')->getSize();
            FileReplacement::file(
                $request->file('pdf_file'),
                'newsletters',
                fn (string $path) => $newsletter->update(array_merge($data, [
                    'file_path' => $path,
                    'file_size' => $size,
                ])),
                $newsletter->file_path
            );
        } else {
            $newsletter->update($data);
        }

        return redirect()->route('admin.newsletters.index')
            ->with('success', 'Newsletter updated successfully.');
    }

    public function destroy(Newsletter $newsletter)
    {
        $this->authorize('delete', $newsletter);
        $this->guardRole();

        FileReplacement::deleteAfterPersistence(
            $newsletter->file_path,
            fn () => $newsletter->delete()
        );

        return redirect()->route('admin.newsletters.index')
            ->with('success', 'Newsletter deleted successfully.');
    }

    private function guardRole(): void
    {
        if (! auth()->user()?->hasAnyRole(self::ROLES)) {
            abort(403, 'Unauthorized access.');
        }
    }

    private function yearRange(): array
    {
        return range(now()->year, 2010);
    }
}

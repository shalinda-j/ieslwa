<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carousel;
use App\Services\FileReplacement;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class CarouselController extends Controller
{
    public function index()
    {
        $this->authorizeAdmin();
        $slides = Carousel::orderBy('order')->get();

        return view('admin.carousel.index', compact('slides'));
    }

    public function create()
    {
        $this->authorizeAdmin();

        return view('admin.carousel.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240|dimensions:max_width=6000,max_height=6000',
            'button_text' => 'nullable|string|max:50',
            'button_link' => $this->safeLinkRules(),
            'button2_text' => 'nullable|string|max:50',
            'button2_link' => $this->safeLinkRules(),
            'opacity' => 'nullable|integer|min:0|max:100',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $data = $this->validatedData($request, $validated);

        $path = ImageOptimizer::storeAndOptimize($request->file('image'), 'carousel', 'public', 1920, 82);

        try {
            Carousel::create(array_merge($data, ['image_path' => $path]));
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($path);
            throw $exception;
        }

        Cache::forget('carousel_slides');

        return redirect()->route('admin.carousel.index')->with('success', 'Carousel slide created successfully!');
    }

    public function show(Carousel $carousel)
    {
        $this->authorizeAdmin();

        return redirect()->route('admin.carousel.edit', $carousel);
    }

    public function edit(Carousel $carousel)
    {
        $this->authorizeAdmin();

        return view('admin.carousel.edit', compact('carousel'));
    }

    public function update(Request $request, Carousel $carousel)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240|dimensions:max_width=6000,max_height=6000',
            'button_text' => 'nullable|string|max:50',
            'button_link' => $this->safeLinkRules(),
            'button2_text' => 'nullable|string|max:50',
            'button2_link' => $this->safeLinkRules(),
            'opacity' => 'nullable|integer|min:0|max:100',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $data = $this->validatedData($request, $validated, $carousel->order);

        if ($request->hasFile('image')) {
            FileReplacement::image(
                $request->file('image'),
                'carousel',
                fn (string $path) => $carousel->update(array_merge($data, ['image_path' => $path])),
                $carousel->image_path,
                'public',
                1920,
                82
            );
        } else {
            $carousel->update($data);
        }

        Cache::forget('carousel_slides');

        return redirect()->route('admin.carousel.index')->with('success', 'Carousel slide updated successfully!');
    }

    public function destroy(Carousel $carousel)
    {
        $this->authorizeAdmin();
        FileReplacement::deleteAfterPersistence($carousel->image_path, fn () => $carousel->delete());
        Cache::forget('carousel_slides');

        return redirect()->route('admin.carousel.index')->with('success', 'Carousel slide deleted successfully!');
    }

    private function authorizeAdmin(): void
    {
        if (! auth()->user()?->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super-admin', 'super_admin'])) {
            abort(403, 'Unauthorized access.');
        }
    }

    private function validatedData(Request $request, array $validated, ?int $existingOrder = null): array
    {
        return [
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'button_link' => $validated['button_link'] ?? null,
            'button_text_secondary' => $validated['button2_text'] ?? null,
            'button_link_secondary' => $validated['button2_link'] ?? null,
            'opacity' => $validated['opacity'] ?? 100,
            'order' => $validated['sort_order'] ?? $existingOrder ?? (Carousel::max('order') + 1),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function safeLinkRules(): array
    {
        return [
            'nullable',
            'string',
            'max:255',
            function (string $attribute, mixed $value, \Closure $fail): void {
                $isRelativePath = str_starts_with($value, '/') && ! str_starts_with($value, '//');
                $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
                $isHttpUrl = in_array($scheme, ['http', 'https'], true)
                    && filter_var($value, FILTER_VALIDATE_URL) !== false;

                if (! $isRelativePath && ! $isHttpUrl) {
                    $fail("The {$attribute} field must be an internal path or an HTTP(S) URL.");
                }
            },
        ];
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use App\Models\GalleryVideo;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index()
    {
        $albums = GalleryAlbum::withCount('images')->orderBy('order', 'asc')->get();
        $videos = GalleryVideo::ordered()->get();

        return view('admin.gallery.index', compact('albums', 'videos'));
    }

    public function create()
    {
        return redirect()->route('admin.gallery.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('gallery/albums', 'public');
        }

        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;
        $validated['order'] = ((int) GalleryAlbum::max('order')) + 1;

        GalleryAlbum::create($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Album created successfully!');
    }

    public function toggleAlbum(GalleryAlbum $gallery)
    {
        $gallery->update(['is_active' => ! $gallery->is_active]);

        return redirect()->route('admin.gallery.index')->with(
            'success',
            $gallery->is_active
                ? 'Album is now visible on the public gallery.'
                : 'Album hidden from the public gallery.'
        );
    }

    public function show(GalleryAlbum $gallery)
    {
        $gallery->load('images');

        return view('admin.gallery.show', compact('gallery'));
    }

    public function edit(GalleryAlbum $gallery)
    {
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function update(Request $request, GalleryAlbum $gallery)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($gallery->cover_image) {
                Storage::disk('public')->delete($gallery->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('gallery/albums', 'public');
        }

        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        $gallery->update($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Album updated successfully!');
    }

    public function destroy(GalleryAlbum $gallery)
    {
        // Delete all images in the album
        foreach ($gallery->images as $image) {
            if ($image->image_path) {
                Storage::disk('public')->delete($image->image_path);
            }
            $image->delete();
        }

        // Delete cover image
        if ($gallery->cover_image) {
            Storage::disk('public')->delete($gallery->cover_image);
        }

        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Album deleted successfully!');
    }

    /**
     * Upload images to an album
     */
    public function uploadImages(Request $request, GalleryAlbum $gallery)
    {
        // 15MB ceiling comfortably covers modern phone/DSLR photos; the optimizer
        // resizes + recompresses them afterwards so stored copies stay web-friendly.
        $request->validate([
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:15360',
        ], [
            'images.required' => 'Please select at least one image to upload.',
            'images.*.image' => 'Each file must be a valid image (JPEG, PNG, JPG or WEBP).',
            'images.*.mimes' => 'Allowed image types are JPEG, PNG, JPG and WEBP.',
            'images.*.max' => 'Each image must be 15MB or smaller.',
        ]);

        $order = $gallery->images()->max('order') ?? 0;
        $uploaded = 0;

        foreach ($request->file('images') as $image) {
            // Store + optimize (resize to 1920px, recompress) so large uploads persist reliably.
            $path = ImageOptimizer::storeAndOptimize($image, 'gallery/images', 'public', 1920, 82);

            $gallery->images()->create([
                'image_path' => $path,
                // Safe, non-user-controlled title based on timestamp + random.
                'title' => 'image_'.time().'_'.Str::random(8),
                'order' => ++$order,
            ]);

            if (! $gallery->cover_image) {
                $gallery->update(['cover_image' => $path]);
            }

            $uploaded++;
        }

        return redirect()->route('admin.gallery.show', $gallery)
            ->with('success', $uploaded.' image(s) uploaded successfully!');
    }

    /**
     * Delete an image
     */
    public function deleteImage(GalleryImage $image)
    {
        if ($image->image_path) {
            Storage::disk('public')->delete($image->image_path);
        }

        $albumId = $image->album_id;
        $image->delete();

        return redirect()->route('admin.gallery.show', $albumId)->with('success', 'Image deleted successfully!');
    }

    // ──────────────────────────────────────────────
    // YouTube video management
    // ──────────────────────────────────────────────

    /**
     * Store a new YouTube video entry.
     */
    public function storeVideo(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'youtube_url' => 'required|url|max:500',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $youtubeId = GalleryVideo::extractYoutubeId($validated['youtube_url']);

        if (! $youtubeId) {
            return back()
                ->withInput()
                ->withErrors(['youtube_url' => 'Could not extract a valid YouTube video ID. Please use a standard YouTube link (watch?v=, youtu.be/, shorts/).']);
        }

        GalleryVideo::create([
            'title' => $validated['title'],
            'youtube_url' => $validated['youtube_url'],
            'youtube_id' => $youtubeId,
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Video added to gallery successfully!');
    }

    /**
     * Delete a video entry.
     */
    public function destroyVideo(GalleryVideo $video)
    {
        $video->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Video removed from gallery.');
    }

    /**
     * Toggle active/inactive for a video.
     */
    public function toggleVideo(GalleryVideo $video)
    {
        $video->update(['is_active' => ! $video->is_active]);

        return redirect()->route('admin.gallery.index')->with('success', 'Video status updated.');
    }
}

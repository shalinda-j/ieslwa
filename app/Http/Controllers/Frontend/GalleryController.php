<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use App\Models\GalleryVideo;

class GalleryController extends Controller
{
    /**
     * Display the gallery page
     */
    public function index()
    {
        $albums = GalleryAlbum::where('is_active', true)
            ->withCount('images')
            ->ordered()
            ->get();

        // Get recent images for showcase — only from albums that are publicly visible.
        $recentImages = GalleryImage::with('album')
            ->whereHas('album', fn ($query) => $query->where('is_active', true))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(12)
            ->get();

        // YouTube videos for the Videos section
        $videos = GalleryVideo::active()->ordered()->get();

        return view('frontend.gallery.index', compact('albums', 'recentImages', 'videos'));
    }

    /**
     * Display a single album
     */
    public function album(GalleryAlbum $album)
    {
        if (! $album->is_active) {
            abort(404);
        }

        $images = $album->images()
            ->orderBy('order', 'asc')
            ->paginate(20);

        return view('frontend.gallery.album', compact('album', 'images'));
    }
}

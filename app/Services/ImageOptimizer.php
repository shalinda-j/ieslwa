<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ImageOptimizer
{
    /**
     * Store an uploaded image to disk, then optimize in place: resize to fit
     * within maxWidth (preserving aspect ratio), re-compress, strip metadata.
     *
     * Returns the stored relative path (same as Storage::disk($disk)->putFile()).
     * If Imagick is unavailable or fails, the original upload is stored unmodified.
     */
    public static function storeAndOptimize(
        UploadedFile $file,
        string $directory,
        string $disk = 'public',
        int $maxWidth = 1920,
        int $quality = 82
    ): string {
        $path = $file->store($directory, $disk);

        if ($path === false || $path === '') {
            throw new RuntimeException('Unable to store uploaded image.');
        }

        $absolute = Storage::disk($disk)->path($path);

        if (! extension_loaded('imagick')) {
            return $path;
        }

        // Memory guard: skip in-memory optimization for very large uploads so a huge
        // file can never exhaust PHP memory and crash the request. The original is
        // stored as-is (uploads always succeed; only optimization is skipped).
        if (@filesize($absolute) > 41943040) { // 40 MB
            return $path;
        }

        try {
            // Bound Imagick's resources so a pathological image throws a catchable
            // exception (handled below) instead of an uncatchable PHP OOM fatal.
            \Imagick::setResourceLimit(\Imagick::RESOURCETYPE_MEMORY, 512 * 1024 * 1024);
            \Imagick::setResourceLimit(\Imagick::RESOURCETYPE_MAP, 1024 * 1024 * 1024);

            $img = new \Imagick($absolute);
            $img->autoOrient();

            $width = $img->getImageWidth();
            if ($width > $maxWidth) {
                $img->resizeImage($maxWidth, 0, \Imagick::FILTER_LANCZOS, 1);
            }

            $img->stripImage();

            $format = strtolower($img->getImageFormat());
            if (in_array($format, ['jpeg', 'jpg'], true)) {
                $img->setImageCompressionQuality($quality);
                $img->setInterlaceScheme(\Imagick::INTERLACE_PLANE);
            } elseif ($format === 'png') {
                $img->setOption('png:compression-level', '9');
                $img->setOption('png:compression-strategy', '2');
            } elseif ($format === 'webp') {
                $img->setImageCompressionQuality($quality);
            }

            $img->writeImage($absolute);
            $img->clear();
            $img->destroy();
        } catch (\Throwable $e) {
            Log::warning('Image optimization failed (kept original)', [
                'path' => $path,
                'error' => $e->getMessage(),
            ]);
        }

        return $path;
    }
}

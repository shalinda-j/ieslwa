<?php

namespace Database\Seeders;

use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $directory = public_path('Photo Gallery');

        if (! File::isDirectory($directory)) {
            $this->command->error('Photo Gallery directory not found: '.$directory);

            return;
        }

        $albums = File::directories($directory);
        $albumCount = 0;
        $imageCount = 0;
        $order = 1;

        foreach ($albums as $albumPath) {
            $albumName = basename($albumPath);

            // Parse album name to extract event and date
            $parsed = $this->parseAlbumName($albumName);

            // Get all image files in the album
            $imageFiles = File::files($albumPath);
            $jpgFiles = array_values(array_filter($imageFiles, function ($file) {
                $ext = strtolower($file->getExtension());

                return in_array($ext, ['jpg', 'jpeg', 'png', 'gif']);
            }));

            if (count($jpgFiles) === 0) {
                $this->command->warn("Album: {$albumName} - No JPG images found, skipping");

                continue;
            }

            $firstImage = $jpgFiles[0];

            // Create album
            $album = GalleryAlbum::updateOrCreate(
                ['name' => $albumName],
                [
                    'name' => $albumName,
                    'description' => $parsed['description'],
                    'cover_image' => 'Photo Gallery/'.$albumName.'/'.basename($firstImage->getPathname()),
                    'order' => $order,
                    'is_active' => true,
                ]
            );
            $albumCount++;

            // Create images for this album
            $imageOrder = 1;
            foreach ($jpgFiles as $imageFile) {
                $imageFilename = basename($imageFile->getPathname());
                $relativePath = 'Photo Gallery/'.$albumName.'/'.$imageFilename;

                GalleryImage::updateOrCreate(
                    ['album_id' => $album->id, 'image_path' => $relativePath],
                    [
                        'title' => $parsed['event'].' - Image '.$imageOrder,
                        'description' => null,
                        'order' => $imageOrder,
                    ]
                );
                $imageCount++;
                $imageOrder++;
            }

            $order++;
            $this->command->info("Album: {$albumName} - ".count($jpgFiles).' images');
        }

        $this->command->info("Seeded {$albumCount} albums with {$imageCount} images.");
    }

    private function parseAlbumName(string $name): array
    {
        // Parse patterns like "10th Engineers Night-20240803" or "9th AGM-20231028"
        $event = $name;
        $date = null;
        $description = $name;

        if (preg_match('/(.+?)-(\d{8})/', $name, $matches)) {
            $event = $matches[1];
            $dateStr = $matches[2];
            $date = \Carbon\Carbon::createFromFormat('Ymd', $dateStr);
            $description = $event.' - '.$date->format('d M Y');
        } elseif (preg_match('/(.+)-(\d{4})/', $name, $matches)) {
            $event = $matches[1];
            $date = \Carbon\Carbon::createFromFormat('Y', $matches[2]);
            $description = $event;
        }

        return [
            'event' => $event,
            'date' => $date,
            'description' => $description,
        ];
    }
}

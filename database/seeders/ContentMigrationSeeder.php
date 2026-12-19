<?php

namespace Database\Seeders;

use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Page;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ContentMigrationSeeder extends Seeder
{
    public function run(): void
    {
        $this->migrateNewsletters();
        $this->migrateConstitution();
        $this->migrateGallery();
    }

    private function migrateNewsletters()
    {
        $path = storage_path('app/public/newsletters');
        if (! File::exists($path)) {
            return;
        }

        $files = File::files($path);
        // Ensure category exists
        $category = NewsCategory::firstOrCreate(
            ['slug' => 'newsletters'],
            ['name' => 'Newsletters', 'description' => 'Monthly newsletters of IESL WA Chapter']
        );

        $count = 0;
        foreach ($files as $file) {
            $filename = $file->getFilename();
            $title = str_replace(['.pdf', '-IESL WA Newsletter'], '', $filename);

            // Generate a simpler slug to avoid issues
            $slug = Str::slug($title.'-'.time().'-'.$count);

            try {
                $dateParts = explode(' ', $title);
                if (count($dateParts) >= 2 && is_numeric($dateParts[0])) {
                    $publishedAt = Carbon::parse($dateParts[0].' '.$dateParts[1].' 1');
                } else {
                    $publishedAt = now();
                }
            } catch (\Exception $e) {
                $publishedAt = now();
            }

            News::firstOrCreate(
                ['title' => $title],
                [
                    'slug' => $slug,
                    'summary' => "IEDL WA Newsletter - {$title}", // 'summary' not 'excerpt'
                    'content' => "Download the newsletter: <a href='/storage/newsletters/{$filename}' target='_blank'>{$filename}</a>",
                    'status' => 'published',
                    'published_at' => $publishedAt,
                    // 'author_id' => 1, // Removed to avoid error
                    'category_id' => $category->id,
                    'is_featured' => false,
                ]
            );
            $count++;
        }
        $this->command->info("Migrated {$count} newsletters.");
    }

    private function migrateConstitution()
    {
        $path = storage_path('app/public/documents/CONSTITUTION-IESWA (Amended2016).pdf');
        if (! file_exists($path)) {
            return;
        }

        $page = Page::firstOrCreate(
            ['slug' => 'about-us'],
            [
                'title' => 'About Us',
                'content' => '<h1>About IESL WA Chapter</h1><p>Welcome to the IESL WA Chapter.</p>',
                'status' => 'published',
                'template' => 'default',
            ]
        );

        if (! str_contains($page->content, 'CONSTITUTION')) {
            $page->content .= "<br><hr><h3>Governance</h3><p><a href='/storage/documents/CONSTITUTION-IESWA (Amended2016).pdf' class='text-blue-600 hover:underline' target='_blank'>Download Constitution (Amended 2016)</a></p>";
            $page->save();
            $this->command->info('Linked Constitution to About Us page.');
        }
    }

    private function migrateGallery()
    {
        $path = storage_path('app/public/gallery/engineers-night');
        if (! File::exists($path)) {
            return;
        }

        $files = File::files($path);
        if (empty($files)) {
            return;
        }

        // GalleryAlbum schema: name, description, cover_image, order, is_active
        $album = GalleryAlbum::firstOrCreate(
            ['name' => 'Engineers Night Archive'], // 'name' not 'title'
            [
                'description' => 'Photos from past Engineers Night events.',
                'is_active' => true,
                // 'slug' removed, 'event_id' removed
            ]
        );

        $count = 0;
        foreach ($files as $file) {
            $filename = $file->getFilename();

            // GalleryImage schema: album_id, image_path, title, description, order
            GalleryImage::firstOrCreate(
                ['image_path' => 'gallery/engineers-night/'.$filename],
                [
                    'album_id' => $album->id, // 'album_id' not 'gallery_album_id'
                    'title' => 'Engineers Night Photo', // 'caption' -> 'title'
                    'order' => $count,
                ]
            );
            $count++;
        }

        if ($count > 0) {
            $album->cover_image = 'gallery/engineers-night/'.$files[0]->getFilename();
            $album->save();
        }

        $this->command->info("Migrated {$count} photos to Gallery.");
    }
}

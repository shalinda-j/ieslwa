<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Mission & Vision',
                'slug' => 'mission-vision',
                'content' => '<h2>Our Mission</h2><p>To provide...</p><h2>Our Vision</h2><p>To be the...</p>',
                'status' => 'published',
            ],
            [
                'title' => 'History',
                'slug' => 'history',
                'content' => '<p>Established in...</p>',
                'status' => 'published',
            ],
            [
                'title' => 'Entry Requirements',
                'slug' => 'entry-requirements',
                'content' => '<ul><li>Requirement 1</li><li>Requirement 2</li></ul>',
                'status' => 'draft',
            ],
            [
                'title' => 'Code of Ethics',
                'slug' => 'code-of-ethics',
                'content' => '<p>All members must adhere to...</p>',
                'status' => 'draft',
            ],
            [
                'title' => 'About Us',
                'slug' => 'about-us',
                'content' => '<p>Welcome to IESL WA...</p>',
                'status' => 'published',
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                $page
            );
        }
    }
}

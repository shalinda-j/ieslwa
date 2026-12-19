<?php

namespace Database\Seeders;

use App\Models\NewsCategory;
use Illuminate\Database\Seeder;

class NewsCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Announcements',
                'slug' => 'announcements',
                'description' => 'Official announcements and updates from IESL WA',
                'color' => '#2c5aa0',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Event Highlights',
                'slug' => 'event-highlights',
                'description' => 'Coverage and highlights from our events and programs',
                'color' => '#28a745',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Industry Updates',
                'slug' => 'industry-updates',
                'description' => 'Engineering industry news, trends, and developments',
                'color' => '#17a2b8',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Member Spotlights',
                'slug' => 'member-spotlights',
                'description' => 'Celebrating achievements and accomplishments of our members',
                'color' => '#c9a961',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Technical Insights',
                'slug' => 'technical-insights',
                'description' => 'Technical papers, research articles, and engineering insights',
                'color' => '#6c757d',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            NewsCategory::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}

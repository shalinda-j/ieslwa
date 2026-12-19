<?php

namespace Database\Seeders;

use App\Models\EventCategory;
use Illuminate\Database\Seeder;

class EventCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Technical Seminars',
                'slug' => 'technical-seminars',
                'description' => 'Expert-led seminars on emerging technologies and engineering innovations',
                'color' => '#2c5aa0',
                'icon' => 'fa-microchip',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Professional Workshops',
                'slug' => 'professional-workshops',
                'description' => 'Hands-on practical training and skill-building workshops',
                'color' => '#28a745',
                'icon' => 'fa-tools',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Networking Sessions',
                'slug' => 'networking-sessions',
                'description' => 'Professional networking and social connection opportunities',
                'color' => '#ffc107',
                'icon' => 'fa-handshake',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Annual Conferences',
                'slug' => 'annual-conferences',
                'description' => 'Large-scale engineering conferences and professional symposiums',
                'color' => '#dc3545',
                'icon' => 'fa-users',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Annual General Meeting',
                'slug' => 'annual-general-meeting',
                'description' => 'IESL WA annual general meeting and official chapter proceedings',
                'color' => '#6c757d',
                'icon' => 'fa-landmark',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Webinars',
                'slug' => 'webinars',
                'description' => 'Online seminars and virtual learning sessions',
                'color' => '#17a2b8',
                'icon' => 'fa-video',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Professional Development',
                'slug' => 'professional-development',
                'description' => 'CPD courses and professional skill enhancement programs',
                'color' => '#c9a961',
                'icon' => 'fa-graduation-cap',
                'sort_order' => 7,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            EventCategory::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Carousel;
use Illuminate\Database\Seeder;

class CarouselSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $slides = [
            [
                'title' => 'Welcome to IESL WA',
                'subtitle' => 'Institution of Engineers, Sri Lanka - Western Australia Chapter',
                'description' => 'Advancing engineering excellence and professional development within the Western Australian community.',
                'image_path' => 'carousel/lotus-tower.png',
                'button_text' => 'Become a Member',
                'button_link' => '/membership/apply',
                'button_text_secondary' => 'View Events',
                'button_link_secondary' => '/events',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Engineering Excellence',
                'subtitle' => 'Building a Sustainable Future',
                'description' => 'Through innovation, collaboration, and continuous learning, we shape the future of engineering.',
                'image_path' => 'carousel/hambantota-port.png',
                'button_text' => 'Our Mission',
                'button_link' => '/about/mission',
                'button_text_secondary' => null,
                'button_link_secondary' => null,
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Professional Networking',
                'subtitle' => 'Connect with Industry Leaders',
                'description' => 'Join our events and workshops to expand your professional network and knowledge base.',
                'image_path' => 'carousel/renewable-energy.png',
                'button_text' => 'Upcoming Events',
                'button_link' => '/events',
                'button_text_secondary' => 'Join Us',
                'button_link_secondary' => '/membership/apply',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            Carousel::updateOrCreate(
                ['order' => $slide['order']],
                $slide
            );
        }
    }
}

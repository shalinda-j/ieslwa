<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Create Header Menu
        $headerMenu = Menu::firstOrCreate(
            ['location' => 'header'],
            [
                'name' => 'Main Navigation',
                'is_active' => true,
            ]
        );

        // Create Header Menu Items - Professional Labels
        $headerItems = [
            ['title' => 'Home', 'url' => '/', 'type' => 'custom', 'target' => '_self', 'order' => 1, 'is_visible' => true],
            ['title' => 'About Us', 'url' => '/about', 'type' => 'custom', 'target' => '_self', 'order' => 2, 'is_visible' => true],
            ['title' => 'Events & Programs', 'url' => '/events', 'type' => 'custom', 'target' => '_self', 'order' => 3, 'is_visible' => true],
            ['title' => 'News & Updates', 'url' => '/news', 'type' => 'custom', 'target' => '_self', 'order' => 4, 'is_visible' => true],
            ['title' => 'Newsletters', 'url' => '/newsletters', 'type' => 'custom', 'target' => '_self', 'order' => 5, 'is_visible' => true],
            ['title' => 'Membership', 'url' => '/membership', 'type' => 'custom', 'target' => '_self', 'order' => 6, 'is_visible' => true],
            ['title' => 'Photo Gallery', 'url' => '/gallery', 'type' => 'custom', 'target' => '_self', 'order' => 7, 'is_visible' => true],
            ['title' => 'Contact Us', 'url' => '/contact', 'type' => 'custom', 'target' => '_self', 'order' => 8, 'is_visible' => true],
        ];

        foreach ($headerItems as $item) {
            MenuItem::firstOrCreate(
                ['menu_id' => $headerMenu->id, 'title' => $item['title']],
                array_merge($item, ['menu_id' => $headerMenu->id])
            );
        }

        // Create Footer Menu
        $footerMenu = Menu::firstOrCreate(
            ['location' => 'footer'],
            [
                'name' => 'Footer Navigation',
                'is_active' => true,
            ]
        );

        // Create Footer Menu Items
        $footerItems = [
            ['title' => 'About Us', 'url' => '/about', 'type' => 'custom', 'target' => '_self', 'order' => 1, 'is_visible' => true],
            ['title' => 'Privacy Policy', 'url' => '/privacy-policy', 'type' => 'custom', 'target' => '_self', 'order' => 2, 'is_visible' => true],
            ['title' => 'Terms of Service', 'url' => '/terms', 'type' => 'custom', 'target' => '_self', 'order' => 3, 'is_visible' => true],
            ['title' => 'Contact', 'url' => '/contact', 'type' => 'custom', 'target' => '_self', 'order' => 4, 'is_visible' => true],
        ];

        foreach ($footerItems as $item) {
            MenuItem::firstOrCreate(
                ['menu_id' => $footerMenu->id, 'title' => $item['title']],
                array_merge($item, ['menu_id' => $footerMenu->id])
            );
        }

        // Create Topbar Menu
        $topbarMenu = Menu::firstOrCreate(
            ['location' => 'topbar'],
            [
                'name' => 'Top Bar Links',
                'is_active' => true,
            ]
        );

        // Create Topbar Menu Items
        $topbarItems = [
            ['title' => 'FAQs', 'url' => '/faqs', 'type' => 'custom', 'target' => '_self', 'order' => 1, 'is_visible' => true],
            ['title' => 'Member Login', 'url' => '/login', 'type' => 'custom', 'target' => '_self', 'order' => 2, 'is_visible' => true],
        ];

        foreach ($topbarItems as $item) {
            MenuItem::firstOrCreate(
                ['menu_id' => $topbarMenu->id, 'title' => $item['title']],
                array_merge($item, ['menu_id' => $topbarMenu->id])
            );
        }
    }
}

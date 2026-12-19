<?php

namespace Database\Seeders;

use App\Models\HistoryItem;
use Illuminate\Database\Seeder;

class HistoryItemSeeder extends Seeder
{
    public function run(): void
    {
        $timeline = [
            ['year_label' => '1906',        'title' => 'IESL Founded',           'description' => 'The Institution of Engineers, Sri Lanka was established as the first professional engineering body in South Asia', 'icon' => 'fa-flag',     'icon_color' => 'brand',   'sort_order' => 10],
            ['year_label' => '1968',        'title' => 'Royal Charter',          'description' => 'IESL received its Royal Charter, becoming a chartered professional body recognised internationally',              'icon' => 'fa-landmark', 'icon_color' => 'emerald', 'sort_order' => 20],
            ['year_label' => '1995',        'title' => 'WA Chapter Established', 'description' => 'The Western Australia Chapter of IESL was founded by pioneering Sri Lankan engineers in Perth',                  'icon' => 'fa-building', 'icon_color' => 'accent',  'sort_order' => 30],
            ['year_label' => '2000',        'title' => 'Membership Growth',      'description' => 'Chapter membership grew to over 100 members with regular technical events and networking sessions',                'icon' => 'fa-users',    'icon_color' => 'purple',  'sort_order' => 40],
            ['year_label' => '2010',        'title' => 'Industry Recognition',   'description' => 'IESL WA gained recognition from Engineers Australia and established formal collaboration agreements',               'icon' => 'fa-award',    'icon_color' => 'brand',   'sort_order' => 50],
            ['year_label' => '2020',        'title' => 'Digital Transformation', 'description' => 'Embraced digital platforms to continue serving members during challenging times with virtual events',               'icon' => 'fa-laptop',   'icon_color' => 'emerald', 'sort_order' => 60],
            ['year_label' => 'Present Day', 'title' => 'Thriving Community',     'description' => 'Today, IESL WA continues to grow with 500+ members, hosting numerous events annually',                            'icon' => 'fa-star',     'icon_color' => 'accent',  'sort_order' => 70],
        ];

        foreach ($timeline as $item) {
            HistoryItem::updateOrCreate(
                ['type' => 'timeline', 'title' => $item['title']],
                array_merge($item, ['type' => 'timeline', 'is_active' => true])
            );
        }

        $cards = [
            ['title' => 'Dedication',    'description' => 'Generations of dedicated volunteers have built IESL WA into the thriving organisation it is today',          'icon' => 'fa-heart',     'icon_color' => 'brand',   'sort_order' => 10],
            ['title' => 'Collaboration', 'description' => 'Strong partnerships with industry, academia, and community organisations have amplified our impact',          'icon' => 'fa-handshake', 'icon_color' => 'emerald', 'sort_order' => 20],
            ['title' => 'Growth',        'description' => 'From humble beginnings with a handful of members, we\'ve grown into a vibrant community of 500+ engineers', 'icon' => 'fa-seedling',  'icon_color' => 'accent',  'sort_order' => 30],
        ];

        foreach ($cards as $card) {
            HistoryItem::updateOrCreate(
                ['type' => 'value_card', 'title' => $card['title']],
                array_merge($card, ['type' => 'value_card', 'is_active' => true])
            );
        }
    }
}

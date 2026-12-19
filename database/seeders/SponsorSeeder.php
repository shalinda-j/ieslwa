<?php

namespace Database\Seeders;

use App\Models\Sponsor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class SponsorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing sponsor logos from storage
        $existingLogos = [];
        $sponsorsPath = storage_path('app/public/sponsors');

        if (File::isDirectory($sponsorsPath)) {
            $files = File::files($sponsorsPath);
            foreach ($files as $file) {
                if (in_array(strtolower($file->getExtension()), ['png', 'jpg', 'jpeg', 'gif', 'svg'])) {
                    $existingLogos[] = 'sponsors/'.$file->getFilename();
                }
            }
        }

        $sponsors = [
            [
                'name' => 'Engineers Australia',
                'logo_path' => $existingLogos[0] ?? null,
                'website_url' => 'https://www.engineersaustralia.org.au/',
                'tier' => 'principal',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'IESL Sri Lanka',
                'logo_path' => $existingLogos[1] ?? null,
                'website_url' => 'https://iesl.lk/',
                'tier' => 'gold',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Perth Convention Centre',
                'logo_path' => $existingLogos[2] ?? null,
                'website_url' => 'https://www.pcec.com.au/',
                'tier' => 'silver',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'WA Engineers',
                'logo_path' => $existingLogos[3] ?? null,
                'website_url' => null,
                'tier' => 'bronze',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Tech Partners',
                'logo_path' => null, // No image available - will show placeholder
                'website_url' => null,
                'tier' => 'partner',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($sponsors as $sponsor) {
            Sponsor::updateOrCreate(
                ['name' => $sponsor['name']],
                $sponsor
            );
        }

        $this->command->info('Sample sponsors created! Please upload actual logos from Admin Panel → Sponsors');
    }
}

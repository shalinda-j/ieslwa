<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $announcements = [
            [
                'title' => 'IESL WA Annual General Meeting 2025',
                'content' => '<p>The IESL Western Australia Chapter Annual General Meeting (AGM) will be held in Perth. All financial members are invited to attend. The AGM will cover the review of the 2024-2025 committee activities, financial report, and election of office bearers for the 2025-2026 term.</p><p>Date: To be announced<br>Venue: Perth CBD<br>RSVP required by email to info@iesl-wa.org</p>',
                'announcement_type' => 'general',
                'priority' => 'high',
                'is_active' => true,
                'show_on_homepage' => true,
                'target_audience' => 'all',
                'start_date' => now(),
                'end_date' => now()->addMonths(3),
            ],
            [
                'title' => 'New Membership Applications Now Open',
                'content' => '<p>We are pleased to announce that IESL WA is now accepting new membership applications for 2025. Whether you are a recent graduate or an experienced professional, there is a membership category for you.</p><p>Benefits include: Access to professional development events, networking opportunities, CPD certification, and connection to the global IESL network. Apply online or contact us for more information.</p>',
                'announcement_type' => 'general',
                'priority' => 'medium',
                'is_active' => true,
                'show_on_homepage' => true,
                'target_audience' => 'all',
                'start_date' => now(),
                'end_date' => now()->addMonths(6),
            ],
            [
                'title' => 'Upcoming Technical Seminar: Future of Engineering in Australia',
                'content' => '<p>Join us for an exciting technical seminar featuring leading industry experts discussing the future landscape of engineering in Australia. Topics include: Infrastructure development, sustainable engineering, AI in engineering, and career opportunities for migrant engineers.</p><p>This is a CPD-accredited event. Registration required.</p>',
                'announcement_type' => 'event',
                'priority' => 'medium',
                'is_active' => true,
                'show_on_homepage' => true,
                'target_audience' => 'all',
                'start_date' => now(),
                'end_date' => now()->addMonths(2),
            ],
            [
                'title' => 'Community Citizen of the Year Award 2024',
                'content' => '<p>We congratulate one of our esteemed members who was awarded the Community Citizen of the Year Award 2024 for their outstanding contribution to the engineering community and public service in Western Australia.</p><p>This recognition highlights the positive impact Sri Lankan engineers make in our local community.</p>',
                'announcement_type' => 'general',
                'priority' => 'medium',
                'is_active' => true,
                'show_on_homepage' => true,
                'target_audience' => 'all',
                'start_date' => now()->subDays(30),
                'end_date' => now()->addMonths(1),
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::updateOrCreate(
                ['title' => $announcement['title']],
                $announcement
            );
        }

        $this->command->info('Seeded '.count($announcements).' announcements.');
    }
}

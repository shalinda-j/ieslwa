<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Carousel;
use App\Models\Event;
use App\Models\Faq;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();
        $this->seedContactInfo();
        $this->seedCarousels();
        $this->seedAnnouncements();
        $this->seedEvents();
        $this->seedNews();
        $this->seedPages();
        $this->seedFaqs();
    }

    private function seedSettings(): void
    {
        $settings = [
            // General Site Settings
            ['key' => 'site_name', 'value' => 'IESL WA', 'type' => 'text', 'group_name' => 'general', 'description' => 'Site Name'],
            ['key' => 'site_tagline', 'value' => 'Institution of Engineers, Sri Lanka - Western Australia Chapter', 'type' => 'text', 'group_name' => 'general', 'description' => 'Site Tagline'],
            ['key' => 'site_email', 'value' => 'info@iesl-wa.org', 'type' => 'text', 'group_name' => 'general', 'description' => 'Contact Email'],
            ['key' => 'site_phone', 'value' => '+61 412 345 678', 'type' => 'text', 'group_name' => 'general', 'description' => 'Contact Phone'],
            ['key' => 'site_address', 'value' => 'Perth, Western Australia, Australia', 'type' => 'text', 'group_name' => 'general', 'description' => 'Physical Address'],
            ['key' => 'site_facebook', 'value' => 'https://facebook.com/ieslwa', 'type' => 'text', 'group_name' => 'social', 'description' => 'Facebook URL'],
            ['key' => 'site_linkedin', 'value' => 'https://linkedin.com/company/ieslwa', 'type' => 'text', 'group_name' => 'social', 'description' => 'LinkedIn URL'],
            ['key' => 'site_twitter', 'value' => 'https://twitter.com/ieslwa', 'type' => 'text', 'group_name' => 'social', 'description' => 'Twitter URL'],
            ['key' => 'site_youtube', 'value' => 'https://youtube.com/ieslwa', 'type' => 'text', 'group_name' => 'social', 'description' => 'YouTube URL'],

            // Home page settings
            ['key' => 'home_welcome_title', 'value' => 'Welcome to IESL WA', 'type' => 'text', 'group_name' => 'homepage', 'description' => 'Hero Title'],
            ['key' => 'home_welcome_subtitle', 'value' => 'Institution of Engineers, Sri Lanka — Western Australia Chapter', 'type' => 'text', 'group_name' => 'homepage', 'description' => 'Hero Subtitle'],
            ['key' => 'home_welcome_desc', 'value' => 'Connecting Sri Lankan engineers in Western Australia. Advancing excellence, fostering innovation, and building a stronger professional community.', 'type' => 'text', 'group_name' => 'homepage', 'description' => 'Hero Description'],
            ['key' => 'home_stats_members', 'value' => '500+', 'type' => 'text', 'group_name' => 'homepage', 'description' => 'Members stat'],
            ['key' => 'home_stats_events', 'value' => '100+', 'type' => 'text', 'group_name' => 'homepage', 'description' => 'Events stat'],
            ['key' => 'home_stats_years', 'value' => '25+', 'type' => 'text', 'group_name' => 'homepage', 'description' => 'Years stat'],
            ['key' => 'home_stats_global', 'value' => 'Global', 'type' => 'text', 'group_name' => 'homepage', 'description' => 'Global reach stat'],
            ['key' => 'home_about_title', 'value' => 'Empowering Engineers,', 'type' => 'text', 'group_name' => 'homepage', 'description' => 'About section title'],
            ['key' => 'home_about_subtitle', 'value' => 'Building the Future', 'type' => 'text', 'group_name' => 'homepage', 'description' => 'About section subtitle'],
            ['key' => 'home_about_excerpt', 'value' => 'The Institution of Engineers, Sri Lanka (IESL) Western Australia Chapter is the professional home for Sri Lankan engineers living in WA. Established to serve the growing community of engineering professionals who have made Western Australia their home, we provide a platform for networking, professional development, and community engagement. IESL WA is a not-for-profit organisation governed by a volunteer committee of dedicated professionals.', 'type' => 'textarea', 'group_name' => 'homepage', 'description' => 'About section excerpt'],
            ['key' => 'home_about_external_link', 'value' => 'https://iesl.lk', 'type' => 'text', 'group_name' => 'homepage', 'description' => 'External link URL'],
            ['key' => 'home_about_external_link_text', 'value' => 'Visit IESL Sri Lanka', 'type' => 'text', 'group_name' => 'homepage', 'description' => 'External link text'],
            ['key' => 'home_cta_title', 'value' => 'Ready to Join IESL WA?', 'type' => 'text', 'group_name' => 'homepage', 'description' => 'CTA Title'],
            ['key' => 'home_cta_desc', 'value' => 'Become part of a vibrant community of Sri Lankan engineering professionals in Western Australia and take your career to the next level.', 'type' => 'textarea', 'group_name' => 'homepage', 'description' => 'CTA Description'],

            // Contact settings
            ['key' => 'contact_address', 'value' => 'Perth, Western Australia, Australia', 'type' => 'text', 'group_name' => 'contact', 'description' => 'Address'],
            ['key' => 'contact_email', 'value' => 'info@iesl-wa.org', 'type' => 'text', 'group_name' => 'contact', 'description' => 'Email'],
            ['key' => 'contact_phone', 'value' => '+61 412 345 678', 'type' => 'text', 'group_name' => 'contact', 'description' => 'Phone'],
            ['key' => 'google_maps_embed', 'value' => 'https://maps.google.com/maps?q=Perth,+Western+Australia&output=embed', 'type' => 'text', 'group_name' => 'contact', 'description' => 'Google Maps embed URL'],

            // SEO settings
            ['key' => 'meta_description', 'value' => 'IESL WA - The Institution of Engineers, Sri Lanka Western Australia Chapter. A professional body for Sri Lankan engineers in WA providing networking, CPD, and community support.', 'type' => 'textarea', 'group_name' => 'seo', 'description' => 'Meta Description'],
            ['key' => 'meta_keywords', 'value' => 'IESL WA, Sri Lankan engineers, Western Australia, professional engineering, IESL chapter, engineering community, CPD, professional development', 'type' => 'text', 'group_name' => 'seo', 'description' => 'Meta Keywords'],

            // Footer settings
            ['key' => 'footer_about', 'value' => 'IESL WA is the Western Australia Chapter of the Institution of Engineers, Sri Lanka. A not-for-profit organisation connecting Sri Lankan engineering professionals across WA.', 'type' => 'textarea', 'group_name' => 'footer', 'description' => 'Footer About text'],
            ['key' => 'footer_copyright', 'value' => '© '.date('Y').' IESL WA. All rights reserved.', 'type' => 'text', 'group_name' => 'footer', 'description' => 'Footer copyright'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }

    private function seedContactInfo(): void
    {
        $contacts = [
            [
                'type' => 'email',
                'label' => 'General Enquiries',
                'value' => 'info@iesl-wa.org',
                'icon' => 'fas fa-envelope',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'type' => 'phone',
                'label' => 'Phone',
                'value' => '+61 412 345 678',
                'icon' => 'fas fa-phone',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'type' => 'address',
                'label' => 'Location',
                'value' => 'Perth, Western Australia, Australia',
                'icon' => 'fas fa-map-marker-alt',
                'is_active' => true,
                'order' => 3,
            ],
        ];

        foreach ($contacts as $contact) {
            \App\Models\ContactInfo::updateOrCreate(
                ['type' => $contact['type'], 'label' => $contact['label']],
                $contact
            );
        }
    }

    private function seedCarousels(): void
    {
        $carousels = [
            [
                'title' => 'Welcome to IESL WA',
                'subtitle' => 'Institution of Engineers, Sri Lanka — Western Australia Chapter',
                'description' => 'Connecting Sri Lankan engineers in Western Australia. Advancing excellence, fostering innovation, and building a stronger professional community.',
                'image_path' => '',
                'opacity' => 60,
                'button_text' => 'Become a Member',
                'button_link' => '/membership/apply',
                'button_text_secondary' => 'View Events',
                'button_link_secondary' => '/events',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Professional Development',
                'subtitle' => 'Advance Your Engineering Career',
                'description' => 'Access CPD programs, technical workshops, seminars, and networking events designed for engineering professionals in Western Australia.',
                'image_path' => '',
                'opacity' => 60,
                'button_text' => 'Explore Events',
                'button_link' => '/events',
                'button_text_secondary' => 'Learn More',
                'button_link_secondary' => '/about',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Join Our Community',
                'subtitle' => 'A Vibrant Network of Sri Lankan Engineers',
                'description' => 'Be part of a growing community of over 500 Sri Lankan engineering professionals in Western Australia. Network, grow, and succeed together.',
                'image_path' => '',
                'opacity' => 60,
                'button_text' => 'Apply for Membership',
                'button_link' => '/membership/apply',
                'button_text_secondary' => 'Contact Us',
                'button_link_secondary' => '/contact',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($carousels as $carousel) {
            Carousel::updateOrCreate(
                ['title' => $carousel['title']],
                $carousel
            );
        }
    }

    private function seedAnnouncements(): void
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
            ],
            [
                'title' => 'New Membership Applications Now Open',
                'content' => '<p>We are pleased to announce that IESL WA is now accepting new membership applications for 2025. Whether you are a recent graduate or an experienced professional, there is a membership category for you.</p><p>Benefits include: Access to professional development events, networking opportunities, CPD certification, and connection to the global IESL network. Apply online or contact us for more information.</p>',
                'announcement_type' => 'general',
                'priority' => 'medium',
                'is_active' => true,
                'show_on_homepage' => true,
                'target_audience' => 'all',
            ],
            [
                'title' => 'Upcoming Technical Seminar: Future of Engineering in Australia',
                'content' => '<p>Join us for an exciting technical seminar featuring leading industry experts discussing the future landscape of engineering in Australia. Topics include: Infrastructure development, sustainable engineering, AI in engineering, and career opportunities for migrant engineers.</p><p>This is a CPD-accredited event. Registration required.</p>',
                'announcement_type' => 'event',
                'priority' => 'medium',
                'is_active' => true,
                'show_on_homepage' => true,
                'target_audience' => 'all',
            ],
            [
                'title' => 'IESL WA Newsletter - Edition 2025',
                'content' => '<p>The latest edition of the IESL WA Newsletter is now available. This edition features member spotlights, event highlights from 2024, upcoming CPD opportunities, and important updates from the committee.</p><p>Download the newsletter from our website or contact us to receive a copy.</p>',
                'announcement_type' => 'general',
                'priority' => 'low',
                'is_active' => true,
                'show_on_homepage' => true,
                'target_audience' => 'all',
            ],
            [
                'title' => 'Migration Skills Assessment (MSA) Information Session',
                'content' => '<p>IESL WA will be hosting an information session on the Migration Skills Assessment (MSA) process for engineers seeking Australian permanent residency. Our experienced members will guide you through the assessment process, documentation requirements, and tips for a successful application.</p><p>This free session is open to all IESL members and the broader Sri Lankan engineering community in WA.</p>',
                'announcement_type' => 'event',
                'priority' => 'high',
                'is_active' => true,
                'show_on_homepage' => true,
                'target_audience' => 'members',
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::updateOrCreate(
                ['title' => $announcement['title']],
                $announcement
            );
        }
    }

    private function seedEvents(): void
    {
        $categoryId = \App\Models\EventCategory::first()?->id ?? 1;

        $events = [
            [
                'title' => 'IESL WA Annual Networking Dinner 2025',
                'slug' => 'iesl-wa-annual-networking-dinner-2025',
                'description' => 'Join us for the IESL WA Annual Networking Dinner - our flagship event of the year! Connect with fellow Sri Lankan engineers from across Western Australia in a relaxed and celebratory atmosphere. The evening will feature keynote speeches from industry leaders, recognition of outstanding member contributions, and the announcement of the IESL WA Citizen of the Year Award. Spouses and partners are warmly welcome.',
                'event_type' => 'other',
                'category_id' => $categoryId,
                'venue' => 'Crown Perth, Grand Ballroom, Perth WA',
                'venue_type' => 'physical',
                'start_date' => now()->addMonths(2)->format('Y-m-d'),
                'end_date' => now()->addMonths(2)->format('Y-m-d'),
                'start_time' => '18:30:00',
                'end_time' => '23:00:00',
                'registration_deadline' => now()->addMonths(1)->addWeeks(3)->format('Y-m-d'),
                'max_participants' => 200,
                'current_participants' => 0,
                'registration_fee' => 80.00,
                'member_fee' => 60.00,
                'status' => 'published',
                'is_featured' => true,
                'cpd_points' => 0,
                'organizer' => 'IESL WA Committee',
                'contact_email' => 'info@iesl-wa.org',
            ],
            [
                'title' => 'CPD Workshop: Engineers Australia Competency Framework',
                'slug' => 'cpd-workshop-ea-competency-framework',
                'description' => 'This CPD workshop is designed to help IESL members understand and navigate the Engineers Australia (EA) Competency Framework for migration skills assessment. Our experienced presenters will walk through the competency elements, provide guidance on writing your competency demonstration report (CDR), and share tips for a successful assessment. This session is particularly valuable for engineers seeking permanent residency in Australia.',
                'event_type' => 'workshop',
                'category_id' => $categoryId,
                'venue' => 'Online - Zoom',
                'venue_type' => 'online',
                'online_link' => 'https://zoom.us/j/ieslwa',
                'start_date' => now()->addWeeks(3)->format('Y-m-d'),
                'end_date' => now()->addWeeks(3)->format('Y-m-d'),
                'start_time' => '10:00:00',
                'end_time' => '13:00:00',
                'registration_deadline' => now()->addWeeks(2)->format('Y-m-d'),
                'max_participants' => 50,
                'current_participants' => 0,
                'registration_fee' => 25.00,
                'member_fee' => 0.00,
                'status' => 'published',
                'is_featured' => true,
                'cpd_points' => 3.0,
                'organizer' => 'IESL WA Professional Development Committee',
                'contact_email' => 'info@iesl-wa.org',
            ],
            [
                'title' => 'Technical Seminar: Sustainable Infrastructure in WA',
                'slug' => 'technical-seminar-sustainable-infrastructure-wa',
                'description' => 'An in-depth technical seminar exploring sustainable infrastructure development in Western Australia. Industry experts will present on current major projects, green building standards, sustainable materials, and the role of engineers in shaping WA\'s sustainable future. Earn CPD points while gaining valuable insights into the local engineering landscape.',
                'event_type' => 'seminar',
                'category_id' => $categoryId,
                'venue' => 'Engineers Australia, 712 Murray Street, Perth WA 6000',
                'venue_type' => 'physical',
                'start_date' => now()->addMonth()->format('Y-m-d'),
                'end_date' => now()->addMonth()->format('Y-m-d'),
                'start_time' => '17:30:00',
                'end_time' => '20:00:00',
                'registration_deadline' => now()->addWeeks(3)->format('Y-m-d'),
                'max_participants' => 80,
                'current_participants' => 0,
                'registration_fee' => 20.00,
                'member_fee' => 0.00,
                'status' => 'published',
                'is_featured' => false,
                'cpd_points' => 2.0,
                'organizer' => 'IESL WA Committee',
                'contact_email' => 'info@iesl-wa.org',
            ],
            [
                'title' => 'New Members Welcome Lunch',
                'slug' => 'new-members-welcome-lunch-2025',
                'description' => 'A warm welcome for all new IESL WA members who have joined in 2024-2025. This is a relaxed lunch gathering where new members can meet the committee, connect with long-standing members, learn about the various activities and opportunities available, and get the most out of their IESL WA membership. Partners and family members are welcome.',
                'event_type' => 'other',
                'category_id' => $categoryId,
                'venue' => 'Sri Pattaya Restaurant, Perth CBD',
                'venue_type' => 'physical',
                'start_date' => now()->addWeeks(6)->format('Y-m-d'),
                'end_date' => now()->addWeeks(6)->format('Y-m-d'),
                'start_time' => '12:00:00',
                'end_time' => '14:30:00',
                'registration_deadline' => now()->addWeeks(5)->format('Y-m-d'),
                'max_participants' => 40,
                'current_participants' => 0,
                'registration_fee' => 30.00,
                'member_fee' => 20.00,
                'status' => 'published',
                'is_featured' => false,
                'cpd_points' => 0,
                'organizer' => 'IESL WA Membership Committee',
                'contact_email' => 'info@iesl-wa.org',
            ],
            [
                'title' => 'Webinar: Career Transition for Sri Lankan Engineers in Australia',
                'slug' => 'webinar-career-transition-sri-lankan-engineers',
                'description' => 'A panel webinar featuring experienced Sri Lankan engineers who have successfully built their careers in Australia. Our panellists will share their personal journeys, the challenges they overcame, strategies for job hunting, CV preparation for the Australian market, interview tips, and how to leverage your IESL credentials. There will be an extended Q&A session for attendees.',
                'event_type' => 'webinar',
                'category_id' => $categoryId,
                'venue' => 'Online - Zoom',
                'venue_type' => 'online',
                'online_link' => 'https://zoom.us/j/ieslwa-webinar',
                'start_date' => now()->addWeeks(2)->format('Y-m-d'),
                'end_date' => now()->addWeeks(2)->format('Y-m-d'),
                'start_time' => '19:00:00',
                'end_time' => '21:00:00',
                'registration_deadline' => now()->addWeek()->addDays(5)->format('Y-m-d'),
                'max_participants' => 100,
                'current_participants' => 0,
                'registration_fee' => 0.00,
                'member_fee' => 0.00,
                'status' => 'published',
                'is_featured' => true,
                'cpd_points' => 2.0,
                'organizer' => 'IESL WA Committee',
                'contact_email' => 'info@iesl-wa.org',
            ],
        ];

        foreach ($events as $event) {
            Event::updateOrCreate(
                ['slug' => $event['slug']],
                $event
            );
        }
    }

    private function seedNews(): void
    {
        $categoryId = NewsCategory::first()?->id ?? 1;
        $adminUserId = \App\Models\User::first()?->id ?? 1;

        $newsItems = [
            [
                'title' => 'IESL WA Celebrates 25 Years of Excellence in Western Australia',
                'slug' => 'iesl-wa-celebrates-25-years-of-excellence',
                'summary' => 'The IESL Western Australia Chapter marks a significant milestone, celebrating 25 years of serving the Sri Lankan engineering community in WA with professional development, networking, and community support.',
                'content' => '<h2>A Quarter Century of Engineering Excellence</h2><p>The Institution of Engineers, Sri Lanka (IESL) Western Australia Chapter is proud to celebrate 25 years of serving the Sri Lankan engineering community in Western Australia. What began as a small gathering of Sri Lankan engineers in Perth has grown into a vibrant professional organisation with over 500 members across various engineering disciplines.</p><h3>Our Journey</h3><p>Founded in the late 1990s, IESL WA has been a cornerstone of support for Sri Lankan engineers making their home in Western Australia. Over the years, we have organised hundreds of professional development events, helped countless members navigate the Australian engineering landscape, and built lasting connections within the broader WA engineering community.</p><h3>Looking Ahead</h3><p>As we celebrate this milestone, we renew our commitment to our members and to the engineering profession. Our plans for the coming years include expanded CPD programs, stronger industry partnerships, and new initiatives to support early-career engineers and recent arrivals.</p><p>We thank all our members, past and present, committee volunteers, and sponsors for making IESL WA what it is today.</p>',
                'category_id' => $categoryId,
                'author_id' => $adminUserId,
                'views' => 0,
                'is_featured' => true,
                'status' => 'published',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'IESL WA Hosts Successful MSA Information Session',
                'slug' => 'iesl-wa-hosts-successful-msa-information-session',
                'summary' => 'Over 60 engineers attended IESL WA\'s recent Migration Skills Assessment information session, gaining valuable insights into the EA assessment process for Australian permanent residency.',
                'content' => '<h2>MSA Information Session Draws Large Crowd</h2><p>IESL WA recently hosted a highly successful Migration Skills Assessment (MSA) Information Session that attracted over 60 engineers from across Perth. The event, held at a central Perth venue, provided attendees with comprehensive guidance on the Engineers Australia assessment process — a critical step for many Sri Lankan engineers seeking Australian permanent residency.</p><h3>What Was Covered</h3><p>The session featured presentations from IESL WA members who have successfully completed the EA assessment, covering topics such as the Competency Demonstration Report (CDR), knowledge assessment requirements, and common pitfalls to avoid. A panel Q&A allowed attendees to ask specific questions about their situations.</p><h3>Feedback</h3><p>"This was exactly what I needed," said one attendee. "Having people who have been through the process guide us was invaluable." The overwhelming positive response has led the committee to plan further sessions in the coming months.</p><p>Members interested in attending future sessions can register their interest via email at info@iesl-wa.org.</p>',
                'category_id' => $categoryId,
                'author_id' => $adminUserId,
                'views' => 0,
                'is_featured' => true,
                'status' => 'published',
                'published_at' => now()->subWeeks(2),
            ],
            [
                'title' => 'New Committee Elected at IESL WA AGM 2024-2025',
                'slug' => 'new-committee-elected-iesl-wa-agm-2024-2025',
                'summary' => 'IESL WA held its Annual General Meeting, electing a new committee to lead the organisation through 2024-2025. The incoming committee brings a diverse range of expertise and fresh ideas for the chapter.',
                'content' => '<h2>New Committee Takes Charge</h2><p>IESL WA recently held its Annual General Meeting (AGM) where a new committee was elected to serve for the 2024-2025 term. The AGM was well attended by financial members who gathered to review the chapter\'s activities from the previous year and to elect the incoming leadership team.</p><h3>AGM Highlights</h3><p>The outgoing committee presented a comprehensive report of the year\'s activities, including events organised, membership growth, and financial health of the chapter. The treasurer\'s report showed a healthy financial position, enabling the chapter to plan ambitious programs for the coming year.</p><h3>Incoming Committee</h3><p>The newly elected committee comprises professionals from diverse engineering disciplines — civil, mechanical, electrical, and IT — bringing a wealth of experience to the table. The new President expressed enthusiasm for the year ahead, with plans to strengthen industry connections, expand the CPD program, and grow the membership base.</p><p>The full list of office bearers is available on our website under About Us > Committees.</p>',
                'category_id' => $categoryId,
                'author_id' => $adminUserId,
                'views' => 0,
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subMonths(1),
            ],
            [
                'title' => 'IESL WA Partners with Engineers Australia for CPD Events',
                'slug' => 'iesl-wa-partners-engineers-australia-cpd-events',
                'summary' => 'IESL WA has formalised a partnership with Engineers Australia Western Australia Division to deliver joint CPD events, providing members with access to a broader range of professional development opportunities.',
                'content' => '<h2>Strategic Partnership for Professional Development</h2><p>IESL WA is pleased to announce a strategic partnership with Engineers Australia (EA) Western Australia Division to deliver joint Continuing Professional Development (CPD) events. This collaboration marks a significant step in providing IESL WA members with access to a broader range of high-quality professional development opportunities.</p><h3>Benefits for Members</h3><p>Through this partnership, IESL WA members will be able to attend select EA events at member rates, access EA\'s extensive technical resources, and participate in combined networking events. The partnership also facilitates smoother pathways for IESL members pursuing EA membership.</p><h3>About the Partnership</h3><p>"This partnership reflects our shared commitment to engineering excellence and professional development," said the IESL WA President. "We look forward to working with EA to deliver outstanding events that benefit engineers across Western Australia."</p><p>The first joint event under this partnership — a technical seminar on sustainable infrastructure — is scheduled for next month. Details will be announced shortly.</p>',
                'category_id' => $categoryId,
                'author_id' => $adminUserId,
                'views' => 0,
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subWeeks(3),
            ],
            [
                'title' => 'Member Spotlight: Engineering Success Stories from the WA Community',
                'slug' => 'member-spotlight-engineering-success-stories',
                'summary' => 'This month we shine a spotlight on some of our outstanding members who have achieved remarkable milestones in their engineering careers in Western Australia.',
                'content' => '<h2>Celebrating Our Members\' Achievements</h2><p>Each month, IESL WA celebrates the achievements of our members who are making significant contributions to the engineering profession in Western Australia. This edition features three members who have recently reached exciting milestones in their careers.</p><h3>Engineering Excellence in the WA Resources Sector</h3><p>Several of our members are leading major engineering projects across WA\'s resources, infrastructure, and construction sectors. Their work spans mine site design, water treatment facilities, transportation infrastructure, and building services — demonstrating the breadth and depth of engineering talent within the IESL WA community.</p><h3>Recognition and Achievement</h3><p>We congratulate all members who have achieved professional registration, secured leadership roles, completed higher qualifications, or made significant contributions to their organisations. Your success is an inspiration to the entire IESL WA community.</p><p>If you have an achievement you would like to share, please contact us at info@iesl-wa.org for the opportunity to be featured in a future spotlight.</p>',
                'category_id' => $categoryId,
                'author_id' => $adminUserId,
                'views' => 0,
                'is_featured' => true,
                'status' => 'published',
                'published_at' => now()->subWeeks(1),
            ],
        ];

        foreach ($newsItems as $news) {
            News::updateOrCreate(
                ['slug' => $news['slug']],
                $news
            );
        }
    }

    private function seedPages(): void
    {
        $pages = [
            [
                'title' => 'Mission & Vision',
                'slug' => 'mission-vision',
                'content' => '<h2>Our Vision</h2><p>To be the leading professional body for Sri Lankan engineers in Western Australia, recognised for engineering excellence, innovation, and strong community values.</p><h2>Our Mission</h2><p>IESL WA exists to serve the Sri Lankan engineering community in Western Australia by:</p><ul><li>Providing a professional network and community for Sri Lankan engineers</li><li>Delivering high-quality continuing professional development (CPD) programs</li><li>Supporting members in their career development and professional registration journeys</li><li>Fostering connections between Sri Lankan engineers and the broader WA engineering industry</li><li>Promoting the IESL brand and maintaining high professional standards among members</li><li>Supporting members and their families in settling into life in Western Australia</li></ul><h2>Strategic Goals 2024-2026</h2><p><strong>1. Membership Growth:</strong> Grow active membership to 600+ by 2026 through targeted outreach to Sri Lankan engineers in WA.</p><p><strong>2. Professional Development:</strong> Deliver a minimum of 12 CPD-accredited events per year covering technical, leadership, and career development topics.</p><p><strong>3. Industry Partnerships:</strong> Establish formal partnerships with at least five major engineering employers in WA to support member career opportunities.</p><p><strong>4. Community Engagement:</strong> Strengthen the sense of community among members through regular social events, family activities, and welfare support initiatives.</p><p><strong>5. Digital Transformation:</strong> Enhance the chapter\'s digital presence and online service delivery to improve member experience.</p>',
                'meta_description' => 'Learn about IESL WA\'s mission and vision for serving the Sri Lankan engineering community in Western Australia.',
                'status' => 'published',
            ],
            [
                'title' => 'Our History',
                'slug' => 'history',
                'content' => '<h2>The Story of IESL WA</h2><p>The IESL Western Australia Chapter was established in the late 1990s by a group of pioneering Sri Lankan engineers who recognised the need for a professional community to support their peers in Western Australia.</p><h2>The Institution of Engineers, Sri Lanka</h2><p>The Institution of Engineers, Sri Lanka (IESL) was founded in 1906 as the Engineering Association of Ceylon, making it one of the oldest engineering institutions in Asia. It was formally constituted as The Institution of Engineers, Sri Lanka in 1996 and is incorporated by an Act of Parliament.</p><p>IESL achieved a landmark milestone in 2014 when it became a signatory to the Washington Accord — an international accreditation agreement that recognises the substantial equivalency of engineering degree programmes accredited by its member bodies.</p><h2>IESL WA — Our Chapter\'s Journey</h2><p>The Western Australia Chapter of IESL was established to serve the growing Sri Lankan engineering community in WA. In the decades since its founding, the chapter has grown from a small social gathering into a formal professional organisation with hundreds of active members.</p><h3>Key Milestones</h3><ul><li><strong>Late 1990s:</strong> IESL WA Chapter established by founding members in Perth</li><li><strong>Early 2000s:</strong> Formal registration and first Annual General Meeting held</li><li><strong>2006:</strong> Chapter celebrates 100th anniversary of IESL founding with special events</li><li><strong>2014:</strong> IESL becomes signatory to the Washington Accord</li><li><strong>2015:</strong> Launch of IESL WA Newsletter</li><li><strong>2016:</strong> IESL WA Constitution amended and updated</li><li><strong>2020s:</strong> Digital transformation — launch of new website and online event delivery</li><li><strong>2024-2025:</strong> Celebrating 25+ years of serving the WA community</li></ul>',
                'meta_description' => 'Discover the history of IESL WA, from its founding in the late 1990s to the present day.',
                'status' => 'published',
            ],
            [
                'title' => 'Entry Requirements',
                'slug' => 'entry-requirements',
                'content' => '<h2>Membership Entry Requirements</h2><p>IESL WA welcomes applications from Sri Lankan engineers at all stages of their career. The following entry requirements apply for each membership category:</p><h3>Student Membership</h3><p>Open to students currently enrolled in an accredited engineering degree programme at an Australian or recognised international university.</p><ul><li>Current enrolment in an engineering programme</li><li>Proof of student status (student ID or enrolment letter)</li><li>Endorsement from two current IESL members (optional but encouraged)</li></ul><h3>Graduate Membership</h3><p>For recent graduates within 5 years of completing an accredited engineering degree.</p><ul><li>Bachelor\'s degree or higher in engineering from an accredited institution</li><li>Proof of graduation</li><li>Sri Lankan heritage (birth, citizenship, or long-term residency in Sri Lanka)</li></ul><h3>Associate Membership</h3><p>For engineers with 3+ years of professional experience.</p><ul><li>Accredited engineering degree</li><li>Minimum 3 years of relevant engineering experience</li><li>Two referee endorsements from current IESL members or registered engineers</li></ul><h3>Professional Membership (MIESL)</h3><p>For experienced engineers who meet the competency requirements.</p><ul><li>Accredited engineering degree (4-year programme)</li><li>Minimum 5 years of progressive engineering experience</li><li>Demonstration of competencies as per IESL requirements</li><li>Two endorsements from Professional Members or above</li><li>Current membership of IESL Sri Lanka (for MIESL status)</li></ul><h3>Fellow (FIESL)</h3><p>The highest grade of IESL membership, for distinguished engineers.</p><ul><li>Minimum 10 years of professional membership</li><li>Significant contributions to the engineering profession</li><li>Recommendation by the IESL WA Committee</li></ul><p>For detailed information on membership requirements, please contact us at info@iesl-wa.org or visit the IESL Sri Lanka website at iesl.lk.</p>',
                'meta_description' => 'Learn about the entry requirements for IESL WA membership categories.',
                'status' => 'published',
            ],
            [
                'title' => 'Code of Ethics',
                'slug' => 'code-of-ethics',
                'content' => '<h2>IESL Code of Ethics</h2><p>All members of IESL WA are bound by the Code of Ethics of the Institution of Engineers, Sri Lanka. The code sets out the professional and ethical obligations that members must uphold in their engineering practice.</p><h3>Fundamental Principles</h3><p>Engineers uphold and advance the integrity, honour, and dignity of the engineering profession by:</p><ul><li>Using their knowledge and skill for the enhancement of human welfare</li><li>Being honest and impartial, and serving with fidelity to the public, their employers and clients</li><li>Striving to increase the competence and prestige of the engineering profession</li><li>Supporting the professional and technical societies of their discipline</li></ul><h3>The Code</h3><h4>1. Public Safety and Welfare</h4><p>Engineers shall hold paramount the safety, health, and welfare of the public and shall consider environmental impact in the performance of their professional duties.</p><h4>2. Professional Competence</h4><p>Engineers shall perform services only in areas of their competence. Engineers shall continue their professional development throughout their careers and shall provide opportunities for the professional development of those engineers under their supervision.</p><h4>3. Integrity and Honesty</h4><p>Engineers shall act in such a manner as to uphold and enhance the honour, integrity, and dignity of the engineering profession. They shall not engage in deception or fraud.</p><h4>4. Conflict of Interest</h4><p>Engineers shall act in such a manner as to avoid conflicts of interest. Engineers shall promptly disclose to their employer or client any business association, interest, or circumstance that could influence their judgement or the quality of their services.</p><h4>5. Professional Conduct</h4><p>Engineers shall not attempt to injure, maliciously or falsely, directly or indirectly, the professional reputation, prospects, practice, or employment of other engineers, and shall treat all persons fairly regardless of such factors as race, religion, gender, disability, age, or national origin.</p><h4>6. Responsibility</h4><p>Engineers shall be objective and truthful in professional reports, statements, or testimony. They shall include all relevant and pertinent information in such reports, statements, or testimony, which should bear the date indicating when it was current.</p><h3>Disciplinary Matters</h3><p>Any breach of the Code of Ethics may be subject to disciplinary proceedings by the IESL WA Committee in consultation with IESL Sri Lanka. Members are encouraged to report any concerns to the committee confidentially.</p>',
                'meta_description' => 'The IESL WA Code of Ethics sets out the professional and ethical obligations of all members.',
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

    private function seedFaqs(): void
    {
        $faqs = [
            [
                'question' => 'Who can join IESL WA?',
                'answer' => 'IESL WA is open to Sri Lankan engineers (and those with Sri Lankan heritage) who are living, studying, or working in Western Australia. We also welcome engineers from other backgrounds who have a connection to the Sri Lankan engineering community. There are membership categories for students, graduates, associates, professional members, and fellows.',
                'category' => 'membership',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'question' => 'What are the annual membership fees?',
                'answer' => 'Membership fees vary by category: Student membership is $25/year, Graduate membership is $50/year, Associate membership is $65/year, Professional membership is $75/year, and Corporate membership is $500/year. Fees are reviewed annually by the committee. New members who join after July 1st may be eligible for a pro-rated fee for the first year.',
                'category' => 'membership',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'question' => 'How does IESL WA membership help with Engineers Australia (EA) assessment?',
                'answer' => 'While IESL WA membership does not directly satisfy EA\'s assessment requirements, our chapter provides invaluable support through information sessions on the Migration Skills Assessment (MSA) process, guidance from members who have successfully completed EA assessment, networking with experienced engineers who can provide referee endorsements, and CPD events that can strengthen your competency profile.',
                'category' => 'membership',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'question' => 'What CPD events does IESL WA offer?',
                'answer' => 'IESL WA offers a range of CPD-accredited events throughout the year including technical seminars, professional development workshops, webinars on engineering topics and career development, networking events, and joint events with Engineers Australia and other professional bodies. We aim to deliver a minimum of 12 CPD events per year. All events are advertised on our website and through member communications.',
                'category' => 'events',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'question' => 'How can I register for events?',
                'answer' => 'Event registration can be completed online through our website on the Events page. Simply find the event you wish to attend, click "Register" or "View Details", and follow the registration process. Payment can be made online by credit/debit card. Members receive discounted rates on most events. For assistance with registration, please email info@iesl-wa.org.',
                'category' => 'events',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'question' => 'How can I volunteer or get involved with the committee?',
                'answer' => 'IESL WA is run by volunteer committee members who contribute their time and skills to serve the community. Committee positions are elected at the Annual General Meeting (AGM). If you are interested in joining the committee or volunteering for specific initiatives, please contact us at info@iesl-wa.org. We also welcome volunteers for event coordination, social media, newsletter content, and mentorship programs.',
                'category' => 'general',
                'order' => 6,
                'is_active' => true,
            ],
            [
                'question' => 'Does IESL WA have a newsletter?',
                'answer' => 'Yes! IESL WA publishes a newsletter periodically featuring member news, event highlights, career opportunities, technical articles, and community updates. The newsletter is distributed to all financial members by email and is also available to download from the News section of our website. You can also subscribe to receive the newsletter even if you are not a member.',
                'category' => 'general',
                'order' => 7,
                'is_active' => true,
            ],
            [
                'question' => 'What is the process to apply for membership?',
                'answer' => 'To apply for IESL WA membership: 1) Complete the online application form on our website under Membership > Apply Now. 2) Submit all required supporting documents (degree certificate, CV, identity documents). 3) Your application will be reviewed by the membership committee. 4) You will receive a notification of the outcome by email. 5) Upon approval, you will be issued a membership number and can begin accessing member benefits. The process typically takes 2-4 weeks.',
                'category' => 'membership',
                'order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                $faq
            );
        }
    }
}

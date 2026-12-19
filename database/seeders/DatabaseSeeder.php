<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Production-safe: Only seeds reference data and system configuration.
     * Content data (sponsors, news, events, etc.) should be added via Admin Panel.
     */
    public function run(): void
    {
        // Seed reference data first (required for system operation)
        $this->call([
            MembershipTypeSeeder::class,
            EventCategorySeeder::class,
            NewsCategorySeeder::class,
            RolePermissionSeeder::class,
        ]);

        // Seed admin users (required for admin access)
        $this->call([
            AdminUserSeeder::class,
            SuperAdminSeeder::class,
        ]);

        // Seed system configuration (required for site operation)
        $this->call([
            MenuSeeder::class,
            ContactSettingsSeeder::class,
            PageSeeder::class,   // CMS content pages (mission, history, etc.)
            PagesSeeder::class,  // Footer legal pages (privacy-policy, terms-of-service)
        ]);

        // Seed file-based data (references actual files in public folder)
        $this->call([
            NewsletterSeeder::class,
        ]);

        // Note: Content data should be added via Admin Panel:
        // - Carousel items: Admin Panel → Carousel
        // - News articles: Admin Panel → News
        // - Events: Admin Panel → Events
        // - Announcements: Admin Panel → Announcements
        // - Sponsors: Admin Panel → Sponsors
        // - Committee Members: Admin Panel → Committee
        // - Gallery Albums: Admin Panel → Gallery
        // - Pages (About, Mission, etc.): Admin Panel → Pages

        $this->command->info('');
        $this->command->info('=== Production Database Seeded ===');
        $this->command->info('');
        $this->command->info('Reference Data: Roles, Permissions, Categories, Membership Types');
        $this->command->info('System Data: Admin Users, Menus, Settings, Contact Info');
        $this->command->info('File Data: Newsletters (13 PDFs)');
        $this->command->info('');
        $this->command->info('Content Data: Add via Admin Panel → Dashboard');
        $this->command->info('Admin Login: admin@iesl.org / password');
        $this->command->info('SuperAdmin Login: superadmin@iesl.lk');
        $this->command->info('');
    }
}

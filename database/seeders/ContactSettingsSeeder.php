<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class ContactSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Contact Information
            [
                'key' => 'contact_email',
                'value' => 'info@iesl-wa.org',
                'type' => 'email',
                'group_name' => 'contact',
                'description' => 'Main contact email address displayed on the website',
            ],
            [
                'key' => 'contact_phone',
                'value' => '+61 412 345 678',
                'type' => 'text',
                'group_name' => 'contact',
                'description' => 'Main contact phone number',
            ],
            [
                'key' => 'contact_address',
                'value' => 'Perth, Western Australia',
                'type' => 'textarea',
                'group_name' => 'contact',
                'description' => 'Physical address displayed on the contact page',
            ],
            [
                'key' => 'contact_map_embed',
                'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d108343.83416718544!2d115.75027005126866!3d-31.95465223380064!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2a32966cdb47733d%3A0x304f0b535df55d0!2sPerth%20WA%2C%20Australia!5e0!3m2!1sen!2slk!4v1709628000000!5m2!1sen!2slk',
                'type' => 'url',
                'group_name' => 'contact',
                'description' => 'Validated HTTPS Google Maps embed URL',
            ],

            // Social Media Links
            [
                'key' => 'social_facebook',
                'value' => 'https://facebook.com/ieslwa',
                'type' => 'url',
                'group_name' => 'social',
                'description' => 'Facebook page URL',
            ],
            [
                'key' => 'social_twitter',
                'value' => 'https://twitter.com/ieslwa',
                'type' => 'url',
                'group_name' => 'social',
                'description' => 'Twitter/X profile URL',
            ],
            [
                'key' => 'social_linkedin',
                'value' => 'https://linkedin.com/company/ieslwa',
                'type' => 'url',
                'group_name' => 'social',
                'description' => 'LinkedIn company page URL',
            ],
            [
                'key' => 'social_youtube',
                'value' => 'https://youtube.com/c/ieslwa',
                'type' => 'url',
                'group_name' => 'social',
                'description' => 'YouTube channel URL',
            ],

            // SMTP Settings
            [
                'key' => 'smtp_host',
                'value' => 'smtp.mailtrap.io',
                'type' => 'text',
                'group_name' => 'smtp',
                'description' => 'SMTP Host',
            ],
            [
                'key' => 'smtp_port',
                'value' => '2525',
                'type' => 'number',
                'group_name' => 'smtp',
                'description' => 'SMTP Port',
            ],
            [
                'key' => 'smtp_username',
                'value' => '',
                'type' => 'text',
                'group_name' => 'smtp',
                'description' => 'SMTP Username',
            ],
            [
                'key' => 'smtp_password',
                'value' => '',
                'type' => 'password',
                'group_name' => 'smtp',
                'description' => 'SMTP Password',
            ],
            [
                'key' => 'smtp_encryption',
                'value' => 'tls',
                'type' => 'text',
                'group_name' => 'smtp',
                'description' => 'SMTP Encryption (tls/ssl)',
            ],
            [
                'key' => 'smtp_from_address',
                'value' => 'no-reply@iesl-wa.org',
                'type' => 'email',
                'group_name' => 'smtp',
                'description' => 'From Email Address',
            ],
            [
                'key' => 'smtp_from_name',
                'value' => 'IESL WA',
                'type' => 'text',
                'group_name' => 'smtp',
                'description' => 'From Name',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}

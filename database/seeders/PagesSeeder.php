<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PagesSeeder extends Seeder
{
    /**
     * Seed the footer legal pages (Privacy Policy, Terms of Service).
     *
     * Uses firstOrCreate keyed on slug so re-running the seeder never
     * overwrites content an admin has since edited from the panel.
     */
    public function run(): void
    {
        $privacy = <<<'HTML'
<p>The Institution of Engineers, Sri Lanka — Western Australia Chapter ("IESL WA", "we", "us") is committed to protecting the privacy of visitors, members, and applicants. This Privacy Policy explains what information we collect, how we use it, and the choices you have.</p>

<h2>Information We Collect</h2>
<p>We collect information you provide directly to us, including:</p>
<ul>
    <li><strong>Membership applications:</strong> your name, email address, phone number, professional qualifications, work experience, and any documents (such as a CV) you choose to upload.</li>
    <li><strong>Contact and enquiry forms:</strong> your name, email address, and the contents of your message.</li>
    <li><strong>Newsletter subscriptions:</strong> your email address.</li>
</ul>
<p>We also automatically collect limited technical information (such as your IP address and browser type) to keep the website secure and to prevent spam.</p>

<h2>How We Use Your Information</h2>
<ul>
    <li>To process and review membership applications.</li>
    <li>To respond to your enquiries and provide member services.</li>
    <li>To send you event notices, newsletters, and chapter updates where you have requested them.</li>
    <li>To protect the website against fraudulent or abusive activity.</li>
</ul>

<h2>Sharing of Information</h2>
<p>We do not sell or rent your personal information. Information is accessible only to authorised IESL WA committee members and is shared with third parties only where necessary to operate the website (for example, email delivery) or where required by law.</p>

<h2>Cookies</h2>
<p>Our website uses essential cookies to keep your session secure and to remember your preferences. You can control cookies through your browser settings.</p>

<h2>Data Security</h2>
<p>We take reasonable technical and organisational measures to protect your information. However, no method of transmission over the internet is completely secure, and we cannot guarantee absolute security.</p>

<h2>Your Rights</h2>
<p>You may request access to, correction of, or deletion of the personal information we hold about you. To make such a request, please contact us using the details below.</p>

<h2>Contact Us</h2>
<p>If you have any questions about this Privacy Policy, please email us at <a href="mailto:info@ieslwa.org">info@ieslwa.org</a>.</p>

<p><em>This policy may be updated from time to time. Any changes will be posted on this page.</em></p>
HTML;

        $terms = <<<'HTML'
<p>Welcome to the Institution of Engineers, Sri Lanka — Western Australia Chapter ("IESL WA") website. By accessing or using this website, you agree to be bound by these Terms of Service. If you do not agree, please do not use the website.</p>

<h2>Use of the Website</h2>
<p>You agree to use this website only for lawful purposes and in a way that does not infringe the rights of, restrict, or inhibit anyone else's use of the website. You must not attempt to gain unauthorised access to any part of the website, its servers, or connected systems.</p>

<h2>Membership</h2>
<p>Applications for membership are subject to review and approval by IESL WA in accordance with the Institution's rules and eligibility criteria. Submitting an application does not guarantee acceptance. Members are expected to abide by the IESL WA Code of Ethics.</p>

<h2>Intellectual Property</h2>
<p>All content on this website — including text, graphics, logos, and images — is the property of IESL WA or its content providers and is protected by applicable copyright and trademark laws. You may not reproduce or redistribute any content without prior written permission.</p>

<h2>Accuracy of Information</h2>
<p>We strive to keep the information on this website accurate and up to date, but we make no warranties as to its completeness or accuracy. Information is provided "as is" and may change without notice.</p>

<h2>External Links</h2>
<p>This website may contain links to third-party websites. We are not responsible for the content or privacy practices of those websites and provide such links for convenience only.</p>

<h2>Limitation of Liability</h2>
<p>To the fullest extent permitted by law, IESL WA shall not be liable for any direct, indirect, or consequential loss arising from your use of, or inability to use, this website.</p>

<h2>Governing Law</h2>
<p>These Terms are governed by the laws of the State of Western Australia, Australia.</p>

<h2>Contact Us</h2>
<p>For any questions about these Terms of Service, please email us at <a href="mailto:info@ieslwa.org">info@ieslwa.org</a>.</p>

<p><em>These terms may be updated from time to time. Continued use of the website constitutes acceptance of the current terms.</em></p>
HTML;

        $pages = [
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'content' => $privacy,
                'meta_title' => 'Privacy Policy | IESL WA',
                'meta_description' => 'How the Institution of Engineers, Sri Lanka — Western Australia Chapter collects, uses, and protects your personal information.',
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Terms of Service',
                'slug' => 'terms-of-service',
                'content' => $terms,
                'meta_title' => 'Terms of Service | IESL WA',
                'meta_description' => 'The terms and conditions governing the use of the IESL WA website.',
                'status' => 'published',
                'published_at' => now(),
            ],
        ];

        foreach ($pages as $pageData) {
            Page::firstOrCreate(
                ['slug' => $pageData['slug']],
                $pageData
            );
        }
    }
}

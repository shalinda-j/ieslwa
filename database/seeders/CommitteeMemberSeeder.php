<?php

namespace Database\Seeders;

use App\Models\CommitteeMember;
use Illuminate\Database\Seeder;

class CommitteeMemberSeeder extends Seeder
{
    public function run(): void
    {
        // Executive Committee Members
        $executiveMembers = [
            [
                'name' => 'Dr. Rohan Perera',
                'role' => 'President',
                'bio' => 'Chartered Engineer with 25+ years experience in civil engineering. Former Director at major WA infrastructure firm.',
                'category' => 'executive',
                'order' => 1,
                'is_active' => true,
                'email' => 'president@iesl-wa.org',
                'linkedin' => 'https://linkedin.com/in/rohan-perera',
            ],
            [
                'name' => 'Eng. Samantha Fernando',
                'role' => 'Vice President',
                'bio' => 'Mechanical Engineer specializing in mining equipment. 15 years experience in WA resources sector.',
                'category' => 'executive',
                'order' => 2,
                'is_active' => true,
                'email' => 'vp@iesl-wa.org',
                'linkedin' => 'https://linkedin.com/in/samantha-fernando',
            ],
            [
                'name' => 'Eng. Nimal Jayasinghe',
                'role' => 'Secretary',
                'bio' => 'Electrical Engineer with expertise in power systems. Works at Western Power.',
                'category' => 'executive',
                'order' => 3,
                'is_active' => true,
                'email' => 'secretary@iesl-wa.org',
                'linkedin' => 'https://linkedin.com/in/nimal-jayasinghe',
            ],
            [
                'name' => 'Eng. Kamal Wickramasinghe',
                'role' => 'Treasurer',
                'bio' => 'Finance professional with engineering background. CPA qualified with 20 years experience.',
                'category' => 'executive',
                'order' => 4,
                'is_active' => true,
                'email' => 'treasurer@iesl-wa.org',
                'linkedin' => 'https://linkedin.com/in/kamal-wickramasinghe',
            ],
            [
                'name' => 'Dr. Priya Rajapakse',
                'role' => 'Immediate Past President',
                'bio' => 'PhD in Structural Engineering. Led IESL WA through significant growth 2022-2024.',
                'category' => 'executive',
                'order' => 5,
                'is_active' => true,
                'email' => 'pastpresident@iesl-wa.org',
                'linkedin' => 'https://linkedin.com/in/priya-rajapakse',
            ],
            [
                'name' => 'Eng. David Lee',
                'role' => 'Events Committee Chair',
                'bio' => 'Civil Engineer specializing in event management. Coordinates all IESL WA technical seminars.',
                'category' => 'executive',
                'order' => 6,
                'is_active' => true,
                'email' => 'events@iesl-wa.org',
                'linkedin' => 'https://linkedin.com/in/david-lee',
            ],
            [
                'name' => 'Eng. Emily Chen',
                'role' => 'Membership Committee Chair',
                'bio' => 'Environmental Engineer. Passionate about community building and member engagement.',
                'category' => 'executive',
                'order' => 7,
                'is_active' => true,
                'email' => 'membership@iesl-wa.org',
                'linkedin' => 'https://linkedin.com/in/emily-chen',
            ],
            [
                'name' => 'Dr. Robert Taylor',
                'role' => 'Professional Development Chair',
                'bio' => 'Senior Lecturer at UWA. Coordinates CPD programs and mentorship initiatives.',
                'category' => 'executive',
                'order' => 8,
                'is_active' => true,
                'email' => 'cpd@iesl-wa.org',
                'linkedin' => 'https://linkedin.com/in/robert-taylor',
            ],
        ];

        // Council Members
        $councilMembers = [
            [
                'name' => 'Eng. Amanda White',
                'role' => 'Communications Committee Chair',
                'bio' => 'IT Engineer specializing in digital communications. Manages website and social media.',
                'category' => 'council',
                'order' => 1,
                'is_active' => true,
                'email' => 'communications@iesl-wa.org',
                'linkedin' => 'https://linkedin.com/in/amanda-white',
            ],
            [
                'name' => 'Eng. James Kumar',
                'role' => 'Young Engineers Forum Chair',
                'bio' => 'Early career engineer passionate about supporting new graduates and students.',
                'category' => 'council',
                'order' => 2,
                'is_active' => true,
                'email' => 'yef@iesl-wa.org',
                'linkedin' => 'https://linkedin.com/in/james-kumar',
            ],
            [
                'name' => 'Eng. Lisa Martin',
                'role' => 'Industry Liaison Chair',
                'bio' => 'Project Manager at major engineering consultancy. Builds industry partnerships.',
                'category' => 'council',
                'order' => 3,
                'is_active' => true,
                'email' => 'industry@iesl-wa.org',
                'linkedin' => 'https://linkedin.com/in/lisa-martin',
            ],
            [
                'name' => 'Eng. Michelle Silva',
                'role' => 'Newsletter Editor',
                'bio' => 'Technical Writer with engineering background. Produces monthly IESL WA Newsletter.',
                'category' => 'council',
                'order' => 4,
                'is_active' => true,
                'email' => 'newsletter@iesl-wa.org',
                'linkedin' => 'https://linkedin.com/in/michelle-silva',
            ],
            [
                'name' => 'Eng. Peter Ranasinghe',
                'role' => 'Welfare Committee Chair',
                'bio' => 'Coordinates member welfare support and family assistance programs.',
                'category' => 'council',
                'order' => 5,
                'is_active' => true,
                'email' => 'welfare@iesl-wa.org',
                'linkedin' => 'https://linkedin.com/in/peter-ranasinghe',
            ],
            [
                'name' => 'Eng. Sarah De Silva',
                'role' => 'Women in Engineering Chair',
                'bio' => 'Advocates for women engineers in WA. Coordinates WIE networking events.',
                'category' => 'council',
                'order' => 6,
                'is_active' => true,
                'email' => 'wie@iesl-wa.org',
                'linkedin' => 'https://linkedin.com/in/sarah-desilva',
            ],
        ];

        // Staff/Support Members
        $staffMembers = [
            [
                'name' => 'Ms. Jennifer Brown',
                'role' => 'Administrative Coordinator',
                'bio' => 'Handles membership administration, event registrations, and general enquiries.',
                'category' => 'staff',
                'order' => 1,
                'is_active' => true,
                'email' => 'admin@iesl-wa.org',
            ],
            [
                'name' => 'Mr. Anthony Perera',
                'role' => 'Webmaster',
                'bio' => 'Maintains IESL WA website and technical infrastructure.',
                'category' => 'staff',
                'order' => 2,
                'is_active' => true,
                'email' => 'webmaster@iesl-wa.org',
            ],
        ];

        // Seed all members in single loop
        $allMembers = array_merge($executiveMembers, $councilMembers, $staffMembers);
        foreach ($allMembers as $member) {
            CommitteeMember::updateOrCreate(
                ['name' => $member['name']],
                $member
            );
        }

        $this->command->info('Seeded '.count($allMembers).' committee members.');
    }
}

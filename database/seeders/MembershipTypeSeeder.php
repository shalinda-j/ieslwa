<?php

namespace Database\Seeders;

use App\Models\MembershipType;
use Illuminate\Database\Seeder;

class MembershipTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $membershipTypes = [
            [
                'name' => 'Student Member',
                'slug' => 'student-member',
                'description' => 'For engineering students currently enrolled in accredited institutions',
                'benefits' => ['Access to events, newsletters, student resources, networking opportunities'],
                'requirements' => 'Currently enrolled in an engineering program',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Graduate Member',
                'slug' => 'graduate-member',
                'description' => 'For recent engineering graduates',
                'benefits' => ['All student benefits plus job board access, CPD courses at discounted rates'],
                'requirements' => 'Engineering degree from accredited institution, graduated within last 2 years',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Associate Member',
                'slug' => 'associate-member',
                'description' => 'For engineering professionals with relevant qualifications',
                'benefits' => ['Full access to all events, CPD courses, voting rights, member directory listing'],
                'requirements' => 'Engineering degree and minimum 2 years professional experience',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Full Member',
                'slug' => 'full-member',
                'description' => 'For chartered engineers and senior professionals',
                'benefits' => ['All associate benefits plus committee participation, mentorship opportunities, professional certification'],
                'requirements' => 'Chartered Engineer status or equivalent, minimum 5 years experience',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Fellow Member',
                'slug' => 'fellow-member',
                'description' => 'For distinguished engineers with exceptional contributions',
                'benefits' => ['All full member benefits plus leadership roles, special recognition, lifetime achievement awards'],
                'requirements' => 'Exceptional contribution to engineering profession, minimum 15 years experience',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Corporate Member',
                'slug' => 'corporate-member',
                'description' => 'For organizations and companies',
                'benefits' => ['Multiple employee memberships, corporate branding, recruitment access, event sponsorship opportunities'],
                'requirements' => 'Registered engineering company or organization',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($membershipTypes as $type) {
            MembershipType::updateOrCreate(
                ['slug' => $type['slug']],
                $type
            );
        }
    }
}

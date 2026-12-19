<?php

namespace Tests\Feature\Admin;

use App\Models\MemberApplication;
use App\Models\MembershipType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MemberStoreApplicationTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Paper Applicant',
            'email' => 'paper.applicant@example.com',
            'phone' => '+61 400 222 333',
            'membership_type' => 'Associate Member',
            'qualifications' => 'BSc Engineering (Hons)',
            'experience' => '8 years structural engineering',
        ], $overrides);
    }

    /** @test */
    public function admin_can_submit_new_application_via_modal(): void
    {
        MembershipType::factory()->create(['name' => 'Associate Member', 'slug' => 'associate-member', 'is_active' => true]);
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)
            ->post(route('admin.members.store-application'), $this->validPayload());

        $response->assertRedirect(route('admin.members.index', ['view' => 'pending_applications']));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('member_applications', [
            'applicant_email' => 'paper.applicant@example.com',
            'applicant_name' => 'Paper Applicant',
            'status' => 'PENDING_SECRETARY_APPROVAL',
            'membership_type' => 'Associate Member',
        ]);
    }

    /** @test */
    public function guest_cannot_submit_application(): void
    {
        $response = $this->post(route('admin.members.store-application'), $this->validPayload());

        $response->assertRedirect(route('login'));
        $this->assertDatabaseMissing('member_applications', ['applicant_email' => 'paper.applicant@example.com']);
    }

    /** @test */
    public function non_admin_cannot_submit_application(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('admin.members.store-application'), $this->validPayload());

        $response->assertForbidden();
    }

    /** @test */
    public function pending_applications_tab_lists_pending_applications(): void
    {
        MembershipType::factory()->create();
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        MemberApplication::factory()->create([
            'applicant_name' => 'Queue Person',
            'status' => 'PENDING_SECRETARY_APPROVAL',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.members.index', ['view' => 'pending_applications']));

        $response->assertOk();
        $response->assertViewHas('showingApplications', true);
        $response->assertSee('Queue Person');
        $response->assertSee('New Application');
    }

    /** @test */
    public function admin_can_attach_cv_when_submitting_application(): void
    {
        Storage::fake('local');
        MembershipType::factory()->create(['name' => 'Full Member', 'slug' => 'full-member', 'is_active' => true]);
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)->post(route('admin.members.store-application'), $this->validPayload([
            'name' => 'With CV',
            'email' => 'withcv@example.com',
            'membership_type' => 'Full Member',
            'cv' => UploadedFile::fake()->create('resume.pdf', 200),
        ]));

        $app = MemberApplication::where('applicant_email', 'withcv@example.com')->first();
        $this->assertNotNull($app);
        $this->assertNotNull($app->cv_path);
        Storage::disk('local')->assertExists($app->cv_path);
    }
}

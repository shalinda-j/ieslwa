<?php

namespace Tests\Feature\Admin;

use App\Models\Member;
use App\Models\MemberApplication;
use App\Models\MembershipType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MemberApplicationControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
    }

    /** @test */
    public function guest_cannot_access_applications_index(): void
    {
        $response = $this->get(route('admin.applications.index'));

        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function admin_applications_index_redirects_to_members_pending_tab(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.applications.index'));

        $response->assertRedirect(route('admin.members.index', ['view' => 'pending_applications']));
    }

    /** @test */
    public function admin_can_view_single_application(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $application = MemberApplication::factory()->create();

        $response = $this->actingAs($admin)->get(route('admin.applications.show', $application));

        $response->assertOk();
        $response->assertViewHas('application');
    }

    /** @test */
    public function admin_can_approve_pending_application(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        MembershipType::factory()->create(['slug' => 'member', 'name' => 'Member']);

        $application = MemberApplication::factory()->emailVerified()->create([
            'membership_type' => 'Member',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.applications.approve', $application));

        $response->assertRedirect(route('admin.members.index', ['view' => 'pending_applications']));
        $response->assertSessionHas('success');

        $application->refresh();
        $this->assertEquals('APPROVED', $application->status);
        $this->assertNotNull($application->approved_at);
        $this->assertEquals($admin->id, $application->approved_by);

        // Member should be created
        $this->assertDatabaseHas('members', [
            'email' => $application->applicant_email,
            'status' => 'approved',
        ]);

        // User should be created
        $this->assertDatabaseHas('users', [
            'email' => $application->applicant_email,
        ]);
    }

    /** @test */
    public function admin_cannot_approve_non_pending_application(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $application = MemberApplication::factory()->rejected()->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.applications.approve', $application));

        $response->assertSessionHas('error');
        $application->refresh();
        $this->assertEquals('REJECTED', $application->status);
    }

    /** @test */
    public function admin_can_reject_application_with_reason(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $application = MemberApplication::factory()->emailVerified()->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.applications.reject', $application), [
                'reason' => 'Insufficient qualifications',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $application->refresh();
        $this->assertEquals('REJECTED', $application->status);
        $this->assertEquals('Insufficient qualifications', $application->rejection_reason);
    }

    /** @test */
    public function admin_can_reject_application_without_reason(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $application = MemberApplication::factory()->emailVerified()->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.applications.reject', $application));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $application->refresh();
        $this->assertEquals('REJECTED', $application->status);
        $this->assertNull($application->rejection_reason);
    }

    /** @test */
    public function rejection_reason_is_validated(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $application = MemberApplication::factory()->emailVerified()->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.applications.reject', $application), [
                'reason' => str_repeat('a', 501), // Too long
            ]);

        $response->assertSessionHasErrors('reason');
    }

    /** @test */
    public function admin_can_cancel_application(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $application = MemberApplication::factory()->emailVerified()->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.applications.cancel', $application), [
                'reason' => 'Duplicate application',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $application->refresh();
        $this->assertEquals('CANCELLED', $application->status);
        $this->assertNotNull($application->cancelled_at);
    }

    /** @test */
    public function approving_application_creates_unique_membership_number(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        MembershipType::factory()->create(['slug' => 'member']);

        $application1 = MemberApplication::factory()->emailVerified()->create([
            'applicant_email' => 'test1@example.com',
        ]);
        $application2 = MemberApplication::factory()->emailVerified()->create([
            'applicant_email' => 'test2@example.com',
        ]);

        $this->actingAs($admin)->post(route('admin.applications.approve', $application1));
        $this->actingAs($admin)->post(route('admin.applications.approve', $application2));

        $member1 = Member::where('email', 'test1@example.com')->first();
        $member2 = Member::where('email', 'test2@example.com')->first();

        $this->assertNotEquals($member1->membership_number, $member2->membership_number);
        $this->assertMatchesRegularExpression('/^IESLWA\d+$/', $member1->membership_number);
        $this->assertMatchesRegularExpression('/^IESLWA\d+$/', $member2->membership_number);
    }

    /** @test */
    public function approving_application_links_existing_user(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        MembershipType::factory()->create(['slug' => 'member']);

        $existingUser = User::factory()->create(['email' => 'existing@example.com']);

        $application = MemberApplication::factory()->emailVerified()->create([
            'applicant_email' => 'existing@example.com',
        ]);

        $this->actingAs($admin)->post(route('admin.applications.approve', $application));

        // Should use existing user, not create new one
        $this->assertEquals(1, User::where('email', 'existing@example.com')->count());

        $member = Member::where('email', 'existing@example.com')->first();
        $this->assertEquals($existingUser->id, $member->user_id);
    }

    /** @test */
    public function non_admin_cannot_access_applications(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.applications.index'));

        $response->assertForbidden();
    }

    /** @test */
    public function guest_cannot_download_application_cv(): void
    {
        $application = MemberApplication::factory()->create();

        $response = $this->get(route('admin.applications.cv', $application));

        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function non_admin_cannot_download_application_cv(): void
    {
        $user = User::factory()->create();
        $application = MemberApplication::factory()->create([
            'cv_path' => 'member-applications/cv/test.pdf',
        ]);

        $response = $this->actingAs($user)->get(route('admin.applications.cv', $application));

        $response->assertForbidden();
    }

    /** @test */
    public function admin_can_download_application_cv(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $application = MemberApplication::factory()->create([
            'applicant_name' => 'Jane Engineer',
            'cv_path' => 'member-applications/cv/jane-cv.pdf',
        ]);
        Storage::disk('local')->put('member-applications/cv/jane-cv.pdf', '%PDF-1.4 fake cv content');

        $response = $this->actingAs($admin)->get(route('admin.applications.cv', $application));

        $response->assertOk();
        $response->assertDownload('CV - Jane Engineer.pdf');
    }

    /** @test */
    public function cv_download_returns_404_when_no_document_uploaded(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $application = MemberApplication::factory()->create(['cv_path' => null]);

        $response = $this->actingAs($admin)->get(route('admin.applications.cv', $application));

        $response->assertNotFound();
    }
}

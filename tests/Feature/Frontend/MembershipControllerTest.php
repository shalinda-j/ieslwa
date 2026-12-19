<?php

namespace Tests\Feature\Frontend;

use App\Mail\MembershipApplicationNotification;
use App\Mail\MembershipApplicationReceived;
use App\Models\MemberApplication;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class MembershipControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        Mail::fake();
    }

    /** @test */
    public function guest_can_view_membership_index(): void
    {
        $response = $this->get(route('membership.index'));

        $response->assertOk();
        $response->assertViewIs('frontend.membership.index');
    }

    /** @test */
    public function guest_can_view_application_form(): void
    {
        \App\Models\MembershipType::factory()->create(['name' => 'Full Member', 'slug' => 'full-member', 'is_active' => true, 'sort_order' => 1]);

        $response = $this->get(route('membership.apply'));

        $response->assertOk();
        $response->assertViewIs('frontend.membership.apply');
        $response->assertViewHas('membershipTypes');
        $response->assertSee('name="membership_type"', false);
        $response->assertSee('Full Member');
    }

    /** @test */
    public function guest_can_submit_membership_application(): void
    {
        $response = $this->post(route('membership.store'), [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+94 77 123 4567',
            'membership_type' => 'Member',
            'qualifications' => 'BSc Engineering',
            'experience' => '10 years of engineering experience',
        ]);

        $response->assertRedirect(route('membership.apply'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('member_applications', [
            'applicant_name' => 'John Doe',
            'applicant_email' => 'john@example.com',
            'status' => 'PENDING_SECRETARY_APPROVAL',
        ]);
    }

    /** @test */
    public function application_requires_valid_data(): void
    {
        $response = $this->post(route('membership.store'), [
            'name' => '', // Required
            'email' => 'invalid-email', // Invalid email
            'phone' => '', // Required
            'membership_type' => '', // Required
            'qualifications' => '', // Required
            'experience' => '', // Required
        ]);

        $response->assertSessionHasErrors([
            'name', 'email', 'phone', 'membership_type', 'qualifications', 'experience',
        ]);
    }

    /** @test */
    public function application_email_must_be_unique_for_members(): void
    {
        MemberApplication::factory()->create(['applicant_email' => 'existing@example.com']);

        $response = $this->post(route('membership.store'), [
            'name' => 'John Doe',
            'email' => 'existing@example.com',
            'phone' => '+94 77 123 4567',
            'membership_type' => 'Member',
            'qualifications' => 'BSc Engineering',
            'experience' => '10 years',
        ]);

        $response->assertSessionHasErrors('email');
    }

    /** @test */
    public function application_sends_confirmation_and_notification_emails(): void
    {
        \App\Models\Setting::updateOrCreate(['key' => 'membership_notification_email'], ['value' => 'president@ieslwa.org']);

        $this->post(route('membership.store'), [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+94 77 123 4567',
            'membership_type' => 'Member',
            'qualifications' => 'BSc Engineering',
            'experience' => '10 years',
        ]);

        // Confirmation to the applicant.
        Mail::assertSent(MembershipApplicationReceived::class, function ($mail) {
            return $mail->hasTo('john@example.com');
        });

        // Notification to the configured President address.
        Mail::assertSent(MembershipApplicationNotification::class, function ($mail) {
            return $mail->hasTo('president@ieslwa.org');
        });
    }

    /** @test */
    public function guest_can_verify_email(): void
    {
        $application = MemberApplication::factory()->create([
            'applicant_email' => 'john@example.com',
            'email_verification_token' => 'test-token-123',
        ]);

        $hash = sha1($application->applicant_email);

        $response = $this->get(route('membership.verification.verify_member', [
            'id' => $application->id,
            'hash' => $hash,
        ]));

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('success');

        $application->refresh();
        $this->assertNotNull($application->email_verified_at);
        $this->assertEquals('PENDING_SECRETARY_APPROVAL', $application->status);
    }

    /** @test */
    public function email_verification_validates_hash(): void
    {
        $application = MemberApplication::factory()->create([
            'applicant_email' => 'john@example.com',
        ]);

        $wrongHash = 'wrong-hash';

        $response = $this->get(route('membership.verification.verify_member', [
            'id' => $application->id,
            'hash' => $wrongHash,
        ]));

        $response->assertForbidden();

        $application->refresh();
        $this->assertNull($application->email_verified_at);
    }

    /** @test */
    public function guest_can_cancel_application_via_signed_link(): void
    {
        $application = MemberApplication::factory()->emailVerified()->create([
            'applicant_email' => 'john@example.com',
        ]);

        $hash = sha1($application->applicant_email);

        $response = $this->get(route('membership.cancel', [
            'id' => $application->id,
            'hash' => $hash,
        ]));

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('success');

        $application->refresh();
        $this->assertEquals('CANCELLED', $application->status);
        $this->assertNotNull($application->cancelled_at);
    }

    /** @test */
    public function cannot_cancel_approved_or_rejected_application(): void
    {
        $application = MemberApplication::factory()->approved()->create([
            'applicant_email' => 'approved@example.com',
        ]);

        $hash = sha1($application->applicant_email);

        $response = $this->get(route('membership.cancel', [
            'id' => $application->id,
            'hash' => $hash,
        ]));

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('error');

        $application->refresh();
        $this->assertEquals('APPROVED', $application->status);
    }

    /** @test */
    public function cancellation_validates_hash(): void
    {
        $application = MemberApplication::factory()->emailVerified()->create();

        $wrongHash = 'wrong-hash';

        $response = $this->get(route('membership.cancel', [
            'id' => $application->id,
            'hash' => $wrongHash,
        ]));

        $response->assertForbidden();
    }

    /** @test */
    public function guest_can_view_entry_requirements(): void
    {
        Page::create([
            'title' => 'Entry Requirements',
            'slug' => 'entry-requirements',
            'content' => 'Test content',
            'is_published' => true,
        ]);

        $response = $this->get(route('membership.requirements'));

        $response->assertOk();
        $response->assertViewIs('frontend.membership.entry-requirements');
    }

    /** @test */
    public function guest_can_view_code_of_ethics(): void
    {
        Page::create([
            'title' => 'Code of Ethics',
            'slug' => 'code-of-ethics',
            'content' => 'Test content',
            'is_published' => true,
        ]);

        $response = $this->get(route('membership.ethics'));

        $response->assertOk();
        $response->assertViewIs('frontend.membership.code-of-ethics');
    }

    /** @test */
    public function cv_upload_is_optional(): void
    {
        $response = $this->post(route('membership.store'), [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+94 77 123 4567',
            'membership_type' => 'Member',
            'qualifications' => 'BSc Engineering',
            'experience' => '10 years',
            // No CV uploaded
        ]);

        $response->assertSessionDoesntHaveErrors();
    }

    /** @test */
    public function cv_must_be_valid_file_type(): void
    {
        $response = $this->post(route('membership.store'), [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+94 77 123 4567',
            'membership_type' => 'Member',
            'qualifications' => 'BSc Engineering',
            'experience' => '10 years',
            'cv' => \Illuminate\Http\UploadedFile::fake()->create('image.jpg', 100),
        ]);

        $response->assertSessionHasErrors('cv');
    }
}

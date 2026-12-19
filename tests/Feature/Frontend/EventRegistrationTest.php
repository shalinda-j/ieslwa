<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;

class EventRegistrationTest extends TestCase
{
    /**
     * Smoke test — unauthenticated POST should be redirected to login by the
     * `auth` middleware rather than reaching the controller.
     */
    public function test_guest_is_redirected_to_login_when_registering(): void
    {
        $response = $this->post('/events/any-slug/register');

        $response->assertStatus(302);
        $response->assertRedirect(route('login'));
    }
}

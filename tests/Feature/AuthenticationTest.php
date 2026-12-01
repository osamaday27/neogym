<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashbord')->assertRedirect('/login');
    }

    public function test_login_page_renders_with_irondesk_brand(): void
    {
        $this->get('/login')->assertOk()->assertSee('IronDesk');
    }

    public function test_public_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', ['name' => 'x', 'email' => 'x@x.test', 'password' => 'password1', 'password_confirmation' => 'password1'])
            ->assertNotFound();
    }

    public function test_enabled_user_can_log_in(): void
    {
        $user = $this->staff();
        $this->post('/login', ['email' => $user->email, 'password' => 'secret-pass'])->assertRedirect();
        $this->assertAuthenticatedAs($user);
    }

    public function test_disabled_user_cannot_log_in(): void
    {
        $user = $this->staff([], ['Status' => 'Disabled']);
        $this->post('/login', ['email' => $user->email, 'password' => 'secret-pass']);
        $this->assertGuest();
    }

    public function test_catch_all_view_route_is_gone(): void
    {
        $this->actingAs($this->owner())->get('/layouts.master')->assertNotFound();
    }
}

<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_tenants_redirect_to_home_and_managers_redirect_to_dashboard(): void
    {
        $tenant = User::factory()->create(['role' => 'tenant']);

        $response = $this->post('/login', [
            'email' => $tenant->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($tenant);
        $response->assertRedirect(route('front.index', absolute: false));

        $this->post('/logout');

        $owner = User::factory()->create(['role' => 'owner']);
        $ownerResponse = $this->post('/login', [
            'email' => $owner->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($owner);
        $ownerResponse->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}

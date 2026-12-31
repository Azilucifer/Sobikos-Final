<?php

namespace Tests\Feature\Auth;

use App\Models\Bonus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_tenants_can_register_and_redirect_to_home(): void
    {
        $response = $this->post('/register', [
            'name' => 'Penyewa Uji',
            'email' => 'tenant@example.com',
            'role' => 'tenant',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('front.index', absolute: false));
    }

    public function test_new_owners_register_with_default_svg_bonuses_and_cannot_self_register_as_admin(): void
    {
        $invalidAdminAttempt = $this->post('/register', [
            'name' => 'Attacker',
            'email' => 'attacker@example.com',
            'role' => 'admin',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);
        $invalidAdminAttempt->assertSessionHasErrors('role');
        $this->assertGuest();

        $response = $this->post('/register', [
            'name' => 'Pemilik Uji',
            'email' => 'owner@example.com',
            'role' => 'owner',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $owner = User::where('email', 'owner@example.com')->firstOrFail();
        $bonuses = Bonus::where('user_id', $owner->id)->get();

        $this->assertCount(5, $bonuses);
        $this->assertNull($bonuses->first()->image);
        $this->assertNotEmpty($bonuses->first()->icon);
    }
}

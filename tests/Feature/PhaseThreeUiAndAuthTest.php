<?php

namespace Tests\Feature;

use App\Models\BoardingHouse;
use App\Models\Category;
use App\Models\City;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhaseThreeUiAndAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_form_preserves_selenium_selectors_and_sets_aria_invalid_on_error(): void
    {
        $loginPage = $this->get('/login');
        $loginPage->assertOk();
        $loginPage->assertSee('id="email"', false);
        $loginPage->assertSee('id="password"', false);

        // Saat kredensial gagal, input email wajib memiliki aria-invalid="true" dan border-destructive
        $failedAttempt = $this->from('/login')->post('/login', [
            'email'    => 'tidakada@sobikos.com',
            'password' => 'salah123',
        ]);
        $failedAttempt->assertRedirect('/login');

        $redirectedHtml = $this->followRedirects($failedAttempt)->getContent();
        $this->assertStringContainsString('aria-invalid="true"', $redirectedHtml);
        $this->assertStringContainsString('border-destructive', $redirectedHtml);
    }

    public function test_all_tenant_and_public_views_render_without_emojis_or_slop_classes(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'phone_number' => '08123456789']);
        $tenant = User::factory()->create(['role' => 'tenant', 'phone_number' => '08987654321']);

        $city = City::create(['name' => 'Bandung', 'slug' => 'bandung']);
        $cat = Category::create(['name' => 'Kos Putra', 'slug' => 'kos-putra', 'image' => 'categories/1.jpg']);

        $kos = BoardingHouse::create([
            'name'        => 'Kos Arsitektur Tenang',
            'slug'        => 'kos-arsitektur-tenang',
            'thumbnail'   => 'boarding_houses/1.jpg',
            'description' => 'Hunian bersih dan terukur',
            'address'     => 'Jl. Dayeuhkolot No. 5',
            'city_id'     => $city->id,
            'category_id' => $cat->id,
            'user_id'     => $owner->id,
        ]);

        $room = Room::create([
            'boarding_house_id' => $kos->id,
            'name'              => 'Kamar 101',
            'room_type'         => 'Deluxe',
            'square_feet'       => 16,
            'capacity'          => 1,
            'price_per_month'   => 1400000,
            'is_available'      => true,
        ]);

        $trx = Transaction::create([
            'code'              => 'TRX-20261127-ABCDE',
            'user_id'           => $tenant->id,
            'boarding_house_id' => $kos->id,
            'room_id'           => $room->id,
            'name'              => $tenant->name,
            'email'             => $tenant->email,
            'phone_number'      => '08987654321',
            'payment_method'    => 'BNI',
            'payment_status'    => 'paid',
            'start_date'        => now()->toDateString(),
            'end_date'          => now()->addDays(30)->toDateString(),
            'duration'          => 30,
            'total_amount'      => 1400000,
            'payment_type'      => 'DP',
            'remaining_amount'  => 700000,
        ]);

        $pages = [
            $this->get('/'),
            $this->get(route('category.show', $cat->slug)),
            $this->get(route('front.details', $kos->slug)),
            $this->get(route('front.map')),
            $this->actingAs($tenant)->get(route('front.booking', [$kos->slug, $room->id])),
            $this->actingAs($tenant)->get(route('front.my_bookings')),
            $this->actingAs($tenant)->get(route('front.review', $trx->id)),
            $this->actingAs($tenant)->get(route('profile.edit')),
        ];

        $bannedEmojis = ['👋', '🆕', '✅', '⏳', '🚫', '⭐', '🔄', '📍', '👤', '🚀', '🇮🇩', '😭'];

        foreach ($pages as $response) {
            $response->assertOk();
            $content = $response->getContent();
            $this->assertStringNotContainsString('animate-pulse', $content);
            foreach ($bannedEmojis as $emoji) {
                $this->assertStringNotContainsString($emoji, $content);
            }
        }

        // Pastikan Owner pada mobile menu tetap mendapatkan tautan Panel kelola di layout publik
        $ownerHome = $this->actingAs($owner)->get('/');
        $ownerHome->assertOk();
        $ownerHome->assertSee('Panel kelola');
    }
}

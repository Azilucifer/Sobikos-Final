<?php

namespace Tests\Feature;

use App\Models\BoardingHouse;
use App\Models\Bonus;
use App\Models\Category;
use App\Models\City;
use App\Models\Room;
use App\Models\Testimonial;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhaseFourAdminUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_admin_and_owner_screens_render_cleanly_without_emojis_or_rainbow_cards(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner', 'phone_number' => '08123456789']);
        $tenant = User::factory()->create(['role' => 'tenant']);

        $city = City::create(['name' => 'Bandung', 'slug' => 'bandung']);
        $category = Category::create(['name' => 'Kos Putra', 'slug' => 'kos-putra', 'image' => 'categories/1.jpg']);

        $kos = BoardingHouse::create([
            'name'        => 'Kos Graha Cendekia',
            'slug'        => 'kos-graha-cendekia',
            'thumbnail'   => 'boarding_houses/1.jpg',
            'description' => 'Hunian mahasiswa dekat kampus',
            'address'     => 'Jl. Sukabirus No. 88',
            'city_id'     => $city->id,
            'category_id' => $category->id,
            'user_id'     => $owner->id,
        ]);

        $bonus = Bonus::create([
            'user_id'     => $owner->id,
            'name'        => 'WiFi Cepat',
            'icon'        => 'wifi',
            'description' => 'Internet stabil 24 jam',
        ]);

        $room = Room::create([
            'boarding_house_id' => $kos->id,
            'name'              => 'Kamar 201',
            'room_type'         => 'Deluxe',
            'square_feet'       => 18,
            'capacity'          => 1,
            'price_per_month'   => 1600000,
            'is_available'      => false,
        ]);
        $room->bonuses()->attach($bonus->id);

        $trx = Transaction::create([
            'code'              => 'TRX-20261127-Z9999',
            'user_id'           => $tenant->id,
            'boarding_house_id' => $kos->id,
            'room_id'           => $room->id,
            'name'              => $tenant->name,
            'email'             => $tenant->email,
            'phone_number'      => '081122334455',
            'payment_method'    => 'QRIS',
            'payment_status'    => 'paid',
            'start_date'        => now()->toDateString(),
            'end_date'          => now()->addDays(30)->toDateString(),
            'duration'          => 30,
            'total_amount'      => 1600000,
            'payment_type'      => 'DP',
            'remaining_amount'  => 800000,
        ]);

        Testimonial::create([
            'user_id'           => $tenant->id,
            'boarding_house_id' => $kos->id,
            'transaction_id'    => $trx->id,
            'rating'            => 5,
            'content'           => 'Kamar sangat rapi dan tenang.',
        ]);

        $ownerPages = [
            $this->actingAs($owner)->get(route('dashboard')),
            $this->actingAs($owner)->get(route('boarding-houses.index')),
            $this->actingAs($owner)->get(route('boarding-houses.create')),
            $this->actingAs($owner)->get(route('boarding-houses.edit', $kos)),
            $this->actingAs($owner)->get(route('rooms.index')),
            $this->actingAs($owner)->get(route('rooms.create')),
            $this->actingAs($owner)->get(route('rooms.edit', $room)),
            $this->actingAs($owner)->get(route('bonuses.index')),
            $this->actingAs($owner)->get(route('bonuses.create')),
            $this->actingAs($owner)->get(route('bonuses.edit', $bonus)),
            $this->actingAs($owner)->get(route('transactions.index')),
            $this->actingAs($owner)->get(route('transactions.show', $trx)),
            $this->actingAs($owner)->get(route('testimonials.index')),
        ];

        $adminPages = [
            $this->actingAs($admin)->get(route('dashboard')),
            $this->actingAs($admin)->get(route('cities.index')),
            $this->actingAs($admin)->get(route('cities.create')),
            $this->actingAs($admin)->get(route('cities.edit', $city)),
            $this->actingAs($admin)->get(route('categories.index')),
            $this->actingAs($admin)->get(route('categories.create')),
            $this->actingAs($admin)->get(route('categories.edit', $category)),
        ];

        $bannedSlop = [
            '👋', '🆕', '🔹', '✅', '⏳', '🚫', '👤', '🏠', '📍', '📞', '💰', '📸', '🔍', '⚙️', '💾', '⛔', '⭐',
            'bg-indigo-50', 'bg-rose-50', 'bg-orange-50',
        ];

        foreach (array_merge($ownerPages, $adminPages) as $response) {
            $response->assertOk();
            $html = $response->getContent();
            foreach ($bannedSlop as $token) {
                $this->assertStringNotContainsString($token, $html);
            }
        }

        // Pastikan Owner tidak melihat menu Data master di sidebar, sedangkan Admin melihatnya
        $ownerDashboardHtml = $ownerPages[0]->getContent();
        $this->assertStringNotContainsString('Daftar kota', $ownerDashboardHtml);
        $this->assertStringNotContainsString('Kategori kos', $ownerDashboardHtml);

        $adminDashboardHtml = $adminPages[0]->getContent();
        $this->assertStringContainsString('Daftar kota', $adminDashboardHtml);
        $this->assertStringContainsString('Kategori kos', $adminDashboardHtml);
    }
}

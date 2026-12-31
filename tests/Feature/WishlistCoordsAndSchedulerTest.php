<?php

namespace Tests\Feature;

use App\Models\BoardingHouse;
use App\Models\Category;
use App\Models\City;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WishlistCoordsAndSchedulerTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_can_toggle_favorite_and_view_favorites_page(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'phone_number' => '08123456789']);
        $tenant = User::factory()->create(['role' => 'tenant', 'phone_number' => '08987654321']);
        $city = City::create(['name' => 'Jakarta', 'slug' => 'jakarta']);
        $category = Category::create(['name' => 'Kos Campur', 'slug' => 'kos-campur', 'image' => 'categories/1.jpg']);

        $kos = BoardingHouse::create([
            'name'        => 'Kos Favorit Uji',
            'slug'        => 'kos-favorit-uji',
            'thumbnail'   => 'boarding_houses/thumb.jpg',
            'city_id'     => $city->id,
            'category_id' => $category->id,
            'address'     => 'Jl. Kemang No. 1',
            'description' => 'Kos nyaman.',
            'user_id'     => $owner->id,
        ]);

        // Simpan ke favorit
        $this->actingAs($tenant)
            ->post(route('front.favorites.toggle', $kos))
            ->assertRedirect();

        $this->assertDatabaseHas('favorites', [
            'user_id'           => $tenant->id,
            'boarding_house_id' => $kos->id,
        ]);

        $this->actingAs($tenant)
            ->get(route('front.favorites'))
            ->assertOk()
            ->assertSee('Kos Favorit Uji');

        // Toggle lagi -> hapus dari favorit
        $this->actingAs($tenant)
            ->post(route('front.favorites.toggle', $kos))
            ->assertRedirect();

        $this->assertDatabaseMissing('favorites', [
            'user_id'           => $tenant->id,
            'boarding_house_id' => $kos->id,
        ]);
    }

    public function test_boarding_house_saves_rules_fees_and_coordinates_and_renders_on_details(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create(['role' => 'owner', 'phone_number' => '08123456789']);
        $city = City::create(['name' => 'Jakarta Selatan', 'slug' => 'jakarta-selatan']);
        $category = Category::create(['name' => 'Kos Putri', 'slug' => 'kos-putri', 'image' => 'categories/1.jpg']);

        $this->actingAs($owner)->post(route('boarding-houses.store'), [
            'name'            => 'Kos Aturan Lengkap',
            'thumbnail'       => UploadedFile::fake()->image('thumb.jpg'),
            'city_id'         => $city->id,
            'category_id'     => $category->id,
            'address'         => 'Jl. Tebet Timur No. 5',
            'latitude'        => '-6.229700',
            'longitude'       => '106.857600',
            'description'     => 'Kos putri strategis.',
            'house_rules'     => 'Tamu tidak menginap, jam tenang 22.00 WIB.',
            'additional_fees' => 'Listrik token mandiri, deposit Rp200.000.',
        ])->assertRedirect(route('boarding-houses.index'));

        $kos = BoardingHouse::where('name', 'Kos Aturan Lengkap')->firstOrFail();
        $this->assertEqualsWithDelta(-6.2297, (float) $kos->latitude, 0.0001);
        $this->assertEqualsWithDelta(106.8576, (float) $kos->longitude, 0.0001);

        $this->get(route('front.details', $kos->slug))
            ->assertOk()
            ->assertSee('Tamu tidak menginap, jam tenang 22.00 WIB.')
            ->assertSee('Listrik token mandiri, deposit Rp200.000.');
    }

    public function test_release_expired_rooms_command_releases_only_expired_rooms(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'phone_number' => '08123456789']);
        $tenant = User::factory()->create(['role' => 'tenant', 'phone_number' => '08987654321']);
        $city = City::create(['name' => 'Bandung', 'slug' => 'bandung']);
        $category = Category::create(['name' => 'Kos Putra', 'slug' => 'kos-putra', 'image' => 'categories/1.jpg']);

        $kos = BoardingHouse::create([
            'name'        => 'Kos Scheduler',
            'slug'        => 'kos-scheduler',
            'thumbnail'   => 'boarding_houses/thumb.jpg',
            'city_id'     => $city->id,
            'category_id' => $category->id,
            'address'     => 'Jl. Braga No. 9',
            'description' => 'Kos uji scheduler.',
            'user_id'     => $owner->id,
        ]);

        $expiredRoom = $kos->rooms()->create([
            'name'            => 'Kamar Habis',
            'room_type'       => 'Standard',
            'square_feet'     => 12,
            'capacity'        => 1,
            'price_per_month' => 1000000,
            'is_available'    => false,
        ]);

        $activeRoom = $kos->rooms()->create([
            'name'            => 'Kamar Aktif',
            'room_type'       => 'Standard',
            'square_feet'     => 12,
            'capacity'        => 1,
            'price_per_month' => 1000000,
            'is_available'    => false,
        ]);

        Transaction::create([
            'code'              => 'TRX-EXP-001',
            'user_id'           => $tenant->id,
            'boarding_house_id' => $kos->id,
            'room_id'           => $expiredRoom->id,
            'name'              => $tenant->name,
            'email'             => $tenant->email,
            'phone_number'      => '08987654321',
            'payment_method'    => 'CASH',
            'payment_status'    => 'paid',
            'start_date'        => now()->subDays(35)->toDateString(),
            'end_date'          => now()->subDays(5)->toDateString(),
            'duration'          => 30,
            'total_amount'      => 1000000,
            'payment_type'      => 'FULL',
            'remaining_amount'  => 0,
        ]);

        Transaction::create([
            'code'              => 'TRX-ACT-001',
            'user_id'           => $tenant->id,
            'boarding_house_id' => $kos->id,
            'room_id'           => $activeRoom->id,
            'name'              => $tenant->name,
            'email'             => $tenant->email,
            'phone_number'      => '08987654321',
            'payment_method'    => 'CASH',
            'payment_status'    => 'paid',
            'start_date'        => now()->subDays(5)->toDateString(),
            'end_date'          => now()->addDays(25)->toDateString(),
            'duration'          => 30,
            'total_amount'      => 1000000,
            'payment_type'      => 'FULL',
            'remaining_amount'  => 0,
        ]);

        Artisan::call('sobikos:release-expired-rooms');

        $this->assertTrue((bool) $expiredRoom->fresh()->is_available);
        $this->assertFalse((bool) $activeRoom->fresh()->is_available);
    }

    public function test_expired_past_tenant_cannot_book_occupied_room_and_delete_transaction_redirects_to_index(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'phone_number' => '08123456789']);
        $pastTenant = User::factory()->create(['role' => 'tenant', 'phone_number' => '08111111111']);
        $currentTenant = User::factory()->create(['role' => 'tenant', 'phone_number' => '08222222222']);
        $city = City::create(['name' => 'Jakarta', 'slug' => 'jakarta']);
        $category = Category::create(['name' => 'Kos Putra', 'slug' => 'kos-putra', 'image' => 'categories/1.jpg']);

        $kos = BoardingHouse::create([
            'name'        => 'Kos Keamanan Sewa',
            'slug'        => 'kos-keamanan-sewa',
            'thumbnail'   => 'boarding_houses/thumb.jpg',
            'city_id'     => $city->id,
            'category_id' => $category->id,
            'address'     => 'Jl. Kebon Jeruk No. 1',
            'description' => 'Uji bug booking.',
            'user_id'     => $owner->id,
        ]);

        $room = $kos->rooms()->create([
            'name'            => 'Kamar 01',
            'room_type'       => 'Standard',
            'square_feet'     => 12,
            'capacity'        => 1,
            'price_per_month' => 1200000,
            'is_available'    => false,
        ]);

        // Mantan penyewa yang masa sewanya sudah habis 2 bulan lalu
        $expiredTrx = Transaction::create([
            'code'              => 'TRX-OLD-001',
            'user_id'           => $pastTenant->id,
            'boarding_house_id' => $kos->id,
            'room_id'           => $room->id,
            'name'              => $pastTenant->name,
            'email'             => $pastTenant->email,
            'phone_number'      => '08111111111',
            'payment_method'    => 'CASH',
            'payment_status'    => 'paid',
            'start_date'        => now()->subDays(90)->toDateString(),
            'end_date'          => now()->subDays(60)->toDateString(),
            'duration'          => 30,
            'total_amount'      => 1200000,
            'payment_type'      => 'FULL',
            'remaining_amount'  => 0,
        ]);

        // Penyewa aktif saat ini
        Transaction::create([
            'code'              => 'TRX-CUR-001',
            'user_id'           => $currentTenant->id,
            'boarding_house_id' => $kos->id,
            'room_id'           => $room->id,
            'name'              => $currentTenant->name,
            'email'             => $currentTenant->email,
            'phone_number'      => '08222222222',
            'payment_method'    => 'CASH',
            'payment_status'    => 'paid',
            'start_date'        => now()->subDays(5)->toDateString(),
            'end_date'          => now()->addDays(25)->toDateString(),
            'duration'          => 30,
            'total_amount'      => 1200000,
            'payment_type'      => 'FULL',
            'remaining_amount'  => 0,
        ]);

        // Mantan penyewa tidak boleh mengakses form booking kamar yang sedang ditempati orang lain
        $this->actingAs($pastTenant)
            ->get(route('front.booking', [$kos->slug, $room->id]))
            ->assertRedirect(route('front.details', $kos->slug));

        // Menghapus transaksi dari halaman detail harus redirect ke transactions.index (bukan 404)
        $this->actingAs($owner)
            ->from(route('transactions.show', $expiredTrx))
            ->delete(route('transactions.destroy', $expiredTrx))
            ->assertRedirect(route('transactions.index'));
    }
}

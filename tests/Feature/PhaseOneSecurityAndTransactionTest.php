<?php

namespace Tests\Feature;

use App\Models\BoardingHouse;
use App\Models\Category;
use App\Models\City;
use App\Models\Room;
use App\Models\RoomImage;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhaseOneSecurityAndTransactionTest extends TestCase
{
    use RefreshDatabase;

    private function seedBaseProperty(User $owner, string $kosName = 'Kos Melati Indah'): array
    {
        $city = City::firstOrCreate(['name' => 'Bandung'], ['slug' => 'bandung']);
        $category = Category::firstOrCreate(
            ['name' => 'Kos Putra'],
            ['slug' => 'kos-putra', 'image' => 'categories/sample.jpg']
        );

        $kos = BoardingHouse::create([
            'name'        => $kosName,
            'slug'        => BoardingHouse::generateUniqueSlug($kosName),
            'thumbnail'   => 'boarding_houses/sample.jpg',
            'description' => 'Kos nyaman dekat kampus',
            'address'     => 'Jl. Telekomunikasi No. 1',
            'city_id'     => $city->id,
            'category_id' => $category->id,
            'user_id'     => $owner->id,
        ]);

        $room = Room::create([
            'boarding_house_id' => $kos->id,
            'name'              => 'Kamar A1',
            'room_type'         => 'Deluxe',
            'square_feet'       => 16,
            'capacity'          => 1,
            'price_per_month'   => 1500000,
            'is_available'      => true,
        ]);

        return [$city, $category, $kos, $room];
    }

    public function test_admin_vs_owner_role_separation_and_master_data_delete_protection(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);
        [$city, $category] = $this->seedBaseProperty($owner);

        // Owner dilarang mengakses Master Data Cities & Categories
        $this->actingAs($owner)->get(route('cities.index'))->assertRedirect(route('dashboard'));
        $this->actingAs($owner)->post(route('cities.store'), ['name' => 'Surabaya'])->assertRedirect(route('dashboard'));
        $this->actingAs($owner)->delete(route('categories.destroy', $category))->assertRedirect(route('dashboard'));

        // Admin diizinkan mengakses Master Data
        $this->actingAs($admin)->get(route('cities.index'))->assertOk();

        // Admin pun ditolak jika mencoba menghapus Kota/Kategori yang masih dipakai Kos aktif
        $this->actingAs($admin)
            ->delete(route('cities.destroy', $city))
            ->assertRedirect(route('cities.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('cities', ['id' => $city->id]);
        $this->assertDatabaseCount('boarding_houses', 1);
    }

    public function test_boarding_house_unique_slug_validation_and_anti_mass_assignment(): void
    {
        Storage::fake('public');

        $ownerA = User::factory()->create(['role' => 'owner']);
        $ownerB = User::factory()->create(['role' => 'owner']);
        [$city, $category, $kosA] = $this->seedBaseProperty($ownerA, 'Kos Harmoni');

        // Owner B membuat kos dengan nama sama persis -> tidak crash, slug otomatis unik
        $this->actingAs($ownerB)->post(route('boarding-houses.store'), [
            'name'        => 'Kos Harmoni',
            'thumbnail'   => UploadedFile::fake()->image('kos.jpg'),
            'city_id'     => $city->id,
            'category_id' => $category->id,
            'description' => 'Deskripsi kos kedua',
            'address'     => 'Jl. Sukabirus No. 10',
        ])->assertRedirect(route('boarding-houses.index'));

        $kosB = BoardingHouse::where('user_id', $ownerB->id)->firstOrFail();
        $this->assertSame('kos-harmoni', $kosA->slug);
        $this->assertSame('kos-harmoni-2', $kosB->slug);

        // Owner A mencoba injeksi user_id saat update -> user_id tetap milik Owner A, validasi berjalan
        $this->actingAs($ownerA)->put(route('boarding-houses.update', $kosA), [
            'name'        => 'Kos Harmoni',
            'city_id'     => $city->id,
            'category_id' => $category->id,
            'description' => 'Deskripsi diperbarui',
            'address'     => 'Jl. Telekomunikasi Baru',
            'user_id'     => $ownerB->id,
        ])->assertRedirect(route('boarding-houses.index'));

        $kosA->refresh();
        $this->assertSame($ownerA->id, $kosA->user_id);
        $this->assertSame('kos-harmoni', $kosA->slug);

        // Owner B tidak boleh mengedit kos milik Owner A
        $this->actingAs($ownerB)
            ->put(route('boarding-houses.update', $kosA), [
                'name'        => 'Bajak Kos',
                'city_id'     => $city->id,
                'category_id' => $category->id,
                'description' => 'Hack',
                'address'     => 'Hack',
            ])
            ->assertForbidden();
    }

    public function test_rest_api_and_graphql_write_endpoints_require_owner_or_admin_authorization(): void
    {
        $ownerA = User::factory()->create(['role' => 'owner']);
        $ownerB = User::factory()->create(['role' => 'owner']);
        $tenant = User::factory()->create(['role' => 'tenant']);
        [, , $kosA] = $this->seedBaseProperty($ownerA);

        // 1. Tanpa autentikasi -> 401
        $this->postJson('/api/kamars', [
            'boarding_house_id' => $kosA->id,
            'nama_kamar'        => 'Kamar Ilegal',
            'harga'             => 500000,
        ])->assertStatus(401);

        // 2. Sebagai tenant -> 403
        $this->actingAs($tenant)->postJson('/api/kamars', [
            'boarding_house_id' => $kosA->id,
            'nama_kamar'        => 'Kamar Ilegal',
            'harga'             => 500000,
        ])->assertStatus(403);

        // 3. Sebagai Owner B menyuntik kos milik Owner A -> 403
        $this->actingAs($ownerB)->postJson('/api/kamars', [
            'boarding_house_id' => $kosA->id,
            'nama_kamar'        => 'Kamar Ilegal',
            'harga'             => 500000,
        ])->assertStatus(403);

        // 4. Sebagai Owner A (pemilik sah) -> 201
        $this->actingAs($ownerA)->postJson('/api/kamars', [
            'boarding_house_id' => $kosA->id,
            'nama_kamar'        => 'Kamar Sah A2',
            'harga'             => 1200000,
        ])->assertStatus(201);
    }

    public function test_graphql_create_kamar_requires_owner_or_admin_authorization(): void
    {
        $ownerA = User::factory()->create(['role' => 'owner']);
        $ownerB = User::factory()->create(['role' => 'owner']);
        [, , $kosA] = $this->seedBaseProperty($ownerA);

        $mutation = 'mutation ($kosId: Int!, $name: String!) { createKamar(boarding_house_id: $kosId, name: $name, price_per_month: 900000) { id nama_kamar } }';

        // 1. Tanpa login -> ditolak oleh CreateKamar resolver
        $unauthResponse = $this->postJson('/graphql', [
            'query'     => $mutation,
            'variables' => ['kosId' => $kosA->id, 'name' => 'GQL Tanpa Login'],
        ]);
        $unauthResponse->assertOk();
        $this->assertNotEmpty($unauthResponse->json('errors'));
        $this->assertDatabaseMissing('rooms', ['name' => 'GQL Tanpa Login']);

        // 2. Sebagai Owner B menyuntik kos milik Owner A -> ditolak
        $forbiddenResponse = $this->actingAs($ownerB)->postJson('/graphql', [
            'query'     => $mutation,
            'variables' => ['kosId' => $kosA->id, 'name' => 'GQL Salah Owner'],
        ]);
        $forbiddenResponse->assertOk();
        $this->assertNotEmpty($forbiddenResponse->json('errors'));
        $this->assertDatabaseMissing('rooms', ['name' => 'GQL Salah Owner']);

        // 3. Sebagai Owner A (pemilik sah) -> berhasil dibuat
        $validResponse = $this->actingAs($ownerA)->postJson('/graphql', [
            'query'     => $mutation,
            'variables' => ['kosId' => $kosA->id, 'name' => 'GQL Sah A3'],
        ]);
        $validResponse->assertOk();
        $this->assertEmpty($validResponse->json('errors'));
        $this->assertDatabaseHas('rooms', ['name' => 'GQL Sah A3', 'boarding_house_id' => $kosA->id]);
    }

    public function test_dp_approval_preserves_remaining_balance_until_settlement_and_dashboard_revenue_is_accurate(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $tenant = User::factory()->create(['role' => 'tenant']);
        [, , $kos, $room] = $this->seedBaseProperty($owner);
        [, , $otherKos, $otherRoom] = $this->seedBaseProperty($owner, 'Kos Lain');

        // Tolak tanggal terbalik & kamar dari kos berbeda
        $this->actingAs($tenant)->post(route('front.booking.store', [$kos->slug, $room->id]), [
            'phone_number'   => '081299998888',
            'start_date'     => now()->addDays(5)->toDateString(),
            'end_date'       => now()->addDays(2)->toDateString(),
            'payment_method' => 'CASH',
            'payment_type'   => 'DP',
        ])->assertSessionHasErrors('end_date');

        $this->actingAs($tenant)->post(route('front.booking.store', [$kos->slug, $otherRoom->id]), [
            'phone_number'   => '081299998888',
            'start_date'     => now()->addDay()->toDateString(),
            'end_date'       => now()->addDays(31)->toDateString(),
            'payment_method' => 'CASH',
            'payment_type'   => 'DP',
        ])->assertNotFound();

        // Buat booking DP 30 hari (Rp 1.500.000 -> DP dibayar Rp 750.000, sisa Rp 750.000)
        $this->actingAs($tenant)->post(route('front.booking.store', [$kos->slug, $room->id]), [
            'phone_number'   => '081299998888',
            'start_date'     => now()->addDay()->toDateString(),
            'end_date'       => now()->addDays(31)->toDateString(),
            'payment_method' => 'CASH',
            'payment_type'   => 'DP',
        ])->assertRedirect(route('front.my_bookings'));

        $trx = Transaction::firstOrFail();
        $this->assertSame('pending', $trx->payment_status);
        $this->assertSame('DP', $trx->payment_type);
        $this->assertSame(1500000, $trx->total_amount);
        $this->assertSame(750000, $trx->remaining_amount);
        $this->assertFalse((bool) $room->fresh()->is_available);

        // Klik 1: Owner terima pembayaran DP -> status paid, TAPI tipe tetap DP & remaining tetap 750.000
        $this->actingAs($owner)->put(route('transactions.update', $trx), [
            'payment_status' => 'paid',
        ])->assertSessionHasNoErrors();

        $trx->refresh();
        $this->assertSame('paid', $trx->payment_status);
        $this->assertSame('DP', $trx->payment_type);
        $this->assertSame(750000, $trx->remaining_amount);

        // Cek Revenue Dashboard: hanya menghitung uang masuk Rp 750.000, piutang Rp 750.000
        $dashboardResponse = $this->actingAs($owner)->get(route('dashboard'));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertViewHas('totalRevenue', 750000);
        $dashboardResponse->assertViewHas('totalReceivable', 750000);

        // Klik 2: Owner konfirmasi pelunasan DP -> tipe jadi FULL, remaining 0, revenue penuh Rp 1.500.000
        $this->actingAs($owner)->put(route('transactions.update', $trx), [
            'payment_status' => 'paid',
            'action'         => 'settle_dp',
        ])->assertSessionHasNoErrors();

        $trx->refresh();
        $this->assertSame('FULL', $trx->payment_type);
        $this->assertSame(0, $trx->remaining_amount);

        $dashboardAfterSettle = $this->actingAs($owner)->get(route('dashboard'));
        $dashboardAfterSettle->assertViewHas('totalRevenue', 1500000);
        $dashboardAfterSettle->assertViewHas('totalReceivable', 0);

        // Pastikan model RoomImage berfungsi tanpa error
        $img = $room->images()->create(['image' => 'rooms/test.jpg']);
        $this->assertInstanceOf(RoomImage::class, $img);
        $this->assertCount(1, $room->fresh()->images);
    }
}

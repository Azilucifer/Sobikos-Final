<?php

namespace Tests\Feature;

use App\Models\BoardingHouse;
use App\Models\Bonus;
use App\Models\Category;
use App\Models\City;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class PhaseTwoFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function createPropertySet(): array
    {
        $owner = User::factory()->create([
            'role'         => 'owner',
            'phone_number' => null,
        ]);

        $bandung = City::create(['name' => 'Bandung', 'slug' => 'bandung']);
        $jakarta = City::create(['name' => 'Jakarta', 'slug' => 'jakarta']);

        $putra = Category::create(['name' => 'Kos Putra', 'slug' => 'kos-putra', 'image' => 'categories/putra.jpg']);
        $putri = Category::create(['name' => 'Kos Putri', 'slug' => 'kos-putri', 'image' => 'categories/putri.jpg']);

        $kosMurah = BoardingHouse::create([
            'name'        => 'Kos Cendana Sukabirus',
            'slug'        => 'kos-cendana-sukabirus',
            'thumbnail'   => 'boarding_houses/1.jpg',
            'description' => 'Dekat gerbang selatan kampus',
            'address'     => 'Jl. Sukabirus No. 12',
            'city_id'     => $bandung->id,
            'category_id' => $putra->id,
            'user_id'     => $owner->id,
        ]);

        $roomMurah = Room::create([
            'boarding_house_id' => $kosMurah->id,
            'name'              => 'Kamar 101',
            'room_type'         => 'Standard',
            'square_feet'       => 12,
            'capacity'          => 1,
            'price_per_month'   => 900000,
            'is_available'      => true,
        ]);

        $kosMahal = BoardingHouse::create([
            'name'        => 'Griya Menteng Eksklusif',
            'slug'        => 'griya-menteng-eksklusif',
            'thumbnail'   => 'boarding_houses/2.jpg',
            'description' => 'Hunian tenang di pusat kota',
            'address'     => 'Jl. Menteng Raya No. 8',
            'city_id'     => $jakarta->id,
            'category_id' => $putri->id,
            'user_id'     => $owner->id,
        ]);

        $roomMahal = Room::create([
            'boarding_house_id' => $kosMahal->id,
            'name'              => 'Suite 201',
            'room_type'         => 'VIP',
            'square_feet'       => 24,
            'capacity'          => 2,
            'price_per_month'   => 2800000,
            'is_available'      => true,
        ]);

        return compact('owner', 'bandung', 'jakarta', 'putra', 'putri', 'kosMurah', 'roomMurah', 'kosMahal', 'roomMahal');
    }

    public function test_facility_icon_component_renders_svg_and_bonus_crud_works_without_image(): void
    {
        foreach (array_keys(Bonus::availableIcons()) as $iconKey) {
            $html = Blade::render('<x-facility-icon :name="$name" />', ['name' => $iconKey]);
            $this->assertStringContainsString('<svg', $html);
            $this->assertStringContainsString('aria-hidden="true"', $html);
        }

        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->post(route('bonuses.store'), [
            'name'        => 'Parkir Motor Teduh',
            'icon'        => 'parking',
            'description' => 'Kapasitas 20 motor dengan kanopi dan CCTV.',
        ])->assertRedirect(route('bonuses.index'));

        $this->assertDatabaseHas('bonuses', [
            'user_id' => $owner->id,
            'name'    => 'Parkir Motor Teduh',
            'icon'    => 'parking',
            'image'   => null,
        ]);
    }

    public function test_tenant_without_avatar_can_book_and_active_tenant_can_extend_occupied_room(): void
    {
        $set = $this->createPropertySet();
        $kos = $set['kosMurah'];
        $room = $set['roomMurah'];

        $tenantA = User::factory()->create([
            'role'         => 'tenant',
            'avatar'       => null,
            'phone_number' => null,
        ]);
        $tenantB = User::factory()->create(['role' => 'tenant']);

        // 1. Penyewa tanpa avatar & tanpa nomor HP di profil langsung bisa buka halaman booking
        $this->actingAs($tenantA)
            ->get(route('front.booking', [$kos->slug, $room->id]))
            ->assertOk();

        // 2. Submit sewa pertama -> berhasil, nomor WA otomatis tersimpan ke profil user, kamar dikunci
        $this->actingAs($tenantA)->post(route('front.booking.store', [$kos->slug, $room->id]), [
            'phone_number'   => '081377776666',
            'start_date'     => now()->toDateString(),
            'end_date'       => now()->addDays(30)->toDateString(),
            'payment_method' => 'CASH',
            'payment_type'   => 'FULL',
        ])->assertRedirect(route('front.my_bookings'));

        $this->assertSame('081377776666', $tenantA->fresh()->phone_number);
        $this->assertFalse((bool) $room->fresh()->is_available);

        $firstTrx = Transaction::firstOrFail();

        // Sebelum disetujui (masih pending), ulasan harus ditolak (403)
        $this->actingAs($tenantA)->post(route('front.booking.save_review', $firstTrx), [
            'rating'  => 5,
            'content' => 'Coba review sebelum bayar',
        ])->assertForbidden();

        // Owner menyetujui pembayaran -> status jadi paid
        $this->actingAs($set['owner'])->put(route('transactions.update', $firstTrx), [
            'payment_status' => 'paid',
        ]);

        // 3. Penyewa lain (Tenant B) mencoba buka form booking kamar yang sedang dihuni Tenant A -> ditolak
        $this->actingAs($tenantB)
            ->get(route('front.booking', [$kos->slug, $room->id]))
            ->assertRedirect(route('front.details', $kos->slug))
            ->assertSessionHas('error');

        // 4. Penghuni aktif (Tenant A) klik Perpanjang pada kamar yang sama -> DIIZINKAN (200 OK) & submit perpanjangan sukses!
        $extendForm = $this->actingAs($tenantA)
            ->get(route('front.booking', [$kos->slug, $room->id]).'?start_date=2025-01-01');
        $extendForm->assertOk();
        $extendForm->assertViewHas('suggestedStartDate', now()->toDateString());

        $this->actingAs($tenantA)->post(route('front.booking.store', [$kos->slug, $room->id]), [
            'phone_number'   => '081377776666',
            'start_date'     => now()->addDays(31)->toDateString(),
            'end_date'       => now()->addDays(61)->toDateString(),
            'payment_method' => 'CASH',
            'payment_type'   => 'FULL',
        ])->assertRedirect(route('front.my_bookings'));

        $this->assertSame(2, Transaction::where('user_id', $tenantA->id)->count());

        // 5. Pastikan tidak ada nomor WA palsu 628123456789 ketika owner belum mengisi phone_number
        $myBookingsHtml = $this->actingAs($tenantA)->get(route('front.my_bookings'));
        $myBookingsHtml->assertOk();
        $myBookingsHtml->assertDontSee('628123456789');
    }

    public function test_home_search_filter_sort_and_map_property_integration(): void
    {
        $set = $this->createPropertySet();

        // Pencarian kata kunci
        $this->get('/?q=Sukabirus')
            ->assertOk()
            ->assertSee('Kos Cendana Sukabirus')
            ->assertDontSee('Griya Menteng Eksklusif');

        // Filter kota & kategori
        $this->get('/?city=jakarta&category=kos-putri')
            ->assertOk()
            ->assertSee('Griya Menteng Eksklusif')
            ->assertDontSee('Kos Cendana Sukabirus');

        // Urutan harga termahal lebih dulu
        $sortedDesc = $this->get('/?sort=price_desc');
        $sortedDesc->assertOk();
        $sortedDesc->assertSeeInOrder(['Griya Menteng Eksklusif', 'Kos Cendana Sukabirus']);

        // Halaman Peta menampilkan daftar properti SobiKos dan filter kota bekerja
        $this->get('/map?city=bandung')
            ->assertOk()
            ->assertSee('Kos Cendana Sukabirus')
            ->assertSee(route('front.details', $set['kosMurah']->slug))
            ->assertDontSee('Griya Menteng Eksklusif');
    }
}

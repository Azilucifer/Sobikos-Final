<?php

namespace Tests\Feature;

use App\Models\BoardingHouse;
use App\Models\BoardingHouseImage;
use App\Models\Bonus;
use App\Models\Category;
use App\Models\City;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BoardingHouseGalleryAndIconPickerTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_upload_up_to_10_labeled_gallery_photos_and_view_them_on_details(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create(['role' => 'owner', 'phone_number' => '08123456789']);
        $city = City::create(['name' => 'Jakarta Selatan', 'slug' => 'jakarta-selatan']);
        $category = Category::create(['name' => 'Kos Putra', 'slug' => 'kos-putra', 'image' => 'categories/1.jpg']);

        $gallery = [
            UploadedFile::fake()->image('luar.jpg'),
            UploadedFile::fake()->image('parkir.jpg'),
            UploadedFile::fake()->image('dapur.jpg'),
        ];

        $response = $this->actingAs($owner)->post(route('boarding-houses.store'), [
            'name'           => 'Kos Galeri Lengkap',
            'thumbnail'      => UploadedFile::fake()->image('thumb.jpg'),
            'city_id'        => $city->id,
            'category_id'    => $category->id,
            'address'        => 'Jl. Tebet Barat No. 10',
            'description'    => 'Kos nyaman dengan foto area lengkap.',
            'gallery_images' => $gallery,
            'gallery_labels' => ['Tampak Luar', 'Area Parkir', 'Dapur Bersama'],
        ]);

        $response->assertRedirect(route('boarding-houses.index'));

        $kos = BoardingHouse::where('name', 'Kos Galeri Lengkap')->with('images')->firstOrFail();
        $this->assertCount(3, $kos->images);
        $this->assertSame(['Tampak Luar', 'Area Parkir', 'Dapur Bersama'], $kos->images->pluck('label')->all());

        foreach ($kos->images as $img) {
            Storage::disk('public')->assertExists($img->image);
        }

        $detailPage = $this->get(route('front.details', $kos->slug));
        $detailPage->assertOk();
        $detailPage->assertSee('Tampak Luar');
        $detailPage->assertSee('Area Parkir');
        $detailPage->assertSee('Dapur Bersama');
    }

    public function test_gallery_enforces_maximum_10_photos_on_store_and_update(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create(['role' => 'owner', 'phone_number' => '08123456789']);
        $city = City::create(['name' => 'Bandung', 'slug' => 'bandung']);
        $category = Category::create(['name' => 'Kos Putri', 'slug' => 'kos-putri', 'image' => 'categories/1.jpg']);

        $elevenPhotos = array_map(
            fn ($i) => UploadedFile::fake()->image("foto_{$i}.jpg"),
            range(1, 11)
        );

        $storeResp = $this->actingAs($owner)->post(route('boarding-houses.store'), [
            'name'           => 'Kos Kelebihan Foto',
            'thumbnail'      => UploadedFile::fake()->image('thumb.jpg'),
            'city_id'        => $city->id,
            'category_id'    => $category->id,
            'address'        => 'Jl. Dago No. 1',
            'description'    => 'Test batas foto.',
            'gallery_images' => $elevenPhotos,
        ]);

        $storeResp->assertSessionHasErrors('gallery_images');
        $this->assertDatabaseCount('boarding_houses', 0);

        // Buat kos dengan 9 foto, lalu coba tambah 2 foto lagi (total 11 -> harus ditolak)
        $kos = BoardingHouse::create([
            'name'        => 'Kos Batas 10',
            'slug'        => 'kos-batas-10',
            'thumbnail'   => 'boarding_houses/thumb.jpg',
            'city_id'     => $city->id,
            'category_id' => $category->id,
            'address'     => 'Jl. Dago No. 2',
            'description' => 'Test batas saat edit.',
            'user_id'     => $owner->id,
        ]);

        for ($i = 1; $i <= 9; $i++) {
            $kos->images()->create([
                'image'      => "boarding_houses/gallery/old_{$i}.jpg",
                'label'      => 'Koridor',
                'sort_order' => $i,
            ]);
        }

        $overResp = $this->actingAs($owner)->put(route('boarding-houses.update', $kos), [
            'name'           => $kos->name,
            'city_id'        => $city->id,
            'category_id'    => $category->id,
            'address'        => $kos->address,
            'description'    => $kos->description,
            'gallery_images' => [
                UploadedFile::fake()->image('extra1.jpg'),
                UploadedFile::fake()->image('extra2.jpg'),
            ],
        ]);

        $overResp->assertSessionHasErrors('gallery_images');
        $this->assertSame(9, $kos->images()->count());

        // Hapus 1 foto lama + tambah 2 foto baru (total 10 -> harus berhasil)
        $firstOld = $kos->images()->first();
        $okResp = $this->actingAs($owner)->put(route('boarding-houses.update', $kos), [
            'name'               => $kos->name,
            'city_id'            => $city->id,
            'category_id'        => $category->id,
            'address'            => $kos->address,
            'description'        => $kos->description,
            'delete_gallery_ids' => [$firstOld->id],
            'gallery_images'     => [
                UploadedFile::fake()->image('ok1.jpg'),
                UploadedFile::fake()->image('ok2.jpg'),
            ],
            'gallery_labels'     => ['Kamar Mandi', 'Area Jemur'],
        ]);

        $okResp->assertRedirect(route('boarding-houses.index'));
        $this->assertSame(BoardingHouseImage::MAX_PER_BOARDING_HOUSE, $kos->images()->count());
        $this->assertDatabaseMissing('boarding_house_images', ['id' => $firstOld->id]);
    }

    public function test_facility_icon_picker_exposes_expanded_library_and_saves_new_icons(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'phone_number' => '08123456789']);

        $this->assertGreaterThanOrEqual(24, count(Bonus::availableIcons()));
        $this->assertArrayHasKey('fan', Bonus::availableIcons());
        $this->assertArrayHasKey('fridge', Bonus::availableIcons());
        $this->assertArrayHasKey('tv', Bonus::availableIcons());
        $this->assertArrayHasKey('mushola', Bonus::availableIcons());

        $createPage = $this->actingAs($owner)->get(route('bonuses.create'));
        $createPage->assertOk();
        $createPage->assertSee('Cari ikon fasilitas');
        $createPage->assertSee('Kipas Angin');
        $createPage->assertSee('Kulkas');

        $storeResp = $this->actingAs($owner)->post(route('bonuses.store'), [
            'name'        => 'Kulkas Bersama',
            'icon'        => 'fridge',
            'description' => 'Kulkas 2 pintu di area dapur bersama.',
        ]);

        $storeResp->assertRedirect(route('bonuses.index'));
        $this->assertDatabaseHas('bonuses', [
            'user_id' => $owner->id,
            'name'    => 'Kulkas Bersama',
            'icon'    => 'fridge',
        ]);
    }

    public function test_price_and_facility_filters_whatsapp_button_rating_and_invoice_authorization(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'phone_number' => '08123456789']);
        $tenant = User::factory()->create(['role' => 'tenant', 'phone_number' => '08987654321']);
        $otherTenant = User::factory()->create(['role' => 'tenant', 'phone_number' => '08111111111']);

        $city = City::create(['name' => 'Jakarta', 'slug' => 'jakarta']);
        $category = Category::create(['name' => 'Kos Campur', 'slug' => 'kos-campur', 'image' => 'categories/1.jpg']);

        $kos = BoardingHouse::create([
            'name'        => 'Kos Premium WiFi',
            'slug'        => 'kos-premium-wifi',
            'thumbnail'   => 'boarding_houses/thumb.jpg',
            'city_id'     => $city->id,
            'category_id' => $category->id,
            'address'     => 'Jl. Sudirman No. 10',
            'description' => 'Kos strategis.',
            'user_id'     => $owner->id,
        ]);

        $bonus = Bonus::create([
            'user_id'     => $owner->id,
            'name'        => 'WiFi Cepat',
            'icon'        => 'wifi',
            'description' => '100 Mbps',
        ]);

        $room = $kos->rooms()->create([
            'name'            => 'Kamar A1',
            'room_type'       => 'Deluxe',
            'square_feet'     => 16,
            'capacity'        => 1,
            'price_per_month' => 1500000,
            'is_available'    => true,
        ]);
        $room->bonuses()->attach($bonus->id);

        $paidTrx = \App\Models\Transaction::create([
            'code'              => 'TRX-INV-001',
            'user_id'           => $tenant->id,
            'boarding_house_id' => $kos->id,
            'room_id'           => $room->id,
            'name'              => $tenant->name,
            'email'             => $tenant->email,
            'phone_number'      => '08987654321',
            'payment_method'    => 'CASH',
            'payment_status'    => 'paid',
            'start_date'        => now()->toDateString(),
            'end_date'          => now()->addDays(30)->toDateString(),
            'duration'          => 30,
            'total_amount'      => 1500000,
            'payment_type'      => 'FULL',
            'remaining_amount'  => 0,
        ]);

        \App\Models\Testimonial::create([
            'transaction_id'    => $paidTrx->id,
            'boarding_house_id' => $kos->id,
            'user_id'           => $tenant->id,
            'rating'            => 5,
            'content'           => 'Sangat nyaman dan bersih.',
        ]);

        // Filter harga & fasilitas cocok
        $filtered = $this->get(route('front.index', [
            'min_price' => 1000000,
            'max_price' => 2000000,
            'facility'  => 'wifi',
        ]));
        $filtered->assertOk();
        $filtered->assertSee('Kos Premium WiFi');
        $filtered->assertSee('5.0');

        // Filter harga di luar jangkauan -> daftar kos kosong
        $excluded = $this->get(route('front.index', ['max_price' => 1000000]));
        $excluded->assertOk();
        $excluded->assertSee('Tidak ada kos yang sesuai pencarian');

        // Detail menampilkan tombol WhatsApp survei & rating
        $detail = $this->get(route('front.details', $kos->slug));
        $detail->assertOk();
        $detail->assertSee('Tanya pemilik / Jadwalkan survei');
        $detail->assertSee('wa.me/628123456789');

        // Invoice: penyewa pemilik transaksi boleh akses (200), penyewa lain ditolak (403)
        $this->actingAs($tenant)->get(route('front.booking.invoice', $paidTrx))
            ->assertOk()
            ->assertSee('TRX-INV-001')
            ->assertSee('LUNAS');

        $this->actingAs($otherTenant)->get(route('front.booking.invoice', $paidTrx))
            ->assertForbidden();
    }
}

@extends('layouts.admin')

@section('header', 'Tambah properti kos')

@section('content')
    <div class="max-w-3xl">
        <x-ui.card class="p-6 sm:p-8">
            <div class="mb-6 pb-4 border-b border-border flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-foreground">Informasi properti baru</h2>
                    <p class="text-xs text-muted-foreground mt-0.5">Lengkapi profil gedung kos, foto depan, dan alamat lengkap untuk peta lokasi.</p>
                </div>
                <x-ui.button href="{{ route('boarding-houses.index') }}" variant="outline" size="sm">
                    Kembali
                </x-ui.button>
            </div>

            <form method="POST" action="{{ route('boarding-houses.store') }}" enctype="multipart/form-data" class="flex flex-col gap-5">
                @csrf

                <x-ui.field name="name" label="Nama properti kos" for="name">
                    <x-ui.input id="name" name="name" :value="old('name')" placeholder="Contoh: Kos Cendana Sukabirus" required />
                </x-ui.field>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-ui.field name="city_id" label="Kota lokasi" for="city_id">
                        <x-ui.select id="city_id" name="city_id" required>
                            <option value="">Pilih kota</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}" {{ (string) old('city_id') === (string) $city->id ? 'selected' : '' }}>
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </x-ui.select>
                    </x-ui.field>

                    <x-ui.field name="category_id" label="Kategori hunian" for="category_id">
                        <x-ui.select id="category_id" name="category_id" required>
                            <option value="">Pilih kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </x-ui.select>
                    </x-ui.field>
                </div>

                <x-ui.field name="thumbnail" label="Foto depan properti" for="thumbnail" hint="Format JPG, PNG, atau WebP, ukuran maksimal 10 MB.">
                    <input
                        id="thumbnail"
                        type="file"
                        name="thumbnail"
                        accept="image/*"
                        required
                        class="block w-full text-sm text-muted-foreground file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-secondary file:text-foreground hover:file:bg-stone-200 border border-input rounded-lg p-1.5 bg-card cursor-pointer"
                    >
                </x-ui.field>

                <x-boarding-house-gallery-input :area-labels="$areaLabels" />

                <x-ui.field name="address" label="Alamat lengkap" for="address" hint="Sertakan nama jalan dan area agar titik peta akurat.">
                    <x-ui.textarea id="address" name="address" rows="2" placeholder="Contoh: Jl. Sukabirus No. 12, Dayeuhkolot" required>{{ old('address') }}</x-ui.textarea>
                </x-ui.field>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-ui.field name="latitude" label="Latitude peta (opsional)" for="latitude" hint="Salin dari Google Maps agar pin peta akurat (contoh: -6.224100).">
                        <x-ui.input id="latitude" name="latitude" type="text" :value="old('latitude')" placeholder="-6.224100" />
                    </x-ui.field>
                    <x-ui.field name="longitude" label="Longitude peta (opsional)" for="longitude" hint="Kosongkan untuk deteksi otomatis dari alamat.">
                        <x-ui.input id="longitude" name="longitude" type="text" :value="old('longitude')" placeholder="106.845600" />
                    </x-ui.field>
                </div>

                <x-ui.field name="description" label="Deskripsi properti" for="description">
                    <x-ui.textarea id="description" name="description" rows="4" placeholder="Jelaskan lingkungan sekitar, akses kampus/kantor, dan keunggulan kos..." required>{{ old('description') }}</x-ui.textarea>
                </x-ui.field>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-ui.field name="house_rules" label="Peraturan kos (opsional)" for="house_rules">
                        <x-ui.textarea id="house_rules" name="house_rules" rows="3" placeholder="Contoh: Tamu lawan jenis tidak menginap, jaga ketenangan setelah pukul 22.00 WIB.">{{ old('house_rules') }}</x-ui.textarea>
                    </x-ui.field>
                    <x-ui.field name="additional_fees" label="Biaya tambahan & ketentuan (opsional)" for="additional_fees">
                        <x-ui.textarea id="additional_fees" name="additional_fees" rows="3" placeholder="Contoh: Listrik token masing-masing kamar, deposit kunci Rp200.000 (dikembalikan saat keluar).">{{ old('additional_fees') }}</x-ui.textarea>
                    </x-ui.field>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-ui.button type="submit">
                        Simpan properti kos
                    </x-ui.button>
                    <x-ui.button href="{{ route('boarding-houses.index') }}" variant="ghost">
                        Batal
                    </x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection

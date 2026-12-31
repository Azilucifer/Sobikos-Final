@extends('layouts.admin')

@section('header', 'Tambah fasilitas kamar')

@section('content')
    <div class="max-w-2xl">
        <x-ui.card class="p-6 sm:p-8">
            <div class="mb-6 pb-4 border-b border-border flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-foreground">Fasilitas baru</h2>
                    <p class="text-xs text-muted-foreground mt-0.5">Pilih ikon vektor standar agar tampil seragam pada halaman detail kos.</p>
                </div>
                <x-ui.button href="{{ route('bonuses.index') }}" variant="outline" size="sm">
                    Kembali
                </x-ui.button>
            </div>

            <form method="POST" action="{{ route('bonuses.store') }}" enctype="multipart/form-data" class="flex flex-col gap-5">
                @csrf

                <x-ui.field name="name" label="Nama fasilitas" for="name">
                    <x-ui.input id="name" name="name" :value="old('name')" placeholder="Contoh: WiFi 100 Mbps" required />
                </x-ui.field>

                <x-ui.field name="icon" label="Ikon standar" for="icon">
                    <x-ui.select id="icon" name="icon">
                        @foreach($availableIcons as $key => $label)
                            <option value="{{ $key }}" {{ old('icon', 'sparkles') === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </x-ui.select>
                </x-ui.field>

                <x-ui.field name="image" label="Gambar khusus (opsional)" for="image" hint="Kosongkan untuk menggunakan ikon standar di atas.">
                    <input
                        id="image"
                        type="file"
                        name="image"
                        accept="image/*"
                        class="block w-full text-sm text-muted-foreground file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-secondary file:text-foreground hover:file:bg-stone-200 border border-input rounded-lg p-1.5 bg-card cursor-pointer"
                    >
                </x-ui.field>

                <x-ui.field name="description" label="Keterangan singkat" for="description">
                    <x-ui.textarea id="description" name="description" rows="3" placeholder="Contoh: Akses internet tanpa batas kuota 24 jam." required>{{ old('description') }}</x-ui.textarea>
                </x-ui.field>

                <div class="flex items-center gap-3 pt-2">
                    <x-ui.button type="submit">
                        Simpan fasilitas
                    </x-ui.button>
                    <x-ui.button href="{{ route('bonuses.index') }}" variant="ghost">
                        Batal
                    </x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection

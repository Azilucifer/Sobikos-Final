@extends('layouts.admin')

@section('header', 'Ubah unit kamar')

@section('content')
    <div class="max-w-3xl">
        <x-ui.card class="p-6 sm:p-8">
            <div class="mb-6 pb-4 border-b border-border flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-foreground">Perbarui data kamar</h2>
                    <p class="text-xs text-muted-foreground mt-0.5">{{ $room->name }} &bull; {{ $room->boardingHouse->name ?? '' }}</p>
                </div>
                <x-ui.button href="{{ route('rooms.index') }}" variant="outline" size="sm">
                    Kembali
                </x-ui.button>
            </div>

            <form method="POST" action="{{ route('rooms.update', $room) }}" enctype="multipart/form-data" class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-ui.field name="boarding_house_id" label="Properti kos" for="boarding_house_id" class="sm:col-span-2">
                        <x-ui.select id="boarding_house_id" name="boarding_house_id" required>
                            @foreach($boardingHouses as $kos)
                                <option value="{{ $kos->id }}" {{ (string) old('boarding_house_id', $room->boarding_house_id) === (string) $kos->id ? 'selected' : '' }}>
                                    {{ $kos->name }}
                                </option>
                            @endforeach
                        </x-ui.select>
                    </x-ui.field>

                    <x-ui.field name="name" label="Nama / nomor kamar" for="name">
                        <x-ui.input id="name" name="name" :value="old('name', $room->name)" required />
                    </x-ui.field>

                    <x-ui.field name="room_type" label="Tipe kamar" for="room_type">
                        <x-ui.input id="room_type" name="room_type" :value="old('room_type', $room->room_type)" required />
                    </x-ui.field>

                    <x-ui.field name="square_feet" label="Luas kamar (m²)" for="square_feet">
                        <x-ui.input id="square_feet" type="number" min="1" name="square_feet" :value="old('square_feet', $room->square_feet)" required />
                    </x-ui.field>

                    <x-ui.field name="capacity" label="Kapasitas penghuni (orang)" for="capacity">
                        <x-ui.input id="capacity" type="number" min="1" name="capacity" :value="old('capacity', $room->capacity)" required />
                    </x-ui.field>

                    <x-ui.field name="price_per_month" label="Harga sewa per bulan (Rp)" for="price_per_month">
                        <x-ui.input id="price_per_month" type="number" min="1" name="price_per_month" :value="old('price_per_month', $room->price_per_month)" required />
                    </x-ui.field>

                    <x-ui.field name="is_available" label="Status ketersediaan" for="is_available">
                        @php $availVal = (string) old('is_available', $room->is_available ? '1' : '0'); @endphp
                        <x-ui.select id="is_available" name="is_available">
                            <option value="1" {{ $availVal === '1' ? 'selected' : '' }}>Tersedia untuk dipesan</option>
                            <option value="0" {{ $availVal === '0' ? 'selected' : '' }}>Terisi / ditutup sementara</option>
                        </x-ui.select>
                    </x-ui.field>
                </div>

                @if($bonuses->count() > 0)
                    <fieldset class="flex flex-col gap-3 pt-2 border-t border-border">
                        <legend class="text-sm font-medium text-foreground">Fasilitas kamar</legend>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                            @php $checkedBonuses = (array) old('bonus_ids', $selectedBonuses); @endphp
                            @foreach($bonuses as $bonus)
                                <label class="flex items-center gap-3 rounded-lg border border-input bg-card p-3 cursor-pointer transition-colors has-[:checked]:border-primary has-[:checked]:bg-accent/60">
                                    <input type="checkbox" name="bonus_ids[]" value="{{ $bonus->id }}" class="size-4 rounded border-input text-primary focus:ring-ring"
                                           {{ in_array($bonus->id, $checkedBonuses) ? 'checked' : '' }}>
                                    <x-facility-icon :name="$bonus->icon" class="size-4 text-primary shrink-0" />
                                    <span class="text-sm font-medium text-foreground truncate">{{ $bonus->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endif

                <div class="flex items-center gap-3 pt-2">
                    <x-ui.button type="submit">
                        Simpan perubahan kamar
                    </x-ui.button>
                    <x-ui.button href="{{ route('rooms.index') }}" variant="ghost">
                        Batal
                    </x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection

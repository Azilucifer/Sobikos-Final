@extends('layouts.admin')

@section('header', 'Ubah fasilitas kamar')

@section('content')
    <div class="max-w-2xl">
        <x-ui.card class="p-6 sm:p-8">
            <div class="mb-6 pb-4 border-b border-border flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-foreground">Perbarui fasilitas</h2>
                    <p class="text-xs text-muted-foreground mt-0.5">{{ $bonus->name }}</p>
                </div>
                <x-ui.button href="{{ route('bonuses.index') }}" variant="outline" size="sm">
                    Kembali
                </x-ui.button>
            </div>

            <form method="POST" action="{{ route('bonuses.update', $bonus) }}" enctype="multipart/form-data" class="flex flex-col gap-5">
                @csrf
                @method('PUT')

                <x-ui.field name="name" label="Nama fasilitas" for="name">
                    <x-ui.input id="name" name="name" :value="old('name', $bonus->name)" required />
                </x-ui.field>

                <x-ui.field name="icon" label="Ikon standar" for="icon">
                    <div class="flex items-center gap-3">
                        <div class="size-10 rounded-lg bg-secondary border border-border flex items-center justify-center text-primary shrink-0">
                            <x-facility-icon :name="$bonus->icon" class="size-5" />
                        </div>
                        <x-ui.select id="icon" name="icon" class="flex-1">
                            @foreach($availableIcons as $key => $label)
                                <option value="{{ $key }}" {{ old('icon', $bonus->icon ?: 'sparkles') === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </x-ui.select>
                    </div>
                </x-ui.field>

                <x-ui.field name="image" label="Ganti gambar khusus (opsional)" for="image">
                    @if($bonus->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($bonus->image))
                        <div class="mb-2">
                            <img src="{{ Storage::url($bonus->image) }}" alt="{{ $bonus->name }}" class="size-12 object-contain rounded-lg bg-secondary border border-border p-1.5">
                        </div>
                    @endif
                    <input
                        id="image"
                        type="file"
                        name="image"
                        accept="image/*"
                        class="block w-full text-sm text-muted-foreground file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-secondary file:text-foreground hover:file:bg-stone-200 border border-input rounded-lg p-1.5 bg-card cursor-pointer"
                    >
                </x-ui.field>

                <x-ui.field name="description" label="Keterangan singkat" for="description">
                    <x-ui.textarea id="description" name="description" rows="3" required>{{ old('description', $bonus->description) }}</x-ui.textarea>
                </x-ui.field>

                <div class="flex items-center gap-3 pt-2">
                    <x-ui.button type="submit">
                        Simpan perubahan
                    </x-ui.button>
                    <x-ui.button href="{{ route('bonuses.index') }}" variant="ghost">
                        Batal
                    </x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection

@extends('layouts.front')

@section('title', 'Profil Saya — SobiKos')

@section('content')
    <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold tracking-tight text-foreground">Pengaturan profil</h1>
            <p class="mt-1 text-sm text-muted-foreground">Perbarui identitas, alamat email, dan nomor kontak WhatsApp akun Anda.</p>
        </div>

        @if(session('success'))
            <x-ui.alert variant="success" title="Profil diperbarui" class="mb-6">
                {{ session('success') }}
            </x-ui.alert>
        @endif

        @if(session('error'))
            <x-ui.alert variant="destructive" title="Perhatian" class="mb-6">
                {{ session('error') }}
            </x-ui.alert>
        @endif

        <x-ui.card class="p-6 sm:p-8">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5">
                @csrf
                @method('PATCH')

                <div class="flex items-center gap-4 pb-5 border-b border-border">
                    <x-ui.avatar
                        size="lg"
                        :name="$user->name"
                        :src="$user->avatar ? Storage::url($user->avatar) : null"
                    />
                    <div class="flex-1 min-w-0">
                        <label for="avatar" class="block text-sm font-medium text-foreground mb-1.5">Foto profil (opsional)</label>
                        <input
                            id="avatar"
                            type="file"
                            name="avatar"
                            accept="image/*"
                            class="block w-full text-xs text-muted-foreground file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-secondary file:text-foreground hover:file:bg-stone-200 cursor-pointer"
                        >
                        <p class="text-xs text-muted-foreground mt-1">Format JPG atau PNG, ukuran maksimal 10 MB.</p>
                        @error('avatar')
                            <p class="text-xs font-medium text-destructive mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <x-ui.field name="name" label="Nama lengkap" for="name">
                    <x-ui.input id="name" type="text" name="name" :value="old('name', $user->name)" required />
                </x-ui.field>

                <x-ui.field name="email" label="Alamat email" for="email">
                    <x-ui.input id="email" type="email" name="email" :value="old('email', $user->email)" required />
                </x-ui.field>

                <x-ui.field name="phone_number" label="Nomor WhatsApp" for="phone_number">
                    <x-ui.input id="phone_number" type="tel" name="phone_number" :value="old('phone_number', $user->phone_number)" placeholder="081234567890" required />
                </x-ui.field>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                    <x-ui.button type="submit" class="flex-1">
                        Simpan profil
                    </x-ui.button>
                    <x-ui.button href="{{ route('front.index') }}" variant="outline">
                        Kembali ke beranda
                    </x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection

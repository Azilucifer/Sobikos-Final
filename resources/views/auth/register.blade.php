<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-semibold tracking-tight text-foreground">Buat akun SobiKos</h1>
        <p class="mt-1 text-sm text-muted-foreground">Pilih peran Anda sebagai pencari kos atau pemilik properti.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-5">
        @csrf

        <fieldset class="flex flex-col gap-2">
            <legend class="text-sm font-medium text-foreground mb-1">Peran pengguna</legend>
            <div class="grid grid-cols-2 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="tenant" class="peer sr-only" {{ old('role', 'tenant') === 'tenant' ? 'checked' : '' }}>
                    <div class="flex flex-col items-center gap-1.5 rounded-lg border border-input bg-card p-3.5 text-center text-muted-foreground transition-colors peer-checked:border-primary peer-checked:bg-accent peer-checked:text-accent-foreground peer-focus-visible:ring-2 peer-focus-visible:ring-ring">
                        <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        <span class="text-sm font-medium">Pencari kos</span>
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio" name="role" value="owner" class="peer sr-only" {{ old('role') === 'owner' ? 'checked' : '' }}>
                    <div class="flex flex-col items-center gap-1.5 rounded-lg border border-input bg-card p-3.5 text-center text-muted-foreground transition-colors peer-checked:border-primary peer-checked:bg-accent peer-checked:text-accent-foreground peer-focus-visible:ring-2 peer-focus-visible:ring-ring">
                        <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                        <span class="text-sm font-medium">Pemilik kos</span>
                    </div>
                </label>
            </div>
            @error('role')
                <p class="text-xs font-medium text-destructive">{{ $message }}</p>
            @enderror
        </fieldset>

        <x-ui.field name="name" label="Nama lengkap" for="name">
            <x-ui.input
                id="name"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                placeholder="Masukkan nama lengkap"
            />
        </x-ui.field>

        <x-ui.field name="email" label="Alamat email" for="email">
            <x-ui.input
                id="email"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
                placeholder="nama@email.com"
            />
        </x-ui.field>

        <x-ui.field name="password" label="Kata sandi" for="password">
            <x-ui.input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Minimal 8 karakter"
            />
        </x-ui.field>

        <x-ui.field name="password_confirmation" label="Konfirmasi kata sandi" for="password_confirmation">
            <x-ui.input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Ulangi kata sandi"
            />
        </x-ui.field>

        <x-ui.button type="submit" class="w-full">
            Daftar akun
        </x-ui.button>

        <p class="text-center text-sm text-muted-foreground pt-1">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-medium text-primary hover:underline">Masuk ke akun</a>
        </p>
    </form>
</x-guest-layout>

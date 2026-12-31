<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-semibold tracking-tight text-foreground">Masuk ke akun SobiKos</h1>
        <p class="mt-1 text-sm text-muted-foreground">Kelola properti kos atau lanjutkan pemesanan kamar Anda.</p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
        @csrf

        <x-ui.field name="email" label="Alamat email" for="email">
            <x-ui.input
                id="email"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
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
                autocomplete="current-password"
                placeholder="Masukkan kata sandi"
            />
        </x-ui.field>

        <div class="flex items-center justify-between gap-2">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="size-4 rounded border-input text-primary focus:ring-ring">
                <span class="text-sm text-muted-foreground">Ingat sesi ini</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <x-ui.button type="submit" class="w-full">
            Masuk ke akun
        </x-ui.button>

        <p class="text-center text-sm text-muted-foreground pt-1">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-medium text-primary hover:underline">Daftar akun baru</a>
        </p>
    </form>
</x-guest-layout>

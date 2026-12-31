<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-semibold tracking-tight text-foreground">Konfirmasi kata sandi</h1>
        <p class="mt-1 text-sm text-muted-foreground leading-relaxed">
            Masukkan kata sandi Anda sebelum melanjutkan ke halaman ini.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="flex flex-col gap-5">
        @csrf

        <x-ui.field name="password" label="Kata sandi" for="password">
            <x-ui.input id="password" type="password" name="password" required autocomplete="current-password" />
        </x-ui.field>

        <x-ui.button type="submit" class="w-full">
            Konfirmasi kata sandi
        </x-ui.button>
    </form>
</x-guest-layout>

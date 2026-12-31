<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-semibold tracking-tight text-foreground">Buat kata sandi baru</h1>
        <p class="mt-1 text-sm text-muted-foreground">Masukkan kata sandi baru untuk akun Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="flex flex-col gap-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-ui.field name="email" label="Alamat email" for="email">
            <x-ui.input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
        </x-ui.field>

        <x-ui.field name="password" label="Kata sandi baru" for="password">
            <x-ui.input id="password" type="password" name="password" required autocomplete="new-password" />
        </x-ui.field>

        <x-ui.field name="password_confirmation" label="Konfirmasi kata sandi baru" for="password_confirmation">
            <x-ui.input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
        </x-ui.field>

        <x-ui.button type="submit" class="w-full">
            Simpan kata sandi
        </x-ui.button>
    </form>
</x-guest-layout>

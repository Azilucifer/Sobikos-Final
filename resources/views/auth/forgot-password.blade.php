<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-semibold tracking-tight text-foreground">Atur ulang kata sandi</h1>
        <p class="mt-1 text-sm text-muted-foreground leading-relaxed">
            Masukkan alamat email yang terdaftar dan kami akan mengirimkan tautan pemulihan kata sandi.
        </p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-5">
        @csrf

        <x-ui.field name="email" label="Alamat email" for="email">
            <x-ui.input id="email" type="email" name="email" :value="old('email')" required autofocus placeholder="nama@email.com" />
        </x-ui.field>

        <x-ui.button type="submit" class="w-full">
            Kirim tautan pemulihan
        </x-ui.button>

        <p class="text-center text-sm text-muted-foreground">
            <a href="{{ route('login') }}" class="font-medium text-primary hover:underline">Kembali ke halaman masuk</a>
        </p>
    </form>
</x-guest-layout>

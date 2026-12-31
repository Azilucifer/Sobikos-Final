<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-semibold tracking-tight text-foreground">Verifikasi alamat email</h1>
        <p class="mt-1 text-sm text-muted-foreground leading-relaxed">
            Silakan buka tautan verifikasi yang telah dikirimkan ke alamat email Anda. Jika belum menerima email, Anda dapat mengirim ulang tautan di bawah ini.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <x-ui.alert variant="success" class="mb-5">
            Tautan verifikasi baru telah dikirimkan ke alamat email Anda.
        </x-ui.alert>
    @endif

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-ui.button type="submit" class="w-full sm:w-auto">
                Kirim ulang email verifikasi
            </x-ui.button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-ui.button type="submit" variant="ghost" class="w-full sm:w-auto">
                Keluar akun
            </x-ui.button>
        </form>
    </div>
</x-guest-layout>

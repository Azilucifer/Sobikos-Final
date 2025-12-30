<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-2xl font-bold text-blue-900">Buat Akun Baru</h2>
        <p class="text-gray-500 text-sm">Bergabunglah dengan komunitas SobiKos.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <label for="name" class="block font-bold text-sm text-gray-700 mb-2">Nama Lengkap</label>
            <input id="name" class="block mt-1 w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-4 py-3 bg-gray-50" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama Anda" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
             <label for="email" class="block font-bold text-sm text-gray-700 mb-2">Email Address</label>
            <input id="email" class="block mt-1 w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-4 py-3 bg-gray-50" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="contoh@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-6 p-4 bg-blue-50 rounded-xl border border-blue-100">
            <label class="block font-bold text-sm text-blue-900 mb-3">Saya mendaftar sebagai:</label>
            <div class="flex space-x-4">
                <label class="flex-1 cursor-pointer">
                    <input type="radio" name="role" value="tenant" class="peer sr-only" checked>
                    <div class="text-center p-3 rounded-lg border-2 border-gray-200 bg-white text-gray-600 peer-checked:border-blue-600 peer-checked:bg-blue-600 peer-checked:text-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="text-sm font-bold">Pencari Kos</span>
                    </div>
                </label>
                <label class="flex-1 cursor-pointer">
                    <input type="radio" name="role" value="owner" class="peer sr-only">
                     <div class="text-center p-3 rounded-lg border-2 border-gray-200 bg-white text-gray-600 peer-checked:border-blue-600 peer-checked:bg-blue-600 peer-checked:text-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span class="text-sm font-bold">Pemilik Kos</span>
                    </div>
                </label>
            </div>
        </div>

        <div class="mt-6">
             <label for="password" class="block font-bold text-sm text-gray-700 mb-2">Password</label>
            <input id="password" class="block mt-1 w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-4 py-3 bg-gray-50"
                            type="password"
                            name="password"
                            required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label for="password_confirmation" class="block font-bold text-sm text-gray-700 mb-2">Konfirmasi Password</label>
            <input id="password_confirmation" class="block mt-1 w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-4 py-3 bg-gray-50"
                            type="password"
                            name="password_confirmation"
                            required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-8">
            <button class="w-full py-3 px-6 bg-blue-700 hover:bg-blue-800 text-white font-bold rounded-xl shadow-lg transition transform hover:-translate-y-1">
                DAFTAR SEKARANG
            </button>
        </div>

        <div class="mt-6 text-center text-sm text-gray-600">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="text-blue-700 font-bold hover:underline">Masuk di sini</a>
        </div>
    </form>
</x-guest-layout>
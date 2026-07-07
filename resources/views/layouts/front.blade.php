<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SobiKos - Find Your Dream Kos</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    
    <nav class="bg-white border-b border-gray-200 fixed w-full z-50 top-0 start-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                {{-- LOGO --}}
                <div class="flex items-center gap-6">
                    <a href="{{ route('front.index') }}" class="flex items-center">
                        <span class="self-center text-2xl font-bold whitespace-nowrap text-blue-800">SOBI<span class="text-yellow-400">KOS</span></span>
                    </a>
                    {{-- NAV LINKS --}}
                    <div class="hidden md:flex items-center gap-1">
                        <a href="{{ route('front.index') }}" class="text-gray-600 hover:text-blue-700 font-medium text-sm px-3 py-2 rounded-lg hover:bg-blue-50 transition">Beranda</a>
                        <a href="{{ route('front.map') }}" class="text-gray-600 hover:text-blue-700 font-medium text-sm px-3 py-2 rounded-lg hover:bg-blue-50 transition flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Peta Lokasi
                        </a>
                    </div>
                </div>

                {{-- MENU KANAN --}}
                <div class="flex items-center space-x-2 md:space-x-4">
                    @auth
                        {{-- 1. PROFILE LINK (NAMA & AVATAR) --}}
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 hover:bg-gray-100 py-1 px-2 rounded-full transition group" title="Edit Profil">
                            <div class="w-8 h-8 rounded-full overflow-hidden border border-gray-200 group-hover:border-blue-500 transition">
                                @if(Auth::user()->avatar)
                                    <img src="{{ Storage::url(Auth::user()->avatar) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xs">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <span class="text-sm font-bold text-gray-600 group-hover:text-blue-700 hidden md:block transition">
                                Hi, {{ Auth::user()->name }}
                            </span>
                        </a>

                        {{-- 2. MY BOOKINGS --}}
                        <a href="{{ route('front.my_bookings') }}" class="text-gray-600 hover:text-blue-700 font-medium text-sm hidden sm:block">
                            My Bookings
                        </a>
                        {{-- Icon Booking untuk Mobile --}}
                        <a href="{{ route('front.my_bookings') }}" class="sm:hidden text-gray-600 hover:text-blue-700">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </a>
                        
                        {{-- 3. LOGOUT --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-sm border border-red-200 px-3 py-1.5 rounded-full hover:bg-red-50 transition" title="Logout">
                                <span class="hidden md:inline">Logout</span>
                                <span class="md:hidden">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                </span>
                            </button>
                        </form>

                        {{-- 4. DASHBOARD ADMIN (OWNER ONLY) --}}
                        @if(Auth::user()->role === 'owner')
                            <div class="h-6 w-px bg-gray-300 mx-1 hidden md:block"></div> 
                            <a href="{{ route('dashboard') }}" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-4 py-2 shadow-md transition hidden md:block">
                                Dashboard Admin
                            </a>
                        @endif

                    @else
                        <a href="{{ route('login') }}" class="text-gray-900 hover:text-blue-700 font-medium">Log in</a>
                        <a href="{{ route('register') }}" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-4 py-2">Sign Up</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="mt-16">
        @yield('content')
    </main>

    <footer class="bg-white rounded-lg shadow m-4 mt-12">
        <div class="w-full max-w-screen-xl mx-auto p-4 md:py-8">
            <hr class="my-6 border-gray-200 sm:mx-auto lg:my-8" />
            <span class="block text-sm text-gray-500 sm:text-center">© 2025 <a href="#" class="hover:underline">SobiKos™</a>. All Rights Reserved.</span>
        </div>
    </footer>

</body>
</html>
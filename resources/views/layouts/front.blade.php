<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SobiKos — Sewa Kamar Kos Bulanan & Harian')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sobikos.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Hanken+Grotesk:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400..600;1,6..72,400&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen flex flex-col font-sans bg-background text-foreground antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-primary-foreground">
        Langsung ke konten utama
    </a>

    <header x-data="{ mobileOpen: false, userOpen: false }" @keydown.escape.window="mobileOpen = false; userOpen = false" class="sticky top-0 z-40 w-full border-b border-border bg-card/95 backdrop-blur">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                {{-- Brand & Navigasi Utama --}}
                <div class="flex items-center gap-6">
                    <a href="{{ route('front.index') }}" class="inline-flex items-center text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-lg">
                        <img src="{{ asset('images/logo-sobikos.png') }}" alt="SobiKos" class="h-8 w-auto object-contain">
                        <span class="sr-only">SobiKos</span>
                    </a>

                    <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-1">
                        <a href="{{ route('front.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('front.index', 'category.show', 'front.details') ? 'bg-secondary text-foreground' : 'text-muted-foreground hover:text-foreground hover:bg-secondary/60' }}">
                            Beranda
                        </a>
                        <a href="{{ route('front.map') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('front.map') ? 'bg-secondary text-foreground' : 'text-muted-foreground hover:text-foreground hover:bg-secondary/60' }}">
                            Peta lokasi
                        </a>
                        @auth
                            <a href="{{ route('front.my_bookings') }}"
                               class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('front.my_bookings', 'front.review') ? 'bg-secondary text-foreground' : 'text-muted-foreground hover:text-foreground hover:bg-secondary/60' }}">
                                Pesanan saya
                            </a>
                            <a href="{{ route('front.favorites') }}"
                               class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('front.favorites') ? 'bg-secondary text-foreground' : 'text-muted-foreground hover:text-foreground hover:bg-secondary/60' }}">
                                Favorit
                            </a>
                        @endauth
                    </nav>
                </div>

                {{-- Aksi Kanan Desktop --}}
                <div class="hidden md:flex items-center gap-3">
                    @auth
                        @if(Auth::user()->isManager())
                            <x-ui.button href="{{ route('dashboard') }}" variant="outline" size="sm">
                                Panel kelola
                            </x-ui.button>
                        @endif

                        <div class="relative" @click.outside="userOpen = false">
                            <button type="button"
                                    @click="userOpen = !userOpen"
                                    :aria-expanded="userOpen.toString()"
                                    class="inline-flex items-center gap-2.5 rounded-lg border border-border bg-card px-2.5 py-1.5 text-sm font-medium text-foreground hover:bg-secondary transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                <x-ui.avatar
                                    size="sm"
                                    :name="Auth::user()->name"
                                    :src="Auth::user()->avatar ? Storage::url(Auth::user()->avatar) : null"
                                />
                                <span class="max-w-[140px] truncate">{{ Auth::user()->name }}</span>
                                <svg class="size-4 text-muted-foreground shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>

                            <div x-cloak x-show="userOpen"
                                 x-transition.opacity.duration.150ms
                                 class="absolute right-0 mt-2 w-56 rounded-xl border border-border bg-popover p-1.5 text-popover-foreground shadow-sm">
                                <div class="px-3 py-2 border-b border-border mb-1">
                                    <p class="text-sm font-medium text-foreground truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-muted-foreground truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-foreground hover:bg-secondary transition-colors">
                                    Profil saya
                                </a>
                                <a href="{{ route('front.my_bookings') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-foreground hover:bg-secondary transition-colors">
                                    Pesanan saya
                                </a>
                                <a href="{{ route('front.favorites') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-foreground hover:bg-secondary transition-colors">
                                    Kos favorit
                                </a>
                                @if(Auth::user()->isManager())
                                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-foreground hover:bg-secondary transition-colors">
                                        Panel kelola
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}" class="mt-1 pt-1 border-t border-border">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-destructive hover:bg-red-50 transition-colors cursor-pointer">
                                        Keluar akun
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-medium text-muted-foreground hover:text-foreground transition-colors">
                            Masuk
                        </a>
                        <x-ui.button href="{{ route('register') }}" size="sm">
                            Daftar akun
                        </x-ui.button>
                    @endauth
                </div>

                {{-- Tombol Menu Mobile --}}
                <div class="flex md:hidden">
                    <button type="button"
                            @click="mobileOpen = !mobileOpen"
                            :aria-expanded="mobileOpen.toString()"
                            aria-label="Buka menu navigasi"
                            class="inline-flex size-11 items-center justify-center rounded-lg border border-border bg-card text-foreground hover:bg-secondary transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                        <svg x-show="!mobileOpen" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <svg x-cloak x-show="mobileOpen" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Panel Navigasi Mobile --}}
        <div x-cloak x-show="mobileOpen" class="md:hidden border-t border-border bg-card px-4 pt-3 pb-5">
            <nav aria-label="Navigasi seluler" class="flex flex-col gap-1">
                <a href="{{ route('front.index') }}" class="min-h-11 flex items-center rounded-lg px-3 text-sm font-medium {{ request()->routeIs('front.index') ? 'bg-secondary text-foreground' : 'text-muted-foreground hover:bg-secondary hover:text-foreground' }}">
                    Beranda
                </a>
                <a href="{{ route('front.map') }}" class="min-h-11 flex items-center rounded-lg px-3 text-sm font-medium {{ request()->routeIs('front.map') ? 'bg-secondary text-foreground' : 'text-muted-foreground hover:bg-secondary hover:text-foreground' }}">
                    Peta lokasi
                </a>
                @auth
                    <a href="{{ route('front.my_bookings') }}" class="min-h-11 flex items-center rounded-lg px-3 text-sm font-medium {{ request()->routeIs('front.my_bookings') ? 'bg-secondary text-foreground' : 'text-muted-foreground hover:bg-secondary hover:text-foreground' }}">
                        Pesanan saya
                    </a>
                    <a href="{{ route('front.favorites') }}" class="min-h-11 flex items-center rounded-lg px-3 text-sm font-medium {{ request()->routeIs('front.favorites') ? 'bg-secondary text-foreground' : 'text-muted-foreground hover:bg-secondary hover:text-foreground' }}">
                        Kos favorit
                    </a>
                    <a href="{{ route('profile.edit') }}" class="min-h-11 flex items-center rounded-lg px-3 text-sm font-medium {{ request()->routeIs('profile.edit') ? 'bg-secondary text-foreground' : 'text-muted-foreground hover:bg-secondary hover:text-foreground' }}">
                        Profil saya
                    </a>
                    @if(Auth::user()->isManager())
                        <a href="{{ route('dashboard') }}" class="min-h-11 flex items-center rounded-lg px-3 text-sm font-medium text-primary bg-accent">
                            Panel kelola
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="mt-2 pt-2 border-t border-border">
                        @csrf
                        <button type="submit" class="w-full min-h-11 flex items-center rounded-lg px-3 text-sm font-medium text-destructive hover:bg-red-50 cursor-pointer">
                            Keluar akun
                        </button>
                    </form>
                @else
                    <div class="mt-3 pt-3 border-t border-border flex flex-col gap-2">
                        <x-ui.button href="{{ route('login') }}" variant="outline" class="w-full">
                            Masuk ke akun
                        </x-ui.button>
                        <x-ui.button href="{{ route('register') }}" class="w-full">
                            Daftar akun
                        </x-ui.button>
                    </div>
                @endauth
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-border bg-card mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-sobikos.png') }}" alt="SobiKos" class="h-6 w-auto object-contain">
                <span class="sr-only">SobiKos</span>
                <span class="text-sm text-muted-foreground">— Sewa kamar kos transparan di Indonesia</span>
            </div>
            <div class="flex flex-wrap items-center gap-5 text-sm text-muted-foreground">
                <a href="{{ route('front.index') }}" class="hover:text-foreground transition-colors">Katalog kos</a>
                <a href="{{ route('front.map') }}" class="hover:text-foreground transition-colors">Peta lokasi</a>
                <span>&copy; {{ date('Y') }} SobiKos</span>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

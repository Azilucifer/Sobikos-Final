<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('header', 'Panel Kelola') — {{ config('app.name', 'SobiKos') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sobikos.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Hanken+Grotesk:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400..600;1,6..72,400&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-background text-foreground">
    <a href="#admin-main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-primary-foreground">
        Langsung ke konten panel
    </a>

    <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="min-h-screen flex">
        {{-- Backdrop Drawer Mobile --}}
        <div x-cloak x-show="sidebarOpen"
             x-transition.opacity.duration.150ms
             @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-stone-950/40 lg:hidden"
             aria-hidden="true"></div>

        {{-- SIDEBAR --}}
        <aside :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen }"
               class="fixed inset-y-0 left-0 z-50 w-64 shrink-0 -translate-x-full lg:translate-x-0 border-r border-border bg-card flex flex-col transition-transform duration-200 lg:static lg:z-auto lg:transition-none motion-reduce:transition-none">
            {{-- Header Brand --}}
            <div class="h-16 px-5 border-b border-border flex items-center justify-between gap-2">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-lg">
                    <img src="{{ asset('images/logo-sobikos.png') }}" alt="SobiKos" class="h-7 w-auto object-contain">
                    <span class="sr-only">SobiKos</span>
                </a>

                <x-ui.badge variant="secondary">
                    {{ Auth::user()->isAdmin() ? 'Admin' : 'Pemilik' }}
                </x-ui.badge>
            </div>

            {{-- Navigasi Sidebar --}}
            <nav aria-label="Menu panel kelola" class="flex-1 overflow-y-auto px-3 py-4 flex flex-col gap-1">
                <a href="{{ route('dashboard') }}"
                   class="h-9 px-3 rounded-lg flex items-center gap-2.5 text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-accent text-accent-foreground' : 'text-muted-foreground hover:bg-secondary hover:text-foreground' }}">
                    <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 8.25 20.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                    </svg>
                    <span>Ringkasan</span>
                </a>

                <div class="px-3 mt-6 mb-1.5 text-xs font-medium text-muted-foreground">
                    Kelola properti
                </div>

                <a href="{{ route('boarding-houses.index') }}"
                   class="h-9 px-3 rounded-lg flex items-center gap-2.5 text-sm font-medium transition-colors {{ request()->routeIs('boarding-houses.*') ? 'bg-accent text-accent-foreground' : 'text-muted-foreground hover:bg-secondary hover:text-foreground' }}">
                    <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21" />
                    </svg>
                    <span>Properti kos</span>
                </a>

                <a href="{{ route('rooms.index') }}"
                   class="h-9 px-3 rounded-lg flex items-center gap-2.5 text-sm font-medium transition-colors {{ request()->routeIs('rooms.*') ? 'bg-accent text-accent-foreground' : 'text-muted-foreground hover:bg-secondary hover:text-foreground' }}">
                    <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 18.75V8.25a1.5 1.5 0 0 1 1.5-1.5h15A1.5 1.5 0 0 1 21 8.25v10.5M3 15h18M6.75 11.25h3.75a.75.75 0 0 1 .75.75v3H6v-3a.75.75 0 0 1 .75-.75Zm6.75 0h3.75a.75.75 0 0 1 .75.75v3h-5.25v-3a.75.75 0 0 1 .75-.75Z" />
                    </svg>
                    <span>Unit kamar</span>
                </a>

                <a href="{{ route('bonuses.index') }}"
                   class="h-9 px-3 rounded-lg flex items-center gap-2.5 text-sm font-medium transition-colors {{ request()->routeIs('bonuses.*') ? 'bg-accent text-accent-foreground' : 'text-muted-foreground hover:bg-secondary hover:text-foreground' }}">
                    <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>Fasilitas kamar</span>
                </a>

                <a href="{{ route('transactions.index') }}"
                   class="h-9 px-3 rounded-lg flex items-center gap-2.5 text-sm font-medium transition-colors {{ request()->routeIs('transactions.*') ? 'bg-accent text-accent-foreground' : 'text-muted-foreground hover:bg-secondary hover:text-foreground' }}">
                    <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                    </svg>
                    <span>Transaksi sewa</span>
                </a>

                <a href="{{ route('testimonials.index') }}"
                   class="h-9 px-3 rounded-lg flex items-center gap-2.5 text-sm font-medium transition-colors {{ request()->routeIs('testimonials.*') ? 'bg-accent text-accent-foreground' : 'text-muted-foreground hover:bg-secondary hover:text-foreground' }}">
                    <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                    </svg>
                    <span>Ulasan penghuni</span>
                </a>

                @if(Auth::user()->isAdmin())
                    <div class="px-3 mt-6 mb-1.5 text-xs font-medium text-muted-foreground">
                        Data master
                    </div>

                    <a href="{{ route('cities.index') }}"
                       class="h-9 px-3 rounded-lg flex items-center gap-2.5 text-sm font-medium transition-colors {{ request()->routeIs('cities.*') ? 'bg-accent text-accent-foreground' : 'text-muted-foreground hover:bg-secondary hover:text-foreground' }}">
                        <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <span>Daftar kota</span>
                    </a>

                    <a href="{{ route('categories.index') }}"
                       class="h-9 px-3 rounded-lg flex items-center gap-2.5 text-sm font-medium transition-colors {{ request()->routeIs('categories.*') ? 'bg-accent text-accent-foreground' : 'text-muted-foreground hover:bg-secondary hover:text-foreground' }}">
                        <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                        </svg>
                        <span>Kategori kos</span>
                    </a>
                @endif
            </nav>

            {{-- Footer Pengguna --}}
            <div class="p-4 border-t border-border bg-secondary/40">
                <div class="flex items-center gap-3">
                    <x-ui.avatar
                        size="sm"
                        :name="Auth::user()->name"
                        :src="Auth::user()->avatar ? Storage::url(Auth::user()->avatar) : null"
                    />
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-foreground truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-muted-foreground truncate">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-border flex items-center justify-between gap-2 text-xs">
                    <a href="{{ route('profile.edit') }}" class="font-medium text-muted-foreground hover:text-foreground transition-colors">
                        Pengaturan profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="font-medium text-destructive hover:underline cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- AREA UTAMA --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-30 h-16 border-b border-border bg-card/95 backdrop-blur">
                <div class="max-w-7xl mx-auto h-full px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button"
                                @click="sidebarOpen = true"
                                :aria-expanded="sidebarOpen.toString()"
                                aria-label="Buka menu panel"
                                class="lg:hidden inline-flex size-10 items-center justify-center rounded-lg border border-border bg-card text-foreground hover:bg-secondary cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>
                        <h1 class="font-sans text-base sm:text-lg font-semibold tracking-tight text-foreground truncate">
                            @yield('header')
                        </h1>
                    </div>

                    <x-ui.button href="{{ route('front.index') }}" variant="outline" size="sm">
                        <span>Lihat katalog</span>
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                        </svg>
                    </x-ui.button>
                </div>
            </header>

            <main id="admin-main" class="flex-1 py-6 sm:py-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
                    @if(session('success'))
                        <x-ui.alert variant="success" title="Berhasil">
                            {{ session('success') }}
                        </x-ui.alert>
                    @endif

                    @if(session('error'))
                        <x-ui.alert variant="destructive" title="Tindakan ditolak">
                            {{ session('error') }}
                        </x-ui.alert>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    {{-- Modal Konfirmasi Global Panel Admin --}}
    <div
        x-data="{
            open: false,
            title: 'Konfirmasi tindakan',
            message: '',
            confirmLabel: 'Ya, lanjutkan',
            destructive: false,
            pendingForm: null,
            init() {
                document.addEventListener('submit', (e) => {
                    const form = e.target;
                    if (!(form instanceof HTMLFormElement) || !form.dataset.confirm) return;
                    e.preventDefault();
                    this.pendingForm = form;
                    this.title = form.dataset.confirmTitle || 'Konfirmasi tindakan';
                    this.message = form.dataset.confirm;
                    this.confirmLabel = form.dataset.confirmLabel || 'Ya, lanjutkan';
                    this.destructive = form.dataset.confirmVariant === 'destructive';
                    this.open = true;
                });
            },
            close() {
                this.open = false;
                this.pendingForm = null;
            },
            confirm() {
                const form = this.pendingForm;
                this.open = false;
                this.pendingForm = null;
                if (form) form.submit();
            }
        }"
        @keydown.escape.window="if (open) close()"
        x-cloak
        x-show="open"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        :aria-label="title"
    >
        <div
            x-show="open"
            x-transition.opacity.duration.150ms
            @click="close()"
            class="fixed inset-0 bg-stone-950/45 backdrop-blur-[1px]"
            aria-hidden="true"
        ></div>

        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative z-10 w-full max-w-md rounded-xl border border-border bg-card p-6 shadow-xl"
        >
            <h3 class="text-base font-semibold text-foreground" x-text="title"></h3>
            <p class="mt-2 text-sm text-muted-foreground leading-relaxed" x-text="message"></p>

            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button
                    type="button"
                    @click="close()"
                    class="inline-flex h-9 items-center justify-center rounded-lg border border-border bg-card px-4 text-sm font-medium text-foreground hover:bg-secondary transition-colors cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="button"
                    @click="confirm()"
                    :class="destructive
                        ? 'bg-destructive text-white hover:bg-destructive/90'
                        : 'bg-primary text-primary-foreground hover:bg-primary/90'"
                    class="inline-flex h-9 items-center justify-center rounded-lg px-4 text-sm font-medium transition-colors cursor-pointer"
                    x-text="confirmLabel"
                ></button>
            </div>
        </div>
    </div>
</body>
</html>

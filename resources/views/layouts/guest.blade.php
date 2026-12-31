<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SobiKos') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Hanken+Grotesk:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400..600;1,6..72,400&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans bg-background text-foreground antialiased flex flex-col justify-between">
    <div class="flex-1 flex flex-col justify-center items-center px-4 py-10 sm:py-14">
        <div class="w-full max-w-md mb-6 flex items-center justify-between">
            <a href="{{ route('front.index') }}" class="inline-flex items-center gap-2.5 text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-lg">
                <span class="size-8 rounded-lg bg-primary text-primary-foreground inline-flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.25v-6.5h-5.5V21H4a1 1 0 0 1-1-1v-9.5Z" />
                    </svg>
                </span>
                <span class="font-display text-lg font-medium tracking-[-0.02em]">SobiKos</span>
            </a>
            <a href="{{ route('front.index') }}" class="text-xs font-medium text-muted-foreground hover:text-foreground transition-colors">
                Kembali ke beranda
            </a>
        </div>

        <x-ui.card class="w-full max-w-md p-6 sm:p-8">
            {{ $slot }}
        </x-ui.card>
    </div>

    <footer class="py-6 text-center text-xs text-muted-foreground">
        &copy; {{ date('Y') }} SobiKos. Hak cipta dilindungi.
    </footer>
</body>
</html>

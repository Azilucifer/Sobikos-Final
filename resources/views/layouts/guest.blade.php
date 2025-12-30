<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SobiKos') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-blue-50">
            <div>
                <a href="/" class="flex items-center mb-6 text-4xl font-extrabold tracking-tight">
                    <span class="text-blue-900">SOBI</span><span class="text-yellow-500">KOS</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white shadow-xl shadow-blue-100 sm:rounded-2xl border border-blue-50">
                {{ $slot }}
            </div>
            
            <p class="mt-8 text-sm text-gray-500">© 2025 SobiKos. All rights reserved.</p>
        </div>
    </body>
</html>
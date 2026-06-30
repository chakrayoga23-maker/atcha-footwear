<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="icon" type="image/svg+xml" href="/favicon.svg">
        <title>{{ config('app.name', 'ATCHA Footwear') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-atcha-white text-atcha-black">
        <div class="min-h-screen flex flex-col">
            <!-- Announcement Bar -->
            <div class="bg-atcha-black text-atcha-cream text-center text-xs py-2 uppercase tracking-widest">
                FREE ONGKIR pembelian min. Rp 500.000
            </div>

            <x-store-navbar />

            <!-- Page Content -->
            <main class="flex-grow">
                {{ $slot }}
            </main>

            <x-store-footer />
        </div>
    </body>
</html>

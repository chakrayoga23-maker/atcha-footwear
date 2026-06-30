<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="icon" type="image/svg+xml" href="/favicon.svg">
        <title>{{ $title ?? config('app.name', 'ATCHA Footwear') }}</title>
        <meta name="description" content="{{ $metaDescription ?? 'ATCHA Footwear - Premium local footwear brand. Step Into Comfort, Walk With Confidence.' }}">
        
        <!-- Open Graph / Social Media -->
        <meta property="og:title" content="{{ $title ?? config('app.name', 'ATCHA Footwear') }}">
        <meta property="og:description" content="{{ $metaDescription ?? 'Premium local footwear brand. Step Into Comfort, Walk With Confidence.' }}">
        <meta property="og:type" content="website">
        @isset($metaImage)
        <meta property="og:image" content="{{ $metaImage }}">
        @endisset

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-wedding-cream">
            <div>
                <a href="/" class="flex flex-col items-center group">
                    {{-- Replaced Default Logo with Text Branding --}}
                    <h1 class="font-serif text-3xl font-bold text-wedding-gold tracking-wider group-hover:scale-105 transition duration-300">
                        By Mariza Makeup
                    </h1>
                    <span class="text-xs text-gray-400 tracking-[0.2em] mt-1 group-hover:text-wedding-gold/70 transition duration-300">ELEGANCE IN EVERY TOUCH</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-xl border border-wedding-gold/20 overflow-hidden sm:rounded-lg relative">
                {{-- Decorative element --}}
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-wedding-gold/20 via-wedding-gold to-wedding-gold/20"></div>
                
                {{ $slot }}
            </div>
        </div>
    </body>
</html>

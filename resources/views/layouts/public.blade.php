<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ByMariza.makeup')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-wedding-cream text-gray-800" x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)">
        <div class="min-h-screen flex flex-col">
            <header 
                class="fixed top-0 w-full z-50 transition-all duration-300"
                :class="{ 
                    'bg-white shadow text-gray-800': scrolled || '{{ request()->routeIs('home') ? 'false' : 'true' }}' == 'true',
                    'bg-transparent text-white': !scrolled && '{{ request()->routeIs('home') ? 'true' : 'false' }}' == 'true'
                }"
            >
                <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-serif font-bold transition-colors" :class="scrolled || '{{ !request()->routeIs('home') }}' ? 'text-wedding-gold' : 'text-white'">
                        ByMariza.makeup
                    </a>
                    <div class="flex items-center space-x-6 text-sm font-medium transition-colors" :class="scrolled || '{{ !request()->routeIs('home') }}' ? 'text-gray-600' : 'text-white/90'">
                        <a href="{{ route('home') }}" class="hover:text-wedding-gold">Home</a>
                        <a href="{{ route('portfolio') }}" class="hover:text-wedding-gold">Portfolio</a>
                        <a href="{{ route('booking.create') }}" class="hover:text-wedding-gold">Book Now</a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="hover:text-wedding-gold">My Bookings</a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="hover:text-wedding-gold">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="hover:text-wedding-gold">Login</a>
                            <a href="{{ route('register') }}" class="hover:text-wedding-gold">Register</a>
                        @endauth
                    </div>
                </nav>
            </header>

            <main class="flex-grow {{ request()->routeIs('home') ? '' : 'container mx-auto px-6 py-8 mt-20' }}">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                {{ $slot }}
            </main>

            <footer class="bg-white border-t mt-12 py-8 text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} ByMariza.makeup. All rights reserved.
            </footer>
        </div>
    </body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin Dashboard - Wedding Makeup</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div class="min-h-screen flex">
            <!-- Sidebar -->
            <aside class="w-64 bg-white shadow-md fixed h-full z-10">
                <div class="p-6">
                    <a href="{{ route('admin.dashboard') }}" class="text-xl font-serif font-bold text-wedding-gold">
                        Admin Panel
                    </a>
                </div>
                <nav class="mt-4 px-6 space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="block py-2 text-gray-700 hover:text-wedding-gold">Dashboard</a>
                    <a href="{{ route('admin.services.index') }}" class="block py-2 text-gray-700 hover:text-wedding-gold">Services</a>
                    <a href="{{ route('admin.portfolio.index') }}" class="block py-2 text-gray-700 hover:text-wedding-gold">Portfolio</a>
                    <a href="{{ route('admin.bookings.index') }}" class="block py-2 text-gray-700 hover:text-wedding-gold">Bookings</a>
                </nav>
            </aside>

            <!-- Main Content -->
            <div class="flex-1 flex flex-col ml-64">
                <header class="bg-white shadow p-4 flex justify-end">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:text-red-800">Logout</button>
                    </form>
                </header>

                <main class="p-6">
                     @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>

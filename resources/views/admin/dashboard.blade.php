<x-admin-layout>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium uppercase">Pending Bookings</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $pendingBookings }}</p>
        </div>
        <!-- Add more stats here later -->
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Quick Actions</h3>
        <div class="flex space-x-4">
            <a href="{{ route('admin.bookings.index') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">View Bookings</a>
            <a href="{{ route('admin.portfolio.create') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Add Portfolio Item</a>
            <a href="{{ route('admin.services.create') }}" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">Add Service</a>
        </div>
    </div>
</x-admin-layout>

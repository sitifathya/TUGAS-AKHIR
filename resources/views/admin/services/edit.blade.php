<x-admin-layout>
    <div class="max-w-2xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Edit Layanan</h2>
            <a href="{{ route('admin.services.index') }}" class="text-gray-600 hover:text-gray-900">Kembali</a>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            <form action="{{ route('admin.services.update', $service) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Nama Layanan</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $service->name) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="price">Harga (Rp)</label>
                    <input type="number" name="price" id="price" value="{{ old('price', intval($service->price)) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="description">Deskripsi</label>
                    <textarea name="description" id="description" rows="5" placeholder="Include:&#10;Makeup Akad&#10;Melati Adat" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('description', $service->description) }}</textarea>
                    <p class="text-gray-500 text-xs mt-1">
                        <b>Format:</b><br>
                        - Baris yang diakhiri <b>titik dua (:)</b> menjadi <b>Judul</b>.<br>
                        - Baris lainnya otomatis menjadi <b>Bullet Point</b>.
                    </p>
                </div>

                <div class="flex items-center justify-end">
                    <button type="submit" class="bg-wedding-gold hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>

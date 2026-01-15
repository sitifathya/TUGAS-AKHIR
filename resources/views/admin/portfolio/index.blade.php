<x-admin-layout>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Portofolio</h2>
        <a href="{{ route('admin.portfolio.create') }}" class="px-4 py-2 bg-wedding-gold text-white rounded hover:bg-yellow-600">Tambah Portofolio</a>
    </div>

    <div>
        @forelse($items as $category => $categoryItems)
            @if(!$loop->first)
                <div style="height: 60px;"></div>
            @endif
            <div>
                <h3 class="text-xl font-bold text-gray-800 mb-4 border-b-2 border-wedding-gold inline-block pb-1">{{ $category }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($categoryItems as $item)
                        <div class="bg-white shadow-md rounded-lg overflow-hidden relative group">
                            <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}" class="w-full h-48 object-cover">
                            <div class="p-4">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-bold text-lg mb-1">{{ $item->title }}</h3>
                                        <p class="text-sm text-gray-500">{{ $item->service ? $item->service->name : 'Umum' }}</p>
                                    </div>
                                    @if($item->is_featured)
                                        <span class="bg-wedding-gold text-white text-xs font-bold px-2 py-1 rounded-full shadow-sm">Unggulan</span>
                                    @endif
                                </div>
                            </div>
                            <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 gap-2">
                                <a href="{{ route('admin.portfolio.edit', $item) }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Edit</a>
                                <form action="{{ route('admin.portfolio.destroy', $item) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="text-center text-gray-500 py-10">Belum ada portofolio.</div>
        @endforelse
    </div>
</x-admin-layout>

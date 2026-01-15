<x-admin-layout>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Layanan</h2>
        <a href="{{ route('admin.services.create') }}" class="px-4 py-2 bg-wedding-gold text-white rounded hover:bg-yellow-600">Tambah Layanan</a>
    </div>

    <div x-data="{ showDetail: false, selectedService: null }">
        
        {{-- Table 1: Layanan Utama --}}
        <div>
            <h3 class="text-xl font-bold text-gray-800 mb-4 px-1">Layanan Utama</h3>
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($coreServices as $service)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <button @click="selectedService = {{ $service->toJson() }}; showDetail = true" class="text-gray-900 hover:text-yellow-600 font-bold text-left hover:underline transition-colors">
                                        {{ $service->name }}
                                    </button>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button @click="selectedService = {{ $service->toJson() }}; showDetail = true" class="text-gray-600 hover:text-gray-900 mr-3">Lihat</button>
                                    <a href="{{ route('admin.services.edit', $service) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500">Belum ada layanan utama.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Spacer --}}
        <div style="height: 50px;"></div>

        {{-- Table 2: Layanan Tambahan --}}
        <div>
            <h3 class="text-xl font-bold text-gray-800 mb-4 px-1">Layanan Tambahan</h3>
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($additionalServices as $service)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <button @click="selectedService = {{ $service->toJson() }}; showDetail = true" class="text-gray-900 hover:text-yellow-600 font-bold text-left hover:underline transition-colors">
                                        {{ $service->name }}
                                    </button>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button @click="selectedService = {{ $service->toJson() }}; showDetail = true" class="text-gray-600 hover:text-gray-900 mr-3">Lihat</button>
                                    <a href="{{ route('admin.services.edit', $service) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500">Belum ada layanan tambahan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Service Detail Modal (Shared) --}}
        <div x-show="showDetail" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showDetail" class="fixed inset-0 transition-opacity" @click="showDetail = false">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

                <div x-show="showDetail" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-bold text-gray-900 mb-4" x-text="selectedService?.name"></h3>
                                
                                <div class="mt-2 space-y-4">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Harga</label>
                                        <div class="text-xl font-bold text-wedding-gold" x-text="'Rp ' + Number(selectedService?.price || 0).toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0})"></div>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Deskripsi</label>
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                            <ul class="space-y-1">
                                                <template x-for="line in (selectedService?.description || '').split('\n')">
                                                    <div x-show="line.trim() !== ''">
                                                        <!-- Header (Ends with :) -->
                                                        <template x-if="line.trim().endsWith(':')">
                                                            <div class="text-sm font-bold text-gray-900 mt-3 first:mt-0 mb-1" x-text="line.trim()"></div>
                                                        </template>
                                                        
                                                        <!-- Bullet Point (Does not end with :) -->
                                                        <template x-if="!line.trim().endsWith(':')">
                                                            <li class="flex items-start">
                                                                <svg class="w-3 h-3 text-wedding-gold mt-1 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm0-2a6 6 0 100-12 6 6 0 000 12z"></path></svg>
                                                                <span class="text-sm text-gray-700 leading-5" x-text="line.replace(/^-/, '').trim()"></span>
                                                            </li>
                                                        </template>
                                                    </div>
                                                </template>
                                            </ul>
                                            <div x-show="!selectedService?.description" class="text-sm text-gray-400 italic">Tidak ada deskripsi.</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" @click="showDetail = false">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>

<x-admin-layout>
    <div class="max-w-2xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Edit Portofolio</h2>
            <a href="{{ route('admin.portfolio.index') }}" class="text-gray-600 hover:text-gray-900">Kembali</a>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            <form action="{{ route('admin.portfolio.update', $portfolio->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="title">Style (Tema)</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $portfolio->title) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    @error('title')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="makeup_look">Makeup Look</label>
                    <input type="text" name="makeup_look" id="makeup_look" value="{{ old('makeup_look', $portfolio->makeup_look) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Contoh: Bold, Natural, Flawless, Barbie Look">
                    <p class="text-gray-500 text-xs mt-1">Isi ini untuk keperluan Signature Look.</p>
                    @error('makeup_look')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="service_id">Layanan Terkait (Kategori)</label>
                    <div class="relative">
                        <select name="service_id" id="service_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="">-- Pilih Layanan --</option>
                            @foreach($services as $category => $categoryServices)
                                @if(!$loop->first)
                                    <option disabled class="bg-gray-100">────────────────────────</option>
                                @endif
                                <optgroup label="{{ $category }}">
                                    @foreach($categoryServices as $service)
                                        <option value="{{ $service->id }}" {{ (old('service_id', $portfolio->service_id) == $service->id) ? 'selected' : '' }}>
                                            {{ $service->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                        </div>
                    </div>
                    <p class="text-gray-500 text-xs mt-1">Pilih layanan yang sesuai agar foto ini muncul di halaman kategori yang tepat.</p>
                    @error('service_id')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="image">Foto (Opsional)</label>
                    @if($portfolio->image_path)
                        <div class="mb-2">
                            <img src="{{ Storage::url($portfolio->image_path) }}" alt="Current Image" class="h-32 w-auto object-cover rounded">
                            <p class="text-xs text-gray-500 mt-1">Foto saat ini</p>
                        </div>
                    @endif
                    <input type="file" name="image" id="image" class="block w-full text-sm text-gray-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-full file:border-0
                        file:text-sm file:font-semibold
                        file:bg-wedding-rose file:text-wedding-gold
                        hover:file:bg-pink-100">
                    <p class="text-gray-500 text-xs mt-1">Biarkan kosong jika tidak ingin mengubah foto. Format: JPG, PNG. Max 10MB.</p>
                    @error('image')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="description">Deskripsi (Opsional)</label>
                    <textarea name="description" id="description" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('description', $portfolio->description) }}</textarea>
                </div>

                <div class="mb-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_featured" class="form-checkbox text-wedding-gold rounded border-gray-300 focus:border-wedding-gold focus:ring focus:ring-wedding-gold focus:ring-opacity-50" value="1" {{ old('is_featured', $portfolio->is_featured) ? 'checked' : '' }}>
                    <span class="ml-2 text-gray-700 font-medium">Highlight di Home (Slider Utama)</span>
                </label>
                 <p class="text-xs text-gray-500 mt-1 ml-6">Jika dicentang, foto akan muncul di slider halaman depan (Limit 5 Foto Acak).</p>
            </div>

            <div class="mb-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="show_on_portfolio" class="form-checkbox text-wedding-gold rounded border-gray-300 focus:border-wedding-gold focus:ring focus:ring-wedding-gold focus:ring-opacity-50" value="1" {{ old('show_on_portfolio', $portfolio->show_on_portfolio) ? 'checked' : '' }}>
                    <span class="ml-2 text-gray-700 font-medium">Tampilkan di Menu Portfolio</span>
                </label>
                <p class="text-xs text-gray-500 mt-1 ml-6">Jika dicentang, foto akan muncul di halaman Portfolio (/portfolio).</p>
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

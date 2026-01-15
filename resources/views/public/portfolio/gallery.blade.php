<x-public-layout>
    <div class="py-12 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Breadcrumbs --}}
            <nav class="flex mb-12" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('portfolio') }}" class="text-sm font-medium text-gray-500 hover:text-wedding-gold">
                            Portfolio
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                            </svg>
                            <a href="{{ route('portfolio.category', $category) }}" class="text-sm font-medium text-gray-500 hover:text-wedding-gold">{{ $currentCategory['name'] }}</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                            </svg>
                            <span class="ml-1 text-sm font-medium text-gray-900 md:ml-2">{{ $subTitle }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="mb-10">
                <h1 class="text-4xl font-serif font-bold text-gray-900">{{ $subTitle }} Gallery</h1>
            </div>

            {{-- Gallery Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 mb-20">
                @forelse($items as $item)
                    <div class="group bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden">
                        <div class="relative w-full aspect-[3/4] bg-gray-100 overflow-hidden">
                            <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                        <p class="text-gray-400 italic">No photos available in this album yet.</p>
                    </div>
                @endforelse
            </div>

            {{-- Price Details Section --}}
            @if($service)
            <div class="bg-wedding-cream/30 rounded-3xl border border-wedding-gold/20 p-8 md:p-12 mb-12">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
                    <div>
                        <h2 class="text-3xl font-serif font-bold text-gray-900 mb-2">{{ $subTitle }} Package</h2>
                        <div class="text-wedding-gold font-bold text-4xl mb-4">
                            Rp {{ number_format($service->price, 0, ',', '.') }}
                        </div>
                        <ul class="space-y-2 text-gray-600 mb-6">
                        <ul class="space-y-2 text-gray-600 mb-6">
                            @php
                                $description = $service->description ?? '';
                                // Remove "Include:" prefix if present
                                $description = preg_replace('/^Include:\s*/i', '', $description);
                                // Split by comma
                                $items = array_map('trim', explode(',', $description));
                            @endphp

                            @if(count($items) > 0 && !empty($items[0]))
                                @foreach($items as $detail)
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-wedding-gold mr-2 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> 
                                        <span>{{ $detail }}</span>
                                    </li>
                                @endforeach
                            @else
                                <li class="flex items-center"><svg class="w-5 h-5 text-wedding-gold mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Professional Makeup Service</li>
                            @endif
                        </ul>
                    </div>
                    <div class="w-full md:w-auto">
                        @php
                            $bookRoute = route('booking.create', ['service_id' => $service->id]);
                            // Special case: Akad category should not auto-fill service
                            if(isset($subcategory) && $subcategory === 'akad') {
                                $bookRoute = route('booking.create');
                            }
                        @endphp
                        <a href="{{ $bookRoute }}" class="block w-full md:w-auto text-center bg-gray-900 text-white font-bold py-4 px-12 rounded-full hover:bg-wedding-gold transition-all duration-300 shadow-lg transform hover:-translate-y-1">
                            Book Now
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <div class="text-center">
                 <a href="{{ route('portfolio.category', $category) }}" class="inline-flex items-center text-gray-500 hover:text-gray-900 transition-colors">
                    &larr; Back to {{ $currentCategory['name'] }}
                </a>
            </div>

        </div>
    </div>
</x-public-layout>

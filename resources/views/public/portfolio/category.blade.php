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
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                            </svg>
                            <span class="ml-1 text-sm font-medium text-gray-900 md:ml-2">{{ $currentCategory['name'] }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="text-center mb-16">
                <h1 class="text-4xl font-serif font-bold text-gray-900 mb-4">{{ $currentCategory['name'] }}</h1>
                <p class="text-gray-500 max-w-2xl mx-auto font-light">{{ $currentCategory['description'] }}</p>
            </div>

            <!-- Gallery Grid (Fixed Aspect Ratio) - For Uniform Sizes -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-24">
                @forelse($items as $item)
                    <div class="group relative rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300" style="aspect-ratio: 3/4;">
                        <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute bottom-0 left-0 w-full p-4 text-white translate-y-4 group-hover:translate-y-0 transition-transform duration-300 opacity-0 group-hover:opacity-100">
                             <h3 class="font-serif font-bold text-sm">{{ $item->service->name ?? $item->title }}</h3>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                        <p class="text-gray-400 italic">No photos available in this album yet.</p>
                    </div>
                @endforelse
            </div>

            <!-- Booking Section (Pricelist Style) -->
            <div class="bg-wedding-cream/30 rounded-3xl border border-wedding-gold/20 p-8 md:p-16 mb-12 text-center">
                <h2 class="text-3xl font-serif font-bold text-gray-900 mb-8">Packages & Pricing</h2>
                
                <div class="max-w-4xl mx-auto space-y-8 mb-12">
                    @forelse($services as $service)
                        <div class="bg-white border border-gray-100 rounded-xl p-6 md:p-8 shadow-sm hover:shadow-md transition-shadow duration-300 text-left flex flex-col md:flex-row md:items-center justify-between gap-6">
                            
                            {{-- Service Details --}}
                            <div class="flex-grow">
                                <h3 class="font-bold text-xl text-gray-800 mb-2">{{ $service->name }}</h3>
                                <p class="text-xs font-semibold text-wedding-gold uppercase tracking-wider mb-4">{{ $service->category }}</p>
                                
                                <div class="text-gray-600 text-sm leading-relaxed">
                                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1 list-disc pl-4">
                                        @foreach(explode(',', $service->description) as $descItem)
                                            @if(trim($descItem) !== '')
                                                <li>{{ trim(str_replace('Include:', '', $descItem)) }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            {{-- Price Tag --}}
                            <div class="flex-shrink-0 text-center md:text-right min-w-[150px] border-t md:border-t-0 md:border-l border-gray-100 pt-4 md:pt-0 md:pl-6">
                                <span class="block text-gray-400 text-xs uppercase mb-1">Start from</span>
                                <span class="block text-2xl font-bold text-gray-900 text-wedding-gold">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-400">No specific packages details available.</p>
                    @endforelse
                </div>

                {{-- Single Action Button --}}
                <a href="{{ route('booking.create') }}" class="inline-block bg-gray-900 text-white font-bold py-4 px-12 rounded-full hover:bg-wedding-gold transition-all duration-300 shadow-lg transform hover:-translate-y-1 text-lg">
                    Book an Appointment
                </a>
            </div>

             <div class="mt-8 text-center">
                <a href="{{ route('portfolio') }}" class="inline-flex items-center text-gray-500 hover:text-gray-900 transition-colors">
                    &larr; Back to Main Categories
                </a>
            </div>
        </div>
    </div>
</x-public-layout>

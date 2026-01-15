<x-public-layout>
    <div class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h1 class="text-4xl font-serif font-bold text-gray-900 mb-4">Our Masterpieces</h1>
                <p class="text-gray-500 max-w-2xl mx-auto font-light tracking-wide">Explore our gallery of stunning transformations. Choose the perfect look for your special day.</p>
            </div>

            @php
                // Define the 4 requested sections with filter logic
                $portfolioSections = [
                    [
                        'title' => 'Reguler & Event',
                        'subtitle' => 'Graduation, Bridesmaid, Party',
                        'filter' => function($item) {
                            return $item->service && $item->service->category === 'Reguler' && 
                                   (stripos($item->service->name, 'Graduation') !== false || 
                                    stripos($item->service->name, 'Bridesmaid') !== false || 
                                    stripos($item->service->name, 'Party') !== false);
                        }
                    ],
                    [
                        'title' => 'Engagement & Siraman',
                        'subtitle' => 'Special moments before the big day',
                        'filter' => function($item) {
                            return $item->service && $item->service->category === 'Reguler' && 
                                   (stripos($item->service->name, 'Engagement') !== false || 
                                    stripos($item->service->name, 'Siraman') !== false ||
                                    stripos($item->service->name, 'Birthday') !== false);
                        }
                    ],
                    [
                        'title' => 'Prewedding & Maternity',
                        'subtitle' => 'Capturing your beautiful journey',
                        'filter' => function($item) {
                            return $item->service && ($item->service->category === 'Prewedding' || stripos($item->title, 'Maternity') !== false);
                        }
                    ],
                    [
                        'title' => 'Wedding',
                        'subtitle' => 'Akad & Resepsi',
                        'filter' => function($item) {
                            return $item->service && $item->service->category === 'Wedding';
                        }
                    ]
                ];
            @endphp

            @foreach($portfolioSections as $section)
                <div class="mb-16">
                    <div class="flex items-end justify-between mb-6 px-2 border-b border-wedding-cream pb-4">
                        <div>
                            <h2 class="text-3xl font-serif font-bold text-gray-800">{{ $section['title'] }}</h2>
                            <p class="text-gray-500 text-sm mt-1">{{ $section['subtitle'] }}</p>
                        </div>
                        <span class="text-sm text-wedding-gold font-medium tracking-wider uppercase hidden sm:block">Swipe to Explore &rarr;</span>
                    </div>

                    <!-- Horizontal Scroll Container -->
                    <div class="flex overflow-x-auto pb-8 space-x-6 scrollbar-hide snap-x px-2">
                        @php
                            $filteredItems = $items->filter($section['filter']);
                        @endphp

                        @forelse($filteredItems as $item)
                        <!-- Card Item -->
                        <div class="min-w-[300px] w-[300px] bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 border border-wedding-cream snap-center flex-shrink-0 flex flex-col group">
                            
                            <!-- Foto: Aspect Ratio 3:4 -->
                            <div class="relative w-full aspect-[3/4] overflow-hidden rounded-t-2xl bg-gray-100">
                                <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                                
                                {{-- Service Tag --}}
                                <div class="absolute top-4 right-4 bg-white/95 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-gray-900 shadow-sm border border-wedding-cream">
                                    {{ $item->service->name }}
                                </div>
                            </div>
                            
                            <!-- Content -->
                            <div class="p-6 flex flex-col flex-grow">
                                <h3 class="font-serif font-bold text-xl text-gray-900 mb-2 truncate" title="{{ $item->title }}">{{ $item->title }}</h3>
                                
                                <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ $item->description }}</p>

                                <div class="mt-auto">
                                    <div class="flex items-center justify-between mb-4">
                                        <span class="text-gray-400 text-xs uppercase tracking-wide">Starting from</span>
                                        <span class="text-wedding-gold font-bold text-lg">Rp {{ number_format($item->service->price, 0, ',', '.') }}</span>
                                    </div>
                                    
                                    <a href="{{ route('booking.create', ['service_id' => $item->service->id]) }}" class="block w-full text-center bg-wedding-cream text-gray-800 font-bold py-3 rounded-xl hover:bg-wedding-gold hover:text-white transition-all duration-300 border border-wedding-gold/20 shadow-sm hover:shadow-md">
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="w-full py-16 text-center bg-wedding-cream/30 rounded-2xl border border-dashed border-wedding-gold/30 min-w-[300px]">
                            <p class="text-gray-400 font-serif italic">Collection coming soon...</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            @endforeach

        </div>
    </div>
    
    <style>
        /* Hide scrollbar for Chrome, Safari and Opera */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        /* Hide scrollbar for IE, Edge and Firefox */
        .scrollbar-hide {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</x-public-layout>

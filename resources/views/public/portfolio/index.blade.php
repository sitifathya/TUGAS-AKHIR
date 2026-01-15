<x-public-layout>
    <div class="py-20 bg-gray-50 min-h-screen">
         <!-- Container Utama (Max 1200px) -->
         <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header Section -->
            <div class="text-center mb-16">
                <h1 class="text-4xl md:text-5xl font-serif font-bold text-gray-900 mb-4">Our Collections</h1>
                <p class="text-gray-500 max-w-2xl mx-auto font-light tracking-wide text-lg">Curated beauty for your special moments.</p>
            </div>

            @php
                // Define sections (reusing same logic, but we will display them in One Big Grid or Sectioned Grids? 
                // The user asked for "Grid System", implied getting rid of horizontal scroll.
                // We will keep sections for organization but use Grids for each.
                $portfolioSections = [
                    [
                        'title' => 'Reguler & Event',
                        'slug' => 'reguler-event',
                        'filter' => function($item) {
                            return $item->service && $item->service->category === 'Reguler Event/Party' && 
                                   (stripos($item->service->name, 'Graduation') !== false || 
                                    stripos($item->service->name, 'Bridesmaid') !== false || 
                                    stripos($item->service->name, 'Party') !== false);
                        }
                    ],
                    [
                        'title' => 'Engagement & Siraman',
                        'slug' => 'engagement-siraman',
                        'filter' => function($item) {
                            return $item->service && ($item->service->category === 'Engagement & Siraman' || 
                                   ($item->service->category === 'Reguler' && 
                                    (stripos($item->service->name, 'Engagement') !== false || 
                                     stripos($item->service->name, 'Siraman') !== false)));
                        }
                    ],
                    [
                        'title' => 'Prewedding & Maternity',
                        'slug' => 'prewedding-maternity',
                        'filter' => function($item) {
                            return $item->service && $item->service->category === 'Prewedding & Maternity';
                        }
                    ],
                    [
                        'title' => 'Wedding',
                        'slug' => 'wedding',
                        'filter' => function($item) {
                            return $item->service && $item->service->category === 'Wedding';
                        }
                    ]
                ];
            @endphp

            @foreach($portfolioSections as $section)
                <div class="mb-24">
                    <!-- Section Header -->
                    <div class="flex items-center justify-between mb-8 border-b border-gray-200 pb-4">
                         <h2 class="text-2xl font-serif font-bold text-gray-800">{{ $section['title'] }}</h2>
                         <a href="{{ route('portfolio.category', $section['slug']) }}" class="text-sm font-semibold text-wedding-gold hover:text-gray-900 transition-colors uppercase tracking-wider">
                            View All <span class="hidden sm:inline">&rarr;</span>
                        </a>
                    </div>

                    <!-- Horizontal Scroll Layout (Limit 5) -->
                    <div class="relative group/scroll">
                        <div class="flex overflow-x-auto pb-8 gap-6 snap-x snap-mandatory scrollbar-hide" style="-ms-overflow-style: none; scrollbar-width: none;">
                            @php
                                // Show top 4 items for preview
                                $filteredItems = $items->filter($section['filter'])->take(4);
                            @endphp

                            @forelse($filteredItems as $item)
                                <!-- Card Item (Fixed Width/Aspect) -->
                                <div class="flex-none w-72 snap-center" style="width: 280px; min-width: 280px;">
                                    <div class="group relative rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 bg-gray-200" style="aspect-ratio: 3/4;">
                                        <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                        
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-90"></div>
                                        
                                        {{-- Quick Badge --}}
                                        @if($item->is_featured ?? false)
                                        <div class="absolute top-3 left-3 bg-wedding-gold/90 text-white text-[10px] font-bold px-2 py-0.5 rounded shadow-sm">
                                            FEATURED
                                        </div>
                                        @endif

                                        <div class="absolute bottom-0 left-0 w-full p-5 text-white translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                            <h3 class="font-serif font-bold text-sm mb-1">{{ $item->service->name ?? 'Service' }}</h3>
                                            <p class="text-wedding-gold text-sm font-bold mb-3">
                                                Mulai Rp {{ number_format($item->service->price ?? 0, 0, ',', '.') }}
                                            </p>
                                            
                                            <a href="{{ route('booking.create', ['service_id' => $item->service->id]) }}" class="inline-block w-full text-center py-2 bg-white/20 hover:bg-wedding-gold backdrop-blur-sm border border-white/30 rounded text-xs font-bold uppercase tracking-wider transition-colors">
                                                Book Now
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="w-full py-12 text-center bg-white rounded-[10px] border border-dashed border-gray-200">
                                    <p class="text-gray-400 italic">No items available in this collection.</p>
                                </div>
                            @endforelse
                        </div>
                        
                        <!-- Optional: Fade Effect on Edges -->
                        <div class="absolute top-0 right-0 h-full w-20 bg-gradient-to-l from-gray-50 to-transparent pointer-events-none"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-public-layout>

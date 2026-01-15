<x-public-layout>
    <!-- Hero Section -->
    <div class="relative w-full h-screen flex items-center justify-center bg-gray-900 overflow-hidden" style="flex-shrink: 0; width: 100%; height: 100vh; position: relative;">
        <!-- Background Image Slider -->
        <div class="absolute inset-0 z-0" 
             x-data="{ 
                active: 0, 
                slides: [
                    '{{ asset('Image/BD19.png') }}',
                    '{{ asset('Image/E3.png') }}',
                    '{{ asset('Image/GD3.png') }}',
                    '{{ asset('Image/GD2.png') }}'
                ],
                init() {
                    setInterval(() => {
                        this.active = (this.active + 1) % this.slides.length;
                    }, 5000);
                }
             }">
            <template x-for="(slide, index) in slides" :key="index">
                <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out flex items-center justify-center bg-gray-900"
                     x-show="active === index"
                     x-transition:enter="transition ease-out duration-1000"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-1000"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0">
                     
                     <!-- 1. Background Blur (Fill Empty Space) -->
                     <img :src="slide" class="absolute inset-0 w-full h-full object-cover blur-md scale-105 opacity-50" alt="Background Blur">
                     
                     <!-- 2. Main Image (Height Priority + Vignette/Faux-Transparent) -->
                     {{-- "Remove Background" feel: Aggressive Radial Gradient fades ALL edges into transparency. --}}
                     <img :src="slide" class="relative z-10 h-full w-auto mx-auto object-contain drop-shadow-2xl" 
                          style="max-width: none; mask-image: radial-gradient(ellipse at center, black 40%, transparent 90%); -webkit-mask-image: radial-gradient(ellipse at center, black 40%, transparent 90%);" 
                          alt="Hero Background">
                </div>
            </template>
            <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/30 to-black/80 z-10"></div>
        </div>
        
        <!-- Content -->
        <div class="relative z-10 text-center px-4 max-w-4xl mx-auto mt-16">
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-serif text-white mb-6 leading-tight drop-shadow-lg" data-aos="fade-up">
                Elegance in Every Touch <br>
                <span class="text-3xl md:text-5xl italic font-light font-sans block mt-4 tracking-wide text-white/90">by Mariza Makeup</span>
            </h1>
            

        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce text-white/70">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
        </div>
    </div>



    <!-- Signature Style Section (Slider) -->
    <div class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="text-3xl font-serif font-bold text-wedding-black uppercase tracking-widest">OUR GALLERY</h2>
                    <div class="w-16 h-0.5 bg-wedding-gold mt-2"></div>
                </div>
                 <!-- Controls -->
                 <div class="flex gap-2">
                    <button id="prevStyleBtn" class="p-3 rounded-full bg-white border border-gray-200 hover:bg-wedding-gold hover:text-white transition shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <button id="nextStyleBtn" class="p-3 rounded-full bg-white border border-gray-200 hover:bg-wedding-gold hover:text-white transition shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Carousel Container -->
            <div 
                x-data="{ 
                    activeSlide: 0, 
                    items: {{ $sliderItems->map(function($item) {
                        return [
                            'image' => Storage::url($item->image_path),
                            'title' => $item->title,
                            'makeup_look' => $item->makeup_look,
                            'price' => 'Rp ' . number_format($item->service->price ?? 0, 0, ',', '.'),
                            'link' => route('portfolio.category', $item->category_slug ?? 'wedding')
                        ];
                    })->toJson() }},
                    visibleItems: 4,
                    get totalSlides() {
                        return Math.ceil(this.items.length / 1) - this.visibleItems + 1; 
                    },
                    next() {
                        let maxIndex = this.items.length - this.visibleVisible();
                        if (this.activeSlide >= maxIndex) {
                            this.activeSlide = 0;
                        } else {
                            this.activeSlide++;
                        }
                    },
                    prev() {
                         let maxIndex = this.items.length - this.visibleVisible();
                        if (this.activeSlide <= 0) {
                            this.activeSlide = maxIndex;
                        } else {
                            this.activeSlide--;
                        }
                    },
                    visibleVisible() {
                        if (window.innerWidth < 768) return 1;
                        if (window.innerWidth < 1024) return 2;
                        return 4;
                    }
                }"
                x-init="
                        document.getElementById('nextStyleBtn').addEventListener('click', () => next());
                        document.getElementById('prevStyleBtn').addEventListener('click', () => prev());
                        setInterval(() => next(), 6000);"
                class="relative overflow-hidden w-full"
            >
                <div 
                    class="flex transition-transform duration-500 ease-in-out gap-6"
                    :style="`transform: translateX(-${activeSlide * (100 / visibleVisible())}%)`"
                >
                    <template x-for="(item, index) in items" :key="index">
                        <div 
                            class="flex-shrink-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(25%-18px)]" 
                        >
                            <div class="group relative rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300" style="aspect-ratio: 3/4;">
                                <img :src="item.image" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-90"></div>
                                
                                <div class="absolute bottom-0 left-0 w-full p-5 text-white translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                    <h3 class="font-serif font-bold text-lg mb-0.5" x-text="item.title"></h3>
                                    <p class="text-sm font-light text-gray-200 mb-3" x-text="item.makeup_look ?? 'Signature Look'"></p>
                                    
                                    <a :href="item.link" class="inline-block w-full text-center py-2 bg-white/20 hover:bg-wedding-gold backdrop-blur-sm border border-white/30 rounded text-xs font-bold uppercase tracking-wider transition-colors">
                                        View Gallery
                                    </a>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- Intro Text -->
    <!-- Spacer -->
    <div style="height: 60px;"></div>

    <!-- About The Artist Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-36 mt-36">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-24 items-center">
            <!-- Artist Image -->
            <div class="relative order-2 md:order-1 px-6 md:px-0 max-w-md mx-auto w-full" data-aos="fade-right">
                <!-- Decorative BG -->
                <div class="absolute inset-0 bg-wedding-gold/20 transform -translate-x-4 translate-y-4 rounded-xl -z-10 w-full h-full"></div>
                
                <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1351&q=80" 
                     alt="Mariza Professional MUA" 
                     class="relative w-full aspect-[3/4] object-cover rounded-xl shadow-2xl">
                
                <!-- Experience Badge -->
                <div class="absolute -bottom-8 -right-4 bg-white p-5 rounded-lg shadow-xl border border-wedding-gold/20 text-center z-20">
                    <span class="block text-3xl font-serif font-bold text-wedding-gold">2+</span>
                    <span class="text-xs uppercase tracking-widest text-gray-500">Years Exp.</span>
                </div>
            </div>

            <!-- Artist Bio -->
            <div class="order-1 md:order-2 space-y-8 pl-0 md:pl-8 lg:pl-16" data-aos="fade-left">
                <span class="text-wedding-gold font-bold tracking-[0.2em] text-sm uppercase">About The Artist</span>
                <h2 class="text-4xl md:text-5xl font-serif text-wedding-black leading-tight">
                    Hello, I'm <span class="italic text-wedding-gold">Mariza</span>
                </h2>
                <div class="w-20 h-0.5 bg-wedding-black/20 my-8"></div>
                
                <p class="text-gray-600 leading-loose text-lg font-light">
                    "Saya percaya bahwa makeup bukan sekadar menutupi, tapi tentang memancarkan kecantikan unik yang sudah Anda miliki. Setiap sapuan kuas saya dedikasikan untuk membuat Anda merasa seperti versi terbaik dari diri Anda sendiri di hari istimewa."
                </p>

                <div class="space-y-4 pt-4 border-t border-gray-100">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-wedding-gold/10 flex items-center justify-center text-wedding-gold">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-wedding-black">Certified Professional MUA</h4>
                            <p class="text-sm text-gray-500">Tersertifikasi dari lembaga kecantikan terkemuka</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-wedding-gold/10 flex items-center justify-center text-wedding-gold">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-wedding-black">Premium & Hygienic Products</h4>
                            <p class="text-sm text-gray-500">Menggunakan produk high-end dan alat steril terjamin</p>
                        </div>
                    </div>
                </div>

                <div class="pt-6">
                    <p class="font-serif text-2xl italic text-gray-400">Mariza .</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Package Information Section -->
    <div class="mb-20 px-4 md:px-0 bg-wedding-cream/30 py-16 rounded-xl">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-serif font-bold text-wedding-black">Packages & Pricelist</h2>
                <div class="w-16 h-0.5 bg-wedding-gold mx-auto mt-2 mb-4"></div>
                <p class="text-gray-500">Exclusive packages for your special moments</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Wedding Package Info -->
                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-wedding-gold/10 rounded-bl-full -mr-10 -mt-10"></div>
                    <h3 class="font-serif text-2xl font-bold text-wedding-black mb-2">Wedding</h3>
                    <p class="text-wedding-gold font-bold text-xl mb-6">Start Rp 1.500.000</p>
                    
                    <ul class="space-y-4 text-gray-600 text-sm">
                        <li class="flex items-start">
                            <span class="text-wedding-gold mr-2">✓</span> Makeup Akad & Resepsi (Flawless/Bold)
                        </li>
                        <li class="flex items-start">
                            <span class="text-wedding-gold mr-2">✓</span> Hairdo / Hijab Styling Modern
                        </li>
                        <li class="flex items-start">
                            <span class="text-wedding-gold mr-2">✓</span> Free Melati / Bunga Segar
                        </li>
                        <li class="flex items-start">
                            <span class="text-wedding-gold mr-2">✓</span> Free Softlens Premium
                        </li>
                         <li class="flex items-start">
                            <span class="text-wedding-gold mr-2">✓</span> Retouch Makeup 1x
                        </li>
                    </ul>
                    <a href="{{ route('booking.create') }}" class="block w-full text-center mt-8 py-3 border border-wedding-black text-wedding-black font-bold uppercase text-xs tracking-wider hover:bg-wedding-gold hover:text-white hover:border-wedding-gold transition-colors">Book Now</a>
                </div>

                <!-- Engagement Package Info -->
                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-wedding-gold/10 rounded-bl-full -mr-10 -mt-10"></div>
                    <h3 class="font-serif text-2xl font-bold text-wedding-black mb-2">Engagement</h3>
                    <p class="text-wedding-gold font-bold text-xl mb-6">Start Rp 350.000</p>
                    
                    <ul class="space-y-4 text-gray-600 text-sm">
                        <li class="flex items-start">
                            <span class="text-wedding-gold mr-2">✓</span> Makeup Lamaran / Siraman
                        </li>
                        <li class="flex items-start">
                            <span class="text-wedding-gold mr-2">✓</span> Hairdo / Hijab Styling
                        </li>
                         <li class="flex items-start">
                            <span class="text-wedding-gold mr-2">✓</span> Pilihan Look (Natural/Soft Bold)
                        </li>
                        <li class="flex items-start">
                            <span class="text-wedding-gold mr-2">✓</span> Long Lasting Complexion
                        </li>
                    </ul>
                     <a href="{{ route('booking.create') }}" class="block w-full text-center mt-8 py-3 border border-wedding-black text-wedding-black font-bold uppercase text-xs tracking-wider hover:bg-wedding-gold hover:text-white hover:border-wedding-gold transition-colors">Book Now</a>
                </div>

                <!-- Graduation Package Info -->
                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-wedding-gold/10 rounded-bl-full -mr-10 -mt-10"></div>
                    <h3 class="font-serif text-2xl font-bold text-wedding-black mb-2">Graduation & Party</h3>
                    <p class="text-wedding-gold font-bold text-xl mb-6">Start Rp 250.000</p>
                    
                    <ul class="space-y-4 text-gray-600 text-sm">
                        <li class="flex items-start">
                            <span class="text-wedding-gold mr-2">✓</span> Makeup Wisuda / Bridesmaid
                        </li>
                         <li class="flex items-start">
                            <span class="text-wedding-gold mr-2">✓</span> Simple Hairdo / Hijab Do
                        </li>
                        <li class="flex items-start">
                            <span class="text-wedding-gold mr-2">✓</span> Free Fake Lashes
                        </li>
                        <li class="flex items-start">
                            <span class="text-wedding-gold mr-2">✓</span> Group Booking Discount Available
                        </li>
                    </ul>
                     <a href="{{ route('booking.create') }}" class="block w-full text-center mt-8 py-3 border border-wedding-black text-wedding-black font-bold uppercase text-xs tracking-wider hover:bg-wedding-gold hover:text-white hover:border-wedding-gold transition-colors">Book Now</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Complete Pricelist & Terms (Accordion) -->
    <div class="max-w-4xl mx-auto mb-24 px-4">
        <div class="text-center mb-10">
            <h2 class="text-2xl font-serif font-bold text-wedding-black">Full Pricelist & Terms</h2>
            <div class="w-12 h-0.5 bg-wedding-gold mx-auto mt-2"></div>
        </div>

        <div x-data="{ activeAccordion: null }" class="space-y-4">
            <!-- 1. Layanan Reguler & Event -->
            <div class="border border-gray-200 rounded-lg overflow-hidden">
                <button @click="activeAccordion = activeAccordion === 1 ? null : 1" class="w-full flex justify-between items-center p-4 bg-gray-50 hover:bg-gray-100 transition-colors">
                    <span class="font-bold text-wedding-black">1. Regular & Event Services</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300" :class="activeAccordion === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="activeAccordion === 1" x-collapse class="p-4 bg-white text-sm text-gray-600 space-y-2">
                    <p class="mb-4 italic bg-yellow-50 p-2 rounded border border-yellow-100">Semua layanan di bawah ini sudah termasuk Free Hijabdo Simpel (iket belakang).</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex justify-between border-b border-gray-100 pb-1"><span>Graduation</span> <span class="font-bold text-wedding-gold">Rp 250.000</span></div>
                        <div class="flex justify-between border-b border-gray-100 pb-1"><span>Bridesmaid</span> <span class="font-bold text-wedding-gold">Rp 250.000</span></div>
                        <div class="flex justify-between border-b border-gray-100 pb-1"><span>Party / Promnight</span> <span class="font-bold text-wedding-gold">Rp 250.000</span></div>
                        <div class="flex justify-between border-b border-gray-100 pb-1"><span>Attending Event</span> <span class="font-bold text-wedding-gold">Rp 250.000</span></div>
                        <div class="flex justify-between border-b border-gray-100 pb-1"><span>Engagement / Siraman</span> <span class="font-bold text-wedding-gold">Rp 350.000</span></div>
                        <div class="flex justify-between border-b border-gray-100 pb-1"><span>Mom/Sist of Bride</span> <span class="font-bold text-wedding-gold">Rp 350.000</span></div>
                        <div class="flex justify-between border-b border-gray-100 pb-1"><span>Birthday Party</span> <span class="font-bold text-wedding-gold">Rp 350.000</span></div>
                    </div>
                </div>
            </div>

            <!-- 2. Layanan Prewedding & Photoshoot -->
            <div class="border border-gray-200 rounded-lg overflow-hidden">
                <button @click="activeAccordion = activeAccordion === 2 ? null : 2" class="w-full flex justify-between items-center p-4 bg-gray-50 hover:bg-gray-100 transition-colors">
                    <span class="font-bold text-wedding-black">2. Prewedding & Photoshoot Services</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300" :class="activeAccordion === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="activeAccordion === 2" x-collapse class="p-4 bg-white text-sm text-gray-600 space-y-3">
                    <div class="flex justify-between items-start border-b border-gray-100 pb-2">
                        <div>
                            <span class="font-bold text-wedding-black block">Standard</span>
                            <span class="text-xs">Termasuk Makeup & Hijabdo simpel</span>
                        </div>
                        <span class="font-bold text-wedding-gold">Rp 400.000</span>
                    </div>
                    <div class="flex justify-between items-start border-b border-gray-100 pb-2">
                        <div>
                            <span class="font-bold text-wedding-black block">Premium</span>
                            <span class="text-xs">Termasuk Makeup, Hijabdo simpel, Retouch + Standby 2 jam</span>
                        </div>
                        <span class="font-bold text-wedding-gold">Rp 500.000</span>
                    </div>
                </div>
            </div>

            <!-- 3. Layanan Wedding (Makeup Only) -->
            <div class="border border-gray-200 rounded-lg overflow-hidden">
                <button @click="activeAccordion = activeAccordion === 3 ? null : 3" class="w-full flex justify-between items-center p-4 bg-gray-50 hover:bg-gray-100 transition-colors">
                    <span class="font-bold text-wedding-black">3. Wedding Services (Makeup Only)</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300" :class="activeAccordion === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="activeAccordion === 3" x-collapse class="p-4 bg-white text-sm text-gray-600 space-y-3">
                     <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex justify-between border-b border-gray-100 pb-2"><span>Akad Only</span> <span class="font-bold text-wedding-gold">Rp 750.000</span></div>
                        <div class="flex justify-between border-b border-gray-100 pb-2"><span>Resepsi Only</span> <span class="font-bold text-wedding-gold">Rp 850.000</span></div>
                        <div class="flex justify-between border-b border-gray-100 pb-2"><span>Akad & Resepsi (Paket 1)</span> <span class="font-bold text-wedding-gold">Rp 1.500.000</span></div>
                        <div class="flex justify-between border-b border-gray-100 pb-2 items-start">
                            <div>
                                <span>Akad & Resepsi (Paket 2)</span>
                                <span class="block text-xs text-gray-500">Termasuk Standby 3 jam</span>
                            </div> 
                            <span class="font-bold text-wedding-gold">Rp 1.700.000</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Layanan Tambahan (Additional) -->
            <div class="border border-gray-200 rounded-lg overflow-hidden">
                <button @click="activeAccordion = activeAccordion === 4 ? null : 4" class="w-full flex justify-between items-center p-4 bg-gray-50 hover:bg-gray-100 transition-colors">
                    <span class="font-bold text-wedding-black">4. Additional Services</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300" :class="activeAccordion === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="activeAccordion === 4" x-collapse class="p-4 bg-white text-sm text-gray-600 space-y-2">
                     <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex justify-between"><span>Trial Makeup</span> <span class="font-bold text-wedding-gold">Rp 350.000</span></div>
                        <div class="flex justify-between"><span>Request Softlens Minus</span> <span class="font-bold text-wedding-gold">Rp 50.000</span></div>
                        <div class="flex justify-between"><span>Standby/Charge Per Hour</span> <span class="font-bold text-wedding-gold">Rp 50.000/jam</span></div>
                        <div class="flex justify-between"><span>Hair Styling (Reguler)</span> <span class="font-bold text-wedding-gold">Rp 150.000 - Rp 200.000</span></div>
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center border-b border-gray-50 pb-1 sm:border-0 sm:pb-0">
                            <span>Hair Styling (Wedding)</span> 
                            <div class="text-right">
                                <span class="font-bold block sm:inline text-wedding-gold">Rp 350.000</span>
                                <span class="text-xs text-gray-500 block">(Tradisional +Rp 150.000)</span>
                            </div>
                        </div>
                        <div class="flex justify-between"><span>Hijab Styling (Reguler)</span> <span class="font-bold text-wedding-gold">Rp 100.000 - Rp 150.000</span></div>
                         <div class="flex flex-col sm:flex-row justify-between sm:items-center border-b border-gray-50 pb-1 sm:border-0 sm:pb-0">
                            <span>Hijab Styling (Wedding)</span> 
                            <div class="text-right">
                                <span class="font-bold block sm:inline text-wedding-gold">Rp 250.000</span>
                                <span class="text-xs text-gray-500 block">(Tradisional +Rp 100.000)</span>
                            </div>
                        </div>
                        <div class="flex justify-between"><span>Retouch Hair Styling</span> <span class="font-bold text-wedding-gold">Rp 150.000</span></div>
                        <div class="flex justify-between"><span>Retouch Hijab Styling</span> <span class="font-bold text-wedding-gold">Rp 100.000</span></div>
                    </div>
                </div>
            </div>

            <!-- 5. Ketentuan Transport & S&K (Wajib Baca) -->
            <div class="border border-gray-200 rounded-lg overflow-hidden">
                <button @click="activeAccordion = activeAccordion === 5 ? null : 5" class="w-full flex justify-between items-center p-4 bg-gray-50 hover:bg-gray-100 transition-colors">
                    <span class="font-bold text-red-500">5. Transport Cost & T&C (Must Read)</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300" :class="activeAccordion === 5 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="activeAccordion === 5" x-collapse class="p-4 bg-white text-sm text-gray-600 space-y-4">
                    <div>
                        <h4 class="font-bold text-wedding-black mb-2">Biaya Transportasi:</h4>
                        <ul class="list-disc pl-5 space-y-1">
                            <li><span class="font-semibold">Reguler:</span> Gratis 1-5 KM. (6-10 KM: <span class="text-wedding-gold font-bold">Rp 50.000</span>). >10 KM menyesuaikan tarif ojek online.</li>
                            <li><span class="font-semibold">Wedding:</span> Gratis hingga 10 KM. (10-15 KM: <span class="text-wedding-gold font-bold">Rp 200.000</span>). >15 KM menyesuaikan tarif ojek online.</li>
                        </ul>
                    </div>
                    <div class="border-t pt-3 mt-3">
                         <h4 class="font-bold text-wedding-black mb-2">Syarat & Ketentuan (Penting):</h4>
                         <ul class="list-disc pl-5 space-y-1 text-red-600">
                            <li>Berhenti memakai krim dokter minimal H-3.</li>
                            <li>Wajib booking tanggal dan membayar DP (DP hangus jika cancel).</li>
                            <li>Pelunasan dilakukan H-1 acara.</li>
                            <li>Toleransi keterlambatan klien maksimal 30 menit. Jika lebih tanpa kabar, MUA berhak membatalkan sepihak.</li>
                         </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Services Section (Layanan Kami) -->
    <div class="relative z-10 py-20 bg-white"
        x-data="{ 
            activeSlide: 0, 
            items: {{ $serviceCategories->toJson() }},
            get totalSlides() {
                return this.items.length; 
            },
            init() {
                this.activeSlide = 0;
                setInterval(() => {
                    this.next();
                }, 5000);
            },
            next() {
                let maxIndex = this.items.length - this.visibleVisible();
                if (this.activeSlide < maxIndex) {
                    this.activeSlide++;
                }
            },
            prev() {
                if (this.activeSlide > 0) {
                    this.activeSlide--;
                }
            },
            visibleVisible() {
                if (window.innerWidth < 768) return 1;
                if (window.innerWidth < 1024) return 2;
                return 3;
            }
        }"
        x-init="init()"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Controls -->
            <div class="flex justify-between items-end mb-8">
                 <div>
                    <h2 class="text-4xl font-serif font-bold text-wedding-black mb-3">Our Services</h2>
                    <div class="w-16 h-0.5 bg-wedding-gold mt-2"></div>
                </div>
                <div class="flex gap-2">
                    <button @click="prev()" class="p-3 rounded-full bg-white border border-gray-200 hover:bg-wedding-gold hover:text-white transition shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <button @click="next()" class="p-3 rounded-full bg-white border border-gray-200 hover:bg-wedding-gold hover:text-white transition shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Carousel Container -->
            <div class="relative overflow-hidden w-full pb-10">
                <div 
                    class="flex transition-transform duration-500 ease-in-out gap-6"
                    :style="`transform: translateX(-${activeSlide * (100 / visibleVisible())}%)`"
                >
                    <template x-for="(item, index) in items" :key="index">
                        <div 
                            class="flex-shrink-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)]" 
                        >
                            <div class="group relative rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 h-96 bg-gray-800">
                                <img :src="item.image" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 opacity-80 group-hover:opacity-100">
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent transition-colors duration-300"></div>
                                
                                <div class="absolute bottom-0 left-0 w-full p-6 text-white translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                    <h3 class="font-serif font-bold text-lg mb-0.5" x-text="item.makeup_look"></h3>
                                    <p class="text-sm font-light text-gray-200 mb-3" x-text="item.title"></p>
                                    <p class="text-sm font-bold text-wedding-gold mb-4" x-text="item.price"></p>
                                    
                                    <a :href="item.link" class="inline-block w-full text-center py-3 bg-white/10 hover:bg-wedding-gold backdrop-blur-sm border border-white/20 rounded text-xs font-bold uppercase tracking-wider transition-colors">
                                        View Gallery
                                    </a>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonials Section -->
    <div class="py-24 bg-wedding-cream/20 mb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-wedding-gold font-bold tracking-[0.2em] text-sm uppercase">Testimonials</span>
                <h2 class="text-4xl font-serif font-bold text-wedding-black mt-2 mb-4">Love Letters</h2>
                <div class="w-16 h-0.5 bg-wedding-gold mx-auto"></div>
            </div>

            <!-- Testimonials Carousel -->
            <div 
                x-data="{ 
                    activeSlide: 0, 
                    items: [
                        {
                            text: 'Kak Mariza bener-bener on time banget! Makeupnya tahan lama dari akad sampe resepsi malam ga crack sama sekali. Suka banget sama look-nya yang flawless tapi tetep manglingi.',
                            name: 'Putri & Dimas',
                            event: 'Wedding Akad & Resepsi'
                        },
                        {
                            text: 'Definisi makeup artist yang dengerin kemauan klien. Aku minta look natural korea dan hasilnya beneran sesuai ekspektasi. Makasih banyak Kak Mariza!',
                            name: 'Sarah Amalia',
                            event: 'Graduation Makeup'
                        },
                        {
                            text: 'Puas banget sama service-nya. Alat-alatnya bersih, orangnya ramah banget jadi suasana makeup ga tegang. Hasil fotonya juga jadi bagus banget karena makeupnya on point.',
                            name: 'Dinda & Raka',
                            event: 'Prewedding Session'
                        },
                        {
                            text: 'Recommended banget buat yang cari MUA higienis dan detail. Alis aku yang susah diatur bisa jadi rapi banget. Sukses terus Kak Mariza!',
                            name: 'Bella',
                            event: 'Party Makeup'
                        }
                    ],
                    visibleItems: 3,
                    next() {
                        let maxIndex = this.items.length - this.visibleVisible();
                        if (this.activeSlide >= maxIndex) {
                            this.activeSlide = 0;
                        } else {
                            this.activeSlide++;
                        }
                    },
                    prev() {
                        let maxIndex = this.items.length - this.visibleVisible();
                        if (this.activeSlide <= 0) {
                            this.activeSlide = maxIndex;
                        } else {
                            this.activeSlide--;
                        }
                    },
                    visibleVisible() {
                        if (window.innerWidth < 768) return 1;
                        if (window.innerWidth < 1024) return 2;
                        return 3;
                    }
                }"
                class="relative w-full"
            >
                <div class="overflow-hidden p-4">
                    <div 
                        class="flex transition-transform duration-500 ease-in-out gap-8"
                        :style="`transform: translateX(-${activeSlide * (100 / visibleVisible())}%)`"
                    >
                        <template x-for="(item, index) in items" :key="index">
                            <div class="flex-shrink-0 w-full md:w-[calc(50%-16px)] lg:w-[calc(33.333%-22px)]">
                                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 h-full flex flex-col relative group hover:shadow-lg transition-shadow duration-300">
                                    <div class="absolute top-6 right-8 text-6xl text-wedding-gold/10 font-serif leading-none">"</div>
                                    
                                    <div class="flex-grow">
                                        <div class="flex gap-1 mb-4">
                                            <template x-for="i in 5">
                                                <svg class="w-4 h-4 text-wedding-gold" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                            </template>
                                        </div>
                                        <p class="text-gray-600 italic leading-relaxed mb-6" x-text="`&quot;${item.text}&quot;`"></p>
                                    </div>
                                    
                                    <div class="border-t pt-4 mt-auto">
                                        <h4 class="font-bold text-wedding-black" x-text="item.name"></h4>
                                        <p class="text-xs uppercase tracking-wider text-wedding-gold mt-1" x-text="item.event"></p>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Simple Dots Navigation -->
                <div class="flex justify-center gap-2 mt-8">
                    <template x-for="(item, index) in Math.ceil(items.length / visibleVisible()) + (items.length % visibleVisible() > 0 ? 0 : 0)" :key="index">
                        <button 
                            @click="activeSlide = index * visibleVisible()"
                            class="w-2 h-2 rounded-full transition-colors duration-300"
                            :class="activeSlide >= index * visibleVisible() && activeSlide < (index + 1) * visibleVisible() ? 'bg-wedding-gold w-6' : 'bg-gray-300 hover:bg-gray-400'"
                        ></button>
                    </template>
                </div>
            </div>
        </div>
    </div>
    <!-- FAQ Section -->
    <div class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- FAQ Header -->
            <div class="text-center mb-12" data-aos="fade-up">
                <span class="block text-wedding-gold font-serif font-bold text-5xl md:text-6xl mb-2">FAQ</span>
                <h2 class="text-xl md:text-2xl font-bold text-wedding-black uppercase tracking-widest mb-6">Frequently Asked Questions</h2>
                <div class="w-20 h-0.5 bg-wedding-gold mx-auto mb-6"></div>
                <p class="text-gray-500 leading-relaxed text-sm max-w-2xl mx-auto">
                    Punya pertanyaan lain? Jangan ragu untuk menghubungi kami langsung melalui WhatsApp.
                </p>
            </div>

            <!-- Accordion Items -->
            <div class="max-w-4xl mx-auto" x-data="{ selected: 0 }" data-aos="fade-up" data-aos-delay="100">
                <div class="space-y-4">
                    <!-- Q1: Wedding Inclusions (Requested) -->
                    <div class="border border-gray-200 rounded-xl overflow-hidden transition-all duration-300" :class="selected === 0 ? 'shadow-md border-wedding-gold/30 bg-wedding-cream/5' : 'bg-white'">
                        <button @click="selected !== 0 ? selected = 0 : selected = null" class="w-full flex justify-between items-center p-5 text-left">
                            <span class="font-bold text-wedding-black text-base">Apa saja yang didapat untuk Paket Wedding?</span>
                            <svg class="w-4 h-4 text-gray-400 transform transition-transform duration-300" :class="selected === 0 ? 'rotate-180 text-wedding-gold' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="selected === 0" x-collapse class="px-8 pb-8 text-gray-600 leading-relaxed border-t border-gray-100/50 pt-6 text-sm">
                            <p class="mb-2 font-semibold text-wedding-gold">Paket Wedding sudah ALL-IN termasuk:</p>
                            <ul class="space-y-2">
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Makeup Utama (Anti-Crack & Long Lasting)</span></li>
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Hairdo / Hijab Styling (Sesuai Request)</span></li>
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Retouch Makeup (Resepsi/Ganti Baju)</span></li>
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Premium Fake Lashes (Bulu Mata)</span></li>
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Softlens Premium (Normal/Minus)</span></li>
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Pemasangan Aksesoris & Veil</span></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Q2: Home Service -->
                    <div class="border border-gray-200 rounded-xl overflow-hidden transition-all duration-300" :class="selected === 1 ? 'shadow-md border-wedding-gold/30 bg-wedding-cream/5' : 'bg-white'">
                        <button @click="selected !== 1 ? selected = 1 : selected = null" class="w-full flex justify-between items-center p-5 text-left">
                            <span class="font-bold text-wedding-black text-base">Apakah melayani Home Service?</span>
                            <svg class="w-4 h-4 text-gray-400 transform transition-transform duration-300" :class="selected === 1 ? 'rotate-180 text-wedding-gold' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="selected === 1" x-collapse class="px-8 pb-8 text-gray-600 leading-relaxed border-t border-gray-100/50 pt-6 text-sm">
                            <ul class="space-y-2">
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Melayani Home Service ke lokasi Anda (Rumah/Gedung/Hotel).</span></li>
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Area jangkauan mencakup wilayah Jabodetabek dan sekitarnya.</span></li>
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Kenyamanan Anda adalah prioritas utama kami.</span></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Q3: Transport cost -->
                    <div class="border border-gray-200 rounded-xl overflow-hidden transition-all duration-300" :class="selected === 2 ? 'shadow-md border-wedding-gold/30 bg-wedding-cream/5' : 'bg-white'">
                        <button @click="selected !== 2 ? selected = 2 : selected = null" class="w-full flex justify-between items-center p-5 text-left">
                            <span class="font-bold text-wedding-black text-base">Apakah harga sudah termasuk Transport?</span>
                            <svg class="w-4 h-4 text-gray-400 transform transition-transform duration-300" :class="selected === 2 ? 'rotate-180 text-wedding-gold' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="selected === 2" x-collapse class="px-8 pb-8 text-gray-600 leading-relaxed border-t border-gray-100/50 pt-6 text-sm">
                            <ul class="space-y-2">
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Harga pricelist <strong>belum termasuk</strong> biaya transport.</span></li>
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span><strong>Gratis Transport</strong> untuk jarak &lt; 5 KM dari studio kami.</span></li>
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Biaya transport selebihnya menyesuaikan tarif ojek online (Transparan).</span></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Q4: Booking System -->
                    <div class="border border-gray-200 rounded-xl overflow-hidden transition-all duration-300" :class="selected === 3 ? 'shadow-md border-wedding-gold/30 bg-wedding-cream/5' : 'bg-white'">
                        <button @click="selected !== 3 ? selected = 3 : selected = null" class="w-full flex justify-between items-center p-5 text-left">
                            <span class="font-bold text-wedding-black text-base">Bagaimana sistem Booking & Pembayarannya?</span>
                            <svg class="w-4 h-4 text-gray-400 transform transition-transform duration-300" :class="selected === 3 ? 'rotate-180 text-wedding-gold' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="selected === 3" x-collapse class="px-8 pb-8 text-gray-600 leading-relaxed border-t border-gray-100/50 pt-6 text-sm">
                            <ul class="space-y-2">
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Wajib <strong>Down Payment (DP) 50%</strong> untuk mengunci tanggal (Lock Slot).</span></li>
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Sisa pelunasan dilakukan maksimal <strong>H-1 Acara</strong>.</span></li>
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Pembayaran melalui Transfer Bank (BCA/Mandiri) atau QRIS.</span></li>
                            </ul>
                        </div>
                    </div>

                        <!-- Q5: Products -->
                        <div class="border border-gray-200 rounded-xl overflow-hidden transition-all duration-300" :class="selected === 4 ? 'shadow-md border-wedding-gold/30 bg-wedding-cream/5' : 'bg-white'">
                        <button @click="selected !== 4 ? selected = 4 : selected = null" class="w-full flex justify-between items-center p-5 text-left">
                            <span class="font-bold text-wedding-black text-base">Produk apa yang digunakan?</span>
                            <svg class="w-4 h-4 text-gray-400 transform transition-transform duration-300" :class="selected === 4 ? 'rotate-180 text-wedding-gold' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="selected === 4" x-collapse class="px-8 pb-8 text-gray-600 leading-relaxed border-t border-gray-100/50 pt-6 text-sm">
                            <ul class="space-y-2">
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Produk <strong>High-End & Professional</strong> (Estee Lauder, MAC, NARS, Make Over).</span></li>
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Formula makeup tahan lama (Long Lasting) & Anti-Crack.</span></li>
                                <li class="flex items-start"><span class="text-wedding-gold mr-2 mt-1.5 text-xs">●</span> <span>Jaminan alat bersih dan higienis (Selalu disterilkan).</span></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-12">
                     <a href="https://wa.me/6287850338237?text=Halo%20Admin%20ByMariza%2C%20saya%20ingin%20bertanya%20seputar%20layanan%20makeup%20dan%20pricelist.%20Mohon%20infonya." class="inline-flex items-center gap-2 px-8 py-3 bg-wedding-gold text-white font-bold rounded hover:bg-wedding-black transition-colors shadow-lg shadow-wedding-gold/30">
                        Chat via WhatsApp
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-public-layout>

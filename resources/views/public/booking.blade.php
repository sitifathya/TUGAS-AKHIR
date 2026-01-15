<x-public-layout>
    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-serif font-bold text-gray-800">Book Your Appointment</h1>
            <p class="text-gray-600 mt-4">Secure your date for the perfect wedding look.</p>
        </div>

        <div class="bg-white shadow-xl rounded-lg overflow-hidden border border-wedding-cream">
            <div class="p-8">
                @auth
                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="customer_name">Customer Name</label>
                            <input type="text" name="customer_name" id="customer_name" class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 rounded leading-tight focus:outline-none focus:bg-white focus:border-wedding-gold" value="{{ old('customer_name') }}" required placeholder="Enter your name">
                            @error('customer_name')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2" for="phone_number">Phone Number</label>
                                <input type="tel" name="phone_number" id="phone_number" class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 rounded leading-tight focus:outline-none focus:bg-white focus:border-wedding-gold" value="{{ old('phone_number') }}" required>
                                @error('phone_number')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2" for="area_select">Select Area</label>
                                <select id="area_select" class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 rounded leading-tight focus:outline-none focus:bg-white focus:border-wedding-gold">
                                    <option value="" data-km="0">-- Select Location --</option>
                                    <optgroup label="Jakarta">
                                        <option value="Jakarta Selatan" data-km="5">Jakarta Selatan (0-5 km)</option>
                                        <option value="Jakarta Pusat" data-km="12">Jakarta Pusat (~12 km)</option>
                                        <option value="Jakarta Barat" data-km="15">Jakarta Barat (~15 km)</option>
                                        <option value="Jakarta Timur" data-km="18">Jakarta Timur (~18 km)</option>
                                        <option value="Jakarta Utara" data-km="22">Jakarta Utara (~22 km)</option>
                                    </optgroup>
                                    <optgroup label="Bodetabek">
                                        <option value="Tangerang Selatan" data-km="15">Tangerang Selatan (Bintaro/BSD)</option>
                                        <option value="Depok" data-km="25">Depok</option>
                                        <option value="Kota Tangerang" data-km="28">Kota Tangerang</option>
                                        <option value="Bekasi" data-km="30">Bekasi</option>
                                        <option value="Bogor" data-km="45">Bogor</option>
                                    </optgroup>
                                    <option value="manual" data-km="">Other (Manual Input)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2" for="distance">Distance (Auto)</label>
                                <input type="number" step="0.1" min="0" name="distance" id="distance" class="block w-full bg-gray-200 border border-gray-300 text-gray-700 py-3 px-4 rounded leading-tight focus:outline-none cursor-not-allowed" value="{{ old('distance', 0) }}" required readonly>
                                <p class="text-xs text-gray-500 mt-1">Free (0-5km), 50rb (6-10km), +6rb/km (>10km)</p>
                                @error('distance')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="address">Full Address</label>
                            <textarea name="address" id="address" rows="3" class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 rounded leading-tight focus:outline-none focus:bg-white focus:border-wedding-gold" required>{{ old('address') }}</textarea>
                            @error('address')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="service_id">Select Main Service</label>
                            <div class="relative">
                                <select name="service_id" id="service_id" class="block appearance-none w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-wedding-gold" required>
                                    <option value="" data-price="0" data-category="">-- Choose a Main Package --</option>
                                    @foreach($mainServices as $category => $services)
                                        <optgroup label="{{ $category }}">
                                            @foreach($services as $service)
                                                <option value="{{ $service->id }}" 
                                                        data-price="{{ $service->price }}" 
                                                        data-category="{{ $service->category }}" 
                                                        data-description="{{ $service->description }}"
                                                        {{ (old('service_id') ?? request('service_id')) == $service->id ? 'selected' : '' }}>
                                                    {{ $service->name }} (Rp {{ number_format($service->price, 0, ',', '.') }})
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                </div>
                            </div>
                             @error('service_id')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            
                            <!-- Service Description Display -->
                            <div id="service_description_container" class="hidden mt-4 bg-yellow-50 border-l-4 border-wedding-gold p-4 rounded-r shadow-sm transition-all duration-300">
                                <h4 class="font-serif font-bold text-wedding-gold mb-1 flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Package Details
                                </h4>
                                <p id="display_service_description" class="text-gray-600 text-sm italic"></p>
                            </div>
                        </div>

                        <!-- Additional Services (Checkbox) -->
                         <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Additional Services (Optional)</label>
                            <div class="bg-gray-50 border border-gray-300 rounded p-4 max-h-48 overflow-y-auto">
                                @foreach($additionalServices as $addService)
                                    <div class="flex items-center mb-2">
                                        <input type="checkbox" name="additional_services[]" id="add_service_{{ $addService->id }}" value="{{ $addService->id }}" 
                                            data-price="{{ $addService->price }}" 
                                            data-is-hourly="{{ $addService->is_hourly ? '1' : '0' }}"
                                            class="additional-service-checkbox form-checkbox h-4 w-4 text-wedding-gold focus:ring-wedding-gold border-gray-300 rounded">
                                        <label for="add_service_{{ $addService->id }}" class="ml-2 text-sm text-gray-700">
                                            {{ $addService->name }} <span class="text-wedding-gold font-semibold">(+Rp {{ number_format($addService->price, 0, ',', '.') }}{{ $addService->is_hourly ? '/hr' : '' }})</span>
                                        </label>
                                        
                                        <div class="flex items-center ml-4 {{ $addService->is_hourly ? 'hidden' : 'hidden' }} hourly-qty-container" id="qty_container_{{ $addService->id }}">
                                            <input type="number" 
                                                name="additional_service_quantities[{{ $addService->id }}]" 
                                                id="qty_{{ $addService->id }}" 
                                                value="1" 
                                                min="1" 
                                                class="w-16 p-1 text-sm border border-gray-300 rounded focus:ring-wedding-gold focus:border-wedding-gold quantity-input"
                                                data-service-id="{{ $addService->id }}">
                                            <span class="ml-2 text-xs text-gray-500">Hour</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>


                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2" for="booking_date">Date</label>
                                <input type="date" name="booking_date" id="booking_date" class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 rounded leading-tight focus:outline-none focus:bg-white focus:border-wedding-gold" min="{{ date('Y-m-d') }}" value="{{ old('booking_date') }}" required>
                                <p id="date-error" class="text-red-500 text-xs italic mt-1 hidden"></p>
                                @error('booking_date')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2" for="booking_time">Time</label>
                                <input type="time" name="booking_time" id="booking_time" class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 rounded leading-tight focus:outline-none focus:bg-white focus:border-wedding-gold" value="{{ old('booking_time') }}" required>
                                <p id="time-error" class="text-red-500 text-xs italic mt-1 hidden"></p>
                                @error('booking_time')<p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>



                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="notes">Special Requests / Notes</label>
                            <textarea name="notes" id="notes" rows="4" class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 rounded leading-tight focus:outline-none focus:bg-white focus:border-wedding-gold"></textarea>
                        </div>
                        
                        <!-- Payment Type -->
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="payment_type">Payment Type</label>
                            <div class="relative">
                                <select name="payment_type" id="payment_type" class="block appearance-none w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-wedding-gold" required>
                                    <option value="full">Full Payment</option>
                                    <option value="dp">Down Payment (50%)</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                </div>
                            </div>
                             <p class="text-xs text-gray-500 mt-1">Pembayaran DP minimal 50% dari total tagihan. Sisa pembayaran dilakukan H-1 acara.</p>
                        </div>

                        <!-- Ringkasan Pembayaran -->
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 mb-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Payment Summary</h3>
                            
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-gray-600">Main Service Price</span>
                                <span class="font-medium" id="display_service_price">Rp 0</span>
                            </div>
                            <div class="flex justify-between items-center mb-2 text-sm">
                                <span class="text-gray-600">Additional Services</span>
                                <span class="font-medium" id="display_additional_price">Rp 0</span>
                            </div>
                            
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-gray-600">Transport Fee (<span id="display_distance">0</span> km)</span>
                                <span class="font-medium" id="display_shipping_cost">Rp 0</span>
                            </div>
                            
                            <div class="border-t border-gray-300 my-2 pt-2 flex justify-between items-center">
                                <span class="text-lg font-bold text-gray-800">Total Amount</span>
                                <span class="text-lg font-bold text-gray-800" id="display_total_price">Rp 0</span>
                            </div>
                            
                            <!-- DP Row -->
                            <div id="dp_row" class="hidden border-t border-gray-300 border-dashed mt-2 pt-2">
                                <div class="flex justify-between items-center">
                                     <span class="text-lg font-bold text-red-600">Amount Due Now (50%)</span>
                                     <span class="text-xl font-bold text-wedding-gold" id="display_amount_due">Rp 0</span>
                                </div>
                                 <div class="flex justify-between items-center text-sm text-gray-500 mt-1">
                                     <span>Remaining Balance (H-1)</span>
                                     <span id="display_remaining">Rp 0</span>
                                </div>
                            </div>
                             <div id="full_row" class="border-t border-gray-300 border-dashed mt-2 pt-2">
                                <div class="flex justify-between items-center">
                                     <span class="text-lg font-bold text-red-600">Amount Due Now</span>
                                     <span class="text-xl font-bold text-wedding-gold" id="display_amount_due_full">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-center">
                            <button type="submit" class="bg-wedding-gold hover:bg-yellow-600 text-white font-bold py-3 px-8 rounded-full shadow-lg transform transition hover:scale-105 duration-300 focus:outline-none focus:shadow-outline">
                                Book Now
                            </button>
                        </div>
                    </form>
                @else
                    <div class="text-center py-8">
                        <p class="text-gray-600 mb-6">Please login or register to manage your bookings.</p>
                        <div class="space-x-4">
                            <a href="{{ route('login') }}" class="inline-block bg-wedding-gold text-white px-6 py-2 rounded-full hover:bg-yellow-600 transition">Login</a>
                            <a href="{{ route('register') }}" class="inline-block border border-wedding-gold text-wedding-gold px-6 py-2 rounded-full hover:bg-yellow-50 transition">Register</a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>
    <script>
        const bookedDates = @json($bookedDates);
        const dateInput = document.getElementById('booking_date');
        const timeInput = document.getElementById('booking_time');
        const dateError = document.getElementById('date-error');
        const timeError = document.getElementById('time-error');
        
        // Pricing Elements
        const serviceSelect = document.getElementById('service_id');
        const distanceInput = document.getElementById('distance');
        const paymentSelect = document.getElementById('payment_type');
        const additionalCheckboxes = document.querySelectorAll('.additional-service-checkbox');
        
        const quantityInputs = document.querySelectorAll('.quantity-input');
        
        const displayServiceDescription = document.getElementById('display_service_description');
        const serviceDescriptionContainer = document.getElementById('service_description_container');

        const displayServicePrice = document.getElementById('display_service_price');
        const displayAdditionalPrice = document.getElementById('display_additional_price');
        const displayShippingCost = document.getElementById('display_shipping_cost');
        const displayTotalPrice = document.getElementById('display_total_price');
        const displayDistance = document.getElementById('display_distance');
        
        const dpRow = document.getElementById('dp_row');
        const fullRow = document.getElementById('full_row');
        const displayAmountDue = document.getElementById('display_amount_due');
        const displayAmountDueFull = document.getElementById('display_amount_due_full');
        const displayRemaining = document.getElementById('display_remaining');

        function formatCurrency(amount) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(amount);
        }

        function updateTotals() {
            const selectedService = serviceSelect.options[serviceSelect.selectedIndex];
            
            const mainPrice = parseFloat(selectedService.getAttribute('data-price')) || 0;
            const category = selectedService.getAttribute('data-category') || 'Reguler'; 
            const description = selectedService.getAttribute('data-description');
            const distance = parseFloat(distanceInput.value) || 0;
            
            // Show/Hide Description
            if (description && mainPrice > 0) {
                displayServiceDescription.textContent = description;
                serviceDescriptionContainer.classList.remove('hidden');
            } else {
                serviceDescriptionContainer.classList.add('hidden');
            }

            // 1. Calculate Additional Services
            let additionalPrice = 0;
            additionalCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    const price = parseFloat(checkbox.getAttribute('data-price')) || 0;
                    const isHourly = checkbox.getAttribute('data-is-hourly') === '1';
                    let qty = 1;
                    
                    // Logic to toggle input visibility
                    if (isHourly) {
                        const qtyContainer = document.getElementById('qty_container_' + checkbox.value);
                        if (qtyContainer) {
                            qtyContainer.classList.remove('hidden');
                            const qtyInput = document.getElementById('qty_' + checkbox.value);
                            qty = parseInt(qtyInput.value) || 1;
                        }
                    } 
                    
                    additionalPrice += price * qty;
                } else {
                     // Hide quantity input if unchecked
                     const isHourly = checkbox.getAttribute('data-is-hourly') === '1';
                     if (isHourly) {
                        const qtyContainer = document.getElementById('qty_container_' + checkbox.value);
                        if (qtyContainer) {
                            qtyContainer.classList.add('hidden');
                        }
                     }
                }
            });

            // 2. Logic Biaya Transport 
            let ongkir = 0;
            
            if (category.toLowerCase().includes('wedding')) {
                 // Wedding Logic
                if (distance <= 10) {
                    ongkir = 0;
                } else if (distance <= 15) {
                    ongkir = 200000;
                } else {
                    ongkir = 200000 + ((distance - 15) * 6000);
                }
            } else {
                // Reguler/Other Logic
                if (distance <= 5) {
                    ongkir = 0;
                } else if (distance <= 10) {
                    ongkir = 50000;
                } else {
                    ongkir = 50000 + ((distance - 10) * 6000);
                }
            }
            
            const totalPrice = mainPrice + additionalPrice + ongkir;
            
            // 3. Payment Logic
            const paymentType = paymentSelect.value;
            let amountDue = totalPrice;
            let remaining = 0;

            if (paymentType === 'dp') {
                amountDue = totalPrice * 0.5; // 50%
                remaining = totalPrice - amountDue;
                dpRow.classList.remove('hidden');
                fullRow.classList.add('hidden');
                
                displayAmountDue.textContent = formatCurrency(amountDue);
                displayRemaining.textContent = formatCurrency(remaining);
            } else {
                dpRow.classList.add('hidden');
                fullRow.classList.remove('hidden');
                displayAmountDueFull.textContent = formatCurrency(amountDue);
            }


            displayServicePrice.textContent = formatCurrency(mainPrice);
            displayAdditionalPrice.textContent = formatCurrency(additionalPrice);
            displayShippingCost.textContent = formatCurrency(ongkir);
            displayTotalPrice.textContent = formatCurrency(totalPrice);
            displayDistance.textContent = distance;
        }

        const areaSelect = document.getElementById('area_select');

        function updateDistanceFromArea() {
            const selectedOption = areaSelect.options[areaSelect.selectedIndex];
            const km = selectedOption.getAttribute('data-km');
            
            if (areaSelect.value === 'manual') {
                distanceInput.readOnly = false;
                distanceInput.classList.remove('bg-gray-200', 'cursor-not-allowed');
                distanceInput.classList.add('bg-white', 'focus:bg-white', 'focus:border-wedding-gold');
                distanceInput.value = '';
                updateTotals(); 
                distanceInput.focus();
            } else {
                distanceInput.readOnly = true;
                distanceInput.classList.add('bg-gray-200', 'cursor-not-allowed');
                distanceInput.classList.remove('bg-white', 'focus:bg-white', 'focus:border-wedding-gold');
                distanceInput.value = km;
                updateTotals(); 
            }
        }

        areaSelect.addEventListener('change', updateDistanceFromArea);
        serviceSelect.addEventListener('change', updateTotals);
        distanceInput.addEventListener('input', updateTotals);
        paymentSelect.addEventListener('change', updateTotals);
        
        additionalCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateTotals);
        });
        
        quantityInputs.forEach(input => {
            input.addEventListener('input', updateTotals);
        });
        
        
        // Initial calculation
        updateTotals();

        // Date Validation
        dateInput.addEventListener('input', function() {
            const date = this.value;
            if (!date) return;

            const bookingInfo = bookedDates[date];
            
            // Reset states
            dateError.classList.add('hidden');
            this.classList.remove('border-red-500');
            
            // Check if full (2 bookings)
            if (bookingInfo && bookingInfo.count >= 2) {
                dateError.textContent = "Tanggal ini sudah penuh (Max 2 slot). Silakan pilih tanggal lain.";
                dateError.classList.remove('hidden');
                this.classList.add('border-red-500');
                this.value = ''; // Clear input
            }
            
            // Trigger time check if date changes
            if (timeInput.value) {
                timeInput.dispatchEvent(new Event('input'));
            }
        });

        // Time Validation
        timeInput.addEventListener('input', function() {
            const time = this.value;
            const date = dateInput.value;
            
            if (!time) return;

            // Reset states
            timeError.classList.add('hidden');
            this.classList.remove('border-red-500');

            if (date && bookedDates[date]) {
                const bookedTimes = bookedDates[date].times;
                
                // Check if specific time is taken
                if (bookedTimes.includes(time)) {
                    timeError.textContent = "Slot waktu ini sudah dipesan. Silakan pilih waktu lain.";
                    timeError.classList.remove('hidden');
                    this.classList.add('border-red-500');
                }
            }
        });
    </script>
</x-public-layout>

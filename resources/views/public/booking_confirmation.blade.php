<x-public-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border-2 border-wedding-gold/20">
                <div class="p-8 text-center bg-white">
                    <div class="mb-6 flex justify-center">
                        @if($booking->status === 'confirmed')
                            <div class="rounded-full bg-green-100 p-3">
                                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                        @else
                            <div class="rounded-full bg-yellow-100 p-3">
                                <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        @endif
                    </div>
                    
                    <h2 class="text-2xl font-serif font-bold text-gray-800 mb-2">Booking {{ $booking->status === 'confirmed' ? 'Dikonfirmasi' : 'Diterima' }}!</h2>
                    <div class="mb-4">
                        <span class="px-4 py-1.5 inline-flex text-sm font-bold rounded-full 
                            {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-800 border-green-200' : 'bg-yellow-100 text-yellow-800 border-yellow-200' }}">
                            Status: {{ $booking->status === 'confirmed' ? 'Pembayaran Dikonfirmasi' : 'Menunggu Konfirmasi' }}
                        </span>
                    </div>
                    @if($booking->status === 'confirmed')
                        <p class="text-gray-600 mb-8">Kabar baik! Pemesanan Anda telah dikonfirmasi. Kami menunggu kedatangan Anda.</p>
                        <!-- Hide payment info if confirmed -->
                    @else
                        <p class="text-gray-600 mb-8">Terima kasih, {{ auth()->user()->name }}. Kami telah menerima permintaan booking Anda.</p>
                    @endif

                    {{-- Booking Details Card (Visible for ALL statuses) --}}
                    <div class="bg-wedding-cream p-6 rounded-lg border border-wedding-gold/30 mb-8 max-w-md mx-auto shadow-sm">
                        @if($booking->status === 'pending')
                            <h3 class="font-serif font-bold text-base text-wedding-black mb-2 uppercase tracking-widest">Selesaikan Pembayaran</h3>
                            <p class="text-xs text-gray-500 mb-4">Silakan transfer nominal tersebut ke rekening di bawah ini.</p>
                        @else
                            <h3 class="font-serif font-bold text-base text-wedding-black mb-4 uppercase tracking-widest border-b border-wedding-gold/20 pb-2">Detail Pesanan</h3>
                        @endif
                        
                        <div class="space-y-3 my-4 text-left">
                            <div class="pb-3 border-b border-gray-200 text-sm">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-semibold text-gray-600">Nama</span>
                                    <span class="font-bold text-gray-800">{{ $booking->customer_name ?? auth()->user()->name }}</span>
                                </div>
                                <div class="flex justify-between items-start mb-1">
                                    <span class="font-semibold text-gray-600 w-1/3">Alamat</span>
                                    <span class="font-bold text-gray-800 w-2/3 text-right">{{ $booking->address }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="font-semibold text-gray-600">Telepon</span>
                                    <span class="font-bold text-gray-800">{{ $booking->phone_number }}</span>
                                </div>
                            </div>

                                <div class="flex flex-col border-b border-gray-200 pb-2 mb-2 text-sm">
                                    <div class="flex justify-between items-center">
                                        <span class="font-semibold text-gray-600">Layanan</span>
                                        <span class="font-bold text-gray-800">{{ $booking->service->name }}</span>
                                    </div>
                                    @if($booking->service->description)
                                        <div class="mt-1 bg-yellow-50 p-2 rounded border border-yellow-100">
                                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider block mb-0.5">Paket Termasuk:</span>
                                            <p class="text-xs text-gray-600 italic leading-relaxed">{{ $booking->service->description }}</p>
                                        </div>
                                    @endif
                                </div>

                                @if($booking->additional_services_list->isNotEmpty())
                                    <div class="border-b border-gray-200 pb-2 mb-2">
                                        <span class="font-semibold text-gray-600 block mb-1 text-sm">Layanan Tambahan</span>
                                        @foreach($booking->additional_services_list as $addService)
                                            <div class="flex justify-between items-center text-xs pl-2">
                                                <span class="text-gray-600">
                                                    • {{ $addService->name }}
                                                    @if(isset($addService->quantity) && $addService->quantity > 1)
                                                        <span class="font-bold text-wedding-gold ml-1">x {{ $addService->quantity }}</span>
                                                    @endif
                                                </span>
                                                <span class="text-gray-800">Rp {{ number_format(isset($addService->subtotal) ? $addService->subtotal : $addService->price, 0, ',', '.') }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="flex justify-between items-center border-b border-gray-200 pb-2 text-sm">
                                    <span class="font-semibold text-gray-600">Harga Layanan Utama</span>
                                    <span class="font-bold text-gray-800">Rp {{ number_format($booking->service->price, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-gray-200 pb-2 text-sm">
                                    <span class="font-semibold text-gray-600">Biaya Transport ({{ $booking->distance }} km)</span>
                                    <span class="font-bold text-gray-800">Rp {{ number_format($booking->shipping_cost, 0, ',', '.') }}</span>
                                </div>
                                @if($booking->payment_type === 'dp')
                                    <div class="flex justify-between items-center border-b border-gray-200 pb-2 bg-yellow-50 -mx-2 px-2 rounded my-1 text-sm">
                                        <span class="font-bold text-yellow-800">Uang Muka (DP 50%)</span>
                                        <span class="font-bold text-yellow-800">Rp {{ number_format($booking->total_price * 0.5, 0, ',', '.') }}</span>
                                    </div>
                                     <div class="flex justify-between items-center text-xs text-gray-500 pb-2">
                                        <span>Sisa Pelunasan (H-1)</span>
                                        <span>Rp {{ number_format($booking->total_price * 0.5, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                                <div class="flex justify-between items-center pt-2">
                                    <span class="font-semibold text-gray-600">Total Transaksi</span>
                                    <span class="font-bold text-lg text-gray-800">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                </div>
                                @if($booking->status === 'pending')
                                    @if($booking->payment_type === 'dp')
                                        <div class="flex justify-between items-center pt-3 border-t border-wedding-gold mt-2">
                                            <span class="font-bold text-base text-red-600">TOTAL BAYAR (DP 50%)</span>
                                            <span class="font-bold text-lg text-wedding-gold">Rp {{ number_format($booking->total_price * 0.5, 0, ',', '.') }}</span>
                                        </div>
                                    @else
                                         <div class="flex justify-between items-center pt-3 border-t border-wedding-gold mt-2">
                                            <span class="font-bold text-base text-red-600">TOTAL BAYAR</span>
                                            <span class="font-bold text-lg text-wedding-gold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                @else 
                                     {{-- Settled/Confirmed Display --}}
                                     <div class="flex justify-between items-center pt-3 border-t border-green-500 mt-2">
                                        <span class="font-bold text-base text-green-600 uppercase tracking-widest">{{ $booking->status === 'cancelled' ? 'DIBATALKAN' : 'LUNAS' }}</span>
                                        @if($booking->status !== 'cancelled')
                                            <span class="font-bold text-lg text-green-600">Rp {{ number_format($booking->payment_type === 'dp' ? $booking->total_price * 0.5 : $booking->total_price, 0, ',', '.') }}</span>
                                        @endif
                                    </div>
                                @endif

                            @if($booking->status === 'pending')
                            <div class="mt-4 pt-4 border-t border-dashed border-gray-300 text-sm">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-semibold text-gray-600">Bank</span>
                                    <span class="font-bold text-gray-800">BCA</span>
                                </div>
                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-semibold text-gray-600">Nomor Rekening</span>
                                    <span class="font-bold text-lg text-wedding-gold tracking-wider">123-456-7890</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="font-semibold text-gray-600">Atas Nama</span>
                                    <span class="font-bold text-gray-800">ByMariza.makeup</span>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- ONLY show Settle Payment block for CONFIRMED bookings with remaining balance (Pelunasan) --}}
                    {{-- For Pending (DP), bank details are already shown inside the card above --}}
                    {{-- Logic for Payment/Action Block --}}
                    {{-- Show this block if Pending (need to confirm) OR if Confirmed but has Repayment (need to settle) --}}
                    @if($booking->status === 'pending' || ($booking->status === 'confirmed' && $booking->remaining_payment > 0))
                        
                        {{-- INNER CARD: Payment Details (Bank Info) --}}
                        {{-- HIDE this for Pending (DP), as bank details are already in the main card above (avoids double info) --}}
                        {{-- SHOW this for Confirmed+Remaining (Repayment), so they know where to pay the rest --}}
                        @if($booking->status === 'confirmed' && $booking->remaining_payment > 0)
                            <div class="bg-wedding-cream p-6 rounded-lg border border-wedding-gold/30 mb-8 max-w-md mx-auto shadow-sm" id="settle-payment">
                                <h3 class="font-serif font-bold text-base text-wedding-black mb-2 uppercase tracking-widest">Lunasi Sisa Pembayaran</h3>
                                <p class="text-xs text-gray-500 mb-4">Silakan transfer nominal tersebut ke rekening di bawah ini.</p>
    
                                <div class="bg-red-50 border border-red-200 rounded p-3 mb-4 text-center">
                                    <span class="text-xs text-red-600 font-semibold uppercase tracking-wider block">Sisa Tagihan</span>
                                    <span class="text-xl font-bold text-red-700">Rp {{ number_format($booking->remaining_payment, 0, ',', '.') }}</span>
                                </div>
    
                                <div class="space-y-3 my-4 text-left">
                                    <div class="mt-4 pt-4 border-t border-dashed border-gray-300 text-sm">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="font-semibold text-gray-600">Bank</span>
                                            <span class="font-bold text-gray-800">BCA</span>
                                        </div>
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="font-semibold text-gray-600">Nomor Rekening</span>
                                            <span class="font-bold text-lg text-wedding-gold tracking-wider">123-456-7890</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="font-semibold text-gray-600">Atas Nama</span>
                                            <span class="font-bold text-gray-800">ByMariza.makeup</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            {{-- For Pending, just add a small spacer or message if needed, but mainly we want the button below --}}
                            <p class="text-gray-600 mb-6 font-medium">Mohon selesaikan pembayaran DP Anda lalu konfirmasi.</p>
                        @endif
    
                        {{-- ACTION BUTTONS (Always Visible for Pending OR Repayment) --}}
                        <p class="text-gray-600 mb-6 font-medium hidden">Mohon screenshot bukti pembayaran Anda dan kirimkan ke Admin kami.</p>

                        <div class="flex flex-col space-y-3">
                            @php
                                $phoneNumber = '6287850338237';
                            @endphp

                            @if($booking->status === 'pending')
                                @if($booking->payment_type === 'dp')
                                    {{-- WA Link for DP Confirmation --}}
                                    @php
                                        $nominal = number_format($booking->total_price * 0.5, 0, ',', '.');
                                        $message = "Hi Admin, saya ingin konfirmasi *membayar DP* booking:\n\n" .
                                                   "Nama: " . ($booking->customer_name ?? auth()->user()->name) . "\n" .
                                                   "Service: " . $booking->service->name . "\n" .
                                                   "Nominal: Rp " . $nominal . "\n\n" .
                                                   "Mohon diproses.";
                                    @endphp
                                    <a href="https://wa.me/{{ $phoneNumber }}?text={{ urlencode($message) }}" target="_blank" style="background-color: #25D366;" class="inline-flex justify-center items-center px-6 py-3 text-white font-bold rounded-full hover:opacity-90 transition shadow-lg transform hover:-translate-y-0.5 z-10 relative">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.719.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                        Konfirmasi Pembayaran DP
                                    </a>
                                @else
                                    {{-- WA Link for Full Payment Confirmation --}}
                                    @php
                                        $nominal = number_format($booking->total_price, 0, ',', '.');
                                        $message = "Hi Admin, saya ingin *konfirmasi full payment* booking:\n\n" .
                                                   "Nama: " . ($booking->customer_name ?? auth()->user()->name) . "\n" .
                                                   "Service: " . $booking->service->name . "\n" .
                                                   "Nominal: Rp " . $nominal . "\n\n" .
                                                   "Mohon diproses.";
                                    @endphp
                                    <a href="https://wa.me/{{ $phoneNumber }}?text={{ urlencode($message) }}" target="_blank" style="background-color: #25D366;" class="inline-flex justify-center items-center px-6 py-3 text-white font-bold rounded-full hover:opacity-90 transition shadow-lg transform hover:-translate-y-0.5 z-10 relative">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.719.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                        Konfirmasi Full Payment
                                    </a>
                                @endif
                            @else
                                {{-- WA Link for Remaining Payment (Pelunasan) --}}
                                @if($booking->remaining_payment > 0)
                                    @php
                                        $nominal = number_format($booking->remaining_payment, 0, ',', '.');
                                        $message = "Hi Admin, saya ingin *pelunasan pembayaran* booking:\n\n" .
                                                   "Nama: " . ($booking->customer_name ?? auth()->user()->name) . "\n" .
                                                   "Service: " . $booking->service->name . "\n" .
                                                   "Nominal: Rp " . $nominal . "\n\n" .
                                                   "Mohon diproses.";
                                    @endphp
                                    <a href="https://wa.me/{{ $phoneNumber }}?text={{ urlencode($message) }}" target="_blank" style="background-color: #25D366;" class="inline-flex justify-center items-center px-6 py-3 text-white font-bold rounded-full hover:opacity-90 transition shadow-lg transform hover:-translate-y-0.5 z-10 relative">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.719.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                        Konfirmasi Pelunasan
                                    </a>
                                @endif
                            @endif
                            <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:text-wedding-gold mt-4 font-medium">Kembali ke Dashboard</a>
                        </div>
                    @else
                         <div class="flex flex-col items-center justify-center space-y-6 mb-8">
                             @if($booking->status === 'confirmed' && $booking->remaining_payment <= 0)
                                 <div class="bg-green-50 p-6 rounded-lg text-center max-w-lg">
                                     <p class="text-lg text-green-800 font-medium">Pembayaran Anda telah diverifikasi!</p>
                                     <p class="text-gray-600 mt-2">Semuanya sudah siap untuk jadwal Anda.</p>
                                 </div>
                             @endif
                             
                             @if($booking->remaining_payment <= 0)
                                 <a href="{{ route('booking.create') }}" class="inline-flex items-center px-6 py-3 bg-wedding-gold text-white font-bold rounded-full hover:bg-yellow-600 transition shadow-lg">
                                     Pesan Layanan Lain
                                 </a>
                             @endif
                             <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:text-wedding-gold font-medium">Ke Dashboard</a>
                         </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-public-layout>

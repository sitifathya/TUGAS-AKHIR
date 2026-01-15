<x-admin-layout>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Booking</h2>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden" x-data="{ showDetail: false, selectedBooking: null }">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl/Waktu</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Layanan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pembayaran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($bookings as $booking)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-gray-900">{{ $booking->booking_date->format('d M Y') }}</div>
                                <div class="text-sm text-gray-500">{{ substr($booking->booking_time, 0, 5) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $booking->customer_name ?? $booking->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $booking->phone_number }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $booking->service->name }}</div>
                                <div class="text-xs text-gray-500">
                                    @if($booking->additional_services_list->isNotEmpty())
                                        + {{ $booking->additional_services_list->count() }} Add-ons
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900 font-bold">
                                    @if($booking->payment_type === 'dp')
                                        <span class="text-orange-600">DP 50%</span>
                                    @else
                                        <span class="text-blue-600">Full</span>
                                    @endif
                                </div>
                                @if($booking->remaining_payment > 0)
                                    <div class="text-xs text-red-600 font-bold mt-1">Sisa: Rp {{ number_format($booking->remaining_payment, 0, ',', '.') }}</div>
                                @else
                                    <div class="text-xs text-green-600 font-bold mt-1">LUNAS</div>
                                @endif
                                <div class="text-xs text-gray-400 mt-0.5">Total: Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-800' : 
                                       ($booking->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex flex-col space-y-2">
                                    <button @click="selectedBooking = {{ $booking->toJson() }}; showDetail = true" class="text-indigo-600 hover:text-indigo-900 text-left font-bold">
                                        Lihat Detail
                                    </button>
                                    
                                    @if($booking->status === 'pending')
                                        <form action="{{ route('admin.bookings.update', $booking) }}" method="POST" onsubmit="return confirm('Konfirmasi booking ini?');">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" class="text-green-600 hover:text-green-900 text-left">Setujui (Confirm)</button>
                                        </form>
                                    @endif

                                    {{-- Pelunasan Button (Confirmed but Untouched Payment) --}}
                                    @if($booking->status === 'confirmed' && $booking->remaining_payment > 0)
                                        <form action="{{ route('admin.bookings.update', $booking) }}" method="POST" onsubmit="return confirm('Verifikasi pelunasan untuk booking ini?');">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="action" value="settle_payment">
                                            <button type="submit" class="text-green-600 hover:text-green-900 font-bold text-left">Verifikasi Lunas</button>
                                        </form>
                                    @endif

                                    @if($booking->status !== 'cancelled')
                                        <form action="{{ route('admin.bookings.update', $booking) }}" method="POST" onsubmit="return confirm('Batalkan booking ini?');">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="text-red-600 hover:text-red-900 text-left">Batalkan</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada data booking.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Detail Modal --}}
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
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                    Detail Booking
                                </h3>
                                <div class="mt-4 text-sm text-gray-600 space-y-3" x-if="selectedBooking">
                                    <div class="grid grid-cols-3 gap-2 border-b pb-2">
                                        <span class="font-bold">Pelanggan:</span>
                                        <span class="col-span-2" x-text="selectedBooking?.customer_name || selectedBooking?.user?.name"></span>
                                        <span class="font-bold">WhatsApp:</span>
                                        <span class="col-span-2" x-text="selectedBooking?.phone_number"></span>
                                        <span class="font-bold">Alamat:</span>
                                        <span class="col-span-2" x-text="selectedBooking?.address"></span>
                                    </div>

                                    <div class="border-b pb-2">
                                        <div class="font-bold text-gray-800 mb-1">Rincian Layanan:</div>
                                        <div class="flex justify-between">
                                            <span x-text="selectedBooking?.service?.name"></span>
                                            <span x-text="'Rp ' + Number(selectedBooking?.service?.price || 0).toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0})"></span>
                                        </div>
                                        
                                        {{-- Additional Services Loop Wrapper --}}
                                        <template x-if="selectedBooking?.additional_services">
                                            <div class="pl-2 mt-1 space-y-1">
                                                <template x-for="addon in selectedBooking.additional_services">
                                                    <div class="flex justify-between text-xs text-gray-500">
                                                        <span x-text="'+ ' + addon.name + (addon.quantity > 1 ? ' (x'+addon.quantity+')' : '')"></span>
                                                        <span x-text="'Rp ' + (addon.subtotal ? Number(addon.subtotal) : Number(addon.price || 0)).toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0})"></span>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>

                                        <div class="flex justify-between mt-2 text-xs">
                                            <span>Ongkir (<span x-text="selectedBooking?.distance"></span> km)</span>
                                            <span x-text="'Rp ' + Number(selectedBooking?.shipping_cost || 0).toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0})"></span>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4 font-bold text-base pt-2">
                                        <span>Total:</span>
                                        <span class="text-right" x-text="'Rp ' + Number(selectedBooking?.total_price || 0).toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0})"></span>
                                        
                                        <span>Sudah Bayar:</span>
                                        <span class="text-right text-green-600" x-text="'Rp ' + (Number(selectedBooking?.total_price || 0) - Number(selectedBooking?.remaining_payment || 0)).toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0})"></span>

                                        <span class="text-red-600">Sisa Tagihan:</span>
                                        <span class="text-right text-red-600" x-text="'Rp ' + Number(selectedBooking?.remaining_payment || 0).toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0})"></span>
                                    </div>
                                    
                                    <div class="mt-4 bg-gray-100 p-2 rounded text-xs">
                                        Note: <span x-text="selectedBooking?.notes || '-'"></span>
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

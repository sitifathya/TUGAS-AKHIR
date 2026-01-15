<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create()
    {
        // Check for active bookings (Pending OR Confirmed with Remaining Payment)
        $hasActiveBooking = \App\Models\Booking::where('user_id', auth()->id())
            ->where(function($query) {
                $query->where('status', 'pending')
                      ->orWhere(function($q) {
                          $q->where('status', 'confirmed')
                            ->where('remaining_payment', '>', 0);
                      });
            })
            ->exists();

        if ($hasActiveBooking) {
            return redirect()->route('dashboard')->with('error', 'Harap selesaikan pembayaran pesanan sebelumnya terlebih dahulu sebelum membuat pesanan baru.');
        }

        // 1. Fetch Main Services (Grouped by Category for Select Option)
        $mainServices = \App\Models\Service::where('category', '!=', 'Additional')
            ->orderBy('category')
            ->get()
            ->groupBy('category');

        // 2. Fetch Additional Services
        $additionalServices = \App\Models\Service::where('category', 'Additional')->get();
        
        // Fetch future bookings to determine availability
        // Note: We count 'pending' and 'confirmed' as taken slots (status != cancelled)
        $bookings = \App\Models\Booking::whereDate('booking_date', '>=', now())
            ->where('status', '!=', 'cancelled')
            ->get();

        // Organize by date
        $bookedDates = [];
        foreach ($bookings as $booking) {
            $date = $booking->booking_date->format('Y-m-d');
            if (!isset($bookedDates[$date])) {
                $bookedDates[$date] = [
                    'count' => 0,
                    'times' => []
                ];
            }
            $bookedDates[$date]['count']++;
            $bookedDates[$date]['times'][] = substr($booking->booking_time, 0, 5); // Format HH:MM
        }

        return view('public.booking', compact('mainServices', 'additionalServices', 'bookedDates'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'service_id' => 'required|exists:services,id',
            'additional_services' => 'nullable|array',
            'additional_services.*' => 'exists:services,id',
            'additional_service_quantities' => 'nullable|array', // New: Quantities
            'additional_service_quantities.*' => 'integer|min:1',
            'booking_date' => 'required|date|after:today',
            'booking_time' => 'required',
            'notes' => 'nullable|string',
            'address' => 'required|string|max:500',
            'phone_number' => 'required|string|max:20',
            'distance' => 'required|numeric|min:0',
            'payment_type' => 'required|in:full,dp',
        ]);

        // Constraint 1: Max 2 slots per day
        $dayCount = \App\Models\Booking::whereDate('booking_date', $request->booking_date)
            ->where('status', '!=', 'cancelled')
            ->count();
        
        if ($dayCount >= 2) {
            return back()->withErrors(['booking_date' => 'Mohon maaf, tanggal ini sudah penuh (maksimal 2 slot). Silakan pilih tanggal lain.'])->withInput();
        }

        // Constraint 2: Time slot conflict interaction
        $timeConflict = \App\Models\Booking::whereDate('booking_date', $request->booking_date)
            ->where('booking_time', $request->booking_time)
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($timeConflict) {
            return back()->withErrors(['booking_time' => 'Mohon maaf, slot waktu ini sudah dipesan. Silakan pilih waktu lain.'])->withInput();
        }

        // 1. Calculate Main Service Price
        $service = \App\Models\Service::findOrFail($request->service_id);
        $mainPrice = $service->price;

        // 2. Calculate Additional Services Price & Build Snapshot
        $additionalPrice = 0;
        $selectedAdditionalIds = $request->input('additional_services', []);
        $quantities = $request->input('additional_service_quantities', []);
        $additionalServicesData = [];
        
        if (!empty($selectedAdditionalIds)) {
            $additionalServicesDB = \App\Models\Service::whereIn('id', $selectedAdditionalIds)->get();
            
            foreach ($additionalServicesDB as $addService) {
                // Determine quantity: if hourly, use input, else 1
                $qty = 1;
                if ($addService->is_hourly) {
                    $qty = isset($quantities[$addService->id]) ? intval($quantities[$addService->id]) : 1;
                }

                $subtotal = $addService->price * $qty;
                $additionalPrice += $subtotal;

                // Add to snapshot
                $additionalServicesData[] = [
                    'id' => $addService->id,
                    'name' => $addService->name,
                    'price' => $addService->price, // Unit price
                    'quantity' => $qty,
                    'subtotal' => $subtotal
                ];
            }
        }

        // 3. Calculate Transport Cost (Logic matched with Frontend)
        $distance = floatval($request->distance);
        $shippingCost = 0;
        
        // Check Category for specific logic
        if (str_contains(strtolower($service->category), 'wedding')) {
            // Wedding Logic
            if ($distance <= 10) {
                $shippingCost = 0;
            } elseif ($distance <= 15) {
                $shippingCost = 200000;
            } else {
                $shippingCost = 200000 + (($distance - 15) * 6000);
            }
        } else {
            // Reguler Logic
            if ($distance <= 5) {
                $shippingCost = 0;
            } elseif ($distance <= 10) {
                $shippingCost = 50000;
            } else {
                $shippingCost = 50000 + (($distance - 10) * 6000);
            }
        }
        
        // 4. Calculate Total
        $totalPrice = $mainPrice + $additionalPrice + $shippingCost;

        // 5. Handle Payment Type (DP vs Full)
        $remainingPayment = 0;
        if ($request->payment_type === 'dp') {
             $remainingPayment = $totalPrice * 0.5;
        }

        // Merge Data
        $data = $validated;
        $data['shipping_cost'] = $shippingCost;
        $data['total_price'] = $totalPrice;
        $data['remaining_payment'] = $remainingPayment;
        $data['additional_services'] = $additionalServicesData; // Store detailed snapshot

        // Assuming user is logged in
        $booking = $request->user()->bookings()->create($data);

        return redirect()->route('booking.confirmation', $booking);
    }

    public function confirmation(\App\Models\Booking $booking)
    {
        // Ensure user can only see their own booking
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }
        return view('public.booking_confirmation', compact('booking'));
    }
}

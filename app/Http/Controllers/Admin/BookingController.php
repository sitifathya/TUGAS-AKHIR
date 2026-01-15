<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = \App\Models\Booking::with(['user', 'service'])->orderBy('booking_date')->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateStatus(Request $request, \App\Models\Booking $booking)
    {
        // Handle Manual Payment Settlement (Pelunasan)
        if ($request->input('action') === 'settle_payment') {
            $booking->update([
                'remaining_payment' => 0
            ]);
            return back()->with('success', 'Pembayaran berhasil diverifikasi lunas.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $booking->update($validated);

        return back()->with('success', 'Status booking berhasil diperbarui.');
    }
}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\BookingController as PublicBookingController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;

// Public Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/portfolio/{category}/{subcategory?}', [PageController::class, 'portfolioCategory'])->name('portfolio.category');

// Auth Routes (Breeze)
require __DIR__.'/auth.php';

// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // User Booking Routes
    Route::get('/book', [PublicBookingController::class, 'create'])->name('booking.create');
    Route::post('/book', [PublicBookingController::class, 'store'])->name('booking.store');
    Route::get('/book/{booking}/confirmation', [PublicBookingController::class, 'confirmation'])->name('booking.confirmation');

    // Dashboard Redirect
    Route::get('/dashboard', function () {
        if (auth()->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        $bookings = auth()->user()->bookings()->with('service')->orderBy('created_at', 'desc')->get();
        return view('dashboard', compact('bookings')); // User dashboard
    })->name('dashboard');

    // Profile Routes (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::middleware(['can:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', function () {
            $pendingBookings = \App\Models\Booking::where('status', 'pending')->count();
            return view('admin.dashboard', compact('pendingBookings'));
        })->name('dashboard');

        Route::resource('services', ServiceController::class);
        Route::resource('portfolio', PortfolioController::class);
        Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::patch('bookings/{booking}', [AdminBookingController::class, 'updateStatus'])->name('bookings.update');
    });
});

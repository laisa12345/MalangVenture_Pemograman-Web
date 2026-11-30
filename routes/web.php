
<?php

use Illuminate\Support\Facades\Route;

// ==========================================
// IMPORT CONTROLLER USER
// ==========================================

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;

// ==========================================
// IMPORT CONTROLLER ADMIN
// ==========================================

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\TourPackageController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\ReportController;


// ==========================================
// 1. ROUTING HALAMAN USER / PENGUNJUNG
// ==========================================

// Halaman Beranda
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Detail Destinasi
Route::get('/destinations/{destination:slug}', [HomeController::class, 'destination'])
    ->name('destinations.show');

// Detail Paket Trip
Route::get('/packages/{tourPackage:slug}', [HomeController::class, 'package'])
    ->name('packages.show');

// Detail Kendaraan
Route::get('/vehicles/{vehicle}', [HomeController::class, 'vehicle'])
    ->name('vehicles.show');


// ==========================================
// 2. ROUTING AUTENTIKASI
// ==========================================

Route::middleware('guest')->group(function () {

    // Halaman Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Proses Login
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    // Halaman Registrasi
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    // Proses Registrasi
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});

// Proses Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// 3. ROUTING BOOKING USER
// ==========================================

Route::middleware('auth')->group(function () {

    // Form Booking Paket Trip
    Route::get('/booking/package/{tourPackage}',
        [BookingController::class, 'createPackage'])
        ->name('booking.package');

    // Form Booking Kendaraan
    Route::get('/booking/vehicle/{vehicle}',
        [BookingController::class, 'createVehicle'])
        ->name('booking.vehicle');

    // Proses Simpan Booking
    Route::post('/booking',
        [BookingController::class, 'store'])
        ->name('booking.store');

    // Riwayat Booking User
    Route::get('/booking/history',
        [BookingController::class, 'history'])
        ->name('booking.history');

    // Pembatalan Booking
    Route::patch('/booking/{booking}/cancel',
        [BookingController::class, 'cancel'])
        ->name('booking.cancel');

});


// ==========================================
// 4. ROUTING ADMIN
// ==========================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard Admin
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');


        // ==================================
        // CRUD DESTINASI WISATA
        // ==================================

        Route::resource('destinations', DestinationController::class)
            ->except(['show']);


        // ==================================
        // CRUD PAKET PERJALANAN
        // ==================================

        Route::resource('packages', TourPackageController::class)
            ->except(['show']);


        // ==================================
        // CRUD KENDARAAN
        // ==================================

        Route::resource('vehicles', VehicleController::class)
            ->except(['show']);


        // ==================================
        // MANAJEMEN BOOKING
        // ==================================

        // Daftar Booking
        Route::get('/bookings', [AdminBookingController::class, 'index'])
            ->name('bookings.index');

        // Update Status Booking
        Route::patch('/bookings/{booking}/status',
            [AdminBookingController::class, 'updateStatus'])
            ->name('bookings.status');


        // ==================================
        // LAPORAN
        // ==================================

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

    });

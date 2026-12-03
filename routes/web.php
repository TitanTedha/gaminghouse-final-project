<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Superadmin\UserManagementController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\StationController;
use App\Http\Controllers\Admin\AddonController;
use App\Http\Controllers\Admin\ManageBookingController;
use App\Http\Controllers\User\BookingController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman utama: arahkan sesuai status login & role
Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    return match (Auth::user()->role) {
        'superadmin' => redirect()->route('superadmin.users.index'),
        'admin'      => redirect()->route('admin.bookings.index'),
        default      => redirect()->route('user.bookings.index'),
    };
});

// Rute Guest (Hanya bisa diakses sebelum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Rute Logout (Wajib sudah login)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// =========================================================================
// 1. GRUP RUTE SUPERADMIN (Kelola Akun Admin & User)
// =========================================================================
Route::middleware(['auth', 'role:superadmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {
        Route::resource('users', UserManagementController::class);
    });

// =========================================================================
// 2. GRUP RUTE ADMIN & SUPERADMIN (Kustomisasi Layanan & Operasional Booking)
// =========================================================================
Route::middleware(['auth', 'role:admin,superadmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('stations', StationController::class);
        Route::resource('addons', AddonController::class);

        // Manajemen booking oleh Admin (verifikasi bayar & ubah status sesi)
        Route::resource('bookings', ManageBookingController::class)->only(['index', 'show', 'update', 'destroy']);
    });

// =========================================================================
// 3. GRUP RUTE USER / PELANGGAN (Katalog & Booking Station)
// =========================================================================
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::resource('bookings', BookingController::class)->only(['index', 'create', 'store', 'show']);
        Route::patch('bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    });
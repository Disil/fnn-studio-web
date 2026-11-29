<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Livewire\Booking\BookingIndex;
use App\Livewire\Katalog\KatalogIndex;
use App\Livewire\Klien\KlienIndex;
use App\Livewire\Order\ClientOrderWizard;
use App\Livewire\Pembayaran\PembayaranIndex;
use App\Livewire\Proyek\ProyekDetail;
use App\Livewire\Proyek\ProyekIndex;
use App\Livewire\Users\UsersIndex;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Public Client Order Wizard (tanpa login)
Route::get('/order', ClientOrderWizard::class)->name('order.create');

// Auth routes (NO public /register route)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Protected Internal Routes
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', DashboardController::class)
        ->middleware('role:owner,staff,freelance')
        ->name('dashboard');

    Route::get('/proyek', ProyekIndex::class)
        ->middleware('role:owner,staff,freelance')
        ->name('proyek.index');

    Route::get('/proyek/{proyek}', ProyekDetail::class)
        ->middleware('role:owner,staff,freelance')
        ->name('proyek.show');

    // Owner & Staff only
    Route::middleware('role:owner,staff')->group(function () {
        Route::get('/katalog', KatalogIndex::class)->name('katalog.index');
        Route::get('/klien', KlienIndex::class)->name('klien.index');
        Route::get('/booking', BookingIndex::class)->name('booking.index');
        Route::get('/pembayaran', PembayaranIndex::class)->name('pembayaran.index');
    });

    // Owner only
    Route::get('/users', UsersIndex::class)
        ->middleware('role:owner')
        ->name('users.index');
});

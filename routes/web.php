<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisLayananController;
use App\Http\Controllers\KlienController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\UnitBisnisController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/dashboard', DashboardController::class)
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function (): void {
    Route::resource('unit-bisnis', UnitBisnisController::class)
        ->parameters(['unit-bisnis' => 'unitBisnis'])
        ->except('show');
    Route::resource('jenis-layanan', JenisLayananController::class)
        ->parameters(['jenis-layanan' => 'jenisLayanan'])
        ->except('show');
    Route::resource('paket', PaketController::class)->except('show');
    Route::resource('kliens', KlienController::class)->except('show');
    Route::resource('contacts', ContactController::class)->except('show');
    Route::resource('users', UserController::class)->except('show');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KelompokBarangController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\StokKeluarController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
                ->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    // Dashboard (redirect after login)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    
    // Kelompok Barang
    Route::resource('kelompok-barang', KelompokBarangController::class);
    
    // Barang
    Route::get('barang/filter', [BarangController::class, 'filter'])->name('barang.filter');
    Route::resource('barang', BarangController::class);
    
    // Stok Masuk
    Route::resource('stok-masuk', StokMasukController::class)
        ->except(['edit', 'update', 'show']);
    
    // Stok Keluar
    Route::resource('stok-keluar', StokKeluarController::class)
        ->except(['edit', 'update', 'show']);
    
    // Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

// Jika menggunakan Laravel Breeze/UI, tetap sertakan auth routes
require __DIR__.'/auth.php';
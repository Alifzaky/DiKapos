<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TransaksiController;

// Redirect root
Route::get('/', fn() => redirect()->route('login'));

// Auth
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    // Menu CRUD
    Route::resource('menus', MenuController::class);

    // Transaksi
    Route::get('/transaksi',                   [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi/{transaksi}/batal', [TransaksiController::class, 'batalkan'])->name('transaksi.batalkan');
    Route::get('/transaksi/{transaksi}/struk',  [TransaksiController::class, 'struk'])->name('transaksi.struk');

    // Laporan
    Route::get('/laporan', [TransaksiController::class, 'laporan'])->name('laporan.index');
});

// Kasir routes
Route::prefix('kasir')->name('kasir.')->middleware(['auth', 'role:kasir,admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'kasir'])->name('dashboard');
    Route::get('/pos',       [TransaksiController::class, 'pos'])->name('pos');
    Route::post('/pos',      [TransaksiController::class, 'store'])->name('pos.store');
    Route::get('/struk/{transaksi}', [TransaksiController::class, 'struk'])->name('struk');
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
});

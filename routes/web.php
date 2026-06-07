<?php

use App\Http\Controllers\CashShiftController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FinanceDashboardController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\PosConfigurationController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('kasir.index');
    }

    return redirect()->route('login');
})->name('home');

// Semua route kasir dikelompokkan dengan prefix dan name yang konsisten
Route::middleware('auth')->group(function () {

    // === KASIR ROUTES ===
    Route::prefix('kasir')->name('kasir.')->group(function () {

        Route::get('/', [KasirController::class, 'index'])->name('index');
        Route::get('/kategori', [KasirController::class, 'kategori'])->name('kategori');
        Route::get('/riwayat', [KasirController::class, 'riwayat'])->name('riwayat');
        Route::get('/pengaturan', [KasirController::class, 'pengaturan'])->name('pengaturan');

        Route::post('/cart/save', [KasirController::class, 'saveCart'])->name('cart.save');
        Route::get('/pembayaran', [KasirController::class, 'pembayaran'])->name('pembayaran');
        Route::post('/transaksi', [KasirController::class, 'store'])->name('store');
        Route::get('/invoice/{invoice}', [KasirController::class, 'invoice'])->name('invoice');
        Route::post('/buka-kasir', [CashShiftController::class, 'open'])->name('shift.open');
        Route::get('/mutasi-kas', [CashShiftController::class, 'movementForm'])->name('cash-movement.index');
        Route::post('/mutasi-kas', [CashShiftController::class, 'movement'])->name('cash-movement.store');
        Route::get('/tutup-kasir', [CashShiftController::class, 'closeForm'])->name('shift.close.form');
        Route::post('/tutup-kasir', [CashShiftController::class, 'close'])->name('shift.close');
        Route::get('/shift/{cashShift}/struk', [CashShiftController::class, 'receipt'])->name('shift.receipt');

        // Optional: API untuk Alpine.js (jika butuh)
        Route::get('/api/products', [KasirController::class, 'products'])->name('api.products');
        Route::get('/api/categories', [KasirController::class, 'categories'])->name('api.categories');
    });

    Route::prefix('kategori')->name('kategori.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('stok')->name('stok.')->group(function () {
        Route::get('/', [StockController::class, 'index'])->name('index');
        Route::post('/', [StockController::class, 'store'])->name('store');
        Route::put('/{product}', [StockController::class, 'update'])->name('update');
        Route::delete('/{product}', [StockController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('member')->name('member.')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::post('/', [CustomerController::class, 'store'])->name('store');
        Route::put('/{customer}', [CustomerController::class, 'update'])->name('update');
        Route::delete('/{customer}', [CustomerController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('pengguna')->name('pengguna.')->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])->name('index');
        Route::post('/', [UserManagementController::class, 'store'])->name('store');
        Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('konfigurasi-pos')->name('pos-config.')->group(function () {
        Route::get('/', [PosConfigurationController::class, 'index'])->name('index');
        Route::put('/', [PosConfigurationController::class, 'update'])->name('update');
    });

    Route::get('/pendapatan', [FinanceDashboardController::class, 'index'])->name('finance.index');
    Route::get('/pendapatan/laba-rugi', [FinanceDashboardController::class, 'profitLoss'])->name('finance.profit-loss');
    Route::get('/pendapatan/neraca-kas', [FinanceDashboardController::class, 'cashBalance'])->name('finance.cash-balance');
    Route::get('/pendapatan/buku-besar', [FinanceDashboardController::class, 'ledger'])->name('finance.ledger');
});

require __DIR__.'/auth.php';

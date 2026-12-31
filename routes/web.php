<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\ReportController;

// HALAMAN WELCOME
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
})->name('welcome');

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.process');

// HALAMAN SETELAH LOGIN
Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // DATA BARANG
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    // KHUSUS ADMIN
    Route::middleware('role:admin')->group(function () {

        Route::resource('products', ProductController::class)
            ->except(['index', 'show']);

        // KATEGORI
        Route::resource('categories', CategoryController::class);

        // LOKASI
        Route::resource('locations', LocationController::class);
    });

    // DETAIL BARANG
    Route::get('/products/{product}', [ProductController::class, 'show'])
        ->name('products.show');

    // BARANG MASUK DAN KELUAR
    Route::get('/stock-movements', [StockMovementController::class, 'index'])
        ->name('stock-movements.index');

    Route::get('/stock-movements/create', [StockMovementController::class, 'create'])
        ->name('stock-movements.create');

    Route::post('/stock-movements', [StockMovementController::class, 'store'])
        ->name('stock-movements.store');

    // LAPORAN STOK
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

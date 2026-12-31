<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\LocationApiController;
use App\Http\Controllers\Api\StockMovementApiController;

// Login untuk mendapatkan token (maks. 6 percobaan per menit)
Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:6,1');

// Wajib token
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);

    Route::get('/products', [ProductApiController::class, 'index']);
    Route::get('/products/{id}', [ProductApiController::class, 'show']);
    Route::get('/categories', [CategoryApiController::class, 'index']);
    Route::get('/categories/{id}', [CategoryApiController::class, 'show']);
    Route::get('/locations', [LocationApiController::class, 'index']);
    Route::get('/locations/{id}', [LocationApiController::class, 'show']);

    // Admin dan petugas: barang masuk dan keluar
    Route::get('/stock-movements', [StockMovementApiController::class, 'index']);
    Route::get('/stock-movements/{id}', [StockMovementApiController::class, 'show']);
    Route::post('/stock-movements', [StockMovementApiController::class, 'store']);

    // Khusus admin: ubah data master
    Route::middleware('role:admin')->group(function () {
        Route::post('/products', [ProductApiController::class, 'store']);
        Route::put('/products/{id}', [ProductApiController::class, 'update']);
        Route::delete('/products/{id}', [ProductApiController::class, 'destroy']);
        Route::post('/categories', [CategoryApiController::class, 'store']);
        Route::put('/categories/{id}', [CategoryApiController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryApiController::class, 'destroy']);
        Route::post('/locations', [LocationApiController::class, 'store']);
        Route::put('/locations/{id}', [LocationApiController::class, 'update']);
        Route::delete('/locations/{id}', [LocationApiController::class, 'destroy']);
    });
});

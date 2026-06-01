<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController;

// Jalur Halaman Utama (Katalog)
Route::get('/', [ShopController::class, 'index']);

// Jalur Autentikasi (Auth)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Jalur yang hanya bisa diakses kalau sudah LOGIN (Middleware Auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [ShopController::class, 'cart']);
    Route::post('/checkout', [ShopController::class, 'checkout']);
});

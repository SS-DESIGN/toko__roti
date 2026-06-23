<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AdminController;

// ==========================================
// RUTE SISI CUSTOMER (PELANGGAN)
// ==========================================
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::post('/cart/add/{id}', [FrontendController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [FrontendController::class, 'cart'])->name('cart.index');
Route::post('/checkout', [FrontendController::class, 'checkout'])->name('cart.checkout');
Route::get('/payment/{id}', [FrontendController::class, 'payment'])->name('cart.payment');
Route::post('/payment/{id}/success', [FrontendController::class, 'processPayment'])->name('cart.execute-payment');


// ==========================================
// RUTE SISI ADMIN (PENGELOLA)
// ==========================================
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // AKTIFKAN RUNNING KELOLA MENU DI SINI
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
});
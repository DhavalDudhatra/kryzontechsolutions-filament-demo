<?php

use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

// User Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// User Products Listing page
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/contact', [StorefrontController::class, 'contact'])->name('contact');
Route::get('/faqs', [StorefrontController::class, 'faqs'])->name('faqs');
Route::get('/support', [StorefrontController::class, 'support'])->name('support');
Route::get('/checkout', [StorefrontController::class, 'checkout'])->name('checkout');
Route::get('/cart', [StorefrontController::class, 'cart'])->name('cart');

// Website customer auth
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [CustomerAuthController::class, 'login'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'loginStore'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register', [CustomerAuthController::class, 'register'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'registerStore'])->name('register.store');
});
Route::post('/logout', [CustomerAuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::post('/orders', [StorefrontController::class, 'storeOrder'])->middleware('throttle:orders')->name('orders.store');

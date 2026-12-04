<?php

use App\Http\Controllers\CustomerAccountController;
use App\Http\Controllers\CustomerAddressController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerPasswordController;
use App\Http\Controllers\CustomerWishlistController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// User Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// User Products Listing page
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/contact', [StorefrontController::class, 'contact'])->name('contact');
Route::get('/faqs', [StorefrontController::class, 'faqs'])->name('faqs');
Route::get('/support', [StorefrontController::class, 'support'])->name('support');
Route::get('/about', [StorefrontController::class, 'about'])->name('about');
Route::get('/categories', [StorefrontController::class, 'categories'])->name('categories.index');
Route::get('/privacy-policy', [StorefrontController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms-and-conditions', [StorefrontController::class, 'terms'])->name('terms');
Route::get('/return-policy', [StorefrontController::class, 'returnPolicy'])->name('return-policy');
Route::get('/shipping-policy', [StorefrontController::class, 'shippingPolicy'])->name('shipping-policy');
Route::get('/cancellation-policy', [StorefrontController::class, 'cancellationPolicy'])->name('cancellation-policy');
Route::get('/payment-information', [StorefrontController::class, 'paymentInformation'])->name('payment-information');
Route::get('/cookie-policy', [StorefrontController::class, 'cookiePolicy'])->name('cookie-policy');
Route::get('/checkout', [StorefrontController::class, 'checkout'])->name('checkout');
Route::get('/cart', [StorefrontController::class, 'cart'])->name('cart');
Route::post('/cart/validate', [StorefrontController::class, 'validateCart'])->middleware('throttle:60,1')->name('cart.validate');

// Website customer auth
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [CustomerAuthController::class, 'login'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'loginStore'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register', [CustomerAuthController::class, 'register'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'registerStore'])->middleware('throttle:6,1')->name('register.store');
    Route::get('/forgot-password', [CustomerPasswordController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [CustomerPasswordController::class, 'sendResetLink'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/reset-password/{token}', [CustomerPasswordController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [CustomerPasswordController::class, 'reset'])->middleware('throttle:6,1')->name('password.update');
});
Route::post('/logout', [CustomerAuthController::class, 'logout'])->middleware('auth')->name('logout');

// Customer account
Route::middleware('auth')->prefix('account')->name('account.')->group(function (): void {
    Route::get('/', [CustomerAccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [CustomerAccountController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [CustomerAccountController::class, 'show'])->name('orders.show');
    Route::get('/profile', [CustomerAccountController::class, 'profile'])->name('profile');
    Route::get('/addresses', [CustomerAddressController::class, 'index'])->name('addresses');
    Route::post('/addresses', [CustomerAddressController::class, 'store'])->name('addresses.store');
    Route::put('/addresses/{address}', [CustomerAddressController::class, 'update'])->name('addresses.update');
    Route::delete('/addresses/{address}', [CustomerAddressController::class, 'destroy'])->name('addresses.destroy');
    Route::get('/wishlist', [CustomerWishlistController::class, 'index'])->name('wishlist');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/wishlist', [CustomerWishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{product}', [CustomerWishlistController::class, 'destroy'])->name('wishlist.destroy');
});

Route::post('/orders', [StorefrontController::class, 'storeOrder'])->middleware('throttle:orders')->name('orders.store');
Route::get('/orders/confirmation', [StorefrontController::class, 'confirmation'])->name('orders.confirmation');

Route::fallback(fn () => Inertia::render('404')->toResponse(request())->setStatusCode(404));

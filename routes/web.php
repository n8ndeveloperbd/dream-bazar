<?php

use App\Http\Controllers\HostingCheckController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

// Locale Switcher (bn / en)
Route::get('/lang/{locale}', [StorefrontController::class, 'switchLocale'])
    ->whereIn('locale', ['bn', 'en'])
    ->name('lang.switch');

// Storefront Core Pages
Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/products', [StorefrontController::class, 'products'])->name('products.index');
Route::get('/product/{slug}', [StorefrontController::class, 'showProduct'])->name('products.show');

// Wishlist (Session-backed demo state)
Route::get('/wishlist', [StorefrontController::class, 'wishlist'])->name('wishlist.index');
Route::post('/wishlist/toggle', [StorefrontController::class, 'toggleWishlist'])
    ->middleware('throttle:60,1')
    ->name('wishlist.toggle');

// Orders & Order Tracking
Route::get('/orders', [StorefrontController::class, 'orders'])->name('orders.index');
Route::get('/track-order', [StorefrontController::class, 'trackOrder'])->name('orders.track');

// Customer Account Pages (Frontend UI only — Phase 01)
Route::get('/login', [StorefrontController::class, 'login'])->name('login');
Route::get('/register', [StorefrontController::class, 'register'])->name('register');
Route::get('/forgot-password', [StorefrontController::class, 'forgotPassword'])->name('password.request');

// Information & Policy Pages
Route::get('/about', fn () => app(StorefrontController::class)->infoPage('about'))->name('pages.about');
Route::get('/contact', fn () => app(StorefrontController::class)->infoPage('contact'))->name('pages.contact');
Route::get('/return-policy', fn () => app(StorefrontController::class)->infoPage('return-policy'))->name('pages.return');
Route::get('/privacy-policy', fn () => app(StorefrontController::class)->infoPage('privacy-policy'))->name('pages.privacy');
Route::get('/terms', fn () => app(StorefrontController::class)->infoPage('terms'))->name('pages.terms');
Route::get('/delivery-info', fn () => app(StorefrontController::class)->infoPage('delivery-info'))->name('pages.delivery');

// Protected Hosting Compatibility Diagnostic Route (disabled by default in production)
Route::get('/hosting-check', HostingCheckController::class)->name('hosting.check');

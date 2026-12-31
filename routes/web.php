<?php

use App\Http\Controllers\BoardingHouseController;
use App\Http\Controllers\BonusController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// --- 1. HALAMAN PUBLIK ---
Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/details/{slug}', [FrontController::class, 'details'])->name('front.details');
Route::get('/category/{slug}', [FrontController::class, 'category'])->name('category.show');
Route::get('/map', [FrontController::class, 'map'])->name('front.map');

// --- 2. HALAMAN PENGGUNA TERAUTENTIKASI ---
Route::middleware(['auth'])->group(function () {
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('front.my_bookings');
    Route::get('/my-bookings/{transaction}/invoice', [BookingController::class, 'invoice'])->name('front.booking.invoice');
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('front.favorites');
    Route::post('/favorites/{boardingHouse}', [FavoriteController::class, 'toggle'])->name('front.favorites.toggle');
    Route::get('/booking/{slug}/{room}', [BookingController::class, 'create'])->name('front.booking');
    Route::post('/booking/{slug}/{room}', [TransactionController::class, 'store'])->name('front.booking.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/review/{transaction}', [BookingController::class, 'review'])->name('front.review');
    Route::post('/review/{transaction}', [BookingController::class, 'saveReview'])->name('front.booking.save_review');
});

// --- 3. PANEL PENGELOLA PROPERTI (ADMIN & OWNER) ---
Route::middleware(['auth', 'verified', 'role:admin,owner'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('boarding-houses', BoardingHouseController::class)->except(['show']);
    Route::resource('rooms', RoomController::class)->except(['show']);
    Route::resource('bonuses', BonusController::class)->except(['show']);
    Route::resource('testimonials', TestimonialController::class)->only(['index', 'destroy']);
    Route::resource('transactions', TransactionController::class)->only(['index', 'show', 'update', 'destroy']);
});

// --- 4. DATA MASTER SISTEM (KHUSUS ADMIN UTAMA) ---
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::resource('cities', CityController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);
});

require __DIR__.'/auth.php';

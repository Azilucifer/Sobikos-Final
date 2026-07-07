<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BoardingHouseController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BonusController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\TransactionController; // Pastikan ini ada
use App\Http\Controllers\DashboardController; 
use Illuminate\Support\Facades\Route;

// --- 1. HALAMAN DEPAN (UMUM) ---
Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/details/{slug}', [FrontController::class, 'details'])->name('front.details');
Route::get('/category/{slug}', [FrontController::class, 'category'])->name('category.show');
Route::get('/map', [FrontController::class, 'map'])->name('front.map');


// --- 2. HALAMAN USER (WAJIB LOGIN) ---
Route::middleware(['auth'])->group(function () {
    
    // A. BOOKING & RIWAYAT
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('front.my_bookings');
    
    // Menampilkan Form Booking (Tetap di BookingController karena kita cuma edit View)
    Route::get('/booking/{slug}/{room}', [BookingController::class, 'create'])->name('front.booking');
    
    // ===> REVISI PENTING DI SINI BANG! <===
    // Arahkan proses simpan (store) ke TransactionController (Logika Baru Kita)
    Route::post('/booking/{slug}/{room}', [TransactionController::class, 'store'])->name('front.booking.store');

    // B. FITUR EDIT PROFIL
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); 
    
    // C. FITUR REVIEW/TESTIMONI
    Route::get('/review/{transaction}', [BookingController::class, 'review'])->name('front.review');
    Route::post('/review/{transaction}', [BookingController::class, 'saveReview'])->name('front.booking.save_review');
});

// --- 3. HALAMAN ADMIN (KHUSUS OWNER) ---
Route::middleware(['auth', 'verified', 'role:owner'])->group(function () {
    
    // Dashboard Controller
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Data
    Route::resource('cities', CityController::class);
    Route::resource('categories', CategoryController::class); 

    // Kos Management
    Route::resource('boarding-houses', BoardingHouseController::class);
    Route::resource('rooms', RoomController::class);
    Route::resource('bonuses', BonusController::class);
    
    // Testimonial
    Route::resource('testimonials', TestimonialController::class)->only(['index', 'destroy']);

    // Transaction Monitor
    Route::resource('transactions', TransactionController::class);
});

require __DIR__.'/auth.php';
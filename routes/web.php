<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\McCalendarController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============ HOME ROUTE ============
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ============ AUTH ROUTES ============
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============ ROUTES UNTUK SEMUA USER (WAJIB LOGIN) ============
Route::middleware('auth')->group(function () {
    
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    
    // Booking Routes (Parcel & Bucket)
    Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
    Route::get('/booking/{service}/create', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('booking.my-bookings');
    Route::delete('/booking/{booking}', [BookingController::class, 'cancel'])->name('booking.cancel');
    
    // Booking MC Routes (Dari Kalender)
    Route::post('/booking/mc/store', [BookingController::class, 'storeMcBooking'])->name('booking.mc.store');
    
    // Request Cancel Booking (Customer)
    Route::post('/booking/{booking}/request-cancel', [BookingController::class, 'requestCancel'])->name('booking.request-cancel');
    
    // Checkout Routes
    Route::get('/checkout/{booking}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{booking}', [CheckoutController::class, 'process'])->name('checkout.process');
    
    // Calculate Shipping API
    Route::post('/calculate-shipping', [CheckoutController::class, 'calculateShipping'])->name('calculate.shipping');
    
    // MC Calendar Routes
    Route::get('/mc-calendar', [McCalendarController::class, 'index'])->name('mc.calendar');
    Route::get('/mc-calendar/events', [McCalendarController::class, 'getEvents'])->name('mc.calendar.events');
    
    // Payment Routes
    Route::get('/payment/{booking}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{booking}/upload', [PaymentController::class, 'uploadProof'])->name('payment.upload');
    Route::get('/payment/{booking}/invoice', [PaymentController::class, 'invoice'])->name('payment.invoice');
});

// ============ ROUTES KHUSUS ADMIN ============
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Bookings Management
    Route::get('/bookings', [AdminController::class, 'allBookings'])->name('bookings');
    Route::put('/bookings/{booking}/confirm', [AdminController::class, 'confirmBooking'])->name('booking.confirm');
    Route::put('/bookings/{booking}/complete', [AdminController::class, 'completeBooking'])->name('booking.complete');
    
    // Cancel Requests Management
    Route::get('/cancel-requests', [AdminController::class, 'cancelRequests'])->name('cancel-requests');
    Route::put('/cancel-requests/{booking}/approve', [AdminController::class, 'approveCancel'])->name('cancel.approve');
    Route::put('/cancel-requests/{booking}/reject', [AdminController::class, 'rejectCancel'])->name('cancel.reject');
    
    // Delivery Management
    Route::put('/delivery/{booking}', [AdminController::class, 'updateDelivery'])->name('delivery.update');
    
    // Payments Management
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
    Route::put('/payments/{booking}/verify', [AdminController::class, 'verifyPayment'])->name('payment.verify');
    Route::put('/payments/{booking}/reject', [AdminController::class, 'rejectPayment'])->name('payment.reject');
    
    // Services Management (CRUD)
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
    Route::put('/services/{service}/toggle', [ServiceController::class, 'toggleStatus'])->name('services.toggle');
    
    // Users Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::put('/users/{user}/role', [AdminController::class, 'changeRole'])->name('user.role');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('user.delete');
    
    // Schedules Management (MC Schedule)
    Route::get('/schedules', [AdminController::class, 'schedules'])->name('schedules');
    Route::put('/schedules/{schedule}', [AdminController::class, 'updateSchedule'])->name('schedule.update');
});
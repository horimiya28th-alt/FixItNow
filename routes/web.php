<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Provider\ServiceManagementController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\ServiceController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

// ---- Public service catalog ----
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');

// ---- Guests only ----
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// ---- Any signed-in, active user ----
Route::middleware(['auth', 'role'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->dashboardRoute()))->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
});

// ---- Customer ----
Route::middleware(['auth', 'role:'.User::ROLE_CUSTOMER])->group(function () {
    Route::get('/customer/dashboard', [CustomerController::class, 'index'])->name('customer.dashboard');

    Route::get('/services/{service}/book', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/services/{service}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

// ---- Booking details (customer, the provider of the service, or admin; checked in the controller) ----
Route::middleware(['auth', 'role:'.User::ROLE_CUSTOMER.','.User::ROLE_PROVIDER.','.User::ROLE_ADMIN])->group(function () {
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
});

// ---- Provider ----
Route::middleware(['auth', 'role:'.User::ROLE_PROVIDER])->group(function () {
    Route::get('/provider/dashboard', [ProviderController::class, 'index'])->name('provider.dashboard');

    Route::get('/provider/requests', [BookingController::class, 'requests'])->name('provider.requests');
    Route::post('/bookings/{booking}/respond', [BookingController::class, 'respond'])->name('bookings.respond');
    Route::post('/bookings/{booking}/complete', [BookingController::class, 'complete'])->name('bookings.complete');

    Route::get('/provider/services', [ServiceManagementController::class, 'index'])->name('provider.services.index');
    Route::get('/provider/services/create', [ServiceManagementController::class, 'create'])->name('provider.services.create');
    Route::post('/provider/services', [ServiceManagementController::class, 'store'])->name('provider.services.store');
    Route::get('/provider/services/{service}/edit', [ServiceManagementController::class, 'edit'])->name('provider.services.edit');
    Route::put('/provider/services/{service}', [ServiceManagementController::class, 'update'])->name('provider.services.update');
    Route::post('/provider/services/{service}/toggle', [ServiceManagementController::class, 'toggle'])->name('provider.services.toggle');
});

// ---- Admin ----
Route::middleware(['auth', 'role:'.User::ROLE_ADMIN])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
    Route::patch('/users/{user}/active', [UserController::class, 'toggleActive'])->name('users.active');
    Route::patch('/providers/{profile}/verification', [UserController::class, 'verifyProvider'])->name('providers.verify');
});

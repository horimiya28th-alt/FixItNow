<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProviderController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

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

    // Sends the user to the dashboard that matches their role.
    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->dashboardRoute()))->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
});

// ---- Role dashboards (checked on the server) ----
Route::middleware(['auth', 'role:'.User::ROLE_CUSTOMER])->group(function () {
    Route::get('/customer/dashboard', [CustomerController::class, 'index'])->name('customer.dashboard');
});

Route::middleware(['auth', 'role:'.User::ROLE_PROVIDER])->group(function () {
    Route::get('/provider/dashboard', [ProviderController::class, 'index'])->name('provider.dashboard');
});

Route::middleware(['auth', 'role:'.User::ROLE_ADMIN])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
    Route::patch('/users/{user}/active', [UserController::class, 'toggleActive'])->name('users.active');
    Route::patch('/providers/{profile}/verification', [UserController::class, 'verifyProvider'])->name('providers.verify');
});

<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StaffController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    return view('welcome', [
        'user' => $request->user(),
    ]);
})->name('home');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');

Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/lupa-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:3,1')->name('password.email');
Route::get('/password/reset/{token}', [AuthController::class, 'showResetForm'])
    ->where('token', '[A-Za-z0-9]+')
    ->name('password.reset');
Route::post('/password/reset/{token}', [AuthController::class, 'resetPassword'])
    ->where('token', '[A-Za-z0-9]+')
    ->middleware('throttle:5,1')
    ->name('password.reset.store');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('staff')
    ->name('staff.')
    ->middleware(['auth', 'role:karyawan,admin'])
    ->group(function () {
        Route::get('/', [StaffController::class, 'index'])->name('home');

        Route::get('/products', [StaffController::class, 'products'])->name('products');
        Route::post('/products', [StaffController::class, 'storeProduct'])->name('products.store');
        Route::patch('/products/{product}/stock', [StaffController::class, 'restock'])
            ->whereNumber('product')
            ->name('products.restock');

        Route::get('/customers', [StaffController::class, 'customers'])->name('customers.index');
        Route::get('/customers/{customer}', [StaffController::class, 'showCustomer'])
            ->whereNumber('customer')
            ->name('customers.show');
        Route::post('/customers/{customer}/block', [StaffController::class, 'blockCustomer'])
            ->whereNumber('customer')
            ->name('customers.block');
        Route::delete('/customers/{customer}/block', [StaffController::class, 'unblockCustomer'])
            ->whereNumber('customer')
            ->name('customers.unblock');

        Route::get('/profil', [StaffController::class, 'editProfile'])->name('profile.edit');
        Route::put('/profil', [StaffController::class, 'updateProfile'])->name('profile.update');
    });

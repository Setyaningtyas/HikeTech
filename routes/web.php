<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TransactionController;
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

Route::get('/produk', [TransactionController::class, 'products'])->name('products');

Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/keranjang', [TransactionController::class, 'cart'])->name('cart');
    Route::post('/keranjang/{product}', [TransactionController::class, 'addToCart'])
        ->whereNumber('product')
        ->name('cart.add');
    Route::put('/keranjang/{product}', [TransactionController::class, 'updateCart'])
        ->whereNumber('product')
        ->name('cart.update');
    Route::delete('/keranjang/{product}', [TransactionController::class, 'removeFromCart'])
        ->whereNumber('product')
        ->name('cart.remove');
    Route::get('/checkout', [TransactionController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [TransactionController::class, 'placeOrder'])
        ->middleware('throttle:5,1')
        ->name('checkout.store');
    Route::get('/riwayat-pesanan', [TransactionController::class, 'history'])->name('orders.index');
    Route::get('/pesanan/{order}', [TransactionController::class, 'showOrder'])
        ->whereNumber('order')
        ->name('orders.show');
    Route::post('/pesanan/{order}/bayar', [TransactionController::class, 'simulatePayment'])
        ->whereNumber('order')
        ->middleware('throttle:5,1')
        ->name('orders.pay');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/produk', [AdminController::class, 'products'])->name('products');
        Route::get('/produk/buat', [AdminController::class, 'createProduct'])->name('products.create');
        Route::post('/produk', [AdminController::class, 'storeProduct'])->name('products.store');
        Route::get('/produk/{product}/edit', [AdminController::class, 'editProduct'])
            ->whereNumber('product')
            ->name('products.edit');
        Route::put('/produk/{product}', [AdminController::class, 'updateProduct'])
            ->whereNumber('product')
            ->name('products.update');
        Route::delete('/produk/{product}', [AdminController::class, 'deleteProduct'])
            ->whereNumber('product')
            ->name('products.delete');

        Route::get('/pelanggan', [AdminController::class, 'customers'])->name('customers');
        Route::put('/pelanggan/{customer}', [AdminController::class, 'updateCustomer'])
            ->whereNumber('customer')
            ->name('customers.update');
        Route::delete('/pelanggan/{customer}', [AdminController::class, 'deleteCustomer'])
            ->whereNumber('customer')
            ->name('customers.delete');

        Route::get('/karyawan', [AdminController::class, 'employees'])->name('employees');
        Route::get('/karyawan/tambah', [AdminController::class, 'createEmployee'])->name('employees.create');
        Route::post('/karyawan', [AdminController::class, 'storeEmployee'])
            ->middleware('throttle:5,1')
            ->name('employees.store');
        Route::get('/karyawan/{employee}/edit', [AdminController::class, 'editEmployee'])
            ->whereNumber('employee')
            ->name('employees.edit');
        Route::put('/karyawan/{employee}', [AdminController::class, 'updateEmployee'])
            ->whereNumber('employee')
            ->name('employees.update');
        Route::delete('/karyawan/{employee}', [AdminController::class, 'deleteEmployee'])
            ->whereNumber('employee')
            ->name('employees.delete');

        Route::get('/pesanan', [AdminController::class, 'orders'])->name('orders');
        Route::put('/pesanan/{order}', [AdminController::class, 'updateOrder'])
            ->whereNumber('order')
            ->name('orders.update');
    });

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

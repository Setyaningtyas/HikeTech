
<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'home'])->name('home');
Route::get('/produk', [TransactionController::class, 'products'])->name('products');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('product.detail');
Route::redirect('/products', '/produk');
Route::get('/products/{product}', fn (string $product) => redirect()->route('product.detail', $product));

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password/{token}', [AuthController::class, 'resetPassword'])->name('password.reset.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/keranjang', [TransactionController::class, 'cart'])->name('cart');
Route::redirect('/cart', '/keranjang');
Route::middleware(['auth', 'role:pelanggan'])->group(function (): void {
    Route::post('/keranjang/{product}', [TransactionController::class, 'addToCart'])->name('cart.add');
    Route::patch('/keranjang/{product}', [TransactionController::class, 'updateCart'])->name('cart.update');
    Route::delete('/keranjang/{product}', [TransactionController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/checkout', [TransactionController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [TransactionController::class, 'placeOrder'])->name('checkout.store');
    Route::get('/riwayat-pesanan', [TransactionController::class, 'history'])->name('orders.index');
    Route::get('/riwayat-pesanan/{order}', [TransactionController::class, 'showOrder'])->name('orders.show');
    Route::post('/riwayat-pesanan/{order}/bayar', [TransactionController::class, 'simulatePayment'])->name('orders.pay');
});

Route::prefix('karyawan')->name('staff.')->middleware(['auth', 'role:karyawan,admin'])->group(function (): void {
    Route::get('/', [StaffController::class, 'index'])->name('home');
    Route::get('/produk', [StaffController::class, 'products'])->name('products');
    Route::post('/produk', [StaffController::class, 'storeProduct'])->name('products.store');
    Route::patch('/produk/{product}/stok', [StaffController::class, 'restock'])->name('products.restock');
    Route::get('/pelanggan', [StaffController::class, 'customers'])->name('customers.index');
    Route::get('/pelanggan/{customer}', [StaffController::class, 'showCustomer'])->name('customers.show');
    Route::post('/pelanggan/{customer}/blokir', [StaffController::class, 'blockCustomer'])->name('customers.block');
    Route::delete('/pelanggan/{customer}/blokir', [StaffController::class, 'unblockCustomer'])->name('customers.unblock');
    Route::get('/profil', [StaffController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profil', [StaffController::class, 'updateProfile'])->name('profile.update');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/produk', [AdminController::class, 'products'])->name('products');
    Route::get('/produk/tambah', [AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/produk', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/produk/{product}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/produk/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/produk/{product}', [AdminController::class, 'deleteProduct'])->name('products.delete');
    Route::get('/pelanggan', [AdminController::class, 'customers'])->name('customers');
    Route::put('/pelanggan/{customer}', [AdminController::class, 'updateCustomer'])->name('customers.update');
    Route::delete('/pelanggan/{customer}', [AdminController::class, 'deleteCustomer'])->name('customers.delete');
    Route::get('/karyawan', [AdminController::class, 'employees'])->name('employees');
    Route::get('/karyawan/tambah', [AdminController::class, 'createEmployee'])->name('employees.create');
    Route::post('/karyawan', [AdminController::class, 'storeEmployee'])->name('employees.store');
    Route::get('/karyawan/{employee}/edit', [AdminController::class, 'editEmployee'])->name('employees.edit');
    Route::put('/karyawan/{employee}', [AdminController::class, 'updateEmployee'])->name('employees.update');
    Route::delete('/karyawan/{employee}', [AdminController::class, 'deleteEmployee'])->name('employees.delete');
    Route::get('/pesanan', [AdminController::class, 'orders'])->name('orders');
    Route::put('/pesanan/{order}', [AdminController::class, 'updateOrder'])->name('orders.update');
});

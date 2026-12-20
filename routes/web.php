
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Halaman utama
Route::get('/', [ProductController::class, 'home'])
    ->name('home');

// Katalog produk
Route::get('/products', [ProductController::class, 'index'])
    ->name('products');

// Detail produk
Route::get('/products/{id}', [ProductController::class, 'show'])
    ->name('product.detail');

// Keranjang
Route::get('/cart', function () {
    return view('cart');
})->name('cart');

// Login
Route::get('/login', function () {
    return view('login');
})->name('login');

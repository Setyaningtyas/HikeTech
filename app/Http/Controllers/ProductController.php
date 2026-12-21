<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Homepage
    public function home()
    {
        $products = Product::latest()->take(6)->get();
        $heroSlides = [
            'images/outdoor-hiking-boot.png',
            'images/hiketech-hiking-boot.jpg',
        ];

        return view('home', compact('products', 'heroSlides'));
    }

    // Detail produk
    public function show(Product $product)
    {
        return view('shop.product', compact('product'));
    }
}

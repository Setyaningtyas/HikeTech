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

        return view('home', compact('products'));
    }

    // Katalog produk
    public function index()
    {
        $products = Product::all();

        return view('products', compact('products'));
    }

    // Detail produk
    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('detail', compact('product'));
    }
}
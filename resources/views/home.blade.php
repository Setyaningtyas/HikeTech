
@extends('layouts.app')

@section('title', 'HikeTect - Outdoor Gear')

@section('content')

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-content">
        <p class="subtitle">EXPLORE THE GREAT OUTDOORS</p>

        <h1>
            EQUIP YOUR<br>
            JOURNEY.
        </h1>

        <p>
            Temukan perlengkapan terbaik untuk
            menemani setiap petualanganmu.
        </p>

        <a href="{{ route('products') }}"
           class="btn-primary">
            Explore Products
        </a>
    </div>
</section>


<!-- CATEGORY SECTION -->
<section class="categories">
    <h2>Shop By Category</h2>

    <div class="category-list">
        <div class="category-card">
            <h3>Backpack</h3>
        </div>

        <div class="category-card">
            <h3>Camping</h3>
        </div>

        <div class="category-card">
            <h3>Footwear</h3>
        </div>

        <div class="category-card">
            <h3>Climbing</h3>
        </div>
    </div>
</section>


<!-- PRODUCT SECTION -->
<section class="products">
    <h2>Featured Products</h2>

    <div class="product-list">

        @foreach($products as $product)
            <div class="product-card">

                <img
                    src="{{ asset('assets/images/' . $product->image) }}"
                    alt="{{ $product->name }}"
                >

                <h3>{{ $product->name }}</h3>

                <p>
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>

                <a href="{{ route('product.detail', $product->id) }}"
                   class="btn-detail">
                    View Detail
                </a>

            </div>
        @endforeach

    </div>
</section>

@endsection

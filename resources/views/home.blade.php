
@extends('layouts.app')

@section('title', 'HikeTech — Perlengkapan Petualangan')

@section('content')

<!-- HERO SECTION -->
<section class="hero" data-hero-slider aria-label="Pilihan perlengkapan dan petualangan">
    <div class="hero-slides" aria-hidden="true">
        @foreach ($heroSlides as $index => $slide)
            <div class="hero-slide {{ $index === 0 ? 'is-active' : '' }}" style="--hero-image: url('{{ asset($slide) }}')"></div>
        @endforeach
    </div>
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

        <a href="{{ route('products') }}" class="btn-primary">Jelajahi produk <span aria-hidden="true">→</span></a>
        <div class="hero-controls" aria-label="Kontrol slide hero">
            <button class="hero-control" type="button" data-hero-previous aria-label="Slide sebelumnya">←</button>
            <div class="hero-dots" aria-label="Pilih slide">
                @foreach ($heroSlides as $index => $slide)
                    <button type="button" class="hero-dot {{ $index === 0 ? 'is-active' : '' }}" data-hero-dot="{{ $index }}" aria-label="Slide {{ $index + 1 }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}"></button>
                @endforeach
            </div>
            <button class="hero-control" type="button" data-hero-next aria-label="Slide berikutnya">→</button>
            <button class="hero-control hero-toggle" type="button" data-hero-toggle aria-label="Jeda slideshow" aria-pressed="false">Ⅱ</button>
        </div>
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

        @forelse($products as $product)
            <div class="product-card">

                @if ($product->image_path)
                    <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
                @else
                    <div class="product-placeholder" role="img" aria-label="Gambar {{ $product->name }} belum tersedia">HikeTech</div>
                @endif

                <h3>{{ $product->name }}</h3>

                <p>
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>

                <a href="{{ route('product.detail', $product->id) }}"
                   class="btn-detail">
                    View Detail
                </a>

            </div>
        @empty
            <p>Produk baru akan segera hadir. <a class="text-link" href="{{ route('products') }}">Lihat katalog</a>.</p>
        @endforelse

    </div>
</section>

@endsection

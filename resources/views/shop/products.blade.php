@extends('layouts.app')

@section('title', 'Katalog Perlengkapan — HikeTech')

@section('content')
    <section class="catalog-page">
        <header class="catalog-heading">
            <div>
                <span class="eyebrow">PERLENGKAPAN UNTUK JALUR BERIKUTNYA</span>
                <h1>Katalog perlengkapan</h1>
                <p>Temukan gear yang pas untuk perjalananmu.</p>
            </div>
            <a class="catalog-cart-link" href="{{ route('cart') }}">Lihat keranjang <span aria-hidden="true">→</span></a>
        </header>

        <form class="catalog-filter" method="GET" action="{{ route('products') }}" aria-label="Filter produk">
            <div class="catalog-search field">
                <label for="catalog-q">Cari produk</label>
                <input id="catalog-q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Nama produk atau SKU" maxlength="100">
            </div>
            <div class="field">
                <label for="min-price">Harga minimum</label>
                <input id="min-price" name="min_price" type="number" min="0" step="1000" value="{{ $filters['min_price'] ?? '' }}" placeholder="Rp 0">
            </div>
            <div class="field">
                <label for="max-price">Harga maksimum</label>
                <input id="max-price" name="max_price" type="number" min="0" step="1000" value="{{ $filters['max_price'] ?? '' }}" placeholder="Tanpa batas">
            </div>
            <div class="field">
                <label for="catalog-sort">Urutkan</label>
                <select id="catalog-sort" name="sort">
                    <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Terbaru</option>
                    <option value="name" @selected(($filters['sort'] ?? '') === 'name')>Nama A–Z</option>
                    <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Harga terendah</option>
                    <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Harga tertinggi</option>
                </select>
            </div>
            <div class="catalog-filter-actions">
                <button class="button" type="submit">Terapkan filter</button>
                @if (count(array_filter($filters, fn ($value) => $value !== null && $value !== '')))
                    <a class="text-link" href="{{ route('products') }}">Hapus filter</a>
                @endif
            </div>
        </form>

        @if ($errors->any())
            <div class="form-error catalog-message" role="alert">{{ $errors->first() }}</div>
        @endif

        <div class="catalog-results-line">
            <p><strong>{{ $products->total() }}</strong> produk tersedia</p>
            @if (!empty($filters['q']))
                <span>Hasil untuk “{{ $filters['q'] }}”</span>
            @endif
        </div>

        <div class="shop-grid catalog-grid">
            @forelse ($products as $product)
                <article class="product-card shop-card">
                    <a class="product-card-image" href="{{ route('product.detail', $product) }}" aria-label="Lihat {{ $product->name }}">
                        @if ($product->image_path)
                            <img class="product-image" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                            <span class="product-image product-image-placeholder" role="img" aria-label="Gambar {{ $product->name }} belum tersedia">HikeTech</span>
                        @endif
                    </a>
                    <span class="story-tag">{{ $product->sku }}</span>
                    <h2><a class="product-title-link" href="{{ route('product.detail', $product) }}">{{ $product->name }}</a></h2>
                    <p class="shop-price">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</p>
                    <p class="shop-stock"><span class="stock-dot"></span> Siap dikirim · {{ $product->stock }} tersedia</p>
                    <div class="product-card-actions">
                        <a class="button button-light" href="{{ route('product.detail', $product) }}">Detail produk</a>
                        @auth
                            @if (auth()->user()->role === \App\Models\User::ROLE_CUSTOMER)
                                <form method="POST" action="{{ route('cart.add', $product) }}">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button class="button" type="submit">Tambah</button>
                                </form>
                            @endif
                        @else
                            <a class="button" href="{{ route('login') }}">Masuk untuk beli</a>
                        @endauth
                    </div>
                </article>
            @empty
                <div class="catalog-empty">
                    <span class="empty-icon" aria-hidden="true">⌕</span>
                    <h2>Produk belum ditemukan</h2>
                    <p>Coba ubah kata pencarian atau rentang harga.</p>
                    <a class="button button-light" href="{{ route('products') }}">Tampilkan semua produk</a>
                </div>
            @endforelse
        </div>

        @if ($products->hasPages())
            <div class="catalog-pagination">{{ $products->links() }}</div>
        @endif
    </section>
@endsection

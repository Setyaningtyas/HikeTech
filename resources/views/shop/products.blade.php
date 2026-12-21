@extends('layouts.app')

@section('title', 'Produk — HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">Perlengkapan petualangan</h1>
        <p class="staff-description">Pilih perlengkapan untuk perjalananmu berikutnya.</p>
        @if ($errors->any()) <div class="form-error staff-message" role="alert">{{ $errors->first() }}</div> @endif
        <div class="shop-grid">
            @forelse ($products as $product)
                <article class="staff-card shop-card">
                    @if ($product->image_path)
                        <img class="product-image" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
                    @else
                        <div class="product-image product-image-placeholder" role="img" aria-label="Gambar {{ $product->name }} belum tersedia">Gambar belum tersedia</div>
                    @endif
                    <span class="story-tag">HIKETECH · {{ $product->sku }}</span>
                    <h2>{{ $product->name }}</h2>
                    <p class="shop-price">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</p>
                    <p class="shop-stock">Stok tersedia: {{ $product->stock }}</p>
                    @auth
                        @if (auth()->user()->role === \App\Models\User::ROLE_CUSTOMER)
                            <form method="POST" action="{{ route('cart.add', $product) }}">
                                @csrf
                                <input aria-label="Jumlah {{ $product->name }}" name="quantity" type="number" value="1" min="1" max="{{ min(100, $product->stock) }}" required>
                                <button class="button" type="submit">Tambah ke keranjang</button>
                            </form>
                        @endif
                    @else
                        <a class="button" href="{{ route('login') }}">Masuk untuk membeli</a>
                    @endauth
                </article>
            @empty
                <article class="staff-card"><p>Belum ada produk tersedia.</p></article>
            @endforelse
        </div>
        {{ $products->links() }}
    </section>
@endsection

@extends('layouts.app')

@section('title', $product->name.' — HikeTech')

@section('content')
    <section class="staff-area product-detail">
        <a class="text-link" href="{{ route('products') }}">← Kembali ke katalog</a>
        <article class="staff-card detail-card">
            <div class="detail-media">
                @if ($product->image_path)
                    <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
                @else
                    <div class="product-placeholder" role="img" aria-label="Gambar belum tersedia">HikeTech</div>
                @endif
            </div>
            <div class="detail-copy">
                <span class="story-tag">HIKETECH · {{ $product->sku }}</span>
                <h1>{{ $product->name }}</h1>
                <p class="shop-price">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</p>
                <p class="shop-stock">Stok tersedia: {{ $product->stock }}</p>
                @auth
                    @if (auth()->user()->role === \App\Models\User::ROLE_CUSTOMER && $product->stock > 0)
                        <form method="POST" action="{{ route('cart.add', $product) }}" class="detail-buy">
                            @csrf
                            <label for="quantity">Jumlah</label>
                            <input id="quantity" name="quantity" type="number" value="1" min="1" max="{{ min(100, $product->stock) }}" required>
                            <button class="button" type="submit">Tambah ke keranjang</button>
                        </form>
                    @endif
                @else
                    <a class="button" href="{{ route('login') }}">Masuk untuk membeli</a>
                @endauth
            </div>
        </article>
    </section>
@endsection

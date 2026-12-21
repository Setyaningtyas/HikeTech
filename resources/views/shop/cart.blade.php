@extends('layouts.app')

@section('title', 'Keranjang — HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">Keranjang belanja</h1>
        @if (session('status')) <div class="form-success staff-message" role="status">{{ session('status') }}</div> @endif
        @if ($errors->any()) <div class="form-error staff-message" role="alert">{{ $errors->first() }}</div> @endif
        @if ($cartItems->isEmpty())
            <article class="staff-card">
                <p>Keranjangmu masih kosong.</p>
                <a class="button" href="{{ route('products') }}">Jelajahi produk</a>
            </article>
        @else
            <div class="staff-table-wrap">
                <table class="staff-table">
                    <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead>
                    <tbody>
                        @php($total = 0)
                        @foreach ($cartItems as $product)
                            @php($quantity = (int) session("cart.{$product->id}", 0))
                            @php($subtotal = (float) $product->price * $quantity)
                            @php($total += $subtotal)
                            <tr>
                                <td>{{ $product->name }}<br><small>{{ $product->sku }} · stok {{ $product->stock }}</small></td>
                                <td>Rp{{ number_format((float) $product->price, 0, ',', '.') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('cart.update', $product) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input aria-label="Jumlah {{ $product->name }}" name="quantity" type="number" value="{{ $quantity }}" min="1" max="{{ min(100, $product->stock) }}" required>
                                        <button class="button button-light" type="submit">Ubah</button>
                                    </form>
                                </td>
                                <td>Rp{{ number_format($subtotal, 0, ',', '.') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('cart.remove', $product) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="link-button" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="shop-total"><span>Total sementara</span><span>Rp{{ number_format($total, 0, ',', '.') }}</span></div>
            <a class="button" href="{{ route('checkout') }}">Lanjut checkout</a>
        @endif
    </section>
@endsection

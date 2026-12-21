@extends('layouts.app')

@section('title', 'Checkout — HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">Checkout</h1>
        <p class="staff-description">Periksa pesanan dan masukkan alamat pengiriman.</p>
        @if ($errors->any()) <div class="form-error staff-message" role="alert">{{ $errors->first() }}</div> @endif
        <article class="staff-card">
            <h2>Ringkasan</h2>
            <ul>
                @foreach ($cartItems as $product)
                    @php($quantity = (int) session("cart.{$product->id}", 0))
                    <li>{{ $product->name }} × {{ $quantity }} — Rp{{ number_format((float) $product->price * $quantity, 0, ',', '.') }}</li>
                @endforeach
            </ul>
            <div class="shop-total"><span>Total</span><span>Rp{{ number_format($total, 0, ',', '.') }}</span></div>
        </article>
        <article class="staff-card" style="margin-top: 20px">
            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf
                <div class="field">
                    <label for="shipping_address">Alamat pengiriman lengkap</label>
                    <textarea class="shop-address" id="shipping_address" name="shipping_address" minlength="10" maxlength="1500" required>{{ old('shipping_address') }}</textarea>
                </div>
                <p class="staff-description">Pesanan akan dibuat dengan status <strong>belum dibayar</strong>. Pembayaran berikutnya hanya simulasi, bukan transaksi uang sungguhan.</p>
                <button class="button" type="submit">Buat pesanan</button>
            </form>
        </article>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Kelola Produk — Admin HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">Kelola produk</h1>
        <nav class="staff-nav" aria-label="Menu admin">
            <a class="button button-light" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="button" href="{{ route('admin.products.create') }}">Tambah produk</a>
        </nav>
        <form class="panel-filter" method="GET" action="{{ route('admin.products') }}">
            <div class="field"><label for="admin-product-q">Cari nama atau SKU</label><input id="admin-product-q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Contoh: sepatu, HT-SEP-001"></div>
            <div class="field"><label for="admin-product-stock">Ketersediaan stok</label><select id="admin-product-stock" name="stock"><option value="">Semua produk</option><option value="available" @selected(($filters['stock'] ?? '') === 'available')>Ada stok</option><option value="low" @selected(($filters['stock'] ?? '') === 'low')>Stok menipis (1–5)</option><option value="out" @selected(($filters['stock'] ?? '') === 'out')>Habis</option></select></div>
            <button class="button" type="submit">Cari & filter</button>
            @if (!empty($filters['q']) || !empty($filters['stock'])) <a class="text-link" href="{{ route('admin.products') }}">Reset</a> @endif
        </form>
        @if (session('status')) <div class="form-success staff-message" role="status">{{ session('status') }}</div> @endif
        @if ($errors->any()) <div class="form-error staff-message" role="alert">{{ $errors->first() }}</div> @endif
        <div class="staff-table-wrap">
            <table class="staff-table">
                <thead><tr><th>Gambar</th><th>Nama</th><th>SKU</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                @if ($product->image_path)
                                    <img class="product-thumb" src="{{ asset('storage/'.$product->image_path) }}" alt="Gambar {{ $product->name }}">
                                @else
                                    <span class="product-thumb product-image-placeholder">Belum ada</span>
                                @endif
                            </td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->sku }}</td>
                            <td>Rp{{ number_format((float) $product->price, 0, ',', '.') }}</td>
                            <td>{{ number_format($product->stock, 0, ',', '.') }}</td>
                            <td>
                                <div class="staff-nav">
                                    <a class="button button-light" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.products.delete', $product) }}" onsubmit="return confirm('Hapus produk ini? Riwayat transaksi tetap disimpan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $products->links() }}
    </section>
@endsection

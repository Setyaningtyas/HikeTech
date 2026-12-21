@extends('layouts.app')

@section('title', 'Kelola Produk — HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">Produk & stok</h1>
        <p class="staff-description">Tambahkan produk baru atau tambah stok produk yang sudah ada.</p>
        <nav class="staff-nav" aria-label="Navigasi panel karyawan">
            <a class="button button-light" href="{{ route('staff.home') }}">Dashboard karyawan</a>
            <a class="button button-light" href="{{ route('staff.customers.index') }}">Pelanggan</a>
        </nav>
        <form class="panel-filter" method="GET" action="{{ route('staff.products') }}">
            <div class="field"><label for="staff-product-q">Cari nama atau SKU</label><input id="staff-product-q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Nama produk atau SKU"></div>
            <div class="field"><label for="staff-product-stock">Ketersediaan stok</label><select id="staff-product-stock" name="stock"><option value="">Semua produk</option><option value="available" @selected(($filters['stock'] ?? '') === 'available')>Ada stok</option><option value="low" @selected(($filters['stock'] ?? '') === 'low')>Stok menipis (1–5)</option><option value="out" @selected(($filters['stock'] ?? '') === 'out')>Habis</option></select></div>
            <button class="button" type="submit">Cari & filter</button>
            @if (!empty($filters['q']) || !empty($filters['stock'])) <a class="text-link" href="{{ route('staff.products') }}">Reset</a> @endif
        </form>

        @if (session('status'))
            <div class="form-success staff-message" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="form-error staff-message" role="alert">{{ $errors->first() }}</div>
        @endif

        <article class="staff-card">
            <h2>Tambah produk</h2>
            <form method="POST" enctype="multipart/form-data" action="{{ route('staff.products.store') }}" class="staff-form">
                @csrf
                <div class="field">
                    <label for="name">Nama produk</label>
                    <input id="name" name="name" value="{{ old('name') }}" minlength="2" maxlength="150" required>
                </div>
                <div class="field">
                    <label>SKU</label>
                    <p class="staff-description">SKU dibuat otomatis berdasarkan nama produk saat disimpan.</p>
                </div>
                <div class="field">
                    <label for="price">Harga (Rp)</label>
                    <input id="price" name="price" type="number" value="{{ old('price', '0') }}" min="0" max="99999999.99" step="0.01" required>
                </div>
                <div class="field">
                    <label for="stock">Stok awal</label>
                    <input id="stock" name="stock" type="number" value="{{ old('stock', '0') }}" min="0" max="1000000000" step="1" required>
                </div>
                <div class="field field-full">
                    <label for="image">Gambar produk (JPG, PNG, atau WebP; maksimal 2 MB)</label>
                    <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    @error('image') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <button class="button field-full" type="submit">Simpan produk</button>
            </form>
        </article>

        <div class="staff-table-wrap">
            <table class="staff-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Gambar</th>
                        <th>SKU</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Tambah stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>
                                @if ($product->image_path)
                                    <img class="product-thumb" src="{{ asset('storage/'.$product->image_path) }}" alt="Gambar {{ $product->name }}">
                                @else
                                    <span class="product-thumb product-image-placeholder">Belum ada</span>
                                @endif
                            </td>
                            <td>{{ $product->sku }}</td>
                            <td>Rp{{ number_format((float) $product->price, 0, ',', '.') }}</td>
                            <td>{{ number_format($product->stock, 0, ',', '.') }}</td>
                            <td>
                                <form method="POST" action="{{ route('staff.products.restock', $product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input aria-label="Jumlah penambahan stok untuk {{ $product->name }}" name="quantity" type="number" min="1" max="1000000" step="1" required>
                                    <button class="button" type="submit">Tambah</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada produk. Tambahkan produk melalui formulir di atas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $products->links() }}
    </section>
@endsection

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

        @if (session('status'))
            <div class="form-success staff-message" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="form-error staff-message" role="alert">{{ $errors->first() }}</div>
        @endif

        <article class="staff-card">
            <h2>Tambah produk</h2>
            <form method="POST" action="{{ route('staff.products.store') }}" class="staff-form">
                @csrf
                <div class="field">
                    <label for="name">Nama produk</label>
                    <input id="name" name="name" value="{{ old('name') }}" minlength="2" maxlength="150" required>
                </div>
                <div class="field">
                    <label for="sku">Kode SKU</label>
                    <input id="sku" name="sku" value="{{ old('sku') }}" maxlength="64" required>
                </div>
                <div class="field">
                    <label for="price">Harga (Rp)</label>
                    <input id="price" name="price" type="number" value="{{ old('price', '0') }}" min="0" max="99999999.99" step="0.01" required>
                </div>
                <div class="field">
                    <label for="stock">Stok awal</label>
                    <input id="stock" name="stock" type="number" value="{{ old('stock', '0') }}" min="0" max="1000000000" step="1" required>
                </div>
                <button class="button field-full" type="submit">Simpan produk</button>
            </form>
        </article>

        <div class="staff-table-wrap">
            <table class="staff-table">
                <thead>
                    <tr>
                        <th>Produk</th>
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
                        <tr><td colspan="5">Belum ada produk. Tambahkan produk melalui formulir di atas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $products->links() }}
    </section>
@endsection

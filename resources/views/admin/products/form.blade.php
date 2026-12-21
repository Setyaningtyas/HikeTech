@extends('layouts.app')

@section('title', $product->exists ? 'Edit Produk — Admin HikeTech' : 'Tambah Produk — Admin HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">{{ $product->exists ? 'Edit produk' : 'Tambah produk' }}</h1>
        <nav class="staff-nav"><a class="button button-light" href="{{ route('admin.products') }}">Kembali ke produk</a></nav>
        @if ($errors->any()) <div class="form-error staff-message" role="alert">{{ $errors->first() }}</div> @endif
        <article class="staff-card">
            <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="staff-form">
                @csrf
                @if ($product->exists) @method('PUT') @endif
                <div class="field">
                    <label for="name">Nama produk</label>
                    <input id="name" name="name" value="{{ old('name', $product->name) }}" minlength="2" maxlength="150" required>
                </div>
                <div class="field">
                    <label>SKU</label>
                    @if ($product->exists)
                        <input value="{{ $product->sku }}" readonly aria-readonly="true">
                    @else
                        <p class="staff-description">SKU dibuat otomatis berdasarkan nama produk saat disimpan.</p>
                    @endif
                </div>
                <div class="field">
                    <label for="price">Harga (Rp)</label>
                    <input id="price" name="price" type="number" value="{{ old('price', $product->price ?? '0') }}" min="0" max="99999999.99" step="0.01" required>
                </div>
                <div class="field">
                    <label for="stock">Stok</label>
                    <input id="stock" name="stock" type="number" value="{{ old('stock', $product->stock ?? '0') }}" min="0" max="1000000000" step="1" required>
                </div>
                <div class="field field-full">
                    <label for="image">Gambar produk (JPG, PNG, atau WebP; maksimal 2 MB)</label>
                    <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    @error('image') <p class="field-error">{{ $message }}</p> @enderror
                    @if ($product->image_path)
                        <img class="product-thumb" src="{{ asset('storage/'.$product->image_path) }}" alt="Gambar {{ $product->name }}">
                    @endif
                </div>
                <button class="button field-full" type="submit">Simpan produk</button>
            </form>
        </article>
    </section>
@endsection

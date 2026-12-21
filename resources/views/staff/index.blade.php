@extends('layouts.app')

@section('title', 'Panel Karyawan — HikeTech')

@section('content')
    <section class="staff-area">
        <span class="eyebrow">HIKETECH · OPERASIONAL</span>
        <h1 class="staff-heading">Dashboard karyawan</h1>
        <p class="staff-description">Kelola persediaan dan bantu pelanggan menemukan perlengkapan yang tepat.</p>
        <nav class="staff-nav" aria-label="Menu karyawan">
            <a class="button" href="{{ route('staff.products') }}">Kelola produk & stok</a>
            <a class="button button-light" href="{{ route('staff.customers.index') }}">Profil pelanggan & blacklist</a>
            <a class="button button-light" href="{{ route('staff.profile.edit') }}">Profil saya</a>
        </nav>
        <div class="staff-grid">
            <article class="staff-card">
                <h2>Produk</h2>
                <p class="staff-stat"><strong>{{ $productCount }}</strong><br>produk dalam katalog</p>
            </article>
            <article class="staff-card">
                <h2>Pelanggan</h2>
                <p class="staff-stat"><strong>{{ $customerCount }}</strong><br>akun pelanggan</p>
            </article>
            <article class="staff-card">
                <h2>Blacklist</h2>
                <p class="staff-stat"><strong>{{ $blockedCount }}</strong><br>akun diblokir</p>
            </article>
            <a class="staff-card metric-link" href="{{ route('staff.products', ['stock' => 'low']) }}">
                <h2>Stok menipis</h2>
                <p class="staff-stat"><strong>{{ $lowStockCount }}</strong><br>produk tersisa 1–5</p>
            </a>
            <a class="staff-card metric-link" href="{{ route('staff.products', ['stock' => 'out']) }}">
                <h2>Stok habis</h2>
                <p class="staff-stat"><strong>{{ $outOfStockCount }}</strong><br>perlu di-restock</p>
            </a>
        </div>
    </section>
@endsection

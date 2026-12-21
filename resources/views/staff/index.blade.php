@extends('layouts.app')

@section('title', 'Panel Karyawan — HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">Dashboard karyawan</h1>
        <p class="staff-description">Kelola persediaan dan bantu menjaga pengalaman pelanggan HikeTech.</p>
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
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Dashboard Admin — HikeTech')

@section('content')
    <section class="staff-area">
        <header class="admin-welcome">
            <div><span class="eyebrow">HIKETECH · RINGKASAN TOKO</span><h1 class="staff-heading">Dashboard admin</h1><p class="staff-description">Pantau transaksi dan kelola operasional tokomu.</p></div>
            <div class="admin-welcome-actions"><a class="button" href="{{ route('admin.products.create') }}">Tambah produk <span aria-hidden="true">+</span></a><a class="button button-light" href="{{ route('admin.orders') }}">Kelola pesanan</a></div>
        </header>
        <nav class="staff-nav admin-secondary-nav" aria-label="Menu admin">
            <a class="button button-light" href="{{ route('admin.products') }}">Produk</a>
            <a class="button button-light" href="{{ route('admin.customers') }}">Pelanggan</a>
            <a class="button button-light" href="{{ route('admin.employees') }}">Karyawan</a>
        </nav>

        <form class="dashboard-filter" method="GET" action="{{ route('admin.dashboard') }}">
            <div class="field">
                <label for="from">Dari tanggal</label>
                <input id="from" name="from" type="date" value="{{ $from }}" required>
            </div>
            <div class="field">
                <label for="to">Sampai tanggal</label>
                <input id="to" name="to" type="date" value="{{ $to }}" required>
            </div>
            <button class="button" type="submit">Filter laporan</button>
            <a class="button button-light" href="{{ route('admin.dashboard') }}">Bulan ini</a>
        </form>

        <div class="staff-grid">
            <article class="staff-card"><h2>Pesanan</h2><p class="staff-stat"><strong>{{ $orderCount }}</strong><br>pesanan pada rentang tanggal</p></article>
            <article class="staff-card"><h2>Pendapatan dibayar</h2><p class="staff-stat"><strong>Rp{{ number_format((float) $revenue, 0, ',', '.') }}</strong><br>{{ $paidCount }} pesanan dibayar</p></article>
            <article class="staff-card"><h2>Belum dibayar</h2><p class="staff-stat"><strong>{{ $unpaidCount }}</strong><br>pesanan menunggu pembayaran</p></article>
            <article class="staff-card"><h2>Pelanggan</h2><p class="staff-stat"><strong>{{ $customerCount }}</strong><br>akun pelanggan</p></article>
            <article class="staff-card"><h2>Karyawan</h2><p class="staff-stat"><strong>{{ $employeeCount }}</strong><br>akun karyawan</p></article>
            <article class="staff-card"><h2>Produk</h2><p class="staff-stat"><strong>{{ $productCount }}</strong><br>produk dalam katalog</p></article>
            <a class="staff-card metric-link" href="{{ route('admin.products', ['stock' => 'low']) }}"><h2>Stok menipis</h2><p class="staff-stat"><strong>{{ $lowStockCount }}</strong><br>produk tersisa 1–5</p></a>
            <a class="staff-card metric-link" href="{{ route('admin.products', ['stock' => 'out']) }}"><h2>Stok habis</h2><p class="staff-stat"><strong>{{ $outOfStockCount }}</strong><br>perlu ditambahkan</p></a>
        </div>

        <h2>Pesanan terbaru · {{ $from }} – {{ $to }}</h2>
        <div class="staff-table-wrap">
            <table class="staff-table">
                <thead><tr><th>Nomor</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Pembayaran</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><a class="text-link" href="{{ route('admin.orders', ['from' => $from, 'to' => $to]) }}">{{ $order->order_number }}</a></td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td>Rp{{ number_format((float) $order->total, 0, ',', '.') }}</td>
                            <td><span class="status-pill status-pill-{{ $order->payment_status === 'dibayar' ? 'paid' : 'unpaid' }}">{{ str_replace('_', ' ', $order->payment_status) }}</span></td>
                            <td><span class="status-pill status-pill-{{ $order->status }}">{{ str_replace('_', ' ', $order->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada pesanan pada rentang tanggal ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Kelola Pesanan — Admin HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">Kelola pesanan</h1>
        <p class="staff-description">Pesanan baru otomatis berstatus belum dibayar. Pembayaran simulasi dan status pemenuhan dapat dikelola di sini.</p>
        <nav class="staff-nav"><a class="button button-light" href="{{ route('admin.dashboard') }}">Dashboard</a></nav>
        @if (session('status')) <div class="form-success staff-message" role="status">{{ session('status') }}</div> @endif
        @if ($errors->any()) <div class="form-error staff-message" role="alert">{{ $errors->first() }}</div> @endif

        <form class="dashboard-filter" method="GET" action="{{ route('admin.orders') }}">
            <div class="field"><label for="order-query">Cari pesanan/pelanggan</label><input id="order-query" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Nomor pesanan, nama, atau email"></div>
            <div class="field"><label for="from">Dari tanggal</label><input id="from" name="from" type="date" value="{{ $filters['from'] ?? '' }}"></div>
            <div class="field"><label for="to">Sampai tanggal</label><input id="to" name="to" type="date" value="{{ $filters['to'] ?? '' }}"></div>
            <div class="field">
                <label for="payment_status">Pembayaran</label>
                <select id="payment_status" name="payment_status">
                    <option value="">Semua</option>
                    <option value="belum_dibayar" @selected(($filters['payment_status'] ?? '') === 'belum_dibayar')>Belum dibayar</option>
                    <option value="dibayar" @selected(($filters['payment_status'] ?? '') === 'dibayar')>Dibayar</option>
                </select>
            </div>
            <div class="field">
                <label for="status">Status pesanan</label>
                <select id="status" name="status">
                    <option value="">Semua</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                    @endforeach
                </select>
            </div>
            <button class="button" type="submit">Filter</button>
            <a class="button button-light" href="{{ route('admin.orders') }}">Hapus filter</a>
        </form>

        <div class="staff-table-wrap">
            <table class="staff-table">
                <thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status saat ini</th><th>Perbarui status</th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong><br><small>{{ $order->items->count() }} jenis produk</small></td>
                            <td>{{ $order->user->name }}<br><small>{{ $order->user->email }}</small></td>
                            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td>Rp{{ number_format((float) $order->total, 0, ',', '.') }}</td>
                            <td><span class="status-pill status-pill-{{ $order->payment_status === 'dibayar' ? 'paid' : 'unpaid' }}">{{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}</span><br><span class="status-pill status-pill-{{ $order->status }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="staff-form">
                                    @csrf
                                    @method('PUT')
                                    <div class="field">
                                        <label for="payment-{{ $order->id }}">Pembayaran</label>
                                        <select id="payment-{{ $order->id }}" name="payment_status">
                                            <option value="belum_dibayar" @selected($order->payment_status === 'belum_dibayar')>Belum dibayar</option>
                                            <option value="dibayar" @selected($order->payment_status === 'dibayar')>Dibayar</option>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label for="status-{{ $order->id }}">Pesanan</label>
                                        <select id="status-{{ $order->id }}" name="status">
                                            @foreach ($statuses as $status)
                                                <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button class="button" type="submit">Simpan</button>
                                </form>
                            </td>
                        </tr>
                        <tr><td colspan="6"><details><summary>Lihat rincian barang & alamat</summary>
                            <ul>@foreach ($order->items as $item)<li>{{ $item->product_name }} ({{ $item->product_sku }}) × {{ $item->quantity }} — Rp{{ number_format((float) $item->line_total, 0, ',', '.') }}</li>@endforeach</ul>
                            <p><strong>Alamat:</strong> {{ $order->shipping_address }}</p>
                        </details></td></tr>
                    @empty
                        <tr><td colspan="6">Belum ada pesanan sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $orders->withQueryString()->links() }}
    </section>
@endsection

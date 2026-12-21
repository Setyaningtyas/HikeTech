@extends('layouts.app')

@section('title', 'Riwayat Transaksi — HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">Riwayat transaksi</h1>
        <p class="staff-description">Cari pesanan dan pantau status pembayarannya.</p>
        <form class="panel-filter" method="GET" action="{{ route('orders.index') }}">
            <div class="field"><label for="order-search">Nomor pesanan</label><input id="order-search" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Contoh: HT-2026"></div>
            <div class="field"><label for="order-status">Status pesanan</label><select id="order-status" name="status"><option value="">Semua status</option>@foreach ([\App\Models\Order::STATUS_UNPAID, \App\Models\Order::STATUS_PROCESSING, \App\Models\Order::STATUS_SHIPPED, \App\Models\Order::STATUS_COMPLETED, \App\Models\Order::STATUS_CANCELLED] as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>@endforeach</select></div>
            <button class="button" type="submit">Cari pesanan</button>
            @if (!empty($filters['q']) || !empty($filters['status'])) <a class="text-link" href="{{ route('orders.index') }}">Reset</a> @endif
        </form>
        <div class="staff-table-wrap">
            <table class="staff-table">
                <thead><tr><th>Nomor pesanan</th><th>Tanggal</th><th>Total</th><th>Pembayaran</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td>Rp{{ number_format((float) $order->total, 0, ',', '.') }}</td>
                            <td><span class="status-pill status-pill-{{ $order->payment_status === 'dibayar' ? 'paid' : 'unpaid' }}">{{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}</span></td>
                            <td><span class="status-pill status-pill-{{ $order->status }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span></td>
                            <td><a class="text-link" href="{{ route('orders.show', $order) }}">Rincian</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada transaksi. <a class="text-link" href="{{ route('products') }}">Lihat produk</a>.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $orders->links() }}
    </section>
@endsection

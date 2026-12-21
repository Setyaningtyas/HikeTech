@extends('layouts.app')

@section('title', 'Riwayat Transaksi — HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">Riwayat transaksi</h1>
        <div class="staff-table-wrap">
            <table class="staff-table">
                <thead><tr><th>Nomor pesanan</th><th>Tanggal</th><th>Total</th><th>Pembayaran</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td>Rp{{ number_format((float) $order->total, 0, ',', '.') }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $order->status)) }}</td>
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

@extends('layouts.app')

@section('title', 'Pesanan '.$order->order_number.' — HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">Pesanan {{ $order->order_number }}</h1>
        @if (session('status')) <div class="form-success staff-message" role="status">{{ session('status') }}</div> @endif
        @if ($errors->any()) <div class="form-error staff-message" role="alert">{{ $errors->first() }}</div> @endif
        <article class="staff-card">
            <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
            <p><strong>Pembayaran:</strong> <span class="order-status {{ $order->payment_status === 'dibayar' ? 'order-status-paid' : '' }}">{{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}</span></p>
            <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $order->status)) }}</p>
            @if ($order->paid_at)<p><strong>Dibayar pada:</strong> {{ $order->paid_at->format('d M Y H:i') }}</p>@endif
            <p><strong>Alamat:</strong><br>{{ $order->shipping_address }}</p>
        </article>
        <div class="staff-table-wrap">
            <table class="staff-table">
                <thead><tr><th>Produk</th><th>Harga satuan</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}<br><small>{{ $item->product_sku }}</small></td>
                            <td>Rp{{ number_format((float) $item->unit_price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp{{ number_format((float) $item->line_total, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="shop-total"><span>Total pesanan</span><span>Rp{{ number_format((float) $order->total, 0, ',', '.') }}</span></div>
        @if ($order->payment_status === 'belum_dibayar' && $order->status !== 'dibatalkan')
            <form method="POST" action="{{ route('orders.pay', $order) }}" onsubmit="return confirm('Ini simulasi pembayaran dan tidak akan menagih uang. Lanjutkan?');">
                @csrf
                <button class="button" type="submit">Bayar simulasi</button>
            </form>
        @elseif ($order->payment_status === 'dibayar')
            <p class="form-success">Pembayaran simulasi telah dikonfirmasi. Tidak ada uang sungguhan yang diproses.</p>
        @endif
        <p class="form-switch"><a class="text-link" href="{{ route('orders.index') }}">Kembali ke riwayat transaksi</a></p>
    </section>
@endsection

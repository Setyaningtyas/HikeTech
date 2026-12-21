@extends('layouts.app')

@section('title', 'Pelanggan — HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">Pelanggan</h1>
        <p class="staff-description">Periksa profil pelanggan dan kelola blacklist jika diperlukan.</p>
        <nav class="staff-nav" aria-label="Navigasi panel karyawan">
            <a class="button button-light" href="{{ route('staff.home') }}">Dashboard karyawan</a>
            <a class="button button-light" href="{{ route('staff.products') }}">Produk & stok</a>
        </nav>
        <div class="staff-table-wrap">
            <table class="staff-table">
                <thead>
                    <tr><th>Nama</th><th>Email</th><th>Bergabung</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->created_at?->format('d M Y') }}</td>
                            <td>
                                @if ($customer->is_blocked)
                                    <span class="staff-status staff-status-blocked">Diblokir</span>
                                @else
                                    <span class="staff-status">Aktif</span>
                                @endif
                            </td>
                            <td><a class="text-link" href="{{ route('staff.customers.show', $customer) }}">Lihat profil</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada pelanggan terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $customers->links() }}
    </section>
@endsection

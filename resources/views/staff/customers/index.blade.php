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
        <form class="panel-filter" method="GET" action="{{ route('staff.customers.index') }}">
            <div class="field"><label for="staff-customer-q">Cari nama atau email</label><input id="staff-customer-q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Nama atau alamat email"></div>
            <div class="field"><label for="account-status">Status akun</label><select id="account-status" name="account_status"><option value="">Semua status</option><option value="active" @selected(($filters['account_status'] ?? '') === 'active')>Aktif</option><option value="blocked" @selected(($filters['account_status'] ?? '') === 'blocked')>Diblokir</option></select></div>
            <button class="button" type="submit">Cari & filter</button>
            @if (!empty($filters['q']) || !empty($filters['account_status'])) <a class="text-link" href="{{ route('staff.customers.index') }}">Reset</a> @endif
        </form>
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
                                    <span class="status-pill status-pill-blocked">Diblokir</span>
                                @else
                                    <span class="status-pill status-pill-paid">Aktif</span>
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

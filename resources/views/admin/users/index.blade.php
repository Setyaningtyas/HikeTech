@extends('layouts.app')

@section('title', 'Kelola '.$accountType.' — Admin HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">Kelola {{ $accountType }}</h1>
        <nav class="staff-nav" aria-label="Menu admin">
            <a class="button button-light" href="{{ route('admin.dashboard') }}">Dashboard</a>
            @if ($accountType === 'karyawan')
                <a class="button" href="{{ route('admin.employees.create') }}">Tambah karyawan</a>
            @else
                <a class="button button-light" href="{{ route('admin.employees') }}">Kelola karyawan</a>
            @endif
        </nav>
        <form class="panel-filter panel-filter-search" method="GET" action="{{ $accountType === 'karyawan' ? route('admin.employees') : route('admin.customers') }}">
            <div class="field"><label for="account-search">Cari nama atau email {{ $accountType }}</label><input id="account-search" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Nama atau alamat email"></div>
            <button class="button" type="submit">Cari akun</button>
            @if (!empty($filters['q'])) <a class="text-link" href="{{ $accountType === 'karyawan' ? route('admin.employees') : route('admin.customers') }}">Reset</a> @endif
        </form>
        @if (session('status')) <div class="form-success staff-message" role="status">{{ session('status') }}</div> @endif
        @if ($errors->any()) <div class="form-error staff-message" role="alert">{{ $errors->first() }}</div> @endif
        <div class="staff-table-wrap">
            <table class="staff-table">
                <thead><tr><th>Nama</th><th>Email</th><th>Terdaftar</th><th>Status</th><th>Kelola akun</th></tr></thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at?->format('d M Y') }}</td>
                            <td>
                                @if ($accountType === 'pelanggan' && $user->is_blocked)
                                    <span class="status-pill status-pill-blocked">Blacklist</span>
                                @else
                                    <span class="status-pill status-pill-paid">Aktif</span>
                                @endif
                            </td>
                            <td>
                                @if ($accountType === 'karyawan')
                                    <div class="staff-nav">
                                        <a class="button button-light" href="{{ route('admin.employees.edit', $user) }}">Edit</a>
                                        <form method="POST" action="{{ route('admin.employees.delete', $user) }}" onsubmit="return confirm('Hapus akun karyawan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                @else
                                    <details>
                                        <summary>Edit akun</summary>
                                        <form method="POST" action="{{ route('admin.customers.update', $user) }}" class="staff-form">
                                            @csrf
                                            @method('PUT')
                                            <div class="field"><label for="name-{{ $user->id }}">Nama</label><input id="name-{{ $user->id }}" name="name" value="{{ $user->name }}" minlength="2" maxlength="100" required></div>
                                            <div class="field"><label for="email-{{ $user->id }}">Email</label><input id="email-{{ $user->id }}" name="email" type="email" value="{{ $user->email }}" maxlength="254" required></div>
                                            <button class="button field-full" type="submit">Simpan</button>
                                        </form>
                                        <form method="POST" action="{{ route($user->is_blocked ? 'staff.customers.unblock' : 'staff.customers.block', $user) }}" class="staff-form">
                                            @csrf
                                            @if ($user->is_blocked)
                                                @method('DELETE')
                                                <button class="button field-full" type="submit">Buka blokir</button>
                                            @else
                                                <div class="field field-full"><label for="reason-{{ $user->id }}">Alasan blacklist</label><input id="reason-{{ $user->id }}" name="block_reason" minlength="3" maxlength="500" required></div>
                                                <button class="button field-full" type="submit">Blacklist pelanggan</button>
                                            @endif
                                        </form>
                                        <form method="POST" action="{{ route('admin.customers.delete', $user) }}" onsubmit="return confirm('Hapus akun pelanggan ini? Akun dengan riwayat pesanan tidak dapat dihapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="link-button" type="submit">Hapus akun pelanggan</button>
                                        </form>
                                    </details>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada akun {{ $accountType }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </section>
@endsection

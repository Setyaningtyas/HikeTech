@extends('layouts.app')

@section('title', 'Profil Pelanggan — HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">Profil pelanggan</h1>
        <p class="staff-description">Informasi akun pelanggan dan status blacklist.</p>
        <nav class="staff-nav" aria-label="Navigasi pelanggan">
            <a class="button button-light" href="{{ route('staff.customers.index') }}">Kembali ke pelanggan</a>
        </nav>

        @if (session('status'))
            <div class="form-success staff-message" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="form-error staff-message" role="alert">{{ $errors->first() }}</div>
        @endif

        <article class="staff-card">
            <h2>{{ $customer->name }}</h2>
            <p><strong>Email:</strong> {{ $customer->email }}</p>
            <p><strong>Bergabung:</strong> {{ $customer->created_at?->format('d M Y, H:i') }}</p>
            <p>
                <strong>Status:</strong>
                @if ($customer->is_blocked)
                    <span class="staff-status staff-status-blocked">Diblokir</span>
                @else
                    <span class="staff-status">Aktif</span>
                @endif
            </p>
            @if ($customer->is_blocked)
                <p><strong>Alasan blacklist:</strong> {{ $customer->block_reason ?: 'Tidak dicantumkan' }}</p>
                <form method="POST" action="{{ route('staff.customers.unblock', $customer) }}">
                    @csrf
                    @method('DELETE')
                    <button class="button" type="submit">Buka blokir pelanggan</button>
                </form>
            @else
                <form method="POST" action="{{ route('staff.customers.block', $customer) }}">
                    @csrf
                    <div class="field">
                        <label for="block_reason">Alasan blacklist</label>
                        <textarea id="block_reason" name="block_reason" minlength="3" maxlength="500" required>{{ old('block_reason') }}</textarea>
                    </div>
                    <button class="button" type="submit">Blacklist pelanggan</button>
                </form>
            @endif
        </article>
    </section>
@endsection

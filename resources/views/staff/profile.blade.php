@extends('layouts.app')

@section('title', 'Profil Karyawan — HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">Profil saya</h1>
        <p class="staff-description">Halaman ini hanya dapat dibuka oleh karyawan dan admin yang sudah masuk.</p>
        <nav class="staff-nav" aria-label="Navigasi profil karyawan">
            <a class="button button-light" href="{{ route('staff.home') }}">Panel karyawan</a>
        </nav>

        @if (session('status'))
            <div class="form-success staff-message" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="form-error staff-message" role="alert">{{ $errors->first() }}</div>
        @endif

        <article class="staff-card">
            <form method="POST" action="{{ route('staff.profile.update') }}" class="staff-form">
                @csrf
                @method('PUT')
                <div class="field">
                    <label for="name">Nama</label>
                    <input id="name" name="name" value="{{ old('name', $employee->name) }}" minlength="2" maxlength="100" required>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $employee->email) }}" maxlength="254" required>
                </div>
                <div class="field field-full">
                    <label for="password">Kata sandi baru (kosongkan jika tidak diubah)</label>
                    <div class="password-control">
                        <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="64">
                        @include('components.password-toggle', ['target' => 'password'])
                    </div>
                </div>
                <div class="field field-full">
                    <label for="password_confirmation">Konfirmasi kata sandi baru</label>
                    <div class="password-control">
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" maxlength="64">
                        @include('components.password-toggle', ['target' => 'password_confirmation'])
                    </div>
                </div>
                <button class="button field-full" type="submit">Simpan profil</button>
            </form>
        </article>
    </section>
@endsection

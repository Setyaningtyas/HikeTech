@extends('layouts.app')

@section('title', 'Masuk — HikeTech')

@section('content')
    <section class="auth-page">
        <div class="auth-story">
            <div>
                <span class="story-tag">Jelajah lebih jauh</span>
                <h1>Petualanganmu dimulai di sini.</h1>
                <p>Masuk ke akun HikeTech untuk membeli dan menemukan perlengkapan mendakimu.</p>
            </div>
            <span class="story-foot">Cari perlengkapan lengkap dan mulai perjalanan gokilmu!.</span>
        </div>
        <div class="auth-form">
            <h2>Selamat datang kembali</h2>
            <p class="form-intro">Masuk menggunakan email dan kata sandi akunmu.</p>

            @if ($errors->any())
                <div class="form-error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="254" required autofocus>
                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="password">Kata sandi</label>
                    <div class="password-control">
                        <input id="password" name="password" type="password" autocomplete="current-password" maxlength="64" required>
                        @include('components.password-toggle', ['target' => 'password'])
                    </div>
                    @error('password') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <a class="text-link forgot-link" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                @if (session('status'))
                    <div class="form-success" role="status">{{ session('status') }}</div>
                @endif
                <button class="button" type="submit">Masuk</button>
            </form>
            <p class="form-switch">Belum punya akun? <a class="text-link" href="{{ route('register') }}">Daftar sekarang</a></p>
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — HikeTech')

@section('content')
    <section class="auth-page">
        <div class="auth-story">
            <div>
                <span class="story-tag">Akses akunmu</span>
                <h1>Kembali ke petualanganmu.</h1>
                <p>Masukkan email akun untuk membuat tautan reset kata sandi.</p>
            </div>
            <span class="story-foot">Tautan reset simulasi berlaku selama 30 menit.</span>
        </div>
        <div class="auth-form">
            <h2>Lupa kata sandi?</h2>
            <p class="form-intro">Kami akan menampilkan simulasi email berisi tautan reset setelah email dimasukkan.</p>

            @if ($errors->any())
                <div class="form-error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="field">
                    <label for="email">Email akun</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="254" required autofocus>
                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <button class="button" type="submit">Buat tautan reset</button>
            </form>

            @if (session('password_reset_simulation'))
                <div class="form-success" role="status">
                    <strong>Simulasi email untuk {{ session('password_reset_simulation.email') }}</strong>
                    <p>Email belum benar-benar dikirim. Buka tautan simulasi ini untuk mengganti kata sandi:</p>
                    <a class="text-link" href="{{ session('password_reset_simulation.url') }}">Reset kata sandi</a>
                </div>
            @endif

            <p class="form-switch"><a class="text-link" href="{{ route('login') }}">Kembali ke masuk</a></p>
        </div>
    </section>
@endsection

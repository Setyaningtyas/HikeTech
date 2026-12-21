@extends('layouts.app')

@section('title', 'Buat Akun — HikeTech')

@section('content')
    <section class="auth-page">
        <div class="auth-story">
            <div>
                <span class="story-tag">Mulai perjalananmu</span>
                <h1>Gabung HikeTech hari ini, Petualangan seru siap menanti!</h1>
                <p>Buat akun HikeTech dan bersiap untuk petualangan berikutnya.</p>
            </div>
            <span class="story-foot">Temukan perlengkapan untuk setiap jalur.</span>
        </div>
        <div class="auth-form">
            <h2>Buat akun</h2>
            <p class="form-intro">Daftar dengan mengisi informasi berikut.</p>

            @if ($errors->any())
                <div class="form-error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="field">
                    <label for="name">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" minlength="2" maxlength="100" required autofocus>
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="254" required>
                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="password">Kata sandi</label>
                    <div class="password-control">
                        <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="64" required>
                        @include('components.password-toggle', ['target' => 'password'])
                    </div>
                    @error('password') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="password_confirmation">Ulangi kata sandi</label>
                    <div class="password-control">
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" maxlength="64" required>
                        @include('components.password-toggle', ['target' => 'password_confirmation'])
                    </div>
                </div>
                <button class="button" type="submit">Buat akun</button>
            </form>
            <p class="form-switch">Sudah punya akun? <a class="text-link" href="{{ route('login') }}">Masuk</a></p>
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Atur Kata Sandi Baru — HikeTech')

@section('content')
    <section class="auth-page">
        <div class="auth-story">
            <div>
                <span class="story-tag">Hanya selangkah lagi</span>
                <h1>Buat kata sandi baru.</h1>
                <p>Gunakan kata sandi yang kuat agar akunmu tetap terlindungi.</p>
            </div>
            <span class="story-foot">Tautan reset berlaku selama 30 menit dan hanya dapat digunakan sekali.</span>
        </div>
        <div class="auth-form">
            @if ($linkIsValid)
                <h2>Atur kata sandi</h2>
                <p class="form-intro">Masukkan kata sandi baru untuk {{ $email }}.</p>

                @if ($errors->any())
                    <div class="form-error" role="alert">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('password.reset.store', ['token' => $token]) }}">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">
                    <div class="field">
                        <label for="password">Kata sandi baru</label>
                        <div class="password-control">
                            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="64" required autofocus>
                            @include('components.password-toggle', ['target' => 'password'])
                        </div>
                        @error('password') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="password_confirmation">Ulangi kata sandi baru</label>
                        <div class="password-control">
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" maxlength="64" required>
                            @include('components.password-toggle', ['target' => 'password_confirmation'])
                        </div>
                    </div>
                    <button class="button" type="submit">Simpan kata sandi</button>
                </form>
            @else
                <h2>Tautan tidak berlaku</h2>
                <p class="form-intro">Tautan reset tidak valid atau sudah kedaluwarsa. Minta tautan baru untuk melanjutkan.</p>
                <a class="button" href="{{ route('password.request') }}">Minta tautan baru</a>
            @endif
        </div>
    </section>
@endsection

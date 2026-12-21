@extends('layouts.app')

@section('title', 'HikeTech — Teman Jelajahmu')

@section('content')
    <section class="home-hero">
        <div class="hero-copy">
            @if ($user)
                <span class="story-tag">Senang bertemu lagi, {{ $user->name }}</span>
                <h1>Siap menjelajah lebih jauh?</h1>
                <p>Akunmu sudah siap. Temukan perlengkapan yang menemani langkah berikutnya.</p>
            @else
                <span class="story-tag">Teman untuk setiap langkah</span>
                <h1>Petualangan hebat dimulai dari persiapan.</h1>
                <p>Temukan perlengkapan untuk perjalananmu berikutnya. Buat akun HikeTech dan mulai jelajahi pilihanmu.</p>
            @endif
            @unless ($user)
                <a class="button" href="{{ route('register') }}">Buat akun HikeTech</a>
            @endunless
        </div>
    </section>
    @if ($user)
        <p class="welcome-note">Masuk sebagai {{ $user->email }}.</p>
    @endif
@endsection

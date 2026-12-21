@extends('layouts.app')

@section('title', $employee->exists ? 'Edit Karyawan — Admin HikeTech' : 'Tambah Karyawan — Admin HikeTech')

@section('content')
    <section class="staff-area">
        <h1 class="staff-heading">{{ $employee->exists ? 'Edit akun karyawan' : 'Tambah karyawan' }}</h1>
        <nav class="staff-nav"><a class="button button-light" href="{{ route('admin.employees') }}">Kembali ke karyawan</a></nav>
        @if ($errors->any()) <div class="form-error staff-message" role="alert">{{ $errors->first() }}</div> @endif
        <article class="staff-card">
            <form method="POST" action="{{ $employee->exists ? route('admin.employees.update', $employee) : route('admin.employees.store') }}" class="staff-form">
                @csrf
                @if ($employee->exists) @method('PUT') @endif
                <div class="field"><label for="name">Nama</label><input id="name" name="name" value="{{ old('name', $employee->name) }}" minlength="2" maxlength="100" required></div>
                <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email', $employee->email) }}" maxlength="254" required></div>
                <div class="field field-full">
                    <label for="password">{{ $employee->exists ? 'Kata sandi baru (opsional)' : 'Kata sandi' }}</label>
                    <div class="password-control"><input id="password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="64" {{ $employee->exists ? '' : 'required' }}>@include('components.password-toggle', ['target' => 'password'])</div>
                </div>
                <div class="field field-full">
                    <label for="password_confirmation">Konfirmasi kata sandi</label>
                    <div class="password-control"><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" maxlength="64" {{ $employee->exists ? '' : 'required' }}>@include('components.password-toggle', ['target' => 'password_confirmation'])</div>
                </div>
                <button class="button field-full" type="submit">Simpan akun karyawan</button>
            </form>
        </article>
    </section>
@endsection

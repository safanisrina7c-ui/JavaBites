@extends('layouts.auth')

@section('title', 'Daftar')

@section('auth_content')
    <span class="auth-eyebrow">Gabung bersama kami</span>
    <h2>Buat akun</h2>
    <p class="auth-description">Daftar untuk menjelajahi cerita dan resep kuliner Jawa.</p>

    <form class="auth-form" action="{{ route('register.process') }}" method="POST">
        @csrf
        <div class="auth-field">
            <label for="name">Nama lengkap</label>
            <input id="name" type="text" name="name" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" autocomplete="name" required>
            @error('name')
                <p class="auth-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="auth-field">
            <label for="email">Alamat email</label>
            <input id="email" type="email" name="email" placeholder="nama@email.com" value="{{ old('email') }}" autocomplete="email" required>
            @error('email')
                <p class="auth-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="auth-field">
            <label for="password">Kata sandi</label>
            <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
            @error('password')
                <p class="auth-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="auth-field">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Masukkan ulang kata sandi" autocomplete="new-password" required>
        </div>
        <button class="auth-submit" type="submit">Buat akun <span aria-hidden="true">→</span></button>
    </form>

    <p class="auth-foot">Sudah punya akun? <a href="{{ route('user.login') }}">Masuk di sini</a></p>
    <a class="home-link" href="/">← Kembali ke halaman utama</a>
@endsection

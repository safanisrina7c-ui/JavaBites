@extends('layouts.auth')

@section('title', 'Masuk Admin')

@section('auth_content')
    <span class="auth-eyebrow">Admin Access</span>
    <h2>Masuk ke panel admin</h2>
    <p class="auth-description">Kelola kuliner, resep, daerah, kategori, dan ulasan Javanese Bites.</p>

    @if (session('success'))
        <p class="auth-success">{{ session('success') }}</p>
    @endif

    <form class="auth-form" action="{{ route('login.process') }}" method="POST">
        @csrf
        <div class="auth-field">
            <label for="email">Alamat email</label>
            <input id="email" type="email" name="email" placeholder="nama@email.com" value="{{ old('email') }}" autocomplete="username" required>
            @error('email')
                <p class="auth-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="auth-field">
            <label for="password">Kata sandi</label>
            <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
            @error('password')
                <p class="auth-error">{{ $message }}</p>
            @enderror
        </div>
        <button class="auth-submit" type="submit">Masuk sebagai admin <span aria-hidden="true">→</span></button>
    </form>

    <div class="auth-divider">ATAU</div>

    <a class="google-link" href="{{ route('google.redirect') }}">
        <svg class="google-icon" viewBox="0 0 48 48" aria-hidden="true">
            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.71 7.18l7.72 5.99c4.51-4.18 7.03-10.34 7.03-17.64z"/>
            <path fill="#FBBC05" d="M10.53 28.59A14.4 14.4 0 0 1 9.75 24c0-1.59.27-3.13.76-4.59l-7.98-6.19A23.9 23.9 0 0 0 0 24c0 3.88.93 7.57 2.56 10.78l7.97-6.19z"/>
            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.91-5.81l-7.72-5.99c-2.14 1.45-4.89 2.3-8.19 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
        </svg>
        Lanjutkan dengan Google
    </a>

    <p class="auth-foot">Pengguna Javanese Bites? <a href="{{ route('user.login') }}">Masuk sebagai pengguna</a></p>
    <a class="home-link" href="/">← Kembali ke halaman utama</a>
@endsection

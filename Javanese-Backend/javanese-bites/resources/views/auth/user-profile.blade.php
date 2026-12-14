@extends('layouts.auth')

@section('title', 'Profil Pengguna')

@section('auth_content')
    <span class="auth-eyebrow">Akun pengguna</span>
    <h2>Profil saya</h2>
    <p class="auth-description">Kamu masuk sebagai pengguna Javanese Bites.</p>

    <div class="auth-field">
        <label for="profile-name">Nama pengguna</label>
        <input id="profile-name" type="text" value="{{ $user->name }}" readonly>
    </div>
    <div class="auth-field">
        <label for="profile-email">Alamat email</label>
        <input id="profile-email" type="email" value="{{ $user->email }}" readonly>
    </div>

    <form class="auth-form" action="{{ route('user.logout') }}" method="POST">
        @csrf
        <button class="auth-submit" type="submit">Keluar dari akun</button>
    </form>
    <a class="home-link" href="/beranda.html">← Kembali ke beranda</a>
@endsection

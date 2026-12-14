@extends('layouts.admin')

@section('title', 'Pengaturan Akun')
@section('eyebrow', 'Profil admin')
@section('heading', 'Pengaturan Akun')
@section('description', 'Perbarui nama, email, atau kata sandi admin yang sedang digunakan.')

@section('content')
    <form class="form-card" action="{{ route('profile.update') }}" method="POST">
        @csrf
        @method('PATCH')
        <div class="form-grid">
            <div class="field">
                <label for="name">Nama</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>
            </div>
            <div class="field field-full">
                <label for="current_password">Kata sandi saat ini</label>
                <input id="current_password" name="current_password" type="password" autocomplete="current-password">
                <p class="field-hint">Wajib diisi jika ingin mengganti kata sandi.</p>
            </div>
            <div class="field">
                <label for="password">Kata sandi baru</label>
                <input id="password" name="password" type="password" autocomplete="new-password">
            </div>
            <div class="field">
                <label for="password_confirmation">Ulangi kata sandi baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
            </div>
        </div>
        <div class="form-actions"><button class="button" type="submit">Simpan pengaturan</button></div>
    </form>
@endsection

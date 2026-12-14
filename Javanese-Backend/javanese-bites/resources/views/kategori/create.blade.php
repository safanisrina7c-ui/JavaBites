@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('eyebrow', 'Pengaturan katalog')
@section('heading', 'Tambah Kategori')
@section('description', 'Buat kelompok baru untuk mengatur hidangan.')

@section('content')
    <div class="form-card">
        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="field field-full">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input id="nama_kategori" type="text" name="nama_kategori" value="{{ old('nama_kategori') }}" required>
                </div>
            </div>
            <div class="form-actions">
                <button class="button" type="submit">Simpan Kategori</button>
                <a class="button button-secondary" href="{{ route('kategori.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection

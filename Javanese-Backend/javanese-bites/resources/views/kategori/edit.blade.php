@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('eyebrow', 'Pengaturan katalog')
@section('heading', 'Edit Kategori')
@section('description', 'Perbarui nama kategori kuliner.')

@section('content')
    <div class="form-card">
        <form action="{{ route('kategori.update', $kategori->id_kategori) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="field field-full">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input id="nama_kategori" type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required>
                </div>
            </div>
            <div class="form-actions">
                <button class="button" type="submit">Simpan Perubahan</button>
                <a class="button button-secondary" href="{{ route('kategori.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection

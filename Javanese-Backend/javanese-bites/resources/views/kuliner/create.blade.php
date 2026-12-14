@extends('layouts.admin')

@section('title', 'Tambah Kuliner')
@section('eyebrow', 'Katalog')
@section('heading', 'Tambah Kuliner')
@section('description', 'Isi informasi dasar untuk menambahkan hidangan ke katalog.')

@section('content')
    <div class="form-card">
        <form action="{{ route('kuliner.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="field field-full">
                    <label for="nama_kuliner">Nama Kuliner</label>
                    <input id="nama_kuliner" type="text" name="nama_kuliner" value="{{ old('nama_kuliner') }}" required>
                </div>
                <div class="field">
                    <label for="id_kategori">ID Kategori</label>
                    <input id="id_kategori" type="number" name="id_kategori" value="{{ old('id_kategori') }}" required>
                    <p class="field-hint">Masukkan ID kategori yang sudah tersedia di database.</p>
                </div>
                <div class="field">
                    <label for="id_daerah">ID Daerah</label>
                    <input id="id_daerah" type="number" name="id_daerah" value="{{ old('id_daerah') }}" required>
                    <p class="field-hint">Masukkan ID daerah yang sudah tersedia di database.</p>
                </div>
                <div class="field field-full">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi') }}</textarea>
                </div>
                <div class="field field-full">
                    <label for="sejarah">Cerita dan Sejarah</label>
                    <textarea id="sejarah" name="sejarah">{{ old('sejarah') }}</textarea>
                </div>
            </div>
            <div class="form-actions">
                <button class="button" type="submit">Simpan Kuliner</button>
                <a class="button button-secondary" href="{{ route('kuliner.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection

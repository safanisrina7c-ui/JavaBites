@extends('layouts.admin')

@section('title', 'Edit Kuliner')
@section('eyebrow', 'Katalog')
@section('heading', 'Edit Kuliner')
@section('description', 'Perbarui informasi hidangan tanpa mengubah data lainnya.')

@section('content')
    <div class="form-card">
        <form action="{{ route('kuliner.update', $kuliner->id_kuliner) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="field field-full">
                    <label for="nama_kuliner">Nama Kuliner</label>
                    <input id="nama_kuliner" type="text" name="nama_kuliner" value="{{ old('nama_kuliner', $kuliner->nama_kuliner) }}" required>
                </div>
                <div class="field">
                    <label for="id_kategori">ID Kategori</label>
                    <input id="id_kategori" type="number" name="id_kategori" value="{{ old('id_kategori', $kuliner->id_kategori) }}" required>
                    <p class="field-hint">Masukkan ID kategori yang sudah tersedia di database.</p>
                </div>
                <div class="field">
                    <label for="id_daerah">ID Daerah</label>
                    <input id="id_daerah" type="number" name="id_daerah" value="{{ old('id_daerah', $kuliner->id_daerah) }}" required>
                    <p class="field-hint">Masukkan ID daerah yang sudah tersedia di database.</p>
                </div>
                <div class="field field-full">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi', $kuliner->deskripsi) }}</textarea>
                </div>
                <div class="field field-full">
                    <label for="sejarah">Cerita dan Sejarah</label>
                    <textarea id="sejarah" name="sejarah">{{ old('sejarah', $kuliner->sejarah) }}</textarea>
                </div>
            </div>
            <div class="form-actions">
                <button class="button" type="submit">Simpan Perubahan</button>
                <a class="button button-secondary" href="{{ route('kuliner.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection

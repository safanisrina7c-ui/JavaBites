@extends('layouts.admin')

@section('title', 'Edit Provinsi')
@section('eyebrow', 'Pengaturan katalog')
@section('heading', 'Edit Provinsi')
@section('description', 'Perbarui nama provinsi.')

@section('content')
    <div class="form-card">
        <form action="{{ route('provinsi.update', $provinsi->id_provinsi) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="field field-full">
                    <label for="nama_provinsi">Nama Provinsi</label>
                    <input id="nama_provinsi" type="text" name="nama_provinsi" value="{{ old('nama_provinsi', $provinsi->nama_provinsi) }}" required>
                </div>
            </div>
            <div class="form-actions">
                <button class="button" type="submit">Simpan Perubahan</button>
                <a class="button button-secondary" href="{{ route('provinsi.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.admin')

@section('title', 'Tambah Provinsi')
@section('eyebrow', 'Pengaturan katalog')
@section('heading', 'Tambah Provinsi')
@section('description', 'Tambahkan provinsi untuk digunakan pada data daerah.')

@section('content')
    <div class="form-card">
        <form action="{{ route('provinsi.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="field field-full">
                    <label for="nama_provinsi">Nama Provinsi</label>
                    <input id="nama_provinsi" type="text" name="nama_provinsi" value="{{ old('nama_provinsi') }}" required>
                </div>
            </div>
            <div class="form-actions">
                <button class="button" type="submit">Simpan Provinsi</button>
                <a class="button button-secondary" href="{{ route('provinsi.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection

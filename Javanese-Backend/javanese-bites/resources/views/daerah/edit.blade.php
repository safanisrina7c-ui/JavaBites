@extends('layouts.admin')

@section('title', 'Edit Daerah')
@section('eyebrow', 'Pengaturan katalog')
@section('heading', 'Edit Daerah')
@section('description', 'Perbarui nama, jenis, atau provinsi daerah.')

@section('content')
    <div class="form-card">
        <form action="{{ route('daerah.update', $daerah->id_daerah) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="field field-full">
                    <label for="nama_daerah">Nama Daerah</label>
                    <input id="nama_daerah" type="text" name="nama_daerah" value="{{ old('nama_daerah', $daerah->nama_daerah) }}" required>
                </div>
                <div class="field">
                    <label for="id_provinsi">Provinsi</label>
                    <select id="id_provinsi" name="id_provinsi" required>
                        @foreach ($provinsis as $provinsi)
                            <option value="{{ $provinsi->id_provinsi }}" @selected(old('id_provinsi', $daerah->id_provinsi) == $provinsi->id_provinsi)>{{ $provinsi->nama_provinsi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="jenis_daerah">Jenis Daerah</label>
                    <select id="jenis_daerah" name="jenis_daerah" required>
                        <option value="Kota" @selected(old('jenis_daerah', $daerah->jenis_daerah) === 'Kota')>Kota</option>
                        <option value="Kabupaten" @selected(old('jenis_daerah', $daerah->jenis_daerah) === 'Kabupaten')>Kabupaten</option>
                    </select>
                </div>
            </div>
            <div class="form-actions">
                <button class="button" type="submit">Simpan Perubahan</button>
                <a class="button button-secondary" href="{{ route('daerah.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection

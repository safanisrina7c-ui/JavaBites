@extends('layouts.admin')

@section('title', 'Tambah Resep')
@section('eyebrow', 'Katalog')
@section('heading', 'Tambah Resep')
@section('description', 'Pilih kuliner, lalu masukkan bahan dan cara pembuatannya.')

@section('content')
    <div class="form-card">
        <form action="{{ route('resep.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="field field-full">
                    <label for="id_kuliner">Kuliner</label>
                    <select id="id_kuliner" name="id_kuliner" required>
                        <option value="">Pilih kuliner</option>
                        @foreach ($kuliners as $kuliner)
                            <option value="{{ $kuliner->id_kuliner }}" @selected(old('id_kuliner') == $kuliner->id_kuliner)>
                                {{ $kuliner->nama_kuliner }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field field-full">
                    <label for="bahan">Bahan</label>
                    <textarea id="bahan" name="bahan" required>{{ old('bahan') }}</textarea>
                    <p class="field-hint">Satu bahan per baris. Untuk database terstruktur, pisahkan takaran dengan tanda |, misalnya: Beras | 2 gelas.</p>
                </div>
                <div class="field field-full">
                    <label for="cara_pembuatan">Cara Pembuatan</label>
                    <textarea id="cara_pembuatan" name="cara_pembuatan" required>{{ old('cara_pembuatan') }}</textarea>
                    <p class="field-hint">Tulis setiap langkah secara berurutan pada baris terpisah.</p>
                </div>
                <div class="field">
                    <label for="waktu_persiapan">Waktu Persiapan (menit)</label>
                    <input id="waktu_persiapan" name="waktu_persiapan" type="number" min="0" value="{{ old('waktu_persiapan', 0) }}">
                </div>
                <div class="field">
                    <label for="waktu_memasak">Waktu Memasak (menit)</label>
                    <input id="waktu_memasak" name="waktu_memasak" type="number" min="0" value="{{ old('waktu_memasak', 0) }}">
                </div>
                <div class="field">
                    <label for="porsi">Porsi</label>
                    <input id="porsi" name="porsi" type="number" min="1" value="{{ old('porsi', 1) }}">
                </div>
            </div>
            <div class="form-actions">
                <button class="button" type="submit">Simpan Resep</button>
                <a class="button button-secondary" href="{{ route('resep.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection

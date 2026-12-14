@extends('layouts.admin')

@section('title', 'Edit Resep')
@section('eyebrow', 'Katalog')
@section('heading', 'Edit Resep')
@section('description', 'Perbarui bahan atau langkah pembuatan resep.')

@section('content')
    <div class="form-card">
        <form action="{{ route('resep.update', $resep->id_resep) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="field field-full">
                    <label for="id_kuliner">Kuliner</label>
                    <select id="id_kuliner" name="id_kuliner" required>
                        @foreach ($kuliners as $kuliner)
                            <option value="{{ $kuliner->id_kuliner }}" @selected(old('id_kuliner', $resep->id_kuliner) == $kuliner->id_kuliner)>
                                {{ $kuliner->nama_kuliner }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field field-full">
                    <label for="bahan">Bahan</label>
                    <textarea id="bahan" name="bahan" required>{{ old('bahan', $resep->admin_ingredients) }}</textarea>
                    <p class="field-hint">Satu bahan per baris. Untuk database terstruktur, pisahkan takaran dengan tanda |, misalnya: Beras | 2 gelas.</p>
                </div>
                <div class="field field-full">
                    <label for="cara_pembuatan">Cara Pembuatan</label>
                    <textarea id="cara_pembuatan" name="cara_pembuatan" required>{{ old('cara_pembuatan', $resep->admin_steps) }}</textarea>
                    <p class="field-hint">Tulis setiap langkah secara berurutan pada baris terpisah.</p>
                </div>
                <div class="field">
                    <label for="waktu_persiapan">Waktu Persiapan (menit)</label>
                    <input id="waktu_persiapan" name="waktu_persiapan" type="number" min="0" value="{{ old('waktu_persiapan', $resep->waktu_persiapan ?? 0) }}">
                </div>
                <div class="field">
                    <label for="waktu_memasak">Waktu Memasak (menit)</label>
                    <input id="waktu_memasak" name="waktu_memasak" type="number" min="0" value="{{ old('waktu_memasak', $resep->waktu_memasak ?? 0) }}">
                </div>
                <div class="field">
                    <label for="porsi">Porsi</label>
                    <input id="porsi" name="porsi" type="number" min="1" value="{{ old('porsi', $resep->porsi ?? 1) }}">
                </div>
            </div>
            <div class="form-actions">
                <button class="button" type="submit">Simpan Perubahan</button>
                <a class="button button-secondary" href="{{ route('resep.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection

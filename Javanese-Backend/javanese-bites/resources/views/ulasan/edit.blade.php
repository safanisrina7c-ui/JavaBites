@extends('layouts.admin')

@section('title', 'Edit Ulasan')
@section('eyebrow', 'Masukan pengunjung')
@section('heading', 'Edit Ulasan')
@section('description', 'Perbarui isi ulasan atau rating.')

@section('content')
    <div class="form-card">
        <form action="{{ route('ulasan.update', $ulasan->id_ulasan) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="field field-full">
                    <label for="id_kuliner">Kuliner</label>
                    <select id="id_kuliner" name="id_kuliner" required>
                        @foreach ($kuliners as $kuliner)
                            <option value="{{ $kuliner->id_kuliner }}" @selected(old('id_kuliner', $ulasan->id_kuliner) == $kuliner->id_kuliner)>{{ $kuliner->nama_kuliner }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="nama_pengguna">Nama Pengguna</label>
                    <input id="nama_pengguna" type="text" name="nama_pengguna" value="{{ old('nama_pengguna', $ulasan->nama_pengguna) }}" required>
                </div>
                <div class="field">
                    <label for="rating">Rating</label>
                    <select id="rating" name="rating" required>
                        @foreach (range(5, 1) as $rating)
                            <option value="{{ $rating }}" @selected(old('rating', $ulasan->rating) == $rating)>{{ $rating }} / 5</option>
                        @endforeach
                    </select>
                </div>
                <div class="field field-full">
                    <label for="komentar">Komentar</label>
                    <textarea id="komentar" name="komentar" required>{{ old('komentar', $ulasan->komentar) }}</textarea>
                </div>
            </div>
            <div class="form-actions">
                <button class="button" type="submit">Simpan Perubahan</button>
                <a class="button button-secondary" href="{{ route('ulasan.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection

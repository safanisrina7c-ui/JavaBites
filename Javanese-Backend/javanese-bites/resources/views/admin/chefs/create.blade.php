@extends('layouts.admin')

@section('title', 'Tambah Chef')
@section('eyebrow', 'Kelas Memasak')
@section('heading', 'Tambah Chef')
@section('description', 'Tambahkan profil chef yang akan mengajar kelas memasak.')

@section('content')
    <div class="table-card">
        <form action="{{ route('chefs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Nama Chef</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Foto Chef</label>
                <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp">
                @error('photo') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Biografi</label>
                <textarea name="bio" rows="4" required>{{ old('bio') }}</textarea>
                @error('bio') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Keahlian</label>
                <textarea name="expertise" rows="3" required>{{ old('expertise') }}</textarea>
                @error('expertise') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Pengalaman (tahun)</label>
                <input type="number" name="experience_years" min="0" max="100" value="{{ old('experience_years', 0) }}" required>
                @error('experience_years') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Spesialisasi</label>
                <input type="text" name="specialization" value="{{ old('specialization') }}" required>
                @error('specialization') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" checked>
                    Chef aktif
                </label>
            </div>

            <div class="action-group">
                <button class="button" type="submit">Simpan Chef</button>
                <a class="button button-secondary" href="{{ route('chefs.index') }}">Kembali</a>
            </div>
        </form>
    </div>
@endsection

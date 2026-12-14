@extends('layouts.admin')

@section('title', 'Edit Chef')
@section('eyebrow', 'Kelas Memasak')
@section('heading', 'Edit Data Chef')
@section('description', 'Perbarui informasi dan profil chef.')

@section('content')
    <div class="table-card">
        <form action="{{ route('chefs.update', $chef) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Chef</label>
                <input type="text" name="name" value="{{ old('name', $chef->name) }}" required>
                @error('name') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Foto Chef</label>

                @if ($chef->photo_path)
                    <p>Foto saat ini:</p>
                    <img src="{{ asset('storage/' . $chef->photo_path) }}" alt="Foto Chef" width="120">
                @endif

                <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp">
                <small>Kosongkan jika tidak ingin mengganti foto.</small>
                @error('photo') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Biografi</label>
                <textarea name="bio" rows="4" required>{{ old('bio', $chef->bio) }}</textarea>
                @error('bio') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Keahlian</label>
                <textarea name="expertise" rows="3" required>{{ old('expertise', $chef->expertise) }}</textarea>
                @error('expertise') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Pengalaman (tahun)</label>
                <input type="number" name="experience_years" min="0" max="100" value="{{ old('experience_years', $chef->experience_years) }}" required>
                @error('experience_years') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Spesialisasi</label>
                <input type="text" name="specialization" value="{{ old('specialization', $chef->specialization) }}" required>
                @error('specialization') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $chef->is_active) ? 'checked' : '' }}>
                    Chef aktif
                </label>
            </div>

            <div class="action-group">
                <button class="button" type="submit">Simpan Perubahan</button>
                <a class="button button-secondary" href="{{ route('chefs.index') }}">Kembali</a>
            </div>
        </form>
    </div>
@endsection

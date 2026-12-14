@extends('layouts.admin')

@section('title', 'Data Daerah')
@section('eyebrow', 'Pengaturan katalog')
@section('heading', 'Data Daerah')
@section('description', 'Kelola kota dan kabupaten asal kuliner dari berbagai provinsi.')

@section('content')
<div class="daerah-page">

    {{-- FORM TAMBAH DAERAH --}}
    <details class="table-card kuliner-form-card" {{ $errors->any() ? 'open' : '' }}>
        <summary>
            <span class="summary-icon">+</span>
            Tambah Data Daerah
        </summary>

        <form action="{{ route('daerah.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label for="nama_daerah">Nama Daerah</label>
                    <input
                        type="text"
                        id="nama_daerah"
                        name="nama_daerah"
                        value="{{ old('nama_daerah') }}"
                        placeholder="Contoh: Banyuwangi"
                        required
                    >
                    @error('nama_daerah')
                        <small class="error-text">{{ $message }}</small>
                    @enderror
                </div>

                <div class="field">
                    <label for="jenis_daerah">Jenis Daerah</label>
                    <select id="jenis_daerah" name="jenis_daerah" required>
                        <option value="">Pilih jenis daerah</option>
                        <option value="Kota" {{ old('jenis_daerah') == 'Kota' ? 'selected' : '' }}>Kota</option>
                        <option value="Kabupaten" {{ old('jenis_daerah') == 'Kabupaten' ? 'selected' : '' }}>Kabupaten</option>
                    </select>
                    @error('jenis_daerah')
                        <small class="error-text">{{ $message }}</small>
                    @enderror
                </div>

                <div class="field">
                    <label for="id_provinsi">Provinsi</label>
                    <select id="id_provinsi" name="id_provinsi" required>
                        <option value="">Pilih provinsi</option>
                        @foreach ($provinsis as $provinsi)
                            <option value="{{ $provinsi->id_provinsi }}"
                                {{ old('id_provinsi') == $provinsi->id_provinsi ? 'selected' : '' }}>
                                {{ $provinsi->nama_provinsi }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_provinsi')
                        <small class="error-text">{{ $message }}</small>
                    @enderror
                </div>

                <div class="field">
                    <label for="foto_daerah">Foto Daerah</label>
                    <input
                        type="file"
                        id="foto_daerah"
                        name="foto_daerah"
                        accept="image/*"
                    >
                    @error('foto_daerah')
                        <small class="error-text">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <button type="submit" class="button">Simpan Daerah</button>
        </form>
    </details>

    {{-- TABEL DAERAH --}}
    <div class="table-card daerah-table-card">
        <div class="daerah-table-heading">
            <div>
                <h2>Daftar Daerah</h2>
                <p>Seluruh kota dan kabupaten yang tersimpan.</p>
            </div>

            <span class="daerah-total">{{ $daerahs->count() }} Data</span>
        </div>

        <div class="table-scroll">
            <table class="data-table daerah-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Foto Daerah</th>
                        <th>Nama Daerah</th>
                        <th>Jenis</th>
                        <th>Provinsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($daerahs as $daerah)
                        <tr>
                            <td>{{ $daerah->id_daerah }}</td>

                            <td>
                                @if ($daerah->foto_daerah)
                                    <img
                                        src="{{ asset($daerah->foto_daerah) }}"
                                        alt="{{ $daerah->nama_daerah }}"
                                        class="daerah-thumbnail"
                                    >
                                @else
                                    <span>Belum ada foto</span>
                                @endif
                            </td>

                            <td>
                                <strong>{{ $daerah->nama_daerah }}</strong>
                            </td>

                            <td>{{ $daerah->jenis_daerah ?: '—' }}</td>

                            <td>{{ $daerah->nama_provinsi }}</td>

                            <td>
                                <div class="action-group">
                                    <a
                                        class="button button-secondary button-small"
                                        href="{{ route('daerah.edit', $daerah->id_daerah) }}"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        class="action-form"
                                        action="{{ route('daerah.destroy', $daerah->id_daerah) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus daerah ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="button button-danger button-small"
                                            type="submit"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-cell" colspan="6">
                                Belum ada data daerah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

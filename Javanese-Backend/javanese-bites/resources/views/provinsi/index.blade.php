@extends('layouts.admin')

@section('title', 'Data Provinsi')
@section('eyebrow', 'Pengaturan katalog')
@section('heading', 'Data Provinsi')
@section('description', 'Kelola provinsi untuk mengelompokkan daerah asal kuliner.')

@section('content')
<div class="provinsi-page">

    {{-- FORM TAMBAH PROVINSI --}}
    <details class="table-card kuliner-form-card" {{ $errors->any() ? 'open' : '' }}>
        <summary>
            <span class="summary-icon">+</span>
            Tambah Data Provinsi
        </summary>

        <form action="{{ route('provinsi.store') }}" method="POST">
            @csrf

            <div class="field">
                <label for="nama_provinsi">Nama Provinsi</label>
                <input
                    type="text"
                    id="nama_provinsi"
                    name="nama_provinsi"
                    value="{{ old('nama_provinsi') }}"
                    placeholder="Contoh: Jawa Timur"
                    required
                >

                @error('nama_provinsi')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="button">Simpan Provinsi</button>
        </form>
    </details>

    {{-- TABEL PROVINSI --}}
    <div class="table-card provinsi-table-card">
        <div class="provinsi-table-heading">
            <div>
                <h2>Daftar Provinsi</h2>
                <p>Seluruh provinsi yang tersimpan dalam katalog.</p>
            </div>

            <span class="provinsi-total">{{ $provinsis->count() }} Data</span>
        </div>

        <div class="table-scroll">
            <table class="data-table provinsi-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Provinsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($provinsis as $provinsi)
                        <tr>
                            <td>{{ $provinsi->id_provinsi }}</td>

                            <td>
                                <strong>{{ $provinsi->nama_provinsi }}</strong>
                            </td>

                            <td>
                                <div class="action-group">
                                    <a
                                        class="button button-secondary button-small"
                                        href="{{ route('provinsi.edit', $provinsi->id_provinsi) }}"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        class="action-form"
                                        action="{{ route('provinsi.destroy', $provinsi->id_provinsi) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus provinsi ini?')"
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
                            <td class="empty-cell" colspan="3">
                                Belum ada data provinsi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

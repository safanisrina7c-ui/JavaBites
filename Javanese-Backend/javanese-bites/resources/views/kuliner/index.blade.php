@extends('layouts.admin')

@section('title', 'Data Kuliner')
@section('eyebrow', 'Katalog')
@section('heading', 'Data Kuliner')
@section('description', 'Kelola nama hidangan, deskripsi, dan cerita asal kuliner Jawa.')

@section('content')

<div class="kuliner-page">

    {{-- FORM TAMBAH KULINER --}}
    <details class="table-card kuliner-form-card">
        <summary>
            <span class="summary-icon">+</span>
            Tambah Data Kuliner
        </summary>

        <form action="{{ route('kuliner.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nama_kuliner">Nama Kuliner</label>
                <input
                    type="text"
                    id="nama_kuliner"
                    name="nama_kuliner"
                    value="{{ old('nama_kuliner') }}"
                    placeholder="Contoh: Rawon"
                    required
                >
            </div>

            <div class="form-group">
                <label for="id_kategori">Kategori</label>
                <select id="id_kategori" name="id_kategori" required>
                    <option value="">Pilih kategori</option>
                    <option value="1" {{ old('id_kategori') == 1 ? 'selected' : '' }}>Makanan</option>
                    <option value="2" {{ old('id_kategori') == 2 ? 'selected' : '' }}>Minuman</option>
                    <option value="3" {{ old('id_kategori') == 3 ? 'selected' : '' }}>Jajanan</option>
                </select>
            </div>

            <div class="form-group">
                <label for="id_daerah">ID Daerah</label>
                <input
                    type="number"
                    id="id_daerah"
                    name="id_daerah"
                    value="{{ old('id_daerah') }}"
                    placeholder="Masukkan ID daerah"
                    min="1"
                    required
                >
                <small>Masukkan ID kota atau kabupaten sesuai database.</small>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="4"
                    placeholder="Tuliskan deskripsi kuliner..."
                >{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-group">
                <label for="sejarah">Sejarah Kuliner</label>
                <textarea
                    id="sejarah"
                    name="sejarah"
                    rows="5"
                    placeholder="Tuliskan sejarah asal kuliner..."
                >{{ old('sejarah') }}</textarea>
            </div>

            <button type="submit" class="button">
                Simpan Kuliner
            </button>
        </form>
    </details>

    {{-- TABEL DATA KULINER --}}
    <div class="table-card kuliner-table-card">

        <div class="kuliner-table-heading">
            <div>
                <h2>Daftar Kuliner</h2>
                <p>Seluruh data kuliner yang tersimpan.</p>
            </div>

            <span class="kuliner-total">
                {{ $kuliners->count() }} Data
            </span>
        </div>

        <div class="table-scroll">
            <table class="data-table kuliner-table">
                <thead>
                    <tr>
                        <th>Nama Kuliner</th>
                        <th>Kategori</th>
                        <th>Daerah</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kuliners as $kuliner)
                        <tr>
                            <td class="kuliner-name">
                                <strong>{{ $kuliner->nama_kuliner }}</strong>
                            </td>

                            <td>
                                <span class="kuliner-category">
                                    {{ $kuliner->kategori?->nama_kategori ?? 'Belum diatur' }}
                                </span>
                            </td>

                            <td>
                                {{ $kuliner->daerah?->nama_daerah ?? 'Belum diatur' }}
                            </td>

                            <td class="kuliner-description">
                                {{ $kuliner->deskripsi
                                    ? \Illuminate\Support\Str::limit($kuliner->deskripsi, 100)
                                    : 'Belum ada deskripsi' }}
                            </td>

                            <td>
                                <div class="kuliner-actions">
                                    <a
                                        class="button button-secondary button-small"
                                        href="{{ route('kuliner.edit', $kuliner->id_kuliner) }}"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('kuliner.destroy', $kuliner->id_kuliner) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kuliner ini?')"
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
                            <td class="empty-cell" colspan="5">
                                Belum ada data kuliner.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

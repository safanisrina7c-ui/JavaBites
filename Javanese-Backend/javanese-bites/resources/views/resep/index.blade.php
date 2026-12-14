@extends('layouts.admin')

@section('title', 'Data Resep')
@section('eyebrow', 'Katalog')
@section('heading', 'Data Resep')
@section('description', 'Kelola bahan, waktu memasak, dan cara pembuatan setiap kuliner.')

@section('content')

<div class="resep-page">

    {{-- FORM TAMBAH RESEP --}}
    <details class="table-card kuliner-form-card" {{ $errors->any() ? 'open' : '' }}>
        <summary>
            <span class="summary-icon">+</span>
            Tambah Data Resep
        </summary>

        <form action="{{ route('resep.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="id_kuliner">Kuliner</label>
                <select id="id_kuliner" name="id_kuliner" required>
                    <option value="">Pilih kuliner</option>

                    @foreach ($kuliners as $kuliner)
                        <option
                            value="{{ $kuliner->id_kuliner }}"
                            {{ old('id_kuliner') == $kuliner->id_kuliner ? 'selected' : '' }}
                        >
                            {{ $kuliner->nama_kuliner }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="bahan">Bahan</label>
                <textarea
                    id="bahan"
                    name="bahan"
                    rows="5"
                    placeholder="Tuliskan bahan, satu bahan per baris..."
                    required
                >{{ old('bahan') }}</textarea>

                <small>
                    Satu bahan per baris. Pisahkan nama bahan dan takaran dengan tanda |.
                    Contoh: Beras | 2 gelas.
                </small>
            </div>

            <div class="form-group">
                <label for="cara_pembuatan">Cara Pembuatan</label>
                <textarea
                    id="cara_pembuatan"
                    name="cara_pembuatan"
                    rows="6"
                    placeholder="Tuliskan langkah-langkah pembuatan secara berurutan..."
                    required
                >{{ old('cara_pembuatan') }}</textarea>

                <small>
                    Tuliskan setiap langkah secara berurutan pada baris terpisah.
                </small>
            </div>

            <div class="resep-form-grid">

                <div class="form-group">
                    <label for="waktu_persiapan">Waktu Persiapan (menit)</label>
                    <input
                        type="number"
                        id="waktu_persiapan"
                        name="waktu_persiapan"
                        min="0"
                        value="{{ old('waktu_persiapan', 0) }}"
                    >
                </div>

                <div class="form-group">
                    <label for="waktu_memasak">Waktu Memasak (menit)</label>
                    <input
                        type="number"
                        id="waktu_memasak"
                        name="waktu_memasak"
                        min="0"
                        value="{{ old('waktu_memasak', 0) }}"
                    >
                </div>

                <div class="form-group">
                    <label for="porsi">Porsi</label>
                    <input
                        type="number"
                        id="porsi"
                        name="porsi"
                        min="1"
                        value="{{ old('porsi', 1) }}"
                    >
                </div>

            </div>

            <button type="submit" class="button">
                Simpan Resep
            </button>
        </form>
    </details>

    {{-- TABEL DATA RESEP --}}
    <div class="table-card resep-table-card">

        <div class="resep-table-heading">
            <div>
                <h2>Daftar Resep</h2>
                <p>Seluruh resep kuliner yang tersimpan.</p>
            </div>

            <span class="resep-total">
                {{ $reseps->count() }} Data
            </span>
        </div>

        <div class="table-scroll">
            <table class="data-table resep-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ID Kuliner</th>
                        <th>Waktu</th>
                        <th>Porsi</th>
                        <th>Bahan</th>
                        <th>Cara Pembuatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($reseps as $resep)
                        <tr>
                            <td>{{ $resep->id_resep }}</td>

                            <td>
                                <strong>{{ $resep->id_kuliner }}</strong>
                            </td>

                            <td>
                                {{ $resep->waktu_persiapan ?? '—' }}
                                /
                                {{ $resep->waktu_memasak ?? '—' }} menit
                            </td>

                            <td>{{ $resep->porsi ?? '—' }}</td>

                            <td class="resep-description">
                                {{ \Illuminate\Support\Str::limit($resep->admin_ingredients, 90) }}
                            </td>

                            <td class="resep-description">
                                {{ \Illuminate\Support\Str::limit($resep->admin_steps, 90) }}
                            </td>

                            <td>
                                <div class="kuliner-actions">
                                    <a
                                        class="button button-secondary button-small"
                                        href="{{ route('resep.edit', $resep->id_resep) }}"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('resep.destroy', $resep->id_resep) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus resep ini?')"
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
                            <td class="empty-cell" colspan="7">
                                Belum ada data resep.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection

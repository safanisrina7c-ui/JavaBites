@extends('layouts.admin')

@section('title', 'Kategori')
@section('eyebrow', 'Pengaturan katalog')
@section('heading', 'Kategori Kuliner')
@section('description', 'Kelompokkan hidangan berdasarkan jenisnya.')

@section('content')

{{-- FORM TAMBAH KATEGORI --}}
<details class="table-card" style="padding: 24px; margin-bottom: 24px;">
    <summary style="cursor: pointer; font-weight: 700; color: #173B50;">
        + Tambah Kategori
    </summary>

    <form action="{{ route('kategori.store') }}" method="POST"
          style="margin-top: 24px;">
        @csrf

        <div class="form-group">
            <label for="nama_kategori">Nama Kategori</label>

            <input
                type="text"
                id="nama_kategori"
                name="nama_kategori"
                value="{{ old('nama_kategori') }}"
                placeholder="Contoh: Makanan"
                required
            >
        </div>

        <button type="submit" class="button">
            Simpan Kategori
        </button>
    </form>
</details>

{{-- TABEL KATEGORI --}}
<div class="table-card">
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($kategoris as $kategori)
                    <tr>
                        <td>{{ $kategori->id_kategori }}</td>

                        <td>
                            <strong>{{ $kategori->nama_kategori }}</strong>
                        </td>

                        <td>
                            <div class="action-group">

                                <a
                                    class="button button-secondary button-small"
                                    href="{{ route('kategori.edit', $kategori->id_kategori) }}"
                                >
                                    Edit
                                </a>

                                <form
                                    class="action-form"
                                    action="{{ route('kategori.destroy', $kategori->id_kategori) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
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
                            Belum ada kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

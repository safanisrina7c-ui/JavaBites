@extends('layouts.admin')

@section('title', 'Data Chef')
@section('eyebrow', 'Kelas Memasak')
@section('heading', 'Data Chef')
@section('description', 'Kelola profil, keahlian, dan status chef pengajar.')

@section('header_action')
    <a class="button" href="{{ route('chefs.create') }}">+ Tambah Chef</a>
@endsection

@section('content')
    @if (session('success'))
        <div class="table-card">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="table-card">{{ session('error') }}</div>
    @endif

    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Chef</th>
                        <th>Keahlian</th>
                        <th>Pengalaman</th>
                        <th>Spesialisasi</th>
                        <th>Jumlah Kelas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($chefs as $chef)
                        <tr>
                            <td><strong>{{ $chef->name }}</strong></td>
                            <td>{{ $chef->expertise }}</td>
                            <td>{{ $chef->experience_years }} tahun</td>
                            <td>{{ $chef->specialization }}</td>
                            <td>{{ $chef->classes_count }}</td>
                            <td>{{ $chef->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td>
                                <div class="action-group">
                                    <a class="button button-secondary button-small"
                                       href="{{ route('chefs.edit', $chef) }}">Edit</a>

                                    <form class="action-form"
                                          action="{{ route('chefs.toggle-status', $chef) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="button button-secondary button-small" type="submit">
                                            {{ $chef->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form class="action-form"
                                          action="{{ route('chefs.destroy', $chef) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus chef ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button button-danger button-small" type="submit">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-cell" colspan="7">Belum ada data chef.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $chefs->links() }}
    </div>
@endsection

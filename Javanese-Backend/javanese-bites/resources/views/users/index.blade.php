@extends('layouts.admin')

@section('title', 'Pengguna')
@section('eyebrow', 'Akun dan hak akses')
@section('heading', 'Kelola Pengguna')
@section('description', 'Lihat akun yang tersimpan dan atur siapa yang memiliki akses admin.')

@section('content')

<div class="table-card">
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->name }}</strong>
                        </td>

                        <td>{{ $user->email }}</td>

                        <td>
                            @if ($user->is_admin)
                                <span class="current-user-label">Administrator</span>
                            @else
                                Pengguna
                            @endif
                        </td>

                        <td>
                            {{ $user->created_at?->format('d M Y') ?? '—' }}
                        </td>

                        <td>
                            @if (auth()->id() === $user->id)
                                <span class="current-user-label">
                                    Akun admin aktif
                                </span>
                            @else
                                <form
                                    action="{{ route('users.update-role', $user) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin mengubah hak akses pengguna ini?')"
                                >
                                    @csrf
                                    @method('PUT')

                                    <input
                                        type="hidden"
                                        name="is_admin"
                                        value="{{ $user->is_admin ? '0' : '1' }}"
                                    >

                                    <button
                                        class="button {{ $user->is_admin ? 'button-secondary' : '' }} button-small"
                                        type="submit"
                                    >
                                        {{ $user->is_admin ? 'Cabut akses admin' : 'Jadikan admin' }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td class="empty-cell" colspan="5">
                            Belum ada akun pengguna.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="pagination-links">
    {{ $users->links() }}
</div>

@endsection

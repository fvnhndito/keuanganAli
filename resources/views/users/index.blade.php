@extends('layouts.app', ['title' => 'Data Pengguna'])

@section('content')
<div class="card">
    <div class="title-row">
        <h1>Data Pengguna</h1>
        <a class="btn" href="{{ route('users.create') }}">Tambah Pengguna</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Peran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ str_replace('_', ' ', $user->role) }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-outline" href="{{ route('users.edit', $user) }}">Edit</a>
                            <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada data pengguna.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination-wrap">{{ $users->links() }}</div>
</div>
@endsection

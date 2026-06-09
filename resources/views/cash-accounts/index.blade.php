@extends('layouts.app', ['title' => 'Akun Kas'])

@section('content')
<div class="card">
    <div class="title-row">
        <h1>Daftar Akun Kas</h1>
        <a class="btn" href="{{ route('cash-accounts.create') }}">Tambah Akun Kas</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Tipe</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($accounts as $account)
                <tr>
                    <td>{{ $account->name }}</td>
                    <td>{{ strtoupper($account->type) }}</td>
                    <td>{{ $account->description ?: '-' }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-outline" href="{{ route('cash-accounts.edit', $account) }}">Edit</a>
                            <form method="POST" action="{{ route('cash-accounts.destroy', $account) }}" onsubmit="return confirm('Hapus akun kas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada akun kas.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination-wrap">{{ $accounts->links() }}</div>
</div>
@endsection

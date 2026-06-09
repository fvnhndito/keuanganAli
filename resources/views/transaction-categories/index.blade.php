@extends('layouts.app', ['title' => 'Kategori Transaksi'])

@section('content')
<div class="card">
    <div class="title-row">
        <h1>Kategori Transaksi</h1>
        <a class="btn" href="{{ route('transaction-categories.create') }}">Tambah Kategori</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ ucfirst($category->type) }}</td>
                    <td>{{ $category->description ?: '-' }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-outline" href="{{ route('transaction-categories.edit', $category) }}">Edit</a>
                            <form method="POST" action="{{ route('transaction-categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination-wrap">{{ $categories->links() }}</div>
</div>
@endsection

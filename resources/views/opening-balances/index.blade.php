@extends('layouts.app', ['title' => 'Saldo Awal'])

@section('content')
<div class="card">
    <div class="title-row">
        <h1>Saldo Awal / Data Historis</h1>
        <a class="btn" href="{{ route('opening-balances.create') }}">Tambah Saldo Awal</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Akun Kas</th>
                <th class="text-right">Nominal</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($openingBalances as $item)
                <tr>
                    <td>{{ $item->date->format('d-m-Y') }}</td>
                    <td>{{ $item->cashAccount->name }}</td>
                    <td class="text-right">Rp {{ number_format($item->amount, 2, ',', '.') }}</td>
                    <td>{{ $item->description ?: '-' }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-outline" href="{{ route('opening-balances.edit', $item) }}">Edit</a>
                            <form method="POST" action="{{ route('opening-balances.destroy', $item) }}" onsubmit="return confirm('Hapus saldo awal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data saldo awal.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination-wrap">{{ $openingBalances->links() }}</div>
</div>
@endsection

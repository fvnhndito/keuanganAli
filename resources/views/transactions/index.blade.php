@extends('layouts.app', ['title' => 'Transaksi'])

@section('content')
<div class="card">
    <div class="title-row">
        <h1>Data Transaksi Keuangan</h1>
        <a class="btn" href="{{ route('transactions.create') }}">Tambah Transaksi</a>
    </div>

    <form method="GET" action="{{ route('transactions.index') }}" class="filters-inline">
        <div class="form-row">
            <div>
                <label>Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}">
            </div>
            <div>
                <label>Tanggal Akhir</label>
                <input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}">
            </div>
            <div>
                <label>Akun Kas</label>
                <select name="cash_account_id">
                    <option value="">Semua akun</option>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}" @selected((string) ($filters['cash_account_id'] ?? '') === (string) $account->id)>
                            {{ $account->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Kategori</label>
                <select name="transaction_category_id">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) ($filters['transaction_category_id'] ?? '') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Jenis</label>
                <select name="type">
                    <option value="">Semua</option>
                    <option value="masuk" @selected(($filters['type'] ?? '') === 'masuk')>Masuk</option>
                    <option value="keluar" @selected(($filters['type'] ?? '') === 'keluar')>Keluar</option>
                </select>
            </div>
        </div>
        <button type="submit">Filter</button>
        <a class="btn btn-outline" href="{{ route('transactions.index') }}">Reset</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Akun Kas</th>
                <th>Kategori</th>
                <th class="text-right">Nominal</th>
                <th>Deskripsi</th>
                <th>Dicatat Oleh</th>
                <th>Waktu Catat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $trx)
                <tr>
                    <td>{{ $trx->date->format('d-m-Y') }}</td>
                    <td>{{ ucfirst($trx->type) }}</td>
                    <td>{{ $trx->cashAccount->name }}</td>
                    <td>{{ $trx->category->name }}</td>
                    <td class="text-right">Rp {{ number_format($trx->amount, 2, ',', '.') }}</td>
                    <td>{{ $trx->description }}</td>
                    <td>{{ $trx->user->name }}</td>
                    <td>{{ $trx->recorded_at->format('d-m-Y H:i:s') }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-outline" href="{{ route('transactions.edit', $trx) }}">Edit</a>
                            <form method="POST" action="{{ route('transactions.destroy', $trx) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination-wrap">{{ $transactions->links() }}</div>
</div>
@endsection

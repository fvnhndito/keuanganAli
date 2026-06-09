@extends('layouts.app', ['title' => 'Dashboard'])

@section('content')
<div class="page-intro">
    <div>
        <div class="page-kicker">UNISSULA</div>
        <h1>Ringkasan Keuangan Periode</h1>
        <p class="muted">Pantau pemasukan, pengeluaran, dan saldo kas Universitas Islam Sultan Agung dalam satu tampilan.</p>
    </div>
</div>

<div class="card">
    <div class="title-row">
        <h2>Filter Periode</h2>
    </div>
    <form method="GET" action="{{ route('dashboard') }}">
        <div class="form-row">
            <div>
                <label>Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate }}" required>
            </div>
            <div>
                <label>Tanggal Akhir</label>
                <input type="date" name="end_date" value="{{ $endDate }}" required>
            </div>
        </div>
        <button type="submit">Tampilkan</button>
    </form>
</div>

<div class="grid section-gap">
    <div class="stat">
        <small>Total Pemasukan</small>
        <strong>Rp {{ number_format($totalIncome, 2, ',', '.') }}</strong>
    </div>
    <div class="stat">
        <small>Total Pengeluaran</small>
        <strong>Rp {{ number_format($totalExpense, 2, ',', '.') }}</strong>
    </div>
    <div class="stat">
        <small>Saldo Bersih Periode</small>
        <strong>Rp {{ number_format($netBalance, 2, ',', '.') }}</strong>
    </div>
</div>

<div class="card">
    <h2>Saldo per Akun Kas</h2>
    <table>
        <thead>
            <tr>
                <th>Akun</th>
                <th>Tipe</th>
                <th class="text-right">Saldo</th>
            </tr>
        </thead>
        <tbody>
            @forelse($accountBalances as $row)
                <tr>
                    <td>{{ $row['name'] }}</td>
                    <td>{{ strtoupper($row['type']) }}</td>
                    <td class="text-right">Rp {{ number_format($row['balance'], 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada akun kas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

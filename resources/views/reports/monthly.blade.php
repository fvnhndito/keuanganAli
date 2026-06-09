@extends('layouts.app', ['title' => 'Laporan Bulanan'])

@section('content')
<div class="card">
    <h1>Laporan Keuangan Bulanan</h1>
    <form method="GET" action="{{ route('reports.monthly') }}">
        <div class="form-row max-w-sm">
            <div>
                <label>Pilih Bulan</label>
                <input type="month" name="month" value="{{ $monthInput }}" required>
            </div>
        </div>
        <button type="submit">Tampilkan Laporan</button>
    </form>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Akun Kas</th>
                <th class="text-right">Saldo Awal Bulan</th>
                <th class="text-right">Total Pemasukan</th>
                <th class="text-right">Total Pengeluaran</th>
                <th class="text-right">Saldo Akhir Bulan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td>{{ $row['account'] }}</td>
                    <td class="text-right">Rp {{ number_format($row['opening'], 2, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($row['income'], 2, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($row['expense'], 2, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($row['closing'], 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada akun kas.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th>Total</th>
                <th></th>
                <th class="text-right">Rp {{ number_format($totalIncome, 2, ',', '.') }}</th>
                <th class="text-right">Rp {{ number_format($totalExpense, 2, ',', '.') }}</th>
                <th class="text-right">Rp {{ number_format($totalClosing, 2, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</div>
@endsection

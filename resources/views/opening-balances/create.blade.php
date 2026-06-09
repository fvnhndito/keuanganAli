@extends('layouts.app', ['title' => 'Tambah Saldo Awal'])

@section('content')
<section class="page-shell">
    <div class="card page-hero">
        <p class="eyebrow">Saldo Historis</p>
        <h1>Tambah Saldo Awal</h1>
        <p class="muted hero-copy">Tambahkan data saldo awal sebagai fondasi perhitungan arus kas berikutnya.</p>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('opening-balances.store') }}" class="stack-lg">
            @include('opening-balances._form')
        </form>
    </div>
</section>
@endsection

@extends('layouts.app', ['title' => 'Edit Saldo Awal'])

@section('content')
<section class="page-shell">
    <div class="card page-hero">
        <p class="eyebrow">Saldo Historis</p>
        <h1>Edit Saldo Awal</h1>
        <p class="muted hero-copy">Perbarui nilai saldo awal untuk menjaga akurasi laporan bulanan.</p>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('opening-balances.update', $openingBalance) }}" class="stack-lg">
            @include('opening-balances._form', ['openingBalance' => $openingBalance])
        </form>
    </div>
</section>
@endsection

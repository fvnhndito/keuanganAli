@extends('layouts.app', ['title' => 'Edit Transaksi'])

@section('content')
<section class="page-shell">
    <div class="card page-hero">
        <p class="eyebrow">Pencatatan Keuangan</p>
        <h1>Edit Transaksi Kas</h1>
        <p class="muted hero-copy">Perbarui detail transaksi untuk menjaga validitas data laporan.</p>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('transactions.update', $transaction) }}" class="stack-lg">
            @include('transactions._form', ['transaction' => $transaction])
        </form>
    </div>
</section>
@endsection

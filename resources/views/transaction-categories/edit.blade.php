@extends('layouts.app', ['title' => 'Edit Kategori'])

@section('content')
<section class="page-shell">
    <div class="card page-hero">
        <p class="eyebrow">Pengelolaan Kategori</p>
        <h1>Edit Kategori Transaksi</h1>
        <p class="muted hero-copy">Sesuaikan kategori transaksi supaya data analisis tetap akurat.</p>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('transaction-categories.update', $transactionCategory) }}" class="stack-lg">
            @include('transaction-categories._form', ['transactionCategory' => $transactionCategory])
        </form>
    </div>
</section>
@endsection

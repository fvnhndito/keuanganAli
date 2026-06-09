@extends('layouts.app', ['title' => 'Tambah Kategori'])

@section('content')
<section class="page-shell">
    <div class="card page-hero">
        <p class="eyebrow">Pengelolaan Kategori</p>
        <h1>Tambah Kategori Transaksi</h1>
        <p class="muted hero-copy">Buat kategori baru agar klasifikasi pemasukan dan pengeluaran lebih terstruktur.</p>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('transaction-categories.store') }}" class="stack-lg">
            @include('transaction-categories._form')
        </form>
    </div>
</section>
@endsection

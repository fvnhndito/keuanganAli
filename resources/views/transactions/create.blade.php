@extends('layouts.app', ['title' => 'Tambah Transaksi'])

@section('content')
<section class="page-shell">
    <div class="card page-hero">
        <p class="eyebrow">Pencatatan Keuangan</p>
        <h1>Tambah Transaksi Kas</h1>
        <p class="muted hero-copy">Catat transaksi baru agar arus kas organisasi selalu terpantau dengan jelas.</p>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('transactions.store') }}" class="stack-lg">
            @include('transactions._form')
        </form>
    </div>
</section>
@endsection

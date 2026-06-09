@extends('layouts.app', ['title' => 'Tambah Akun Kas'])

@section('content')
<section class="page-shell">
    <div class="card page-hero">
        <p class="eyebrow">Manajemen Akun Kas</p>
        <h1>Tambah Akun Kas</h1>
        <p class="muted hero-copy">Buat akun kas baru untuk memisahkan pencatatan transaksi tunai dan bank dengan lebih rapi.</p>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('cash-accounts.store') }}" class="stack-lg">
            @include('cash-accounts._form')
        </form>
    </div>
</section>
@endsection

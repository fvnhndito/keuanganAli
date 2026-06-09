@extends('layouts.app', ['title' => 'Tambah Pengguna'])

@section('content')
<section class="page-shell">
    <div class="card page-hero">
        <p class="eyebrow">Manajemen Pengguna</p>
        <h1>Tambah Pengguna</h1>
        <p class="muted hero-copy">Buat akun baru dengan peran yang sesuai untuk menjaga kontrol akses sistem.</p>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('users.store') }}" class="stack-lg">
            @include('users._form')
        </form>
    </div>
</section>
@endsection

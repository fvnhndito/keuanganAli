@extends('layouts.app', ['title' => 'Edit Pengguna'])

@section('content')
<section class="page-shell">
    <div class="card page-hero">
        <p class="eyebrow">Manajemen Pengguna</p>
        <h1>Edit Pengguna</h1>
        <p class="muted hero-copy">Perbarui informasi pengguna dan hak akses agar tetap sesuai kebutuhan organisasi.</p>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('users.update', $user) }}" class="stack-lg">
            @include('users._form', ['user' => $user])
        </form>
    </div>
</section>
@endsection

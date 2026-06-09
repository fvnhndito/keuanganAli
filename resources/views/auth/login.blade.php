@extends('layouts.app', ['title' => 'Login'])

@section('content')
<div class="card auth-card-sm page-hero">
    <p class="eyebrow">Keuangan UNISSULA</p>
    <h1>Login Pengguna</h1>
    <p class="muted hero-copy">Masukkan email dan kata sandi untuk mengakses sistem administrasi keuangan Universitas Islam Sultan Agung.</p>

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="mb-md">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="mb-md">
            <label>Kata Sandi</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Masuk</button>
    </form>
</div>
@endsection

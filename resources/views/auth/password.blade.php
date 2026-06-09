@extends('layouts.app', ['title' => 'Ubah Kata Sandi'])

@section('content')
<div class="card auth-card-md">
    <h1>Ubah Kata Sandi</h1>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')
        <div class="form-row">
            <div>
                <label>Kata Sandi Saat Ini</label>
                <input type="password" name="current_password" required>
            </div>
            <div>
                <label>Kata Sandi Baru</label>
                <input type="password" name="password" required>
            </div>
        </div>
        <div class="mb-md">
            <label>Konfirmasi Kata Sandi Baru</label>
            <input type="password" name="password_confirmation" required>
        </div>
        <button type="submit">Simpan Perubahan</button>
    </form>
</div>
@endsection

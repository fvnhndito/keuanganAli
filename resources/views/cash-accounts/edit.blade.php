@extends('layouts.app', ['title' => 'Edit Akun Kas'])

@section('content')
<section class="page-shell">
    <div class="card page-hero">
        <p class="eyebrow">Manajemen Akun Kas</p>
        <h1>Edit Akun Kas</h1>
        <p class="muted hero-copy">Perbarui informasi akun agar struktur kas organisasi tetap akurat dan mudah dilacak.</p>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('cash-accounts.update', $cashAccount) }}" class="stack-lg">
            @include('cash-accounts._form', ['cashAccount' => $cashAccount])
        </form>
    </div>
</section>
@endsection

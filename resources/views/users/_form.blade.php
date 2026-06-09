@csrf
@if(isset($user))
    @method('PUT')
@endif
<div class="form-row">
    <div>
        <label>Nama</label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required>
    </div>
    <div>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
    </div>
</div>
<div class="form-row">
    <div>
        <label>Peran</label>
        <select name="role" required>
            @php($roleValue = old('role', $user->role ?? 'bendahara'))
            <option value="admin_sistem" @selected($roleValue === 'admin_sistem')>Admin Sistem</option>
            <option value="bendahara" @selected($roleValue === 'bendahara')>Bendahara/Manajer Keuangan</option>
            <option value="manajer_inti" @selected($roleValue === 'manajer_inti')>Manajer Inti</option>
        </select>
    </div>
    <div>
        <label>Kata Sandi {{ isset($user) ? '(Opsional)' : '' }}</label>
        <input type="password" name="password" {{ isset($user) ? '' : 'required' }}>
    </div>
</div>
<div class="mb-md">
    <label>Konfirmasi Kata Sandi</label>
    <input type="password" name="password_confirmation" {{ isset($user) ? '' : 'required' }}>
</div>
<div class="form-actions">
    <button type="submit">Simpan</button>
    <a class="btn btn-outline" href="{{ route('users.index') }}">Kembali</a>
</div>

@csrf
@if(isset($cashAccount))
    @method('PUT')
@endif
<div class="form-row">
    <div>
        <label for="name">Nama Akun Kas</label>
        <input id="name" type="text" name="name" value="{{ old('name', $cashAccount->name ?? '') }}" placeholder="Contoh: Kas Operasional" required>
        <small class="field-note">Gunakan nama yang spesifik agar mudah dibedakan saat input transaksi.</small>
    </div>
    <div>
        <label for="type">Tipe</label>
        @php($typeValue = old('type', $cashAccount->type ?? 'kas'))
        <select id="type" name="type" required>
            <option value="kas" @selected($typeValue === 'kas')>Kas</option>
            <option value="bank" @selected($typeValue === 'bank')>Bank</option>
        </select>
        <small class="field-note">Pilih <strong>Kas</strong> untuk uang tunai, atau <strong>Bank</strong> untuk rekening.</small>
    </div>
</div>
<div>
    <label for="description">Keterangan</label>
    <textarea id="description" name="description" placeholder="Opsional: tuliskan fungsi akun ini">{{ old('description', $cashAccount->description ?? '') }}</textarea>
</div>
<div class="form-actions">
    <button type="submit">Simpan</button>
    <a class="btn btn-outline" href="{{ route('cash-accounts.index') }}">Kembali</a>
</div>

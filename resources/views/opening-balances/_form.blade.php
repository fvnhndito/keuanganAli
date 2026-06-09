@csrf
@if(isset($openingBalance))
    @method('PUT')
@endif
<div class="form-row">
    <div>
        <label>Akun Kas</label>
        <select name="cash_account_id" required>
            <option value="">Pilih akun kas</option>
            @foreach($accounts as $account)
                <option value="{{ $account->id }}" @selected((string) old('cash_account_id', $openingBalance->cash_account_id ?? '') === (string) $account->id)>
                    {{ $account->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Tanggal</label>
        <input type="date" name="date" value="{{ old('date', isset($openingBalance) ? $openingBalance->date->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
    </div>
</div>
<div class="form-row">
    <div>
        <label>Nominal Saldo Awal</label>
        <input type="number" step="0.01" min="0" name="amount" value="{{ old('amount', $openingBalance->amount ?? 0) }}" required>
    </div>
    <div>
        <label>Keterangan</label>
        <textarea name="description">{{ old('description', $openingBalance->description ?? '') }}</textarea>
    </div>
</div>
<div class="form-actions">
    <button type="submit">Simpan</button>
    <a class="btn btn-outline" href="{{ route('opening-balances.index') }}">Kembali</a>
</div>

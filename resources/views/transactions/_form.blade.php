@csrf
@if(isset($transaction))
    @method('PUT')
@endif
<div class="form-row">
    <div>
        <label>Tanggal Transaksi</label>
        <input type="date" name="date" value="{{ old('date', isset($transaction) ? $transaction->date->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
    </div>
    <div>
        <label>Jenis Transaksi</label>
        @php($typeValue = old('type', $transaction->type ?? 'masuk'))
        <select name="type" required>
            <option value="masuk" @selected($typeValue === 'masuk')>Kas Masuk</option>
            <option value="keluar" @selected($typeValue === 'keluar')>Kas Keluar</option>
        </select>
    </div>
</div>
<div class="form-row">
    <div>
        <label>Akun Kas</label>
        <select name="cash_account_id" required>
            <option value="">Pilih akun kas</option>
            @foreach($accounts as $account)
                <option value="{{ $account->id }}" @selected((string) old('cash_account_id', $transaction->cash_account_id ?? '') === (string) $account->id)>
                    {{ $account->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Kategori</label>
        <select name="transaction_category_id" required>
            <option value="">Pilih kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('transaction_category_id', $transaction->transaction_category_id ?? '') === (string) $category->id)>
                    {{ $category->name }} ({{ $category->type }})
                </option>
            @endforeach
        </select>
    </div>
</div>
<div class="form-row">
    <div>
        <label>Nominal</label>
        <input type="number" min="0.01" step="0.01" name="amount" value="{{ old('amount', $transaction->amount ?? '') }}" required>
    </div>
    <div>
        <label>Deskripsi</label>
        <textarea name="description" required>{{ old('description', $transaction->description ?? '') }}</textarea>
    </div>
</div>
<div class="form-actions">
    <button type="submit">Simpan</button>
    <a class="btn btn-outline" href="{{ route('transactions.index') }}">Kembali</a>
</div>

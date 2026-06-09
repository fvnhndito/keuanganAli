@csrf
@if(isset($transactionCategory))
    @method('PUT')
@endif
<div class="form-row">
    <div>
        <label>Nama Kategori</label>
        <input type="text" name="name" value="{{ old('name', $transactionCategory->name ?? '') }}" required>
    </div>
    <div>
        <label>Jenis Kategori</label>
        @php($typeValue = old('type', $transactionCategory->type ?? 'masuk'))
        <select name="type" required>
            <option value="masuk" @selected($typeValue === 'masuk')>Pemasukan</option>
            <option value="keluar" @selected($typeValue === 'keluar')>Pengeluaran</option>
        </select>
    </div>
</div>
<div class="mb-md">
    <label>Keterangan</label>
    <textarea name="description">{{ old('description', $transactionCategory->description ?? '') }}</textarea>
</div>
<div class="form-actions">
    <button type="submit">Simpan</button>
    <a class="btn btn-outline" href="{{ route('transaction-categories.index') }}">Kembali</a>
</div>

<?php

namespace App\Http\Controllers;

use App\Models\TransactionCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionCategoryController extends Controller
{
    public function index(): View
    {
        return view('transaction-categories.index', [
            'categories' => TransactionCategory::query()->orderBy('type')->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('transaction-categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:masuk,keluar'],
            'description' => ['nullable', 'string'],
        ]);

        TransactionCategory::query()->create($data);

        return redirect()->route('transaction-categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(TransactionCategory $transactionCategory): View
    {
        return view('transaction-categories.edit', compact('transactionCategory'));
    }

    public function update(Request $request, TransactionCategory $transactionCategory): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:masuk,keluar'],
            'description' => ['nullable', 'string'],
        ]);

        $transactionCategory->update($data);

        return redirect()->route('transaction-categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(TransactionCategory $transactionCategory): RedirectResponse
    {
        $transactionCategory->delete();

        return redirect()->route('transaction-categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}

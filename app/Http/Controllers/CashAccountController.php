<?php

namespace App\Http\Controllers;

use App\Models\CashAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CashAccountController extends Controller
{
    public function index(): View
    {
        return view('cash-accounts.index', [
            'accounts' => CashAccount::query()->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('cash-accounts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:kas,bank'],
            'description' => ['nullable', 'string'],
        ]);

        CashAccount::query()->create($data);

        return redirect()->route('cash-accounts.index')->with('success', 'Akun kas berhasil ditambahkan.');
    }

    public function edit(CashAccount $cashAccount): View
    {
        return view('cash-accounts.edit', compact('cashAccount'));
    }

    public function update(Request $request, CashAccount $cashAccount): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:kas,bank'],
            'description' => ['nullable', 'string'],
        ]);

        $cashAccount->update($data);

        return redirect()->route('cash-accounts.index')->with('success', 'Akun kas berhasil diperbarui.');
    }

    public function destroy(CashAccount $cashAccount): RedirectResponse
    {
        $cashAccount->delete();

        return redirect()->route('cash-accounts.index')->with('success', 'Akun kas berhasil dihapus.');
    }
}

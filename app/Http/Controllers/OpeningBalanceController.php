<?php

namespace App\Http\Controllers;

use App\Models\CashAccount;
use App\Models\OpeningBalance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OpeningBalanceController extends Controller
{
    public function index(): View
    {
        return view('opening-balances.index', [
            'openingBalances' => OpeningBalance::query()
                ->with('cashAccount')
                ->orderByDesc('date')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('opening-balances.create', [
            'accounts' => CashAccount::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'cash_account_id' => ['required', 'exists:cash_accounts,id'],
            'date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        OpeningBalance::query()->create($data);

        return redirect()->route('opening-balances.index')->with('success', 'Saldo awal berhasil disimpan.');
    }

    public function edit(OpeningBalance $openingBalance): View
    {
        return view('opening-balances.edit', [
            'openingBalance' => $openingBalance,
            'accounts' => CashAccount::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, OpeningBalance $openingBalance): RedirectResponse
    {
        $data = $request->validate([
            'cash_account_id' => ['required', 'exists:cash_accounts,id'],
            'date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $openingBalance->update($data);

        return redirect()->route('opening-balances.index')->with('success', 'Saldo awal berhasil diperbarui.');
    }

    public function destroy(OpeningBalance $openingBalance): RedirectResponse
    {
        $openingBalance->delete();

        return redirect()->route('opening-balances.index')->with('success', 'Saldo awal berhasil dihapus.');
    }
}

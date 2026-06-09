<?php

namespace App\Http\Controllers;

use App\Models\CashAccount;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Transaction::query()->with(['cashAccount', 'category', 'user']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->string('start_date')->toString(), $request->string('end_date')->toString()]);
        }

        if ($request->filled('cash_account_id')) {
            $query->where('cash_account_id', $request->integer('cash_account_id'));
        }

        if ($request->filled('transaction_category_id')) {
            $query->where('transaction_category_id', $request->integer('transaction_category_id'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        return view('transactions.index', [
            'transactions' => $query->orderByDesc('date')->orderByDesc('recorded_at')->paginate(15)->withQueryString(),
            'accounts' => CashAccount::query()->orderBy('name')->get(),
            'categories' => TransactionCategory::query()->orderBy('type')->orderBy('name')->get(),
            'filters' => $request->only(['start_date', 'end_date', 'cash_account_id', 'transaction_category_id', 'type']),
        ]);
    }

    public function create(): View
    {
        return view('transactions.create', [
            'accounts' => CashAccount::query()->orderBy('name')->get(),
            'categories' => TransactionCategory::query()->orderBy('type')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'type' => ['required', 'in:masuk,keluar'],
            'cash_account_id' => ['required', 'exists:cash_accounts,id'],
            'transaction_category_id' => ['required', 'exists:transaction_categories,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['required', 'string', 'max:500'],
        ]);

        $this->validateCategoryType($data['transaction_category_id'], $data['type']);

        Transaction::query()->create([
            ...$data,
            'user_id' => $request->user()->id,
            'recorded_at' => Carbon::now(),
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dicatat.');
    }

    public function edit(Transaction $transaction): View
    {
        return view('transactions.edit', [
            'transaction' => $transaction,
            'accounts' => CashAccount::query()->orderBy('name')->get(),
            'categories' => TransactionCategory::query()->orderBy('type')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'type' => ['required', 'in:masuk,keluar'],
            'cash_account_id' => ['required', 'exists:cash_accounts,id'],
            'transaction_category_id' => ['required', 'exists:transaction_categories,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['required', 'string', 'max:500'],
        ]);

        $this->validateCategoryType($data['transaction_category_id'], $data['type']);

        $transaction->update($data);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    private function validateCategoryType(int $categoryId, string $type): void
    {
        $category = TransactionCategory::query()->findOrFail($categoryId);

        if ($category->type !== $type) {
            throw ValidationException::withMessages([
                'transaction_category_id' => 'Kategori tidak sesuai dengan jenis transaksi.',
            ]);
        }
    }
}

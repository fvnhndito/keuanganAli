<?php

namespace App\Http\Controllers;

use App\Models\CashAccount;
use App\Models\OpeningBalance;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function monthly(Request $request): View
    {
        $monthInput = $request->string('month')->toString() ?: Carbon::now()->format('Y-m');
        $monthDate = Carbon::createFromFormat('Y-m', $monthInput);
        $startDate = $monthDate->copy()->startOfMonth()->toDateString();
        $endDate = $monthDate->copy()->endOfMonth()->toDateString();

        $accounts = CashAccount::query()->orderBy('name')->get();

        $accountRows = $accounts->map(function (CashAccount $account) use ($startDate, $endDate) {
            $openingBase = (float) OpeningBalance::query()
                ->where('cash_account_id', $account->id)
                ->where('date', '<', $startDate)
                ->sum('amount');

            $incomeBefore = (float) Transaction::query()
                ->where('cash_account_id', $account->id)
                ->where('type', 'masuk')
                ->where('date', '<', $startDate)
                ->sum('amount');

            $expenseBefore = (float) Transaction::query()
                ->where('cash_account_id', $account->id)
                ->where('type', 'keluar')
                ->where('date', '<', $startDate)
                ->sum('amount');

            $periodIncome = (float) Transaction::query()
                ->where('cash_account_id', $account->id)
                ->where('type', 'masuk')
                ->whereBetween('date', [$startDate, $endDate])
                ->sum('amount');

            $periodExpense = (float) Transaction::query()
                ->where('cash_account_id', $account->id)
                ->where('type', 'keluar')
                ->whereBetween('date', [$startDate, $endDate])
                ->sum('amount');

            $opening = $openingBase + $incomeBefore - $expenseBefore;
            $closing = $opening + $periodIncome - $periodExpense;

            return [
                'account' => $account->name,
                'opening' => $opening,
                'income' => $periodIncome,
                'expense' => $periodExpense,
                'closing' => $closing,
            ];
        });

        return view('reports.monthly', [
            'monthInput' => $monthInput,
            'rows' => $accountRows,
            'totalIncome' => $accountRows->sum('income'),
            'totalExpense' => $accountRows->sum('expense'),
            'totalClosing' => $accountRows->sum('closing'),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\CashAccount;
use App\Models\OpeningBalance;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->string('start_date')->toString() ?: Carbon::now()->startOfMonth()->toDateString();
        $endDate = $request->string('end_date')->toString() ?: Carbon::now()->endOfMonth()->toDateString();

        $totalIncome = (float) Transaction::query()
            ->where('type', 'masuk')
            ->whereBetween('date', [$startDate, $endDate])
            ->sum('amount');

        $totalExpense = (float) Transaction::query()
            ->where('type', 'keluar')
            ->whereBetween('date', [$startDate, $endDate])
            ->sum('amount');

        $accountBalances = CashAccount::query()
            ->orderBy('name')
            ->get()
            ->map(function (CashAccount $account) {
                $opening = (float) OpeningBalance::query()
                    ->where('cash_account_id', $account->id)
                    ->sum('amount');

                $income = (float) Transaction::query()
                    ->where('cash_account_id', $account->id)
                    ->where('type', 'masuk')
                    ->sum('amount');

                $expense = (float) Transaction::query()
                    ->where('cash_account_id', $account->id)
                    ->where('type', 'keluar')
                    ->sum('amount');

                return [
                    'name' => $account->name,
                    'type' => $account->type,
                    'balance' => $opening + $income - $expense,
                ];
            });

        return view('dashboard.index', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'netBalance' => $totalIncome - $totalExpense,
            'accountBalances' => $accountBalances,
        ]);
    }
}

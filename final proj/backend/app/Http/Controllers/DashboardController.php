<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function incomes()
    {
        return Income::orderBy('income_date', 'desc')
            ->take(50)
            ->get();
    }

    public function expenses()
    {
        return Expense::orderBy('expense_date', 'desc')
            ->take(50)
            ->get();
    }

    public function cashflow()
    {
        $incomeData = Income::select(
                DB::raw("DATE_FORMAT(income_date, '%Y-%m') as month"),
                DB::raw("SUM(amount) as total_income")
            )
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        $expenseData = Expense::select(
                DB::raw("DATE_FORMAT(expense_date, '%Y-%m') as month"),
                DB::raw("SUM(amount) as total_expense")
            )
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        $months = $incomeData->pluck('month')
            ->merge($expenseData->pluck('month'))
            ->unique()
            ->sort();

        $result = $months->map(function ($month) use ($incomeData, $expenseData) {
            $income = $incomeData->firstWhere('month', $month)->total_income ?? 0;
            $expense = $expenseData->firstWhere('month', $month)->total_expense ?? 0;
            return [
                'month' => $month,
                'income' => (float) $income,
                'expense' => (float) $expense,
            ];
        });

        return $result->values();
    }

    public function summary()
    {
        $totalIncome = Income::sum('amount');
        $totalExpenses = Expense::sum('amount');
        $balance = $totalIncome - $totalExpenses;

        $recentIncomes = Income::orderBy('income_date', 'desc')->take(5)->get();
        $recentExpenses = Expense::orderBy('expense_date', 'desc')->take(5)->get();

        // Reuse cashflow method
        $cashflow = $this->cashflow();

        return response()->json([
            'totalIncome'    => (float) $totalIncome,
            'totalExpenses'  => (float) $totalExpenses,
            'balance'        => (float) $balance,
            'recentIncomes'  => $recentIncomes,
            'recentExpenses' => $recentExpenses,
            'cashflow'       => $cashflow,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReconciliationStatus;
use App\Models\Income;
use App\Models\Expense;

class ReconciliationController extends Controller
{
    public function index(Request $request)
    {
        $incomeItems = Income::all()->map(function ($income) {
            $recStatus = ReconciliationStatus::where('type', 'income')
                ->where('reference_id', $income->id)
                ->first();
            return [
                'id' => $income->id,
                'date' => $income->income_date,
                'description' => $income->description,
                'amount' => $income->amount,
                'type' => 'income',
                'status' => $income->status,
                'reconciled' => $recStatus?->reconciled ?? false,
                'reconciled_at' => $recStatus?->reconciled_at,
            ];
        });

        $expenseItems = Expense::all()->map(function ($expense) {
            $recStatus = ReconciliationStatus::where('type', 'expense')
                ->where('reference_id', $expense->id)
                ->first();
            return [
                'id' => $expense->id,
                'date' => $expense->expense_date,
                'description' => $expense->description,
                'amount' => $expense->amount,
                'type' => 'expense',
                'status' => $expense->status,
                'reconciled' => $recStatus?->reconciled ?? false,
                'reconciled_at' => $recStatus?->reconciled_at,
            ];
        });

        $combined = $incomeItems->concat($expenseItems)->sortByDesc('date')->values();

        return response()->json($combined);
    }

    // Approve (reconcile) an item
    public function reconcile(Request $request, $type, $id)
    {
        $recStatus = ReconciliationStatus::updateOrCreate(
            ['type' => $type, 'reference_id' => $id],
            ['reconciled' => true, 'reconciled_at' => now()]
        );

        return response()->json(['message' => 'Reconciled', 'status' => $recStatus]);
    }
}

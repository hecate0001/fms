<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Budget;
use App\Models\Expense;

class BudgetController extends Controller
{
    /**
     * List all budget entries (optional, for history or per-category view).
     */
    public function index()
    {
        return Budget::orderBy('created_at', 'desc')->get();
    }

    /**
     * Store a new budget entry.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'amount'   => 'required|numeric|min:0.01',
            'category' => 'nullable|string|max:255', // optional if you want per-category budgets
        ]);

        Budget::create($data);

        return $this->summary(); // return updated summary
    }

    /**
     * Return total budget only (legacy).
     */
    public function total()
    {
        $totalBudget = Budget::sum('amount');
        return response()->json(['total_budget' => $totalBudget]);
    }

    /**
     * Return summary: total budget, total expenses, remaining.
     */
    public function summary()
    {
        $totalBudget   = Budget::sum('amount');
        $totalExpenses = Expense::sum('amount');
        $remaining     = $totalBudget - $totalExpenses;

        return response()->json([
            'total_budget'    => $totalBudget,
            'total_expenses'  => $totalExpenses,
            'remaining_budget'=> $remaining,
        ]);
    }

    /**
     * Delete a budget entry.
     */
    public function destroy(Budget $budget)
    {
        $budget->delete();
        return response()->json(['message' => 'Budget entry deleted']);
    }
    public function categorySummary()
        {
            $categories = Budget::select('category')
                ->distinct()
                ->pluck('category');

            $data = $categories->map(function ($cat) {
                $allocated = Budget::where('category', $cat)->sum('amount');
                $spent     = Expense::where('category', $cat)->sum('amount');
                return [
                    'category'  => $cat,
                    'allocated' => $allocated,
                    'spent'     => $spent,
                    'remaining' => $allocated - $spent,
                ];
            });

            return response()->json($data);
        }
}

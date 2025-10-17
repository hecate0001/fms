<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Budget;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /**
     * List expenses with optional filters and global stats.
     */
    public function index(Request $request)
    {
        $query = Expense::query();

        // Optional status filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Optional search filter (category or description)
        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('category', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%");
            });
        }

        // Optional date filters
        if ($request->filled('date_from')) {
            $query->whereDate('expense_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('expense_date', '<=', $request->date_to);
        }

        $perPage = $request->integer('per_page', 10);

        // Default: newest first
        $expenses = $query->orderBy('expense_date', 'desc')
                          ->paginate($perPage)
                          ->appends($request->all());

        // Global stats
        $stats = [
            'total'    => Expense::sum('amount'),
            'pending'  => Expense::where('status', 'Pending')->sum('amount'),
            'approved' => Expense::where('status', 'Approved')->sum('amount'),
            'paid'     => Expense::where('status', 'Paid')->sum('amount'),
        ];

        return response()->json([
            'expenses' => $expenses, // full paginator object
            'stats'    => $stats,
        ]);
    }

    /**
     * Store a new expense.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'category'     => 'required|string|max:255',
            'description'  => 'nullable|string|max:500',
            'amount'       => 'required|numeric|min:0',
            'expense_date' => 'required|date_format:Y-m-d',
        ]);

        $data['status'] = 'Pending'; // default

        return Expense::create($data);
    }

    /**
     * Update status directly.
     */
    public function updateStatus(Request $request, Expense $expense)
    {
        $data = $request->validate([
            'status' => 'required|in:Pending,Approved,Paid',
        ]);

        $expense->update($data);

        return response()->json([
            'expense' => $expense,
            'message' => 'Status updated successfully',
        ]);
    }

    /**
     * Show a single expense.
     */
    public function show(Expense $expense)
    {
        return $expense;
    }

    /**
     * Update expense details.
     */
    public function update(Request $request, Expense $expense)
    {
        $data = $request->validate([
            'category'     => 'required|string|max:255',
            'description'  => 'nullable|string|max:500',
            'amount'       => 'required|numeric|min:0',
            'expense_date' => 'required|date_format:Y-m-d',
        ]);

        $expense->update($data);

        return $expense;
    }

    /**
     * Approve expense (Pending → Approved).
     */
    public function approve(Expense $expense)
    {
        if ($expense->status !== 'Pending') {
            return response()->json(['error' => 'Only pending expenses can be approved'], 400);
        }

        $expense->update(['status' => 'Approved']);

        return $expense;
    }

    /**
     * Mark expense as paid (Approved → Paid).
     */
    public function pay(Expense $expense)
    {
        if ($expense->status !== 'Approved') {
            return response()->json(['error' => 'Only approved expenses can be marked as paid'], 400);
        }

        $expense->update([
            'status'   => 'Paid',
            'paid_at'  => now(), // optional if you add this column
        ]);

        return $expense;
    }

    /**
     * Delete a single expense.
     */
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return response()->noContent();
    }

    /**
     * Delete all expenses.
     */
    public function destroyAll()
    {
        Expense::truncate();

        return response()->json([
            'message' => 'All expenses have been deleted.',
        ]);
    }

    /**
     * Summary endpoint for budgeting page.
     * Returns total budget, total expenses, remaining, and status breakdown.
     */
    public function summary()
    {
        $totalBudget   = Budget::sum('amount');
        $totalExpenses = Expense::sum('amount');
        $remaining     = $totalBudget - $totalExpenses;

        return response()->json([
            'total_budget'     => $totalBudget,
            'total_expenses'   => $totalExpenses,
            'remaining_budget' => $remaining,
            'stats' => [
                'pending'  => Expense::where('status', 'Pending')->sum('amount'),
                'approved' => Expense::where('status', 'Approved')->sum('amount'),
                'paid'     => Expense::where('status', 'Paid')->sum('amount'),
            ],
        ]);
    }
}

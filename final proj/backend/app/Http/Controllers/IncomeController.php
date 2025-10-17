<?php

namespace App\Http\Controllers;

use App\Models\Income;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    /**
     * Display a listing of incomes with optional filters.
     */
    public function index(Request $request)
    {
        $query = Income::orderBy('income_date', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        return $query->paginate(10);
    }

    /**
     * Store a new income entry (manual income, not invoice-linked).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'category'    => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'amount'      => 'required|numeric|min:0',
            'income_date' => 'required|date',
        ]);

        $data['status'] = 'Pending';

        $income = Income::create($data);

        return response()->json([
            'id'     => $income->id,
            'status' => $income->status,
        ]);
    }

    /**
     * Show a single income record.
     */
    public function show(Income $income)
    {
        return $income;
    }

    /**
     * Update income details (not workflow).
     */
    public function update(Request $request, Income $income)
    {
        $data = $request->validate([
            'category'    => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'amount'      => 'required|numeric|min:0',
            'income_date' => 'required|date',
        ]);

        $income->update($data);

        return response()->json([
            'id'     => $income->id,
            'status' => $income->status,
        ]);
    }

    /**
     * Approve income (Pending → Approved).
     */
    public function approve(Income $income)
    {
        if ($income->status === 'Approved') {
            return response()->json([
                'id'      => $income->id,
                'status'  => $income->status,
                'message' => 'Already approved'
            ]);
        }

        if ($income->status !== 'Pending') {
            return response()->json(['error' => 'Only pending incomes can be approved'], 400);
        }

        $income->update(['status' => 'Approved']);

        // 🔗 If linked to an invoice, update invoice status too
        if ($income->invoice_id) {
            $invoice = $income->invoice()->first();
            if ($invoice) {
                $invoice->update(['status' => 'Approved']);
            }
        }

        return response()->json([
            'id'      => $income->id,
            'status'  => 'Approved',
            'message' => 'Successfully approved'
        ]);
    }

    /**
     * Mark income as received (Approved → Received).
     */
    public function receive(Income $income)
    {
        if ($income->status !== 'Approved') {
            return response()->json(['error' => 'Only approved incomes can be marked as received'], 400);
        }

        $income->update([
            'status'      => 'Received',
            'received_at' => now(),
        ]);

        // 🔗 If linked to an invoice, mark invoice as Paid
        if ($income->invoice_id) {
            $invoice = $income->invoice()->first();
            if ($invoice) {
                $invoice->update(['status' => 'Paid']);
            }
        }

        return response()->json([
            'id'      => $income->id,
            'status'  => $income->status,
            'message' => 'Successfully marked as received'
        ]);
    }

    /**
     * Delete income.
     */
    public function destroy(Income $income)
    {
        $income->delete();

        return response()->noContent();
    }
}

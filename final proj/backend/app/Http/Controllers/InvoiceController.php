<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Income; // 👈 import AR model
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     * GET /api/invoices
     */
    public function index(Request $request)
    {
        $query = Invoice::query();

        // Status filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search filter
        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('invoice_number', 'like', "%{$term}%")
                  ->orWhere('client_name', 'like', "%{$term}%");
            });
        }

        // Date filters
        if ($request->filled('date_from')) {
            $query->whereDate('due_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('due_date', '<=', $request->date_to);
        }

        $perPage = $request->integer('per_page', 10);

        $invoices = $query->orderBy('invoice_date', 'asc')
                          ->paginate($perPage)
                          ->appends($request->all());

        // Global counts
        $counts = [
            'total'   => Invoice::count(),
            'paid'    => Invoice::where('status', 'Paid')->count(),
            'pending' => Invoice::where('status', 'Pending')->count(),
            'overdue' => Invoice::where('status', 'Overdue')->count(),
            'draft'   => Invoice::where('status', 'Draft')->count(),
        ];

        // Global amounts
        $amounts = [
            'total'   => Invoice::sum('total'),
            'paid'    => Invoice::where('status', 'Paid')->sum('total'),
            'pending' => Invoice::where('status', 'Pending')->sum('total'),
            'overdue' => Invoice::where('status', 'Overdue')->sum('total'),
            'draft'   => Invoice::where('status', 'Draft')->sum('total'),
        ];

        return response()->json([
            'invoices' => $invoices,
            'counts'   => $counts,
            'amounts'  => $amounts,
        ]);
    }

    /**
     * Store a new invoice and feed it into AR.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'client_name'        => 'required|string|max:255',
            'client_email'       => 'nullable|email',
            'client_address'     => 'nullable|string',
            'payment_conditions' => 'nullable|string',
            'currency'           => 'nullable|string|max:10',
            'invoice_date'       => 'required|date',
            'due_date'           => 'nullable|date|after_or_equal:invoice_date',
            'status'             => 'required|in:Draft,Pending,Paid,Overdue',
            'subtotal'           => 'nullable|numeric|min:0',
            'vat'                => 'nullable|numeric|min:0',
            'total'              => 'required|numeric|min:0',
            'products'           => 'nullable|array',
            'additional_info'    => 'nullable|string',
        ]);

        $data['invoice_number'] = Invoice::generateInvoiceNumber();

        // Create the invoice
        $invoice = Invoice::create($data);

        // 🔗 Create a matching AR entry linked by invoice_id
        Income::create([
            'invoice_id'  => $invoice->id, // 👈 link to invoice
            'category'    => 'Sales',
            'description' => 'Invoice ' . $invoice->invoice_number,
            'amount'      => $invoice->total,
            'income_date' => $invoice->invoice_date,
            'status'      => 'Pending',
        ]);

        return $invoice;
    }

    public function show(Invoice $invoice)
    {
        return $invoice;
    }

    public function update(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'client_name'        => 'required|string|max:255',
            'client_email'       => 'nullable|email',
            'client_address'     => 'nullable|string',
            'payment_conditions' => 'nullable|string',
            'currency'           => 'nullable|string|max:10',
            'invoice_date'       => 'required|date',
            'due_date'           => 'nullable|date|after_or_equal:invoice_date',
            'status'             => 'required|in:Draft,Pending,Paid,Overdue',
            'subtotal'           => 'nullable|numeric|min:0',
            'vat'                => 'nullable|numeric|min:0',
            'total'              => 'required|numeric|min:0',
            'products'           => 'nullable|array',
            'additional_info'    => 'nullable|string',
        ]);

        $invoice->update($data);

        // 🔗 Optional: also update linked AR entry if it exists
        if ($invoice->income) {
            $invoice->income->update([
                'amount'      => $invoice->total,
                'income_date' => $invoice->invoice_date,
                'description' => 'Invoice ' . $invoice->invoice_number,
            ]);
        }

        return $invoice;
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return response()->json(['message' => 'Invoice deleted successfully']);
    }
}

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReconciliationController;
use App\Http\Controllers\BudgetController;
use App\Models\Invoice;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// =======================
// Public Routes
// =======================
Route::post('/login', [AuthController::class, 'login']);

// Public invoice number generator
Route::get('/invoices/generate-number', function () {
    return response()->json([
        'invoice_number' => Invoice::generateInvoiceNumber()
    ]);
});

// =======================
// Protected Routes (auth:sanctum)
// =======================
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);

    // =======================
    // Financial resources
    // =======================

    // Expenses
    Route::delete('/expenses/all', [ExpenseController::class, 'destroyAll']);
    Route::get('/expenses/summary', [ExpenseController::class, 'summary']); // 👈 new summary endpoint
    Route::patch('/expenses/{expense}/status', [ExpenseController::class, 'updateStatus']);
    Route::put('/expenses/{expense}/approve', [ExpenseController::class, 'approve']); // 👈 explicit approve
    Route::put('/expenses/{expense}/pay', [ExpenseController::class, 'pay']);         // 👈 explicit pay
    Route::apiResource('expenses', ExpenseController::class);

    // Incomes (AR)
    // 👇 Custom workflow routes must come BEFORE apiResource
    Route::put('/incomes/{income}/approve', [IncomeController::class, 'approve']);
    Route::put('/incomes/{income}/receive', [IncomeController::class, 'receive']);
    Route::apiResource('incomes', IncomeController::class);

    // Invoices
    Route::apiResource('invoices', InvoiceController::class);

    // Staff
    Route::apiResource('staff', StaffController::class);

    // =======================
    // User profile
    // =======================
    Route::get('/me', function (Request $request) {
        return response()->json([
            'user' => $request->user()->only([
                'id',
                'name',
                'employee_id',
                'email',
                'phone_number',
                'address',
                'hire_date',
                'role',
                'avatar_url',
                'created_at'
            ])
        ]);
    });
    Route::post('/me/avatar', [AuthController::class, 'updateAvatar']);
    Route::put('/me', [AuthController::class, 'updateProfile']);

    // =======================
    // Dashboard Endpoints
    // =======================
    Route::prefix('dashboard')->group(function () {
        Route::get('/incomes', [DashboardController::class, 'incomes']);
        Route::get('/expenses', [DashboardController::class, 'expenses']);
        Route::get('/cashflow', [DashboardController::class, 'cashflow']);
        Route::get('/summary', [DashboardController::class, 'summary']);
    });

    // =======================
    // Reconciliation
    // =======================
    Route::get('/reconciliation', [ReconciliationController::class, 'index']);
    Route::put('/reconciliation/{type}/{id}/reconcile', [ReconciliationController::class, 'reconcile']);

    // =======================
    // Budgets
    // =======================
    Route::get('/budgets', [BudgetController::class, 'index']);       // 👈 list all budget entries
    Route::post('/budgets', [BudgetController::class, 'store']);      // add new budget
    Route::get('/budgets/total', [BudgetController::class, 'total']); // legacy total
    Route::get('/budgets/summary', [BudgetController::class, 'summary']); // 👈 global summary
    Route::delete('/budgets/{budget}', [BudgetController::class, 'destroy']); // optional delete
    Route::get('/budgets/summary/categories', [BudgetController::class, 'categorySummary']);

});

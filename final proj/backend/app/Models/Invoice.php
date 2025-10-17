<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'client_name',
        'client_email',
        'client_address',
        'payment_conditions',
        'currency',
        'invoice_date',
        'due_date',
        'status',
        'subtotal',
        'vat',
        'total',
        'products',
        'additional_info',
    ];

    protected $casts = [
        'products'     => 'array',
        'invoice_date' => 'date',
        'due_date'     => 'date',
        'subtotal'     => 'decimal:2',
        'vat'          => 'decimal:2',
        'total'        => 'decimal:2',
    ];

    /**
     * Boot method to set defaults.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invoice) {
            if (empty($invoice->status)) {
                $invoice->status = 'Pending';
            }

            if (empty($invoice->currency)) {
                $invoice->currency = 'PHP';
            }
        });
    }

    /**
     * Generate a unique invoice number.
     * Format: INV-YYYY-XXXX (resets each year)
     */
    public static function generateInvoiceNumber()
    {
        $year = date('Y');

        $lastInvoice = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastInvoice) {
            $lastNumber = intval(substr($lastInvoice->invoice_number, -4));
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return 'INV-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * 🔗 Relationship to Income (AR entry)
     */
    public function income()
    {
        return $this->hasOne(Income::class);
    }
}

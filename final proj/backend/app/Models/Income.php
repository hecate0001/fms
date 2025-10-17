<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',   // 👈 link to invoice
        'category',
        'description',
        'amount',
        'income_date',
        'status',
        'received_at',
    ];

    protected $casts = [
        'amount'      => 'decimal:2',
        'income_date' => 'date',
        'received_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => 'Pending',
    ];

    // 🔗 Relationship back to Invoice
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}

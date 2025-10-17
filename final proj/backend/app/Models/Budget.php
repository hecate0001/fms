<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    protected $fillable = [
        'amount',
        'category',
        'notes',
    ];

    protected $casts = [
        'amount'   => 'decimal:2',
        'category' => 'string',
        'notes'    => 'string',
    ];

    /**
     * Accessor: format amount as currency if needed.
     */
    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount, 2);
    }

    /**
     * Scope: get total budget quickly.
     */
    public function scopeTotal($query)
    {
        return $query->sum('amount');
    }

    /**
     * Optional: Relationship to expenses by category.
     */
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'category', 'category');
    }
}

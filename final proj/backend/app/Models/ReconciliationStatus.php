<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReconciliationStatus extends Model
{
    protected $fillable = [
        'type',
        'reference_id',
        'reconciled',
        'reconciled_at',
    ];
}

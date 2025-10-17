<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Invoice;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        // Generate 100 invoices
        Invoice::factory()->count(100)->create();
    }
}

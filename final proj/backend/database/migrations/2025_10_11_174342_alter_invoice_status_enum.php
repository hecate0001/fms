<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Alter the enum column to include "Approved"
        DB::statement("ALTER TABLE invoices MODIFY COLUMN status ENUM('Pending','Approved','Paid','Overdue') DEFAULT 'Pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Roll back to the original enum without "Approved"
        DB::statement("ALTER TABLE invoices MODIFY COLUMN status ENUM('Pending','Paid','Overdue') DEFAULT 'Pending'");
    }
};

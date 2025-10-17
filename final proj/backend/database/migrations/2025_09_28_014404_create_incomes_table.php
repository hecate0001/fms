<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->string('category'); // e.g. Sales, Services, Investments
            $table->string('description')->nullable(); // details of the income
            $table->decimal('amount', 14, 2);
            $table->date('income_date'); // ✅ matches controller & model
            $table->enum('status', ['Pending', 'Approved', 'Received'])->default('Pending');
            $table->timestamp('received_at')->nullable(); // optional, set when marked as received
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incomes');
    }
};

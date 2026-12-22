<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_store_closings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->date('closing_date')->index();
            $table->unsignedInteger('total_transactions')->default(0);
            $table->unsignedInteger('items_sold')->default(0);
            $table->decimal('gross_sales', 15, 2)->default(0);
            $table->decimal('total_discount', 15, 2)->default(0);
            $table->decimal('net_sales', 15, 2)->default(0);
            $table->decimal('system_cash_sales', 15, 2)->default(0);
            $table->decimal('system_non_cash_sales', 15, 2)->default(0);
            $table->decimal('system_cash_out', 15, 2)->default(0);
            $table->decimal('system_non_cash_out', 15, 2)->default(0);
            $table->decimal('system_cash_taken', 15, 2)->default(0);
            $table->decimal('system_expected_cash', 15, 2)->default(0);
            $table->decimal('system_expected_non_cash', 15, 2)->default(0);
            $table->decimal('actual_cash', 15, 2)->default(0);
            $table->decimal('actual_non_cash', 15, 2)->default(0);
            $table->decimal('cash_difference', 15, 2)->default(0);
            $table->decimal('non_cash_difference', 15, 2)->default(0);
            $table->json('payment_breakdown')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_store_closings');
    }
};

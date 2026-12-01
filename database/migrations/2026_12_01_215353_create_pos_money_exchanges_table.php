<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_money_exchanges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('direction', 30); // tunai_to_qris | qris_to_tunai
            $table->decimal('amount', 15, 2);
            $table->string('notes', 255)->nullable();
            $table->timestamp('exchanged_at')->useCurrent();
            $table->timestamps();

            $table->index('exchanged_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_money_exchanges');
    }
};

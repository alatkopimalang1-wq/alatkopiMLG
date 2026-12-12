<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('blocked_marketplace_products')) {
            Schema::create('blocked_marketplace_products', function (Blueprint $table) {
                $table->id();
                $table->string('platform', 32)->default('tiktok')->index();
                $table->string('marketplace_product_id')->nullable()->index();
                $table->string('marketplace_product_name')->index();
                $table->string('reason')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blocked_marketplace_products');
    }
};

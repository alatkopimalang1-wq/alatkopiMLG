<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('marketplace_product_mappings', function (Blueprint $table) {
            $table->foreignId('fixed_bundle_id')
                ->nullable()
                ->after('product_variant_id')
                ->constrained('fixed_bundles')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('marketplace_product_mappings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('fixed_bundle_id');
        });
    }
};

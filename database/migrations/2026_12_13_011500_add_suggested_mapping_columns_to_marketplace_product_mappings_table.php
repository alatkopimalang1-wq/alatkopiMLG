<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('marketplace_product_mappings', function (Blueprint $table) {
            if (! Schema::hasColumn('marketplace_product_mappings', 'suggested_product_id')) {
                $table->foreignId('suggested_product_id')
                    ->nullable()
                    ->after('fixed_bundle_id')
                    ->constrained('products')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('marketplace_product_mappings', 'suggested_product_variant_id')) {
                $table->foreignId('suggested_product_variant_id')
                    ->nullable()
                    ->after('suggested_product_id')
                    ->constrained('product_variants')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('marketplace_product_mappings', 'suggested_score')) {
                $table->decimal('suggested_score', 5, 3)
                    ->nullable()
                    ->after('suggested_product_variant_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('marketplace_product_mappings', function (Blueprint $table) {
            if (Schema::hasColumn('marketplace_product_mappings', 'suggested_product_variant_id')) {
                $table->dropConstrainedForeignId('suggested_product_variant_id');
            }
            if (Schema::hasColumn('marketplace_product_mappings', 'suggested_product_id')) {
                $table->dropConstrainedForeignId('suggested_product_id');
            }
            if (Schema::hasColumn('marketplace_product_mappings', 'suggested_score')) {
                $table->dropColumn('suggested_score');
            }
        });
    }
};

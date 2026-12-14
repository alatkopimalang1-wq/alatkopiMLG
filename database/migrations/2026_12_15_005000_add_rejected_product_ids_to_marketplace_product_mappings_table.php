<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('marketplace_product_mappings', function (Blueprint $table) {
            if (! Schema::hasColumn('marketplace_product_mappings', 'rejected_product_ids')) {
                $table->json('rejected_product_ids')->nullable()->after('suggested_score');
            }
        });
    }

    public function down(): void
    {
        Schema::table('marketplace_product_mappings', function (Blueprint $table) {
            if (Schema::hasColumn('marketplace_product_mappings', 'rejected_product_ids')) {
                $table->dropColumn('rejected_product_ids');
            }
        });
    }
};

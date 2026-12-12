<?php

use App\Models\Category;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('equipment_bundles', 'category_id')) {
            Schema::table('equipment_bundles', function (Blueprint $table) {
                $table->foreignId('category_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('categories')
                    ->nullOnDelete();
            });
        }

        $category = Category::firstOrCreate(
            ['slug' => 'paket-custom-bundling'],
            [
                'name' => [
                    'id' => 'Paket Custom Bundling',
                    'en' => 'Custom Bundling Packages',
                ],
                'type' => 'merch',
                'sort_order' => 0,
            ]
        );

        DB::table('equipment_bundles')
            ->whereNull('category_id')
            ->update(['category_id' => $category->id]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('equipment_bundles', 'category_id')) {
            Schema::table('equipment_bundles', function (Blueprint $table) {
                $table->dropConstrainedForeignId('category_id');
            });
        }
    }
};

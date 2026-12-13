<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pos_cash_flows', function (Blueprint $table) {
            if (! Schema::hasColumn('pos_cash_flows', 'source')) {
                $table->string('source', 30)->default('pos')->after('type')->index();
            }
        });

        // Tag existing owner routine expenses created via admin panel
        DB::table('pos_cash_flows')
            ->where('type', 'out')
            ->where(function ($q) {
                $q->whereIn('category', ['listrik_air', 'sewa', 'internet', 'iklan_marketing', 'pajak_perizinan'])
                    ->orWhere(function ($sub) {
                        $sub->where('recorded_at', '>=', '2026-12-14 03:40:00')
                            ->whereIn('user_id', function ($u) {
                                $u->select('id')->from('users')->where('role', 'owner');
                            });
                    });
            })
            ->update(['source' => 'owner_admin']);
    }

    public function down(): void
    {
        Schema::table('pos_cash_flows', function (Blueprint $table) {
            if (Schema::hasColumn('pos_cash_flows', 'source')) {
                $table->dropColumn('source');
            }
        });
    }
};

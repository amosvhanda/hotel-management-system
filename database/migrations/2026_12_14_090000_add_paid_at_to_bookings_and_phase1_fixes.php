<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bookings') && ! Schema::hasColumn('bookings', 'paid_at')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->timestamp('paid_at')->nullable()->after('payment_status');
            });

            // Existing paid rows: use updated_at so revenue month is not empty after deploy.
            DB::table('bookings')->where('payment_status', 1)->whereNull('paid_at')
                ->update(['paid_at' => DB::raw('COALESCE(updated_at, created_at)')]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'paid_at')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn('paid_at');
            });
        }
    }
};

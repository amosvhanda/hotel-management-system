<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        DB::table('site_settings')
            ->where('phone', 'like', '%000 0000%')
            ->orWhere('phone', 'like', '%0000000%')
            ->update(['phone' => null]);
    }

    public function down(): void
    {
        //
    }
};

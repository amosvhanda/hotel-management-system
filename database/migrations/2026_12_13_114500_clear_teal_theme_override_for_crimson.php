<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Drop teal/charcoal-green theme overrides so charcoal + Sync Code crimson defaults apply. */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        $reject = [
            '#3a7a8c', '#1c2421', '#121816', '#2f3d38', '#f5f6f5', '#fbfbfb', '#5a6360',
            '#b87333', '#d4a574', '#f7f5f1', '#fcfbf8', '#5c6561',
        ];

        foreach (DB::table('site_settings')->select('id', 'theme')->get() as $row) {
            $theme = is_string($row->theme) ? json_decode($row->theme, true) : $row->theme;
            if (! is_array($theme) || $theme === []) {
                continue;
            }

            foreach ($theme as $value) {
                if (is_string($value) && in_array(strtolower($value), $reject, true)) {
                    DB::table('site_settings')->where('id', $row->id)->update(['theme' => null]);
                    break;
                }
            }
        }
    }

    public function down(): void
    {
        //
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Drop saved Mopane green theme overrides so the new City Hotel defaults apply.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! \Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
            return;
        }

        $old = ['#14241b', '#1f3a2b', '#3f6b4a', '#c9b88a', '#f4f3ec', '#b87333', '#f7f5f1', '#d4a574'];

        foreach (DB::table('site_settings')->select('id', 'theme')->get() as $row) {
            $theme = is_string($row->theme) ? json_decode($row->theme, true) : $row->theme;
            if (! is_array($theme) || $theme === []) {
                continue;
            }

            $usesOld = false;
            foreach ($theme as $value) {
                if (is_string($value) && in_array(strtolower($value), $old, true)) {
                    $usesOld = true;
                    break;
                }
            }

            if ($usesOld) {
                DB::table('site_settings')->where('id', $row->id)->update(['theme' => null]);
            }
        }
    }

    public function down(): void
    {
        // Defaults live in code; nothing to restore.
    }
};

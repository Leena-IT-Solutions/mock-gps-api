<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_settings')) {
            DB::table('app_settings')->where('id', 1)->update([
                'app_version_name' => '1.4.1',
                'app_version_code' => 12,
                'app_release_notes' => 'New v1.4.1: Smart Phone-Brand Setup Assistant with Floating Step Bubble, Dual-Mode Stealth Hook Engine (LSPosed / No-Root LSPatch with Developer Options OFF), 60s Settings Short, and rock-solid OTA update check.',
            ]);
        }
    }

    public function down(): void
    {
        //
    }
};

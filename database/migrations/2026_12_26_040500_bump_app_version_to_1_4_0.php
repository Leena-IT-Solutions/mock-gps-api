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
                'app_version_name' => '1.4.0',
                'app_version_code' => 11,
                'app_release_notes' => 'New v1.4.0: Added Smart Phone-Brand Setup Assistant with Floating Step Bubble (Xiaomi, Vivo, Realme, OnePlus, Samsung, Motorola), Dual-Mode Stealth Hook Engine (LSPosed / No-Root LSPatch support with Developer Options OFF & isMock=false), and 60s Settings YouTube Short.',
            ]);
        }
    }

    public function down(): void
    {
        //
    }
};

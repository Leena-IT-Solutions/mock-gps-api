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
                'app_version_name' => '1.3.3',
                'app_version_code' => 7,
                'app_release_notes' => 'Redesigned 3-Tab Multi-Page App UI (Map Studio, Pro Plan & Account, Engine & Settings), automatic in-app update banner, and 2Hz Google Play FusedLocationProvider for WhatsApp & Maps.',
            ]);
        }
    }

    public function down(): void
    {
        //
    }
};

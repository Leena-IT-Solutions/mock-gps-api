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
                'app_version_name' => '1.3.4',
                'app_version_code' => 8,
                'app_release_notes' => 'Smart 2-Step Mobile Number Login & Instant 3-Day Free Trial Registration, 3-Tab Multi-Page UI, and 2Hz Fused GPS for WhatsApp & Maps.',
            ]);
        }
    }

    public function down(): void
    {
        //
    }
};

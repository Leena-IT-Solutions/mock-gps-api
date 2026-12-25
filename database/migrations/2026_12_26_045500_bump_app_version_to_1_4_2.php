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
                'app_version_name' => '1.4.2',
                'app_version_code' => 13,
                'app_release_notes' => 'New v1.4.2: Clean 2-Tab Settings UI (Engine Setup | Help & Updates) with mutually exclusive Dev Mode vs. Stealth Mode switcher, Phone-Brand Floating Bubble Guide, and 60s Settings Short.',
            ]);
        }
    }

    public function down(): void
    {
        //
    }
};

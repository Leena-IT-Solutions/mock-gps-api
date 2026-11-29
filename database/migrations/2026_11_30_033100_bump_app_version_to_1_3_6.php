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
                'app_version_name' => '1.3.6',
                'app_version_code' => 10,
                'app_release_notes' => 'Added in-app YouTube Setup & Feature Video Guide button on Settings & Login screens, WhatsApp 6-digit OTP verification & Forgot Password, and 3-Tab Multi-Page UI.',
            ]);
        }
    }

    public function down(): void
    {
        //
    }
};

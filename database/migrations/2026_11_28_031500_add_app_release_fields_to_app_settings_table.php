<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('app_settings', 'app_version_name')) {
                $table->string('app_version_name')->default('1.3.2')->after('razorpay_key_secret');
            }
            if (! Schema::hasColumn('app_settings', 'app_version_code')) {
                $table->integer('app_version_code')->default(6)->after('app_version_name');
            }
            if (! Schema::hasColumn('app_settings', 'app_release_notes')) {
                $table->text('app_release_notes')->nullable()->after('app_version_code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            $table->dropColumn(['app_version_name', 'app_version_code', 'app_release_notes']);
        });
    }
};

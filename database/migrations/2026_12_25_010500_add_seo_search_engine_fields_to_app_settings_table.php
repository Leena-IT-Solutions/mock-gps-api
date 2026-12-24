<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('app_settings', 'google_site_verification')) {
                $table->string('google_site_verification')->nullable()->after('meta_pixel_id');
            }
            if (! Schema::hasColumn('app_settings', 'bing_site_verification')) {
                $table->string('bing_site_verification')->nullable()->after('google_site_verification');
            }
            if (! Schema::hasColumn('app_settings', 'yandex_site_verification')) {
                $table->string('yandex_site_verification')->nullable()->after('bing_site_verification');
            }
            if (! Schema::hasColumn('app_settings', 'google_analytics_id')) {
                $table->string('google_analytics_id')->nullable()->after('yandex_site_verification');
            }
            if (! Schema::hasColumn('app_settings', 'indexnow_key')) {
                $table->string('indexnow_key', 64)->nullable()->after('google_analytics_id');
            }
            if (! Schema::hasColumn('app_settings', 'indexnow_last_pinged_at')) {
                $table->timestamp('indexnow_last_pinged_at')->nullable()->after('indexnow_key');
            }
            if (! Schema::hasColumn('app_settings', 'indexnow_last_status')) {
                $table->string('indexnow_last_status', 500)->nullable()->after('indexnow_last_pinged_at');
            }
        });

        // Pre-populate a 32-character hexadecimal IndexNow key on existing settings row
        $existing = DB::table('app_settings')->where('id', 1)->first();
        if ($existing && empty($existing->indexnow_key)) {
            DB::table('app_settings')
                ->where('id', 1)
                ->update(['indexnow_key' => bin2hex(random_bytes(16))]);
        }
    }

    public function down(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            $cols = array_filter([
                'google_site_verification',
                'bing_site_verification',
                'yandex_site_verification',
                'google_analytics_id',
                'indexnow_key',
                'indexnow_last_pinged_at',
                'indexnow_last_status',
            ], fn (string $col) => Schema::hasColumn('app_settings', $col));

            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};

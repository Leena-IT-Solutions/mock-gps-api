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
            if (! Schema::hasColumn('app_settings', 'whatsapp_phone_number_id')) {
                $table->string('whatsapp_phone_number_id')->nullable()->after('meta_pixel_id');
            }
            if (! Schema::hasColumn('app_settings', 'whatsapp_business_account_id')) {
                $table->string('whatsapp_business_account_id')->nullable()->after('whatsapp_phone_number_id');
            }
            if (! Schema::hasColumn('app_settings', 'whatsapp_otp_template')) {
                $table->string('whatsapp_otp_template')->nullable()->default('otp_turf_booking')->after('whatsapp_business_account_id');
            }
            if (! Schema::hasColumn('app_settings', 'whatsapp_access_token')) {
                $table->text('whatsapp_access_token')->nullable()->after('whatsapp_otp_template');
            }
        });

        if (! Schema::hasTable('whatsapp_otps')) {
            Schema::create('whatsapp_otps', function (Blueprint $table) {
                $table->id();
                $table->string('mobile', 25)->index();
                $table->string('otp', 10);
                $table->string('purpose', 30)->default('verification'); // registration, reset_password, login_otp
                $table->timestamp('expires_at');
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();
            });
        }

        // Pre-seed production Meta WhatsApp Business Cloud API credentials and bump app version to 1.3.5
        if (Schema::hasTable('app_settings')) {
            DB::table('app_settings')->where('id', 1)->update([
                'whatsapp_phone_number_id' => '1235536072981098',
                'whatsapp_business_account_id' => '2934433673575027',
                'whatsapp_otp_template' => 'otp_turf_booking',
                'whatsapp_access_token' => 'EAAUBGZBnC77YBSDzLTaqC8WvRPKn2YDPsZBjtmacAtl1fwh3I9kQoZCTzAbponWdU5l97FCwhRfQWI5Mk6ZBvfP3KHqR2qoj3DVrz07QtIa157hkzOLqOh54ixrywHfKGPH3d6ZACx6gwSZBAYNMDZAmGTkEYKYRS0Ccrk7D3U6sKmQ0isARVPxAqiuMZAVdEgZDZD',
                'app_version_name' => '1.3.5',
                'app_version_code' => 9,
                'app_release_notes' => 'Added WhatsApp OTP verification for New User 3-Day Free Trial registration, Forgot Password & Login via WhatsApp OTP, 3-Tab Multi-Page UI, and 2Hz Fused GPS for WhatsApp & Maps.',
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_otps');
        Schema::table('app_settings', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp_phone_number_id',
                'whatsapp_business_account_id',
                'whatsapp_otp_template',
                'whatsapp_access_token',
            ]);
        });
    }
};

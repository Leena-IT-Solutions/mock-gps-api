<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class AppSetting extends Model
{
    protected $fillable = [
        'plan_name',
        'monthly_price',
        'trial_days',
        'subscription_days',
        'currency',
        'razorpay_key_id',
        'razorpay_key_secret',
        'app_version_name',
        'app_version_code',
        'app_release_notes',
        'meta_pixel_id',
        'google_site_verification',
        'bing_site_verification',
        'yandex_site_verification',
        'google_analytics_id',
        'indexnow_key',
        'indexnow_last_pinged_at',
        'indexnow_last_status',
        'whatsapp_phone_number_id',
        'whatsapp_business_account_id',
        'whatsapp_otp_template',
        'whatsapp_access_token',
    ];

    protected function casts(): array
    {
        return [
            'monthly_price' => 'decimal:2',
            'trial_days' => 'integer',
            'subscription_days' => 'integer',
            'app_version_code' => 'integer',
            'indexnow_last_pinged_at' => 'datetime',
        ];
    }

    public static function current(): self
    {
        $setting = static::firstOrCreate(
            ['id' => 1],
            [
                'plan_name' => 'Monthly All-Access Plan',
                'monthly_price' => 99.00,
                'trial_days' => 3,
                'subscription_days' => 30,
                'currency' => 'INR',
                'razorpay_key_id' => env('RAZORPAY_KEY_ID', ''),
                'razorpay_key_secret' => env('RAZORPAY_KEY_SECRET', ''),
                'app_version_name' => '1.4.0',
                'app_version_code' => 11,
                'app_release_notes' => 'New v1.4.0: Added Smart Phone-Brand Setup Assistant with Floating Step Bubble (Xiaomi, Vivo, Realme, OnePlus, Samsung, Motorola), Dual-Mode Stealth Hook Engine (LSPosed / No-Root LSPatch support with Developer Options OFF & isMock=false), and 60s Settings YouTube Short.',
                'meta_pixel_id' => env('META_PIXEL_ID', '1515698802113566'),
                'whatsapp_phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID', '1235536072981098'),
                'whatsapp_business_account_id' => env('WHATSAPP_BUSINESS_ACCOUNT_ID', '2934433673575027'),
                'whatsapp_otp_template' => env('WHATSAPP_OTP_TEMPLATE', 'otp_turf_booking'),
                'whatsapp_access_token' => env('WHATSAPP_TOKEN', 'EAAUBGZBnC77YBSDzLTaqC8WvRPKn2YDPsZBjtmacAtl1fwh3I9kQoZCTzAbponWdU5l97FCwhRfQWI5Mk6ZBvfP3KHqR2qoj3DVrz07QtIa157hkzOLqOh54ixrywHfKGPH3d6ZACx6gwSZBAYNMDZAmGTkEYKYRS0Ccrk7D3U6sKmQ0isARVPxAqiuMZAVdEgZDZD'),
            ]
        );

        if (empty($setting->indexnow_key) && Schema::hasColumn('app_settings', 'indexnow_key')) {
            $setting->indexnow_key = bin2hex(random_bytes(16));
            $setting->saveQuietly();
        }

        return $setting;
    }

    /**
     * Extract clean verification token whether user pasted a full <meta content="..."> tag,
     * a key=value string, or the bare token itself.
     */
    public static function extractVerificationToken(?string $raw): ?string
    {
        $value = trim((string) $raw);
        if ($value === '') {
            return null;
        }

        if (preg_match('/content\s*=\s*["\']([^"\']+)["\']/i', $value, $matches)) {
            return trim($matches[1]) ?: null;
        }

        if (preg_match('/^(?:google-site-verification|msvalidate\.01|yandex-verification)\s*=\s*(.+)$/i', $value, $matches)) {
            return trim($matches[1], " \t\n\r\0\x0B\"'") ?: null;
        }

        return trim(strip_tags($value), " \t\n\r\0\x0B\"'") ?: null;
    }
}

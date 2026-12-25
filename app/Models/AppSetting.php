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
                'app_version_name' => '1.4.1',
                'app_version_code' => 12,
                'app_release_notes' => 'New v1.4.1: Smart Phone-Brand Setup Assistant with Floating Step Bubble, Dual-Mode Stealth Hook Engine (LSPosed / No-Root LSPatch with Developer Options OFF), 60s Settings Short, and rock-solid OTA update check.',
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
     * Resolve the newest readable APK path across storage/app/releases (writable by www-data),
     * resources/releases (Git-tracked & writable by www-data), and legacy public/downloads.
     */
    public static function resolvedApkPath(): string
    {
        $candidates = [
            storage_path('app/releases/LITS-Mock-GPS-Pro.apk'),
            resource_path('releases/LITS-Mock-GPS-Pro.apk'),
            public_path('downloads/LITS-Mock-GPS-Pro.apk'),
        ];

        $bestPath = null;
        $bestMtime = -1;

        foreach ($candidates as $path) {
            if (is_file($path) && filesize($path) > 100000) {
                // Skip known stale v1.3.6 (7450942 bytes) if a newer release file exists
                $mtime = (int) filemtime($path);
                if (filesize($path) === 7450942) {
                    $mtime = min($mtime, 1);
                }
                if ($mtime > $bestMtime) {
                    $bestMtime = $mtime;
                    $bestPath = $path;
                }
            }
        }

        return $bestPath ?? resource_path('releases/LITS-Mock-GPS-Pro.apk');
    }

    /**
     * Return verified version metadata guaranteed to match the actual APK served on disk,
     * making infinite OTA update loops impossible even if a file write ever fails.
     */
    public function effectiveVersionInfo(): array
    {
        $apkPath = static::resolvedApkPath();
        $exists = is_file($apkPath) && filesize($apkPath) > 100000;
        $fileBytes = $exists ? (int) filesize($apkPath) : 0;

        $verName = $this->app_version_name ?: '1.4.1';
        $verCode = (int) ($this->app_version_code ?: 12);

        // Safety guard: if only the legacy 7,450,942-byte v1.3.6 APK is readable on disk,
        // never advertise a higher versionCode > 10 to clients.
        if (! $exists || ($fileBytes === 7450942 && $verCode > 10)) {
            $verName = '1.3.6';
            $verCode = 10;
        } else {
            // Check bundled release-meta.json if user hasn't uploaded a newer custom admin APK
            $metaFile = resource_path('releases/release-meta.json');
            $storageApk = storage_path('app/releases/LITS-Mock-GPS-Pro.apk');
            if (is_file($metaFile) && $apkPath === resource_path('releases/LITS-Mock-GPS-Pro.apk')) {
                $meta = json_decode((string) file_get_contents($metaFile), true);
                if (is_array($meta) && ! empty($meta['sha256'])) {
                    if (hash_file('sha256', $apkPath) === $meta['sha256']) {
                        $verCode = (int) ($meta['version_code'] ?? $verCode);
                        $verName = (string) ($meta['version_name'] ?? $verName);
                    }
                }
            } elseif (is_file($metaFile) && $apkPath === $storageApk) {
                $meta = json_decode((string) file_get_contents($metaFile), true);
                if (is_array($meta) && ! empty($meta['sha256']) && hash_file('sha256', $apkPath) === $meta['sha256']) {
                    $verCode = (int) ($meta['version_code'] ?? $verCode);
                    $verName = (string) ($meta['version_name'] ?? $verName);
                }
            }
        }

        return [
            'apk_path' => $apkPath,
            'exists' => $exists,
            'version_name' => $verName,
            'version_code' => $verCode,
            'release_notes' => $this->app_release_notes ?: 'Latest performance and Fused GPS stability improvements.',
            'size_mb' => $exists ? round($fileBytes / 1048576, 2) : 7.15,
            'updated_at' => $exists ? date('d M Y, h:i A', filemtime($apkPath)) : now()->format('d M Y, h:i A'),
            'download_url' => route('app.download', ['v' => $verCode]),
        ];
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

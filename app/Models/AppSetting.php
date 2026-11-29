<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        ];
    }

    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'plan_name' => 'Monthly All-Access Plan',
                'monthly_price' => 99.00,
                'trial_days' => 3,
                'subscription_days' => 30,
                'currency' => 'INR',
                'razorpay_key_id' => env('RAZORPAY_KEY_ID', ''),
                'razorpay_key_secret' => env('RAZORPAY_KEY_SECRET', ''),
                'app_version_name' => '1.3.5',
                'app_version_code' => 9,
                'app_release_notes' => 'Added WhatsApp OTP verification for New User 3-Day Free Trial registration, Forgot Password & Login via WhatsApp OTP, 3-Tab Multi-Page UI, and 2Hz Fused GPS for WhatsApp & Maps.',
                'meta_pixel_id' => env('META_PIXEL_ID', '1515698802113566'),
                'whatsapp_phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID', '1235536072981098'),
                'whatsapp_business_account_id' => env('WHATSAPP_BUSINESS_ACCOUNT_ID', '2934433673575027'),
                'whatsapp_otp_template' => env('WHATSAPP_OTP_TEMPLATE', 'otp_turf_booking'),
                'whatsapp_access_token' => env('WHATSAPP_TOKEN', 'EAAUBGZBnC77YBSDzLTaqC8WvRPKn2YDPsZBjtmacAtl1fwh3I9kQoZCTzAbponWdU5l97FCwhRfQWI5Mk6ZBvfP3KHqR2qoj3DVrz07QtIa157hkzOLqOh54ixrywHfKGPH3d6ZACx6gwSZBAYNMDZAmGTkEYKYRS0Ccrk7D3U6sKmQ0isARVPxAqiuMZAVdEgZDZD'),
            ]
        );
    }
}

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
                'app_version_name' => '1.3.4',
                'app_version_code' => 8,
                'app_release_notes' => 'Smart 2-Step Mobile Number Login & Instant 3-Day Free Trial Registration, 3-Tab Multi-Page UI, and 2Hz Fused GPS for WhatsApp & Maps.',
                'meta_pixel_id' => env('META_PIXEL_ID', ''),
            ]
        );
    }
}

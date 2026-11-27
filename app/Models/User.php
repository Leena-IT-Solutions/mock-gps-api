<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'password',
        'role',
        'subscription_status',
        'trial_ends_at',
        'subscription_ends_at',
        'device_id',
        'device_model',
        'android_version',
        'app_version',
        'is_mocking',
        'current_mock_mode',
        'last_mock_lat',
        'last_mock_lng',
        'last_seen_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'trial_ends_at' => 'datetime',
            'subscription_ends_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'is_mocking' => 'boolean',
            'last_mock_lat' => 'float',
            'last_mock_lng' => 'float',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function mockLogs(): HasMany
    {
        return $this->hasMany(MockLog::class);
    }

    public function hasActiveSubscription(): bool
    {
        if (! $this->subscription_ends_at) {
            return false;
        }

        return $this->subscription_ends_at->isFuture();
    }

    public function effectiveStatus(): string
    {
        if (! $this->hasActiveSubscription()) {
            return 'expired';
        }

        return $this->subscription_status === 'trial' ? 'trial' : 'active';
    }

    public function subscriptionSummary(): array
    {
        $settings = AppSetting::current();
        $isActive = $this->hasActiveSubscription();
        $status = $this->effectiveStatus();
        $endsAt = $this->subscription_ends_at;

        $secondsRemaining = $isActive && $endsAt ? max(0, now()->diffInSeconds($endsAt, false)) : 0;
        $daysRemaining = (int) ceil($secondsRemaining / 86400);
        $hoursRemaining = (int) ceil($secondsRemaining / 3600);

        return [
            'is_active' => $isActive,
            'status' => $status, // trial, active, expired
            'plan_name' => $status === 'trial' ? "{$settings->trial_days}-Day Free Trial" : $settings->plan_name,
            'monthly_price' => (float) $settings->monthly_price,
            'currency' => $settings->currency,
            'trial_days' => $settings->trial_days,
            'subscription_days' => $settings->subscription_days,
            'expires_at' => $endsAt?->toIso8601String(),
            'expires_at_formatted' => $endsAt?->format('d M Y, h:i A') ?? 'Expired',
            'days_remaining' => $daysRemaining,
            'hours_remaining' => $hoursRemaining,
            'razorpay_key_id' => $settings->razorpay_key_id ?: config('services.razorpay.key_id', ''),
        ];
    }
}

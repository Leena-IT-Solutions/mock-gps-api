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

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            $settings = AppSetting::current();
            $trialDays = max(1, (int) $settings->trial_days);

            if (empty($user->subscription_status)) {
                $user->subscription_status = 'trial';
            }
            if (empty($user->trial_ends_at)) {
                $user->trial_ends_at = now()->addDays($trialDays);
            }
            if (empty($user->subscription_ends_at)) {
                $user->subscription_ends_at = $user->trial_ends_at;
            }
        });

        static::created(function (User $user) {
            if ($user->subscription_status === 'trial' && ! $user->subscriptions()->exists()) {
                $settings = AppSetting::current();
                $trialDays = max(1, (int) $settings->trial_days);
                Subscription::create([
                    'user_id' => $user->id,
                    'plan_name' => "{$trialDays}-Day Free Trial",
                    'type' => 'trial',
                    'amount' => 0.00,
                    'currency' => $settings->currency ?: 'INR',
                    'status' => 'paid',
                    'starts_at' => now(),
                    'expires_at' => $user->subscription_ends_at ?? now()->addDays($trialDays),
                ]);
            }
        });
    }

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

    /**
     * Auto-heal any user registered without a trial record so their 3-Day Free Trial starts properly.
     */
    public function ensureTrialInitialized(): void
    {
        if ($this->subscription_ends_at === null || ($this->created_at && $this->trial_ends_at && $this->trial_ends_at->lte($this->created_at) && ! $this->subscriptions()->exists())) {
            $settings = AppSetting::current();
            $trialDays = max(1, (int) $settings->trial_days);
            $baseTime = $this->created_at ?? now();
            $trialEnd = $baseTime->copy()->addDays($trialDays);

            $this->forceFill([
                'subscription_status' => 'trial',
                'trial_ends_at' => $trialEnd,
                'subscription_ends_at' => $trialEnd,
            ])->saveQuietly();

            if (! $this->subscriptions()->exists()) {
                Subscription::create([
                    'user_id' => $this->id,
                    'plan_name' => "{$trialDays}-Day Free Trial",
                    'type' => 'trial',
                    'amount' => 0.00,
                    'currency' => $settings->currency ?: 'INR',
                    'status' => 'paid',
                    'starts_at' => $baseTime,
                    'expires_at' => $trialEnd,
                ]);
            }
        }
    }

    public function hasActiveSubscription(): bool
    {
        $this->ensureTrialInitialized();

        if (! $this->subscription_ends_at) {
            return false;
        }

        return $this->subscription_ends_at->isFuture();
    }

    public function effectiveStatus(): string
    {
        $this->ensureTrialInitialized();

        if (! $this->hasActiveSubscription()) {
            return 'expired';
        }

        return $this->subscription_status === 'trial' ? 'trial' : 'active';
    }

    public function subscriptionSummary(): array
    {
        $this->ensureTrialInitialized();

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
            'latest_version_name' => $settings->app_version_name ?: '1.3.2',
            'latest_version_code' => (int) ($settings->app_version_code ?: 6),
            'release_notes' => $settings->app_release_notes ?: 'Latest performance and Fused GPS stability improvements.',
            'download_url' => url('/download-app'),
        ];
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register a new user and automatically grant the 3-Day Free Trial.
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'mobile' => ['required', 'string', 'max:20', 'unique:users,mobile'],
            'password' => ['required', 'string', 'min:6'],
            'device_id' => ['nullable', 'string', 'max:255'],
            'device_model' => ['nullable', 'string', 'max:255'],
            'android_version' => ['nullable', 'string', 'max:50'],
            'app_version' => ['nullable', 'string', 'max:50'],
        ]);

        $settings = AppSetting::current();
        $trialDays = max(1, (int) $settings->trial_days);

        // If this device_id already used a free trial on another account, prevent infinite trial abuse
        $deviceAlreadyUsedTrial = false;
        if (! empty($validated['device_id'])) {
            $deviceAlreadyUsedTrial = User::where('device_id', $validated['device_id'])->exists();
        }

        $trialEndsAt = $deviceAlreadyUsedTrial ? now()->subMinute() : now()->addDays($trialDays);
        $subStatus = $deviceAlreadyUsedTrial ? 'expired' : 'trial';

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'mobile' => $validated['mobile'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
            'role' => 'user',
            'subscription_status' => $subStatus,
            'trial_ends_at' => $trialEndsAt,
            'subscription_ends_at' => $trialEndsAt,
            'device_id' => $validated['device_id'] ?? null,
            'device_model' => $validated['device_model'] ?? null,
            'android_version' => $validated['android_version'] ?? null,
            'app_version' => $validated['app_version'] ?? null,
            'last_seen_at' => now(),
        ]);

        if (! $deviceAlreadyUsedTrial) {
            Subscription::create([
                'user_id' => $user->id,
                'plan_name' => "{$trialDays}-Day Free Trial",
                'type' => 'trial',
                'amount' => 0.00,
                'currency' => $settings->currency,
                'status' => 'paid',
                'starts_at' => now(),
                'expires_at' => $trialEndsAt,
            ]);
        }

        $token = $user->createToken($validated['device_model'] ?? 'android-app')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => $deviceAlreadyUsedTrial
                ? 'Account created! Free trial was already used on this device. Please subscribe for ₹' . (int) $settings->monthly_price . '/month.'
                : "Welcome! Your {$trialDays}-Day Free Trial is now active.",
            'token' => $token,
            'user' => $user,
            'subscription' => $user->subscriptionSummary(),
        ], 201);
    }

    /**
     * Authenticate user via email or mobile and return Sanctum token + subscription state.
     */
    public function login(Request $request): JsonResponse
    {
        $identifier = $request->input('login')
            ?? $request->input('email')
            ?? $request->input('mobile');

        $request->merge(['identifier' => $identifier]);

        $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
            'device_id' => ['nullable', 'string', 'max:255'],
            'device_model' => ['nullable', 'string', 'max:255'],
            'android_version' => ['nullable', 'string', 'max:50'],
            'app_version' => ['nullable', 'string', 'max:50'],
        ]);

        $field = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';

        $user = User::where($field, $identifier)->first();

        if (! $user || ! Hash::check($request->string('password'), $user->password)) {
            throw ValidationException::withMessages([
                'login' => [__('Invalid email/mobile or password.')],
            ]);
        }

        // Device lock check (if user is not admin and already bound to a different device_id)
        $incomingDeviceId = $request->input('device_id');
        if ($incomingDeviceId && $user->device_id && $user->device_id !== $incomingDeviceId && $user->role !== 'admin') {
            return response()->json([
                'status' => false,
                'message' => 'This subscription is already bound to another phone (' . ($user->device_model ?: 'Registered Device') . '). Please contact admin to reset your device.',
            ], 403);
        }

        $user->update([
            'device_id' => $incomingDeviceId ?: $user->device_id,
            'device_model' => $request->input('device_model') ?: $user->device_model,
            'android_version' => $request->input('android_version') ?: $user->android_version,
            'app_version' => $request->input('app_version') ?: $user->app_version,
            'last_seen_at' => now(),
            'subscription_status' => $user->effectiveStatus(),
        ]);

        $tokenName = $request->input('device_model', 'android-app');
        $token = $user->createToken($tokenName)->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user' => $user,
            'subscription' => $user->subscriptionSummary(),
        ]);
    }

    /**
     * Revoke current access token.
     */
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user) {
            $user->update(['is_mocking' => false]);
            $user->currentAccessToken()?->delete();
        }

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully',
        ]);
    }

    /**
     * Return currently authenticated user & live subscription state.
     */
    public function user(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'status' => true,
            'user' => $user,
            'subscription' => $user->subscriptionSummary(),
        ]);
    }
}

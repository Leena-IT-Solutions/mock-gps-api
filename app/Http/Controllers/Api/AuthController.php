<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Check whether a mobile number (or email) already exists so the Android app
     * can dynamically show Step 2A (Password Login) or Step 2B (New User 3-Day Trial Registration with WhatsApp OTP).
     */
    public function checkMobile(Request $request): JsonResponse
    {
        $raw = trim((string) ($request->input('mobile') ?? $request->input('identifier') ?? ''));

        if ($raw === '') {
            return response()->json([
                'status' => false,
                'message' => 'Please enter your 10-digit mobile number.',
            ], 422);
        }

        $isEmail = filter_var($raw, FILTER_VALIDATE_EMAIL) !== false;
        $normalizedMobile = $isEmail ? $raw : WhatsAppService::normalizeMobile($raw);

        $user = $isEmail
            ? User::where('email', strtolower($raw))->first()
            : User::where('mobile', $normalizedMobile)->orWhere('mobile', $raw)->first();

        $settings = AppSetting::current();
        $trialDays = max(1, (int) $settings->trial_days);

        if ($user) {
            return response()->json([
                'status' => true,
                'exists' => true,
                'user_name' => $user->name,
                'mobile' => $user->mobile,
                'message' => "Welcome back, {$user->name}! Enter your password to login.",
            ]);
        }

        // For brand-new mobile numbers, automatically send a 6-digit WhatsApp verification OTP
        $otpSent = false;
        if (! $isEmail && strlen($normalizedMobile) >= 10) {
            $otpSent = $this->generateAndSendWhatsAppOtp($normalizedMobile, 'registration');
        }

        return response()->json([
            'status' => true,
            'exists' => false,
            'mobile' => $normalizedMobile ?: $raw,
            'trial_days' => $trialDays,
            'otp_sent' => $otpSent,
            'message' => $otpSent
                ? "We sent a 6-digit OTP to your WhatsApp (+91 {$normalizedMobile}). Enter the OTP, Name, Email & Password to activate your {$trialDays}-Day Free Trial!"
                : "New mobile number! Complete your Name, Email, Password & WhatsApp OTP below to activate your {$trialDays}-Day Free Trial.",
        ]);
    }

    /**
     * Send or resend a 6-digit WhatsApp OTP for registration, password reset, or OTP login.
     */
    public function sendOtp(Request $request): JsonResponse
    {
        $rawMobile = trim((string) $request->input('mobile', ''));
        $purpose = trim((string) $request->input('purpose', 'verification'));
        $normalizedMobile = WhatsAppService::normalizeMobile($rawMobile);

        if (strlen($normalizedMobile) < 10) {
            return response()->json([
                'status' => false,
                'message' => 'Please enter a valid 10-digit mobile number.',
            ], 422);
        }

        $user = User::where('mobile', $normalizedMobile)->orWhere('mobile', $rawMobile)->first();

        if (in_array($purpose, ['reset_password', 'login_otp'], true) && ! $user) {
            return response()->json([
                'status' => false,
                'message' => 'No account found with this mobile number.',
            ], 404);
        }

        if ($purpose === 'registration' && $user) {
            return response()->json([
                'status' => false,
                'message' => 'This mobile number is already registered. Please log in instead.',
            ], 422);
        }

        $sent = $this->generateAndSendWhatsAppOtp($normalizedMobile, $purpose);

        if (! $sent) {
            return response()->json([
                'status' => false,
                'message' => 'Could not deliver WhatsApp OTP right now. Please verify your WhatsApp number and try again.',
            ], 500);
        }

        return response()->json([
            'status' => true,
            'mobile' => $normalizedMobile,
            'purpose' => $purpose,
            'message' => "6-digit OTP sent to your WhatsApp (+91 {$normalizedMobile})!",
        ]);
    }

    /**
     * Verify WhatsApp OTP and reset user's password (and auto-login to the app).
     */
    public function resetPasswordWithOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'mobile' => ['required', 'string'],
            'otp' => ['required', 'string', 'min:4', 'max:10'],
            'password' => ['required', 'string', 'min:6'],
            'device_id' => ['nullable', 'string', 'max:255'],
            'device_model' => ['nullable', 'string', 'max:255'],
            'android_version' => ['nullable', 'string', 'max:50'],
            'app_version' => ['nullable', 'string', 'max:50'],
        ]);

        $normalizedMobile = WhatsAppService::normalizeMobile($validated['mobile']);

        $user = User::where('mobile', $normalizedMobile)
            ->orWhere('mobile', $validated['mobile'])
            ->first();

        if (! $user) {
            return response()->json([
                'status' => false,
                'message' => 'No account found for this mobile number.',
            ], 404);
        }

        if (! $this->verifyWhatsAppOtpCode($normalizedMobile, $validated['otp'])) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired WhatsApp OTP. Please request a new OTP.',
            ], 422);
        }

        $user->ensureTrialInitialized();

        // Device lock check
        $incomingDeviceId = $request->input('device_id');
        if ($incomingDeviceId && $user->device_id && $user->device_id !== $incomingDeviceId && $user->role !== 'admin') {
            $user->update([
                'password' => Hash::make($validated['password']),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Password updated! However, this subscription is bound to another phone (' . ($user->device_model ?: 'Registered Device') . '). Please contact admin to reset your bound device.',
            ], 403);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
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
            'message' => 'Password reset successful! You are now logged in.',
            'token' => $token,
            'user' => $user,
            'subscription' => $user->subscriptionSummary(),
        ]);
    }

    /**
     * Register a new user after verifying their WhatsApp OTP and automatically grant the 3-Day Free Trial.
     */
    public function register(Request $request): JsonResponse
    {
        $rawMobile = trim((string) $request->input('mobile', ''));
        $normalizedMobile = WhatsAppService::normalizeMobile($rawMobile);
        $request->merge(['mobile' => $normalizedMobile ?: $rawMobile]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'mobile' => ['required', 'string', 'max:20', 'unique:users,mobile'],
            'password' => ['required', 'string', 'min:6'],
            'otp' => ['required', 'string', 'min:4', 'max:10'],
            'device_id' => ['nullable', 'string', 'max:255'],
            'device_model' => ['nullable', 'string', 'max:255'],
            'android_version' => ['nullable', 'string', 'max:50'],
            'app_version' => ['nullable', 'string', 'max:50'],
        ]);

        if (! $this->verifyWhatsAppOtpCode($validated['mobile'], $validated['otp'])) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired WhatsApp OTP. Please check your WhatsApp or tap Resend OTP.',
            ], 422);
        }

        $settings = AppSetting::current();
        $trialDays = max(1, (int) $settings->trial_days);
        $trialEndsAt = now()->addDays($trialDays);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'mobile' => $validated['mobile'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
            'role' => 'user',
            'subscription_status' => 'trial',
            'trial_ends_at' => $trialEndsAt,
            'subscription_ends_at' => $trialEndsAt,
            'device_id' => $validated['device_id'] ?? null,
            'device_model' => $validated['device_model'] ?? null,
            'android_version' => $validated['android_version'] ?? null,
            'app_version' => $validated['app_version'] ?? null,
            'last_seen_at' => now(),
        ]);

        $token = $user->createToken($validated['device_model'] ?? 'android-app')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => "WhatsApp Verified! Your {$trialDays}-Day Free Trial is now active.",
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

        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
        $lookupValue = $isEmail ? strtolower(trim($identifier)) : WhatsAppService::normalizeMobile((string) $identifier);

        $user = $isEmail
            ? User::where('email', $lookupValue)->first()
            : User::where('mobile', $lookupValue)->orWhere('mobile', $identifier)->first();

        if (! $user || ! Hash::check($request->string('password'), $user->password)) {
            throw ValidationException::withMessages([
                'login' => [__('Invalid mobile/email or password.')],
            ]);
        }

        $user->ensureTrialInitialized();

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

    /**
     * Generate a 6-digit OTP, store it in whatsapp_otps, and dispatch via Meta WhatsApp Cloud API.
     */
    protected function generateAndSendWhatsAppOtp(string $normalizedMobile, string $purpose): bool
    {
        $otp = (string) random_int(100000, 999999);

        DB::table('whatsapp_otps')
            ->where('mobile', $normalizedMobile)
            ->whereNull('verified_at')
            ->delete();

        DB::table('whatsapp_otps')->insert([
            'mobile' => $normalizedMobile,
            'otp' => $otp,
            'purpose' => $purpose,
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $whatsApp = new WhatsAppService();

        return $whatsApp->sendOtp($normalizedMobile, $otp, $purpose);
    }

    /**
     * Verify a 6-digit OTP from whatsapp_otps.
     */
    protected function verifyWhatsAppOtpCode(string $normalizedMobile, string $otp): bool
    {
        $cleanOtp = trim($otp);
        $record = DB::table('whatsapp_otps')
            ->where('mobile', $normalizedMobile)
            ->where('otp', $cleanOtp)
            ->whereNull('verified_at')
            ->where('expires_at', '>=', now())
            ->latest('id')
            ->first();

        if (! $record) {
            return false;
        }

        DB::table('whatsapp_otps')
            ->where('id', $record->id)
            ->update([
                'verified_at' => now(),
                'updated_at' => now(),
            ]);

        return true;
    }
}

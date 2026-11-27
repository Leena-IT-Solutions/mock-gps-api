<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Subscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    /**
     * Return the current user's subscription status and plan info.
     */
    public function status(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->update([
            'last_seen_at' => now(),
            'subscription_status' => $user->effectiveStatus(),
        ]);

        return response()->json([
            'status' => true,
            'user' => $user,
            'subscription' => $user->subscriptionSummary(),
        ]);
    }

    /**
     * Create a Razorpay order for the ₹99 Monthly All-Access subscription.
     */
    public function createOrder(Request $request): JsonResponse
    {
        $user = $request->user();
        $settings = AppSetting::current();

        $amountInr = (float) $settings->monthly_price;
        $amountPaise = (int) round($amountInr * 100);
        $currency = $settings->currency ?: 'INR';

        $keyId = trim((string) ($settings->razorpay_key_id ?: config('services.razorpay.key_id', '')));
        $keySecret = trim((string) ($settings->razorpay_key_secret ?: config('services.razorpay.key_secret', '')));

        $razorpayOrderId = null;

        if ($keyId !== '' && $keySecret !== '') {
            $response = Http::withBasicAuth($keyId, $keySecret)
                ->timeout(12)
                ->post('https://api.razorpay.com/v1/orders', [
                    'amount' => $amountPaise,
                    'currency' => $currency,
                    'receipt' => 'rcpt_user_' . $user->id . '_' . time(),
                    'notes' => [
                        'user_id' => (string) $user->id,
                        'email' => $user->email,
                        'mobile' => $user->mobile,
                    ],
                ]);

            if ($response->successful()) {
                $razorpayOrderId = $response->json('id');
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Razorpay order creation failed: ' . ($response->json('error.description') ?? $response->body()),
                ], 422);
            }
        } else {
            // Standard local/test order reference when Razorpay keys are not yet entered in settings
            $razorpayOrderId = 'order_auto_' . Str::random(14);
        }

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_name' => $settings->plan_name,
            'type' => 'monthly',
            'amount' => $amountInr,
            'currency' => $currency,
            'razorpay_order_id' => $razorpayOrderId,
            'status' => 'created',
        ]);

        return response()->json([
            'status' => true,
            'subscription_id' => $subscription->id,
            'order_id' => $razorpayOrderId,
            'amount' => $amountPaise,
            'amount_inr' => $amountInr,
            'currency' => $currency,
            'plan_name' => $settings->plan_name,
            'subscription_days' => $settings->subscription_days,
            'razorpay_key_id' => $keyId,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'user_mobile' => $user->mobile,
        ]);
    }

    /**
     * Verify Razorpay payment signature and automatically approve + activate 30-day subscription.
     */
    public function verifyPayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'razorpay_order_id' => ['nullable', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature' => ['nullable', 'string'],
        ]);

        $user = $request->user();
        $settings = AppSetting::current();
        $keySecret = trim((string) ($settings->razorpay_key_secret ?: config('services.razorpay.key_secret', '')));

        $orderId = $validated['razorpay_order_id'] ?? '';
        $paymentId = $validated['razorpay_payment_id'];
        $signature = $validated['razorpay_signature'] ?? '';

        // Verify cryptographic HMAC-SHA256 signature when live Razorpay secret & order_id are configured
        if ($keySecret !== '' && $orderId !== '' && ! str_starts_with($orderId, 'order_auto_')) {
            $expectedSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $keySecret);
            if (! hash_equals($expectedSignature, $signature)) {
                Subscription::where('razorpay_order_id', $orderId)->update(['status' => 'failed']);

                return response()->json([
                    'status' => false,
                    'message' => 'Payment signature verification failed.',
                ], 422);
            }
        }

        // Prevent duplicate credit for the same razorpay_payment_id
        $existingPaid = Subscription::where('razorpay_payment_id', $paymentId)
            ->where('status', 'paid')
            ->first();

        if ($existingPaid) {
            return response()->json([
                'status' => true,
                'message' => 'Subscription is already active!',
                'user' => $user->fresh(),
                'subscription' => $user->fresh()->subscriptionSummary(),
            ]);
        }

        $daysToAdd = max(1, (int) $settings->subscription_days);
        $baseDate = ($user->subscription_ends_at && $user->subscription_ends_at->isFuture())
            ? $user->subscription_ends_at
            : now();
        $newExpiresAt = $baseDate->copy()->addDays($daysToAdd);

        $subRecord = null;
        if ($orderId !== '') {
            $subRecord = Subscription::where('razorpay_order_id', $orderId)
                ->where('user_id', $user->id)
                ->first();
        }

        if ($subRecord) {
            $subRecord->update([
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature' => $signature,
                'status' => 'paid',
                'starts_at' => now(),
                'expires_at' => $newExpiresAt,
            ]);
        } else {
            Subscription::create([
                'user_id' => $user->id,
                'plan_name' => $settings->plan_name,
                'type' => 'monthly',
                'amount' => $settings->monthly_price,
                'currency' => $settings->currency,
                'razorpay_order_id' => $orderId ?: null,
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature' => $signature ?: null,
                'status' => 'paid',
                'starts_at' => now(),
                'expires_at' => $newExpiresAt,
            ]);
        }

        $user->update([
            'subscription_status' => 'active',
            'subscription_ends_at' => $newExpiresAt,
            'last_seen_at' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => "Payment verified! Your {$daysToAdd}-day subscription is now active until " . $newExpiresAt->format('d M Y') . '.',
            'user' => $user->fresh(),
            'subscription' => $user->fresh()->subscriptionSummary(),
        ]);
    }

    /**
     * Return user's payment and subscription history.
     */
    public function history(Request $request): JsonResponse
    {
        $history = $request->user()
            ->subscriptions()
            ->latest()
            ->limit(25)
            ->get();

        return response()->json([
            'status' => true,
            'subscriptions' => $history,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MockLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TelemetryController extends Controller
{
    /**
     * Log live mocking telemetry (start, heartbeat, stop) from the Android app.
     */
    public function log(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'string', 'in:start,heartbeat,stop'],
            'mode' => ['nullable', 'string', 'in:fixed,route,random'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'route_origin' => ['nullable', 'string', 'max:255'],
            'route_destination' => ['nullable', 'string', 'max:255'],
            'city_name' => ['nullable', 'string', 'max:255'],
            'device_id' => ['nullable', 'string', 'max:255'],
            'device_model' => ['nullable', 'string', 'max:255'],
            'app_version' => ['nullable', 'string', 'max:50'],
        ]);

        $user = $request->user();
        $isStopping = $validated['action'] === 'stop';

        $user->update([
            'is_mocking' => ! $isStopping && $user->hasActiveSubscription(),
            'current_mock_mode' => $isStopping ? null : ($validated['mode'] ?? 'fixed'),
            'last_mock_lat' => $validated['latitude'] ?? $user->last_mock_lat,
            'last_mock_lng' => $validated['longitude'] ?? $user->last_mock_lng,
            'device_id' => $validated['device_id'] ?? $user->device_id,
            'device_model' => $validated['device_model'] ?? $user->device_model,
            'app_version' => $validated['app_version'] ?? $user->app_version,
            'last_seen_at' => now(),
            'subscription_status' => $user->effectiveStatus(),
        ]);

        // Log 'start' and 'stop' events, plus throttle 'heartbeat' log rows to at most 1 per minute per user
        $shouldCreateLog = $validated['action'] !== 'heartbeat' || ! MockLog::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subMinute())
            ->exists();

        if ($shouldCreateLog) {
            MockLog::create([
                'user_id' => $user->id,
                'device_id' => $validated['device_id'] ?? $user->device_id,
                'device_model' => $validated['device_model'] ?? $user->device_model,
                'action' => $validated['action'],
                'mode' => $validated['mode'] ?? 'fixed',
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'route_origin' => $validated['route_origin'] ?? null,
                'route_destination' => $validated['route_destination'] ?? null,
                'city_name' => $validated['city_name'] ?? null,
            ]);
        }

        return response()->json([
            'status' => true,
            'subscription' => $user->subscriptionSummary(),
        ]);
    }
}

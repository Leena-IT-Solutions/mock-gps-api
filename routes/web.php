<?php

use App\Models\AppSetting;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

// Public Android APK Download & Update Route
Route::get('/download-app', function () {
    $settings = AppSetting::current();
    $version = $settings->app_version_name ?: '1.3.2';
    $apkPath = public_path('downloads/LITS-Mock-GPS-Pro.apk');

    if (! file_exists($apkPath)) {
        abort(404, 'APK file is currently being prepared. Please try again shortly.');
    }

    return response()->download(
        $apkPath,
        "LITS-Mock-GPS-Pro-v{$version}.apk",
        [
            'Content-Type' => 'application/vnd.android.package-archive',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]
    );
})->name('app.download');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::view('subscribers', 'subscribers')->name('subscribers');
    Route::view('payments', 'payments')->name('payments');
    Route::view('subscription-settings', 'subscription-settings')->name('subscription.settings');
    Route::view('profile', 'profile')->name('profile');

    // Admin Actions on Subscribers
    Route::post('/subscribers/{user}/extend', function (User $user) {
        $settings = AppSetting::current();
        $days = max(1, (int) $settings->subscription_days);
        $base = ($user->subscription_ends_at && $user->subscription_ends_at->isFuture())
            ? $user->subscription_ends_at
            : now();
        $newEnd = $base->copy()->addDays($days);

        $user->update([
            'subscription_status' => 'active',
            'subscription_ends_at' => $newEnd,
        ]);

        Subscription::create([
            'user_id' => $user->id,
            'plan_name' => $settings->plan_name . ' (Admin Extended)',
            'type' => 'admin_extension',
            'amount' => $settings->monthly_price,
            'currency' => $settings->currency,
            'status' => 'paid',
            'starts_at' => now(),
            'expires_at' => $newEnd,
        ]);

        return back()->with('status', "Extended {$user->name}'s subscription by {$days} days (until " . $newEnd->format('d M Y') . ').');
    })->name('subscribers.extend');

    Route::post('/subscribers/{user}/expire', function (User $user) {
        $user->update([
            'subscription_status' => 'expired',
            'subscription_ends_at' => now()->subMinute(),
            'is_mocking' => false,
        ]);

        return back()->with('status', "Marked {$user->name}'s subscription as expired.");
    })->name('subscribers.expire');

    Route::post('/subscribers/{user}/reset-device', function (User $user) {
        $user->update([
            'device_id' => null,
            'device_model' => null,
        ]);

        return back()->with('status', "Reset bound device for {$user->name}. They can now log in on a new phone.");
    })->name('subscribers.reset-device');

    Route::post('/subscribers/{user}/toggle-role', function (User $user) {
        $newRole = strtolower($user->role ?: 'user') === 'admin' ? 'user' : 'admin';
        $user->update(['role' => $newRole]);

        return back()->with('status', "Updated {$user->name}'s role to " . strtoupper($newRole) . '.');
    })->name('subscribers.toggle-role');

    // Update Subscription, Razorpay & App APK Release Settings
    Route::post('/subscription-settings', function (Request $request) {
        $validated = $request->validate([
            'plan_name' => ['required', 'string', 'max:255'],
            'monthly_price' => ['required', 'numeric', 'min:1'],
            'trial_days' => ['required', 'integer', 'min:0', 'max:365'],
            'subscription_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'razorpay_key_id' => ['nullable', 'string', 'max:255'],
            'razorpay_key_secret' => ['nullable', 'string', 'max:255'],
            'app_version_name' => ['required', 'string', 'max:50'],
            'app_version_code' => ['required', 'integer', 'min:1'],
            'app_release_notes' => ['nullable', 'string', 'max:2000'],
            'meta_pixel_id' => ['nullable', 'string', 'max:100'],
            'whatsapp_phone_number_id' => ['nullable', 'string', 'max:100'],
            'whatsapp_business_account_id' => ['nullable', 'string', 'max:100'],
            'whatsapp_otp_template' => ['nullable', 'string', 'max:100'],
            'whatsapp_access_token' => ['nullable', 'string', 'max:2000'],
            'apk_file' => ['nullable', 'file', 'max:102400'], // up to 100 MB
        ]);

        if ($request->hasFile('apk_file')) {
            $dir = public_path('downloads');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $request->file('apk_file')->move($dir, 'LITS-Mock-GPS-Pro.apk');
        }

        unset($validated['apk_file']);
        $settings = AppSetting::current();
        $settings->update($validated);

        return back()->with('status', 'Subscription, Razorpay & Android APK release settings saved successfully!');
    })->name('subscription.settings.update');

    // Git Self-Updater Routes
    Route::get('/git-info', function () {
        $basePath = base_path();

        $branch = trim(Process::path($basePath)->run('git -c safe.directory=* rev-parse --abbrev-ref HEAD')->output()) ?: 'N/A';
        $commit = trim(Process::path($basePath)->run('git -c safe.directory=* log -1 --format="%h - %s (%cr)"')->output()) ?: 'N/A';
        $remote = trim(Process::path($basePath)->run('git -c safe.directory=* config --get remote.origin.url')->output()) ?: 'No remote configured';
        $status = trim(Process::path($basePath)->run('git -c safe.directory=* status -s')->output());

        return response()->json([
            'status' => true,
            'branch' => $branch,
            'commit' => $commit,
            'remote' => $remote,
            'clean' => $status === '',
            'changes' => $status ?: 'Working tree clean',
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'timezone' => config('app.timezone'),
            'timestamp' => now()->format('d M Y, h:i:s A'),
        ]);
    })->name('git.info');

    Route::post('/git-update', function () {
        $basePath = base_path();
        $logs = [];

        $branch = trim(Process::path($basePath)->run('git -c safe.directory=* -c core.fileMode=false rev-parse --abbrev-ref HEAD')->output()) ?: 'main';
        $logs[] = '$ git fetch origin && git reset --hard origin/' . $branch;
        Process::path($basePath)->run("git -c safe.directory=* -c core.fileMode=false fetch origin {$branch} 2>&1");
        $pull = Process::path($basePath)->run("git -c safe.directory=* -c core.fileMode=false reset --hard origin/{$branch} 2>&1");
        $logs[] = trim($pull->output()) ?: 'Already up to date.';

        $logs[] = "\n$ php artisan migrate --force";
        Artisan::call('migrate', ['--force' => true]);
        $logs[] = trim(Artisan::output()) ?: 'Nothing to migrate.';

        $logs[] = "\n$ php artisan optimize:clear";
        Artisan::call('optimize:clear');
        $logs[] = trim(Artisan::output()) ?: 'Caches cleared successfully.';

        return response()->json([
            'status' => $pull->successful(),
            'output' => implode("\n", $logs),
            'timestamp' => now()->format('d M Y, h:i:s A'),
        ]);
    })->name('git.update');
});

require __DIR__.'/auth.php';

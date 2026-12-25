<?php

use App\Models\AppSetting;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

// Dynamic XML Sitemap with Google Image & Video SEO Extensions
Route::get('/sitemap.xml', function (Request $request) {
    $host = $request->getHost();
    $isLocal = in_array($host, ['localhost', '127.0.0.1'], true);
    $baseUrl = ($isLocal ? $request->getScheme() : 'https') . '://' . $request->getHttpHost();

    $apkPath = AppSetting::resolvedApkPath();
    $welcomePath = resource_path('views/welcome.blade.php');
    $latestMtime = max(
        file_exists($apkPath) ? (int) filemtime($apkPath) : 0,
        file_exists($welcomePath) ? (int) filemtime($welcomePath) : 0
    );
    $lastMod = $latestMtime > 0
        ? date('c', $latestMtime)
        : now()->toAtomString();

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"'
        . ' xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"'
        . ' xmlns:video="http://www.google.com/schemas/sitemap-video/1.1">' . "\n"
        . '  <url>' . "\n"
        . '    <loc>' . e($baseUrl . '/') . '</loc>' . "\n"
        . '    <lastmod>' . e($lastMod) . '</lastmod>' . "\n"
        . '    <changefreq>weekly</changefreq>' . "\n"
        . '    <priority>1.0</priority>' . "\n"
        . '    <image:image>' . "\n"
        . '      <image:loc>' . e($baseUrl . '/images/og-cover.jpg') . '</image:loc>' . "\n"
        . '      <image:title>Mock GPS Pro — 24/7 Android Fake GPS &amp; Route Simulator (No Root)</image:title>' . "\n"
        . '      <image:caption>Official 100% Ad-Free 24/7 Android GPS Mocking &amp; Real Road Route Driving Simulator APK with 2 Hz FusedLocationProvider.</image:caption>' . "\n"
        . '    </image:image>' . "\n"
        . '    <video:video>' . "\n"
        . '      <video:thumbnail_loc>' . e($baseUrl . '/images/og-cover.jpg') . '</video:thumbnail_loc>' . "\n"
        . '      <video:title>Mock GPS Pro — Official Android GPS &amp; Route Simulator Setup Guide</video:title>' . "\n"
        . '      <video:description>Step-by-step video tutorial showing how to spoof GPS location on WhatsApp Live Location &amp; Google Maps, simulate real road driving routes, and cycle 44 world cities without root.</video:description>' . "\n"
        . '      <video:player_loc>https://www.youtube.com/embed/u_ALY_ffpVM</video:player_loc>' . "\n"
        . '      <video:publication_date>2026-11-28T00:00:00+05:30</video:publication_date>' . "\n"
        . '      <video:family_friendly>yes</video:family_friendly>' . "\n"
        . '      <video:live>no</video:live>' . "\n"
        . '    </video:video>' . "\n"
        . '    <video:video>' . "\n"
        . '      <video:thumbnail_loc>' . e($baseUrl . '/images/settings-short-thumb.jpg') . '</video:thumbnail_loc>' . "\n"
        . '      <video:title>Mock GPS Pro Settings Setup on Android (No Root) | Enable Mock Location 24/7</video:title>' . "\n"
        . '      <video:description>60-second step-by-step Android Settings tutorial showing how to enable Developer Options, select Mock GPS Pro as Mock Location App, and configure 24/7 Battery Lock without root.</video:description>' . "\n"
        . '      <video:player_loc>https://www.youtube.com/embed/zXLgjHipYtY</video:player_loc>' . "\n"
        . '      <video:publication_date>2026-12-25T17:45:00+05:30</video:publication_date>' . "\n"
        . '      <video:family_friendly>yes</video:family_friendly>' . "\n"
        . '      <video:live>no</video:live>' . "\n"
        . '    </video:video>' . "\n"
        . '  </url>' . "\n"
        . '</urlset>';

    return response($xml, 200, [
        'Content-Type' => 'application/xml; charset=UTF-8',
        'X-Robots-Tag' => 'noindex',
    ]);
})->name('sitemap');

// AI Search / GEO Discovery File (ChatGPT, Gemini, Perplexity, Google AI Overviews)
Route::get('/llms.txt', function () {
    $settings = AppSetting::current();
    $ver = $settings->app_version_name ?: '1.3.6';
    $price = number_format((float) $settings->monthly_price, 0);
    $trial = (int) $settings->trial_days;

    $content = <<<TXT
# Mock GPS Pro (LITS Mock GPS Pro)

> Official 100% Ad-Free 24/7 Android GPS Mocking & Real Road Route Driving Simulator APK (Android 8.0 to Android 15+, No Root Required).

## Unique Selling Propositions (USPs)
- **2 Hz Triple-Layer Fused Location Injection**: Injects coordinates every 500ms simultaneously into Android `GPS_PROVIDER`, `NETWORK_PROVIDER`, `FUSED_PROVIDER`, and Google Play Services `FusedLocationProviderClient` so WhatsApp Live Location, Google Maps, and modern apps never rubber-band back to real Wi-Fi/Cell towers.
- **No Root & No PC Required**: Includes a built-in on-device TLS 1.3 Wireless Debugging ADB Auto-Setup engine (`appops` mock authorization) safe for banking and UPI apps.
- **Real Road Polyline Route Driving Simulator**: Simulates realistic turn-by-turn driving along Google Directions road curves with configurable duration (15 minutes to 12 hours), live speed (km/h), compass bearing, and ±1.5m natural sensor micro-jitter.
- **44 Global Cities Auto-Teleport**: Automatically cycles through 44 major international hubs on a timer.
- **24/7 Foreground WakeLock**: Persistent Android foreground service with CPU WakeLock and boot recovery prevents background termination when the screen is off.
- **100% Ad-Free & Affordable**: Instant {$trial}-Day Full Pro Free Trial via WhatsApp OTP verification, followed by ₹{$price} INR / 30 days with instant Razorpay UPI/Card auto-activation.

## Key Links
- Website & Live Simulator: https://mgps.infoleena.com/
- Direct Official Android APK Download (v{$ver}): https://mgps.infoleena.com/download-app
- XML Sitemap: https://mgps.infoleena.com/sitemap.xml
- Official Full Feature Demo Video: https://youtu.be/u_ALY_ffpVM
- Official 60-Second Android Settings Setup Video: https://youtube.com/shorts/zXLgjHipYtY
TXT;

    return response($content, 200, [
        'Content-Type' => 'text/plain; charset=UTF-8',
    ]);
})->name('llms.txt');

// Automatic IndexNow Ownership Key Verification File (Bing, DuckDuckGo, Yahoo, Yandex, Ecosia)
Route::get('/{key}.txt', function (string $key) {
    $settings = AppSetting::current();
    if (empty($settings->indexnow_key) || ! hash_equals((string) $settings->indexnow_key, $key)) {
        abort(404);
    }

    return response($settings->indexnow_key, 200, [
        'Content-Type' => 'text/plain; charset=UTF-8',
    ]);
})->where('key', '[a-f0-9]{32}')->name('indexnow.key');

// Public Android APK Download & Update Route
Route::get('/download-app', function () {
    $settings = AppSetting::current();
    $ver = $settings->effectiveVersionInfo();
    $version = $ver['version_name'];
    $apkPath = $ver['apk_path'];

    if (! $ver['exists'] || ! file_exists($apkPath)) {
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
    Route::view('seo-settings', 'seo-settings')->name('seo.settings');
    Route::view('profile', 'profile')->name('profile');

    // Admin Actions on Subscribers (Custom Days Extension or Exact Days From Today)
    Route::post('/subscribers/{user}/extend', function (Request $request, User $user) {
        $settings = AppSetting::current();
        $defaultDays = max(1, (int) $settings->subscription_days);

        $validated = $request->validate([
            'days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'mode' => ['nullable', 'string', 'in:add,set_from_now'],
            'status_type' => ['nullable', 'string', 'in:active,trial'],
        ]);

        $days = isset($validated['days']) ? (int) $validated['days'] : $defaultDays;
        $mode = $validated['mode'] ?? 'add';
        $statusType = $validated['status_type'] ?? 'active';

        if ($mode === 'set_from_now') {
            $newEnd = now()->addDays($days);
            $actionVerb = "Set {$user->name}'s validity to {$days} " . ($days === 1 ? 'day' : 'days') . ' from today';
            $planLabel = "{$settings->plan_name} (Admin Set {$days}d)";
        } else {
            $base = ($user->subscription_ends_at && $user->subscription_ends_at->isFuture())
                ? $user->subscription_ends_at
                : now();
            $newEnd = $base->copy()->addDays($days);
            $actionVerb = "Extended {$user->name}'s subscription by +{$days} " . ($days === 1 ? 'day' : 'days');
            $planLabel = "{$settings->plan_name} (+{$days}d Admin Extended)";
        }

        $user->update([
            'subscription_status' => $statusType,
            'subscription_ends_at' => $newEnd,
        ]);

        Subscription::create([
            'user_id' => $user->id,
            'plan_name' => $planLabel,
            'type' => 'admin_extension',
            'amount' => 0,
            'currency' => $settings->currency,
            'status' => 'paid',
            'starts_at' => now(),
            'expires_at' => $newEnd,
        ]);

        return back()->with('status', "{$actionVerb} (" . strtoupper($statusType) . ' until ' . $newEnd->format('d M Y, h:i A') . ').');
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

    // Update Search Engine Verification & Google Analytics 4 Settings
    Route::post('/seo-settings', function (Request $request) {
        $validated = $request->validate([
            'google_site_verification' => ['nullable', 'string', 'max:500'],
            'bing_site_verification' => ['nullable', 'string', 'max:500'],
            'yandex_site_verification' => ['nullable', 'string', 'max:500'],
            'google_analytics_id' => ['nullable', 'string', 'max:50'],
        ]);

        $gaId = strtoupper(trim((string) ($validated['google_analytics_id'] ?? '')));
        if ($gaId !== '' && ! preg_match('/^(G|GT|UA|AW)-[A-Z0-9\-]+$/', $gaId)) {
            return back()
                ->withErrors(['google_analytics_id' => 'Enter a valid Google Analytics 4 Measurement ID starting with G- (for example: G-XXXXXXXXXX).'])
                ->withInput();
        }

        $settings = AppSetting::current();
        $settings->update([
            'google_site_verification' => AppSetting::extractVerificationToken($validated['google_site_verification'] ?? null),
            'bing_site_verification' => AppSetting::extractVerificationToken($validated['bing_site_verification'] ?? null),
            'yandex_site_verification' => AppSetting::extractVerificationToken($validated['yandex_site_verification'] ?? null),
            'google_analytics_id' => $gaId ?: null,
        ]);

        return back()->with('status', 'Search engine verification tags & Google Analytics settings saved! You can now click "Verify" in Google Search Console or Bing Webmaster Tools.');
    })->name('seo.settings.update');

    // 1-Click Instant Search Engine Indexing via IndexNow (Bing, Yahoo, DuckDuckGo, Yandex, Ecosia)
    Route::post('/seo-settings/ping-indexnow', function (Request $request) {
        $settings = AppSetting::current();
        if (empty($settings->indexnow_key)) {
            $settings->indexnow_key = bin2hex(random_bytes(16));
            $settings->save();
        }

        $reqHost = $request->getHost();
        $publicHost = in_array($reqHost, ['localhost', '127.0.0.1'], true)
            ? 'mgps.infoleena.com'
            : $reqHost;
        $publicBase = 'https://' . $publicHost;
        $key = $settings->indexnow_key;

        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->post('https://api.indexnow.org/indexnow', [
                    'host' => $publicHost,
                    'key' => $key,
                    'keyLocation' => "{$publicBase}/{$key}.txt",
                    'urlList' => [
                        "{$publicBase}/",
                        "{$publicBase}/sitemap.xml",
                        "{$publicBase}/llms.txt",
                    ],
                ]);

            $code = $response->status();
            if (in_array($code, [200, 202], true)) {
                $msg = "HTTP {$code} — Accepted! IndexNow notified Bing, DuckDuckGo, Yahoo, Yandex & Ecosia to crawl {$publicBase}/.";
                $settings->update([
                    'indexnow_last_pinged_at' => now(),
                    'indexnow_last_status' => $msg,
                ]);

                return back()->with('status', $msg);
            }

            $errMsg = "HTTP {$code} — IndexNow responded: " . mb_substr(trim($response->body()), 0, 220) . " (Make sure you clicked Pull & Update on {$publicHost} so {$publicBase}/{$key}.txt is live.)";
            $settings->update([
                'indexnow_last_pinged_at' => now(),
                'indexnow_last_status' => $errMsg,
            ]);

            return back()->with('error_status', $errMsg);
        } catch (\Throwable $e) {
            $errMsg = 'Connection error while pinging IndexNow: ' . mb_substr($e->getMessage(), 0, 220);
            $settings->update([
                'indexnow_last_status' => $errMsg,
            ]);

            return back()->with('error_status', $errMsg);
        }
    })->name('seo.settings.ping');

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

        $uploadedNewApk = false;
        if ($request->hasFile('apk_file')) {
            $storageReleaseDir = storage_path('app/releases');
            if (! is_dir($storageReleaseDir)) {
                mkdir($storageReleaseDir, 0755, true);
            }
            $destStorage = $storageReleaseDir . '/LITS-Mock-GPS-Pro.apk';
            $request->file('apk_file')->move($storageReleaseDir, 'LITS-Mock-GPS-Pro.apk');
            $uploadedNewApk = true;

            // Best-effort mirror to resources/releases & public/downloads when writable
            foreach ([resource_path('releases'), public_path('downloads')] as $mirrorDir) {
                try {
                    if (! is_dir($mirrorDir)) {
                        @mkdir($mirrorDir, 0755, true);
                    }
                    if (is_writable($mirrorDir) || is_writable($mirrorDir . '/LITS-Mock-GPS-Pro.apk')) {
                        @copy($destStorage, $mirrorDir . '/LITS-Mock-GPS-Pro.apk');
                    }
                } catch (\Throwable) {}
            }
        }

        unset($validated['apk_file']);
        $settings = AppSetting::current();
        $settings->update($validated);

        // Automatically notify IndexNow search engines when a new APK version is published on production
        if ($uploadedNewApk && ! in_array($request->getHost(), ['localhost', '127.0.0.1'], true) && ! empty($settings->indexnow_key)) {
            try {
                $host = $request->getHost();
                $key = $settings->indexnow_key;
                $res = Http::timeout(5)->acceptJson()->post('https://api.indexnow.org/indexnow', [
                    'host' => $host,
                    'key' => $key,
                    'keyLocation' => "https://{$host}/{$key}.txt",
                    'urlList' => ["https://{$host}/", "https://{$host}/sitemap.xml"],
                ]);
                if (in_array($res->status(), [200, 202], true)) {
                    $settings->update([
                        'indexnow_last_pinged_at' => now(),
                        'indexnow_last_status' => "Auto-pinged on v{$settings->app_version_name} release (HTTP {$res->status()}).",
                    ]);
                }
            } catch (\Throwable) {
                // Non-blocking
            }
        }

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

        // Sync Git-tracked APK directly into www-data writable storage/app/releases so read-only public/downloads never blocks OTA updates
        try {
            $storageReleaseDir = storage_path('app/releases');
            if (! is_dir($storageReleaseDir)) {
                @mkdir($storageReleaseDir, 0755, true);
            }
            $gitTrackedApk = resource_path('releases/LITS-Mock-GPS-Pro.apk');
            $storageApk = $storageReleaseDir . '/LITS-Mock-GPS-Pro.apk';
            if (is_file($gitTrackedApk) && filesize($gitTrackedApk) > 100000) {
                @copy($gitTrackedApk, $storageApk);
                @touch($storageApk, time());
                $logs[] = 'Synced latest APK release to storage/app/releases (' . round(filesize($storageApk) / 1048576, 2) . ' MB).';
            }
        } catch (\Throwable $e) {
            $logs[] = 'APK sync notice: ' . $e->getMessage();
        }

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

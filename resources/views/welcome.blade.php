@php
    $settings = \App\Models\AppSetting::current();
    $monthlyPrice = number_format((float) $settings->monthly_price, 0);
    $trialDays = (int) $settings->trial_days;
    $subDays = (int) $settings->subscription_days;
    $appVersionName = $settings->app_version_name ?: '1.3.6';
    $appVersionCode = (int) ($settings->app_version_code ?: 10);
    $appReleaseNotes = $settings->app_release_notes ?: 'Added in-app YouTube Setup & Feature Video Guide, WhatsApp 6-digit OTP verification, 3-Tab Multi-Page UI, and 2Hz Google Play FusedLocationProvider for WhatsApp & Maps.';
    $apkFilePath = public_path('downloads/LITS-Mock-GPS-Pro.apk');
    $apkSizeMb = file_exists($apkFilePath) ? round(filesize($apkFilePath) / 1048576, 2) : 7.1;
    $apkUpdatedDate = file_exists($apkFilePath) ? date('d M Y', filemtime($apkFilePath)) : now()->format('d M Y');
    $apkIsoDate = file_exists($apkFilePath) ? date('Y-m-d', filemtime($apkFilePath)) : now()->format('Y-m-d');
    $metaPixelId = trim((string) ($settings->meta_pixel_id ?? ''));
    $googleVerifyToken = trim((string) ($settings->google_site_verification ?? ''));
    $bingVerifyToken = trim((string) ($settings->bing_site_verification ?? ''));
    $yandexVerifyToken = trim((string) ($settings->yandex_site_verification ?? ''));
    $gaMeasurementId = trim((string) ($settings->google_analytics_id ?? ''));

    $canonicalUrl = url('/');
    $ogImageUrl = asset('images/og-cover.jpg');
    $downloadUrl = route('app.download');
    $whatsappShareText = urlencode("Check out Mock GPS Pro — 100% Ad-Free 24/7 Android GPS & Route Driving Simulator (Works on WhatsApp Live Location & Google Maps, No Root, {$trialDays}-Day Free Trial): {$canonicalUrl}");

    $jsonLdGraph = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => $canonicalUrl . '#organization',
                'name' => 'Leena IT Solutions',
                'url' => $canonicalUrl,
                'logo' => asset('favicon.svg'),
                'sameAs' => [
                    'https://youtu.be/u_ALY_ffpVM',
                    'https://youtube.com/shorts/zXLgjHipYtY',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $canonicalUrl . '#website',
                'url' => $canonicalUrl,
                'name' => 'Mock GPS Pro',
                'description' => 'Official Android Fake GPS & Real Road Route Driving Simulator with 2 Hz Google Play FusedLocationProvider support.',
                'publisher' => ['@id' => $canonicalUrl . '#organization'],
                'inLanguage' => 'en-IN',
            ],
            [
                '@type' => 'MobileApplication',
                '@id' => $canonicalUrl . '#app',
                'name' => 'Mock GPS Pro (LITS Mock GPS Pro)',
                'operatingSystem' => 'Android 8.0 - Android 15+',
                'applicationCategory' => 'UtilitiesApplication',
                'softwareVersion' => $appVersionName,
                'fileSize' => $apkSizeMb . ' MB',
                'downloadUrl' => $downloadUrl,
                'installUrl' => $downloadUrl,
                'screenshot' => $ogImageUrl,
                'dateModified' => $apkIsoDate,
                'author' => ['@id' => $canonicalUrl . '#organization'],
                'featureList' => [
                    '2 Hz Google Play FusedLocationProvider + GPS + Network simultaneous injection for WhatsApp Live Location & Google Maps',
                    'No Root & No PC required — Built-in TLS 1.3 Wireless Debugging ADB Auto-Setup safe for banking & UPI apps',
                    'Real Road Polyline Route Driving Simulator (15 minutes to 12 hours) with realistic speed & compass bearing',
                    '44 Global World Cities Auto-Teleport with organic ±1.5m sensor micro-jitter',
                    '24/7 Persistent Foreground Service with CPU WakeLock and auto-boot recovery',
                    '100% Ad-Free interface with instant ' . $trialDays . '-Day Free Trial via WhatsApp OTP',
                ],
                'offers' => [
                    [
                        '@type' => 'Offer',
                        'name' => $trialDays . '-Day Full Pro Free Trial',
                        'price' => '0',
                        'priceCurrency' => 'INR',
                        'availability' => 'https://schema.org/InStock',
                        'url' => $downloadUrl,
                    ],
                    [
                        '@type' => 'Offer',
                        'name' => 'Monthly All-Access Pro Plan (' . $subDays . ' Days)',
                        'price' => (string) ((float) $settings->monthly_price),
                        'priceCurrency' => 'INR',
                        'availability' => 'https://schema.org/InStock',
                        'url' => $canonicalUrl . '#pricing',
                    ],
                ],
            ],
            [
                '@type' => 'VideoObject',
                '@id' => $canonicalUrl . '#demo-video',
                'name' => 'Mock GPS Pro — Official Android Fake GPS & Route Simulator Setup Tutorial',
                'description' => 'Step-by-step video guide showing how to install Mock GPS Pro on Android without root, enable Mock Location, use Fixed Pin mode, simulate real road driving routes, and spoof WhatsApp Live Location & Google Maps 24/7.',
                'thumbnailUrl' => [$ogImageUrl],
                'uploadDate' => '2026-11-28T00:00:00+05:30',
                'embedUrl' => 'https://www.youtube.com/embed/u_ALY_ffpVM',
                'contentUrl' => 'https://youtu.be/u_ALY_ffpVM',
                'publisher' => ['@id' => $canonicalUrl . '#organization'],
            ],
            [
                '@type' => 'VideoObject',
                '@id' => $canonicalUrl . '#settings-video',
                'name' => 'Mock GPS Pro Settings Setup on Android (No Root) | Enable Mock Location 24/7',
                'description' => '60-second step-by-step Android Settings tutorial showing how to enable Developer Options, select Mock GPS Pro as Mock Location App, and configure 24/7 Battery Lock without root.',
                'thumbnailUrl' => [asset('images/settings-short-thumb.jpg')],
                'uploadDate' => '2026-12-25T17:45:00+05:30',
                'embedUrl' => 'https://www.youtube.com/embed/zXLgjHipYtY',
                'contentUrl' => 'https://youtube.com/shorts/zXLgjHipYtY',
                'publisher' => ['@id' => $canonicalUrl . '#organization'],
            ],
            [
                '@type' => 'FAQPage',
                '@id' => $canonicalUrl . '#faq-schema',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'Why does Mock GPS Pro work on WhatsApp Live Location and Google Maps when other fake GPS apps fail?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Standard fake GPS apps only mock Android\'s legacy GPS_PROVIDER, causing modern apps to snap back to your real Wi-Fi or cell tower location. Mock GPS Pro injects coordinates at 2 Hz (every 500ms) across GPS_PROVIDER, NETWORK_PROVIDER, FUSED_PROVIDER, and Google Play Services FusedLocationProviderClient simultaneously with natural ±1.5m micro-jitter.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Do I need Root access or a PC/Laptop to use Mock GPS Pro on Android 14 or Android 15?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'No root and no PC are required. You can select Mock GPS Pro directly in Android Developer Options or use our built-in 1-Tap Wireless ADB Engine right on your phone. Because your device remains unrooted, all banking and UPI apps (GPay, PhonePe, Paytm) continue working safely.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Will the mocked GPS location stop when I lock my screen or minimize the app?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'No. Mock GPS Pro runs inside a high-priority 24/7 Android Foreground Service with a Partial CPU WakeLock and boot recovery so Android battery optimization never kills your active location or route simulation.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'How does the ' . $trialDays . '-Day Free Trial work?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Download and open the Android APK, enter your WhatsApp mobile number, and verify the 6-digit WhatsApp OTP. Your ' . $trialDays . '-day unrestricted Pro trial activates immediately with zero upfront payment or card required.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'How does Real Road Route Driving Simulation work?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Enter any Origin and Destination inside the Route tab and pick a travel duration from 15 minutes up to 12 hours. Mock GPS Pro follows real Google Directions road curves and highways while updating your live speed (km/h) and compass heading (0°–360°) every 500ms.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'How fast is the ₹' . $monthlyPrice . '/month subscription activated after payment?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Within 1 second. Payments via UPI, Debit/Credit Card, or NetBanking are cryptographically verified via Razorpay HMAC-SHA256 and unlock ' . $subDays . ' days of 100% ad-free Pro access automatically.',
                        ],
                    ],
                ],
            ],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="en-IN" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary SEO Title & Meta Description -->
    <title>Mock GPS Pro — Best Android Fake GPS &amp; Real Road Route Simulator APK (No Root • Works on WhatsApp &amp; Maps)</title>
    <meta name="description" content="Download Mock GPS Pro v{{ $appVersionName }} for Android (No Root, 100% Ad-Free). 2 Hz Fused GPS engine works on WhatsApp Live Location &amp; Google Maps without snapping back. Real road route simulator (up to 12h), 44 world cities &amp; instant {{ $trialDays }}-Day Free Trial.">
    <meta name="keywords" content="Mock GPS Pro, fake GPS Android no root, mock location WhatsApp live location, Android route driving simulator APK, FusedLocationProvider mock GPS, 24/7 background fake GPS, change GPS location Android 15, ad-free mock location app India">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="Leena IT Solutions">
    <meta name="theme-color" content="#020617">

    <!-- Canonical & Hreflang -->
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="en-in" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="en" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $canonicalUrl }}">

    <!-- Search Engine Ownership Verification Tags -->
    @if($googleVerifyToken !== '')
    <meta name="google-site-verification" content="{{ $googleVerifyToken }}">
    @endif
    @if($bingVerifyToken !== '')
    <meta name="msvalidate.01" content="{{ $bingVerifyToken }}">
    @endif
    @if($yandexVerifyToken !== '')
    <meta name="yandex-verification" content="{{ $yandexVerifyToken }}">
    @endif

    <!-- Favicon, Google Search 48x48 Icon & Web App Manifest -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48x48.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/icon-192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <!-- Open Graph / WhatsApp / Facebook / LinkedIn Rich Preview -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Mock GPS Pro">
    <meta property="og:locale" content="en_IN">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:title" content="Mock GPS Pro — 24/7 Android Fake GPS &amp; Route Driving Simulator (No Root • 100% Ad-Free)">
    <meta property="og:description" content="2 Hz Fused Location Engine that actually works on WhatsApp Live Location &amp; Google Maps. Simulate real road driving routes up to 12h. Start your {{ $trialDays }}-Day Free Trial!">
    <meta property="og:image" content="{{ $ogImageUrl }}">
    <meta property="og:image:width" content="1280">
    <meta property="og:image:height" content="720">
    <meta property="og:image:alt" content="Mock GPS Pro Android Fake GPS and Real Road Route Driving Simulator">

    <!-- Twitter / X Large Image Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Mock GPS Pro — 24/7 Android Fake GPS &amp; Route Simulator (No Root)">
    <meta name="twitter:description" content="2 Hz Fused GPS for WhatsApp Live Location &amp; Maps, Real Road Driving Routes, 44 Cities Auto-Jump &amp; 100% Ad-Free. Instant {{ $trialDays }}-Day Free Trial!">
    <meta name="twitter:image" content="{{ $ogImageUrl }}">

    <!-- JSON-LD Structured Data (MobileApplication + FAQPage + VideoObject + Organization) -->
    <script type="application/ld+json">{!! json_encode($jsonLdGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|jetbrains-mono:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if($gaMeasurementId !== '')
    <!-- Google Analytics 4 (GA4) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($gaMeasurementId) }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', @json($gaMeasurementId));
    </script>
    @endif

    @if($metaPixelId !== '')
    <!-- Meta Pixel Code (Facebook & Instagram Ads Conversion Tracking) -->
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '{{ $metaPixelId }}');
        fbq('track', 'PageView');
    </script>
    <noscript>
        <img height="1" width="1" style="display:none" alt=""
             src="https://www.facebook.com/tr?id={{ $metaPixelId }}&ev=PageView&noscript=1" />
    </noscript>
    <!-- End Meta Pixel Code -->
    @endif

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-mono-code {
            font-family: 'JetBrains Mono', monospace;
        }
        /* Accessible Tab Styling from aria-selected (WCAG 1.4.1 non-color shape indicator) */
        [role="tab"] {
            position: relative;
        }
        [role="tab"][aria-selected="true"] {
            background-color: rgba(14, 165, 233, 0.16);
            border-color: rgba(56, 189, 248, 0.55);
            color: #ffffff;
        }
        [role="tab"][aria-selected="true"]::after {
            content: "";
            position: absolute;
            inset: auto 0.75rem 0;
            border-block-end: 3px solid #38bdf8;
            border-radius: 9999px;
        }
        /* Respect prefers-reduced-motion */
        @media (prefers-reduced-motion: no-preference) {
            .pulse-ring {
                animation: radarPulse 2.4s cubic-bezier(0, 0, 0.2, 1) infinite;
            }
        }
        @keyframes radarPulse {
            0% { transform: scale(0.85); opacity: 0.85; }
            70% { transform: scale(2.35); opacity: 0; }
            100% { transform: scale(2.35); opacity: 0; }
        }
        details[name="faq"] summary::-webkit-details-marker {
            display: none;
        }
        /* Responsive Comparison Table with Container Queries */
        .usp-table-wrapper {
            overflow-x: auto;
            max-inline-size: 100%;
            container-type: inline-size;
        }
        .usp-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            --label-pro: "Mock GPS Pro";
            --label-free: "Free Play Store Apps";
            --label-root: "Root / Xposed Tools";
        }
        .usp-table thead {
            position: sticky;
            inset-block-start: 0;
            z-index: 2;
        }
        @container (width < 640px) {
            .usp-table,
            .usp-table thead,
            .usp-table tbody,
            .usp-table tr,
            .usp-table th,
            .usp-table td {
                display: block;
            }
            .usp-table thead {
                display: none;
            }
            .usp-table tbody tr {
                margin-block-end: 1rem;
                border: 1px solid #1e293b;
                border-radius: 1rem;
                overflow: hidden;
                background: rgba(15, 23, 42, 0.85);
            }
            .usp-table tbody th {
                background: #0f172a;
                border-block-end: 1px solid #1e293b;
            }
            .usp-table tbody td {
                display: flex;
                flex-direction: column;
                gap: 0.25rem;
                border-block-end: 1px solid rgba(30, 41, 59, 0.6);
            }
            .usp-table tbody td:last-child {
                border-block-end: 0;
            }
            .usp-table tbody td:nth-child(2)::before {
                content: var(--label-pro);
                font-size: 0.6875rem;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: #34d399;
            }
            .usp-table tbody td:nth-child(3)::before {
                content: var(--label-free);
                font-size: 0.6875rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: #94a3b8;
            }
            .usp-table tbody td:nth-child(4)::before {
                content: var(--label-root);
                font-size: 0.6875rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: #94a3b8;
            }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 antialiased selection:bg-sky-500 selection:text-white overflow-x-hidden pb-20 sm:pb-0">

    <!-- Ambient Background Glow -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden -z-10" aria-hidden="true">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[900px] h-[450px] bg-gradient-to-tr from-sky-500/20 via-indigo-500/15 to-emerald-500/15 blur-3xl rounded-full"></div>
        <div class="absolute top-[45%] -left-40 w-[500px] h-[500px] bg-sky-600/10 blur-3xl rounded-full"></div>
        <div class="absolute bottom-10 -right-40 w-[500px] h-[500px] bg-indigo-600/10 blur-3xl rounded-full"></div>
    </div>

    <!-- Top Sticky Brand Header -->
    <header class="sticky top-0 z-50 border-b border-slate-800/80 bg-slate-950/85 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group focus:outline-none">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-gradient-to-br from-sky-400 via-sky-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-sky-500/25 group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-extrabold text-base sm:text-lg tracking-tight text-white">Mock GPS</span>
                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-full bg-sky-500/15 text-sky-300 border border-sky-500/30">PRO</span>
                    </div>
                    <p class="text-[11px] text-slate-400 hidden sm:block">2 Hz Fused Location &amp; Real Road Route Engine</p>
                </div>
            </a>

            <div class="flex items-center gap-2.5">
                <a href="https://wa.me/?text={{ $whatsappShareText }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 transition-colors">
                    <span aria-hidden="true">💬</span>
                    <span class="hidden sm:inline">Share on WhatsApp</span>
                    <span class="sm:hidden">Share</span>
                </a>

                @auth
                    @if(strtolower(auth()->user()->role ?: 'user') === 'admin')
                        <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 shadow-lg shadow-sky-500/25 transition-all">
                            <span>Admin Panel</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <main id="simulator">
        <!-- ===================================================================== -->
        <!-- 1. HERO + CORE USPs + WORKING INTERACTIVE 3-MODE GPS SIMULATOR        -->
        <!-- ===================================================================== -->
        <section class="relative pt-8 pb-14 sm:py-16 lg:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                <!-- Left Column: High-Impact USP Headline, Differentiator Pills & Interactive Controls -->
                <div class="lg:col-span-6 space-y-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-xs font-bold text-emerald-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse" aria-hidden="true"></span>
                            <span>Zero Rubber-Banding on WhatsApp &amp; Google Maps</span>
                        </span>
                        <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-slate-900 border border-slate-800 text-xs font-semibold text-sky-300">
                            No Root • Safe for Banking &amp; UPI
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-[50px] font-extrabold tracking-tight text-white leading-[1.12]">
                        The Only Android Mock GPS That
                        <span class="block mt-1 bg-gradient-to-r from-emerald-300 via-sky-400 to-indigo-400 bg-clip-text text-transparent">
                            Never Snaps Back. 100% Ad-Free.
                        </span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-300 leading-relaxed max-w-xl">
                        95% of fake GPS apps fail on WhatsApp Live Location &amp; Maps because they only mock legacy GPS. <strong class="text-white">Mock GPS Pro</strong> streams hardware-grade coordinates at <strong class="text-emerald-300">2 Hz (every 500ms)</strong> into Google Play <code class="px-1.5 py-0.5 rounded bg-slate-800 text-emerald-300 text-xs font-mono-code">FusedLocationProvider</code>, <code class="px-1.5 py-0.5 rounded bg-slate-800 text-sky-300 text-xs font-mono-code">GPS</code>, and <code class="px-1.5 py-0.5 rounded bg-slate-800 text-sky-300 text-xs font-mono-code">NETWORK</code> simultaneously.
                    </p>

                    <!-- Top 4 Instant USP Pills -->
                    <ul class="grid grid-cols-2 gap-2.5 text-xs sm:text-sm font-semibold text-slate-200">
                        <li class="flex items-center gap-2 p-2.5 rounded-xl bg-slate-900/70 border border-slate-800/90">
                            <span class="text-emerald-400 font-bold" aria-hidden="true">⚡</span>
                            <span>1-Tap Wireless ADB Setup (No PC)</span>
                        </li>
                        <li class="flex items-center gap-2 p-2.5 rounded-xl bg-slate-900/70 border border-slate-800/90">
                            <span class="text-sky-400 font-bold" aria-hidden="true">🛣️</span>
                            <span>Real Road Route Drive (Up to 12h)</span>
                        </li>
                        <li class="flex items-center gap-2 p-2.5 rounded-xl bg-slate-900/70 border border-slate-800/90">
                            <span class="text-indigo-400 font-bold" aria-hidden="true">🔋</span>
                            <span>24/7 Screen-Off CPU WakeLock</span>
                        </li>
                        <li class="flex items-center gap-2 p-2.5 rounded-xl bg-slate-900/70 border border-slate-800/90">
                            <span class="text-amber-400 font-bold" aria-hidden="true">🚫</span>
                            <span>Zero Ads • {{ $trialDays }}-Day Full Free Trial</span>
                        </li>
                    </ul>

                    <!-- Interactive Live Preview Mode Switcher -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-slate-900/85 border border-slate-800 space-y-3.5 shadow-xl">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Test Our 3 Modes Live Below</span>
                            <span class="text-[11px] font-mono-code text-emerald-400 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
                                <span>2.0 Hz Fused Stream</span>
                            </span>
                        </div>

                        <div role="tablist" aria-label="GPS Mocking Modes" class="grid grid-cols-3 gap-2">
                            <button type="button"
                                    role="tab"
                                    id="tab-fixed"
                                    data-sim-tab="fixed"
                                    aria-selected="true"
                                    class="px-3 py-2.5 rounded-xl text-xs sm:text-sm font-bold border border-slate-800 bg-slate-950/70 text-slate-300 hover:text-white transition-colors flex flex-col sm:flex-row items-center justify-center gap-1.5">
                                <span aria-hidden="true">📍</span>
                                <span>Fixed Pin</span>
                            </button>

                            <button type="button"
                                    role="tab"
                                    id="tab-route"
                                    data-sim-tab="route"
                                    aria-selected="false"
                                    class="px-3 py-2.5 rounded-xl text-xs sm:text-sm font-bold border border-slate-800 bg-slate-950/70 text-slate-300 hover:text-white transition-colors flex flex-col sm:flex-row items-center justify-center gap-1.5">
                                <span aria-hidden="true">🚗</span>
                                <span>Route Drive</span>
                            </button>

                            <button type="button"
                                    role="tab"
                                    id="tab-random"
                                    data-sim-tab="random"
                                    aria-selected="false"
                                    class="px-3 py-2.5 rounded-xl text-xs sm:text-sm font-bold border border-slate-800 bg-slate-950/70 text-slate-300 hover:text-white transition-colors flex flex-col sm:flex-row items-center justify-center gap-1.5">
                                <span aria-hidden="true">🌍</span>
                                <span>44 Cities</span>
                            </button>
                        </div>

                        <!-- Panel 1: Fixed Pin -->
                        <div role="tabpanel" id="panel-fixed" aria-labelledby="tab-fixed" class="pt-1">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-300">
                                <span>Tap a preset or click anywhere on the radar map:</span>
                                <div class="flex flex-wrap gap-1.5">
                                    <button type="button" data-fixed-spot="0" class="px-2.5 py-1 rounded-lg text-xs font-semibold border bg-emerald-500/20 border-emerald-500/50 text-emerald-300 transition-colors">Mumbai BKC</button>
                                    <button type="button" data-fixed-spot="1" class="px-2.5 py-1 rounded-lg text-xs font-semibold border bg-slate-950 border-slate-800 text-slate-400 hover:text-white transition-colors">Delhi CP</button>
                                    <button type="button" data-fixed-spot="2" class="px-2.5 py-1 rounded-lg text-xs font-semibold border bg-slate-950 border-slate-800 text-slate-400 hover:text-white transition-colors">Bengaluru MG</button>
                                </div>
                            </div>
                        </div>

                        <!-- Panel 2: Route Drive -->
                        <div role="tabpanel" id="panel-route" aria-labelledby="tab-route" hidden class="pt-1">
                            <div class="flex flex-wrap items-center justify-between gap-3 text-xs">
                                <div class="text-slate-300">
                                    <span class="font-semibold text-white">Mumbai Express Highway</span>
                                    <span id="sim-route-progress" class="text-slate-400 ml-1">(12% completed)</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <label for="speed-slider" class="text-slate-400 font-medium">Speed:</label>
                                    <input id="speed-slider" type="range" min="20" max="120" step="5" value="60" class="w-24 accent-sky-400 cursor-pointer">
                                    <span id="sim-route-speed-label" class="font-mono-code text-sky-300 font-bold">60 km/h</span>
                                </div>
                            </div>
                        </div>

                        <!-- Panel 3: 44 World Cities -->
                        <div role="tabpanel" id="panel-random" aria-labelledby="tab-random" hidden class="pt-1">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="text-slate-300">
                                    Auto-cycling across <strong class="text-white">44 Global Hubs</strong> cleanly:
                                </span>
                                <button type="button"
                                        id="btn-jump-city"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-500/20 hover:bg-indigo-500/30 border border-indigo-500/40 text-indigo-200 font-bold transition-colors">
                                    <span>⚡ Teleport Next City Now</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Primary Download CTA + Watch Video Secondary Link -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                        <a href="{{ $downloadUrl }}"
                           data-track-apk-download="Hero Download CTA"
                           class="inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-2xl text-sm sm:text-base font-extrabold text-slate-950 bg-gradient-to-r from-emerald-400 via-sky-400 to-indigo-400 hover:brightness-110 shadow-xl shadow-sky-500/25 transition-all">
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>Download Android App (v{{ $appVersionName }} • {{ $apkSizeMb }} MB)</span>
                        </a>

                        <a href="#video-tutorial"
                           class="inline-flex items-center justify-center gap-2 px-5 py-4 rounded-2xl text-xs sm:text-sm font-bold text-slate-200 bg-slate-900/90 hover:bg-slate-800 border border-slate-800 transition-colors">
                            <span class="text-rose-400" aria-hidden="true">▶</span>
                            <span>Watch 2-Min Setup Demo</span>
                        </a>
                    </div>

                    <!-- Trust Metrics Bar -->
                    <dl class="grid grid-cols-3 gap-4 pt-4 border-t border-slate-800/80 text-left">
                        <div>
                            <dt class="text-xs text-slate-400">Android Support</dt>
                            <dd class="text-base sm:text-xl font-extrabold text-white font-mono-code mt-0.5">Android 8 – 15+</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-400">Instant Free Trial</dt>
                            <dd class="text-base sm:text-xl font-extrabold text-emerald-400 mt-0.5">{{ $trialDays }} Days Full Pro</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-400">Pro Subscription</dt>
                            <dd class="text-base sm:text-xl font-extrabold text-sky-400 mt-0.5">₹{{ $monthlyPrice }} / {{ $subDays }}d</dd>
                        </div>
                    </dl>
                </div>

                <!-- Right Column: Interactive Simulated Android Device & Radar Map -->
                <div class="lg:col-span-6">
                    <div class="relative mx-auto max-w-lg rounded-3xl bg-slate-900/95 border border-slate-800 shadow-2xl shadow-sky-950/50 overflow-hidden">

                        <!-- Device Top Status Bar -->
                        <div class="px-5 py-3.5 bg-slate-950/90 border-b border-slate-800/90 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span id="sim-status-dot" class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping" aria-hidden="true"></span>
                                <span id="sim-status-text" class="text-xs font-bold tracking-wide uppercase text-emerald-400">MOCK ENGINE: RUNNING</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span id="sim-city-label" class="px-2 py-0.5 rounded-md bg-slate-800 text-[11px] font-mono-code text-sky-300">Mumbai BKC</span>
                                <!-- WCAG 2.2.2 Pause/Play Control for persistent animation -->
                                <button type="button"
                                        id="btn-toggle-sim"
                                        class="px-2.5 py-1 rounded-lg text-[11px] font-bold border bg-slate-800 border-slate-700 text-slate-200 hover:bg-slate-700 transition-colors">
                                    Pause Sim
                                </button>
                            </div>
                        </div>

                        <!-- Interactive Map Canvas Area -->
                        <div id="sim-map-canvas"
                             class="relative h-72 sm:h-80 bg-slate-950 overflow-hidden select-none cursor-crosshair"
                             title="Click anywhere on the map to teleport pin">

                            <!-- Stylized Dark Vector Map Grid & Roads SVG -->
                            <svg class="w-full h-full object-cover opacity-85" viewBox="0 0 600 360" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <rect width="600" height="360" fill="#070d19"/>
                                <g stroke="#1e293b" stroke-width="1" stroke-dasharray="4 4">
                                    <line x1="0" y1="60" x2="600" y2="60"/>
                                    <line x1="0" y1="120" x2="600" y2="120"/>
                                    <line x1="0" y1="180" x2="600" y2="180"/>
                                    <line x1="0" y1="240" x2="600" y2="240"/>
                                    <line x1="0" y1="300" x2="600" y2="300"/>
                                    <line x1="100" y1="0" x2="100" y2="360"/>
                                    <line x1="200" y1="0" x2="200" y2="360"/>
                                    <line x1="300" y1="0" x2="300" y2="360"/>
                                    <line x1="400" y1="0" x2="400" y2="360"/>
                                    <line x1="500" y1="0" x2="500" y2="360"/>
                                </g>
                                <path d="M0 260 C120 240, 210 290, 340 270 C450 250, 520 310, 600 290 L600 360 L0 360 Z" fill="#0c192c"/>
                                <path d="M-20 90 Q 180 140 350 80 T 620 130" stroke="#1e293b" stroke-width="8" stroke-linecap="round"/>
                                <path d="M80 -10 Q 220 180 280 370" stroke="#1e293b" stroke-width="6" stroke-linecap="round"/>
                                <path d="M440 -10 Q 390 180 510 370" stroke="#1e293b" stroke-width="5" stroke-linecap="round"/>

                                <!-- Route Polyline -->
                                <path id="sim-route-line"
                                      d="M 90 250 C 170 230, 220 140, 310 155 C 395 170, 440 105, 515 95"
                                      stroke="#38bdf8"
                                      stroke-opacity="0.22"
                                      stroke-width="5"
                                      stroke-dasharray="10 6"
                                      stroke-linecap="round"/>

                                <!-- Start & End Flag Nodes for Route Mode -->
                                <g id="sim-route-nodes" style="display: none;">
                                    <circle cx="90" cy="250" r="7" fill="#10b981" stroke="#020617" stroke-width="2"/>
                                    <circle cx="515" cy="95" r="7" fill="#f43f5e" stroke="#020617" stroke-width="2"/>
                                </g>
                            </svg>

                            <!-- Live Floating Mode Instruction Pill -->
                            <div class="absolute top-3 left-3 right-3 flex items-center justify-between pointer-events-none">
                                <div id="sim-tip-pill" class="px-3 py-1 rounded-full bg-slate-900/90 border border-slate-700/80 text-[11px] font-semibold text-slate-200 shadow">
                                    💡 Tip: Click anywhere on the map to teleport pin
                                </div>
                                <div class="px-2.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-[11px] font-mono-code font-bold text-emerald-300">
                                    ±<span id="sim-accuracy">1.6</span>m
                                </div>
                            </div>

                            <!-- Animated GPS Marker Pin -->
                            <div id="sim-marker"
                                 class="absolute -translate-x-1/2 -translate-y-1/2 transition-all duration-300 ease-out pointer-events-none"
                                 style="left: 46%; top: 54%;">
                                <div class="relative flex items-center justify-center">
                                    <div class="w-12 h-12 rounded-full bg-sky-400/30 pulse-ring absolute"></div>
                                    <div class="w-5 h-5 rounded-full bg-sky-400 border-[3px] border-white shadow-lg shadow-sky-400/60 relative z-10"></div>
                                </div>
                            </div>

                            <!-- Bottom Overlay inside Map: Provider Sync Badges -->
                            <div class="absolute bottom-3 left-3 right-3 flex flex-wrap items-center justify-between gap-2 pointer-events-none">
                                <div class="flex items-center gap-1.5">
                                    <span class="px-2 py-0.5 rounded bg-slate-900/90 border border-slate-700 text-[10px] font-mono-code text-emerald-300">GPS_PROVIDER ✓</span>
                                    <span class="px-2 py-0.5 rounded bg-slate-900/90 border border-slate-700 text-[10px] font-mono-code text-emerald-300">NETWORK ✓</span>
                                    <span class="px-2 py-0.5 rounded bg-slate-900/90 border border-sky-500/50 text-[10px] font-mono-code text-sky-300 font-bold">FUSED (GMS) ✓</span>
                                </div>
                                <span id="sim-ticks" class="px-2 py-0.5 rounded bg-slate-900/90 border border-slate-700 text-[10px] font-mono-code text-slate-300">Ticks: 1420</span>
                            </div>
                        </div>

                        <!-- Live Telemetry Readout Grid -->
                        <div class="p-5 bg-slate-900/95 border-t border-slate-800 space-y-4">
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                <div class="p-2.5 rounded-xl bg-slate-950/90 border border-slate-800/90">
                                    <div class="text-[10px] font-semibold uppercase text-slate-400">Latitude</div>
                                    <div id="sim-lat" class="text-xs sm:text-sm font-bold font-mono-code text-white mt-0.5">19.065800</div>
                                </div>
                                <div class="p-2.5 rounded-xl bg-slate-950/90 border border-slate-800/90">
                                    <div class="text-[10px] font-semibold uppercase text-slate-400">Longitude</div>
                                    <div id="sim-lng" class="text-xs sm:text-sm font-bold font-mono-code text-white mt-0.5">72.868200</div>
                                </div>
                                <div class="p-2.5 rounded-xl bg-slate-950/90 border border-slate-800/90">
                                    <div class="text-[10px] font-semibold uppercase text-slate-400">Speed</div>
                                    <div id="sim-speed" class="text-xs sm:text-sm font-bold font-mono-code text-sky-400 mt-0.5">0.0 km/h</div>
                                </div>
                                <div class="p-2.5 rounded-xl bg-slate-950/90 border border-slate-800/90">
                                    <div class="text-[10px] font-semibold uppercase text-slate-400">Bearing</div>
                                    <div id="sim-bearing" class="text-xs sm:text-sm font-bold font-mono-code text-emerald-400 mt-0.5">68°</div>
                                </div>
                            </div>

                            <div class="p-3 rounded-xl bg-slate-950/80 border border-slate-800 flex flex-wrap items-center justify-between gap-2 text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 border border-emerald-500/30 font-bold text-[11px]">NO ROOT</span>
                                    <span class="text-slate-300 font-medium">Built-in Wireless ADB Auto-Setter</span>
                                </div>
                                <span class="text-[11px] font-mono-code text-sky-400">appops setallow MOCK ✓</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 2. USP COMPARISON MATRIX: MOCK GPS PRO VS ORDINARY FAKE GPS APPS      -->
        <!-- ===================================================================== -->
        <section id="why-pro" aria-labelledby="why-pro-heading" class="py-16 sm:py-20 border-t border-slate-800/80 bg-slate-900/35">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <span class="px-3.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs font-bold uppercase tracking-wider">
                        Our Core USPs — Side-by-Side Proof
                    </span>
                    <h2 id="why-pro-heading" class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                        Why Ordinary Fake GPS Apps Rubber-Band — And Why Mock GPS Pro Wins
                    </h2>
                    <p class="text-sm sm:text-base text-slate-400">
                        Compare our 2 Hz Fused Location architecture against typical ad-heavy Play Store spoofers and risky root tools.
                    </p>
                </div>

                <div tabindex="0" role="region" aria-labelledby="usp-table-caption" class="usp-table-wrapper rounded-3xl border border-slate-800 bg-slate-950/90 shadow-2xl">
                    <table class="usp-table text-left text-sm">
                        <caption id="usp-table-caption" class="sr-only">Feature comparison between Mock GPS Pro, Free Play Store Fake GPS apps, and Root Xposed tools</caption>
                        <thead>
                            <tr class="border-b border-slate-800 bg-slate-900/95 text-xs uppercase tracking-wider">
                                <th scope="col" class="py-4 px-5 text-slate-400 font-bold">Capability / USP</th>
                                <th scope="col" class="py-4 px-5 text-emerald-300 font-extrabold bg-emerald-500/10 border-x border-emerald-500/20">🏆 Mock GPS Pro (v{{ $appVersionName }})</th>
                                <th scope="col" class="py-4 px-5 text-slate-400 font-semibold">Free Play Store Apps</th>
                                <th scope="col" class="py-4 px-5 text-slate-400 font-semibold">Root / Xposed Modules</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/80">
                            <tr>
                                <th scope="row" class="py-4 px-5 font-bold text-white">WhatsApp Live Location &amp; Google Maps</th>
                                <td class="py-4 px-5 text-emerald-300 font-semibold bg-emerald-500/5 border-x border-emerald-500/15">✅ Never snaps back (2 Hz Google Play Fused + GPS + Network)</td>
                                <td class="py-4 px-5 text-slate-400">❌ Rubber-bands back to real Wi-Fi / Cell tower</td>
                                <td class="py-4 px-5 text-slate-400">⚠️ Works, but breaks device integrity</td>
                            </tr>
                            <tr>
                                <th scope="row" class="py-4 px-5 font-bold text-white">Banking &amp; UPI Apps Safety (No Root)</th>
                                <td class="py-4 px-5 text-emerald-300 font-semibold bg-emerald-500/5 border-x border-emerald-500/15">✅ 100% Unrooted — GPay, PhonePe &amp; Banking work normally</td>
                                <td class="py-4 px-5 text-slate-300">✅ No Root required</td>
                                <td class="py-4 px-5 text-rose-400">❌ Breaks Play Integrity, Banking &amp; UPI apps</td>
                            </tr>
                            <tr>
                                <th scope="row" class="py-4 px-5 font-bold text-white">1-Tap On-Phone Wireless ADB Setup</th>
                                <td class="py-4 px-5 text-emerald-300 font-semibold bg-emerald-500/5 border-x border-emerald-500/15">✅ Built-in TLS 1.3 Wireless ADB Engine (No PC needed)</td>
                                <td class="py-4 px-5 text-slate-400">❌ Manual setup only</td>
                                <td class="py-4 px-5 text-slate-400">❌ Requires PC, Magisk &amp; Bootloader unlock</td>
                            </tr>
                            <tr>
                                <th scope="row" class="py-4 px-5 font-bold text-white">Real Road Turn-by-Turn Route Driving</th>
                                <td class="py-4 px-5 text-emerald-300 font-semibold bg-emerald-500/5 border-x border-emerald-500/15">✅ Real road curves, speed &amp; compass bearing (15m – 12h)</td>
                                <td class="py-4 px-5 text-slate-400">❌ Moves in fake straight lines across buildings</td>
                                <td class="py-4 px-5 text-slate-400">⚠️ Paid plugins required</td>
                            </tr>
                            <tr>
                                <th scope="row" class="py-4 px-5 font-bold text-white">24/7 Screen-Off Background Survival</th>
                                <td class="py-4 px-5 text-emerald-300 font-semibold bg-emerald-500/5 border-x border-emerald-500/15">✅ Persistent Foreground WakeLock + Boot Auto-Resume</td>
                                <td class="py-4 px-5 text-slate-400">❌ Killed by Android battery saver in 5 mins</td>
                                <td class="py-4 px-5 text-slate-300">⚠️ Depends on ROM</td>
                            </tr>
                            <tr>
                                <th scope="row" class="py-4 px-5 font-bold text-white">Natural Sensor Micro-Jitter (±1.5m)</th>
                                <td class="py-4 px-5 text-emerald-300 font-semibold bg-emerald-500/5 border-x border-emerald-500/15">✅ Organic satellite drift &amp; altitude realism every 500ms</td>
                                <td class="py-4 px-5 text-slate-400">❌ Frozen 0.000000 static coordinates (easy to detect)</td>
                                <td class="py-4 px-5 text-slate-300">⚠️ Manual setup</td>
                            </tr>
                            <tr>
                                <th scope="row" class="py-4 px-5 font-bold text-white">Ads, Popups &amp; Pricing</th>
                                <td class="py-4 px-5 text-emerald-300 font-semibold bg-emerald-500/5 border-x border-emerald-500/15">✅ 100% Ad-Free • {{ $trialDays }}-Day Free Trial, then ₹{{ $monthlyPrice }}/mo</td>
                                <td class="py-4 px-5 text-slate-400">❌ 30-sec video ads on every pin move + data tracking</td>
                                <td class="py-4 px-5 text-slate-400">Complex technical maintenance</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 3. YOUTUBE VIDEO TUTORIAL & 60-SECOND QUICK START                     -->
        <!-- ===================================================================== -->
        <section id="video-tutorial" aria-labelledby="video-heading" class="py-16 sm:py-20 border-t border-slate-800/80 bg-gradient-to-b from-slate-950 via-slate-900/50 to-slate-950">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs font-bold uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse" aria-hidden="true"></span>
                        <span>60-Second Setup &amp; Live Demo Video</span>
                    </span>
                    <h2 id="video-heading" class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                        See Mock GPS Pro Working Live on Android
                    </h2>
                    <p class="text-sm sm:text-base text-slate-400">
                        Watch how to install the APK, verify your WhatsApp OTP for an instant {{ $trialDays }}-day free trial, and spoof live locations &amp; driving routes in under a minute.
                    </p>
                </div>

                <!-- 3-Step Quick Onboarding Strip -->
                <ol class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <li class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-start gap-4">
                        <span class="w-9 h-9 shrink-0 rounded-xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 font-extrabold text-sm flex items-center justify-center">1</span>
                        <div>
                            <h3 class="font-bold text-white text-sm sm:text-base">Download Official APK</h3>
                            <p class="text-xs text-slate-400 mt-1 leading-relaxed">Tap Download to get the lightweight {{ $apkSizeMb }} MB APK (`v{{ $appVersionName }}`) directly from our secure server.</p>
                        </div>
                    </li>
                    <li class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-start gap-4">
                        <span class="w-9 h-9 shrink-0 rounded-xl bg-sky-500/20 border border-sky-500/40 text-sky-300 font-extrabold text-sm flex items-center justify-center">2</span>
                        <div>
                            <h3 class="font-bold text-white text-sm sm:text-base">Verify WhatsApp 6-Digit OTP</h3>
                            <p class="text-xs text-slate-400 mt-1 leading-relaxed">Enter your mobile number inside the app to receive an instant WhatsApp OTP and unlock {{ $trialDays }} days of full Pro access free.</p>
                        </div>
                    </li>
                    <li class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-start gap-4">
                        <span class="w-9 h-9 shrink-0 rounded-xl bg-indigo-500/20 border border-indigo-500/40 text-indigo-300 font-extrabold text-sm flex items-center justify-center">3</span>
                        <div>
                            <h3 class="font-bold text-white text-sm sm:text-base">Tap Start Mock (24/7 Active)</h3>
                            <p class="text-xs text-slate-400 mt-1 leading-relaxed">Pick Fixed Pin, Real Road Route, or 44 World Cities. Lock your screen—your mocked location stays rock-solid 24/7.</p>
                        </div>
                    </li>
                </ol>

                <!-- Side-by-Side Video Showcase: 16:9 Full Feature Demo + 9:16 60s Settings Setup Short -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                    <!-- Video 1: 16:9 Full App & Route Simulator Demo (8 cols) -->
                    <div class="lg:col-span-8 rounded-3xl bg-slate-900/90 border border-slate-800 p-3 sm:p-5 shadow-2xl shadow-sky-950/60 flex flex-col justify-between">
                        <div class="mb-3 flex flex-wrap items-center justify-between gap-2 px-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-lg bg-sky-500/15 border border-sky-500/30 text-sky-300 text-xs font-bold">
                                    🎬 Full Feature Demo
                                </span>
                                <h3 class="text-sm sm:text-base font-bold text-white">Fixed Pin, Live Road Driving &amp; 44 Cities</h3>
                            </div>
                            <a href="https://youtu.be/u_ALY_ffpVM"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-1 text-xs text-sky-400 hover:text-sky-300 font-semibold transition-colors">
                                <span>Watch on YouTube</span>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>

                        <div class="relative w-full overflow-hidden rounded-2xl bg-slate-950 border border-slate-800/80" style="aspect-ratio: 16 / 9;">
                            <iframe
                                class="w-full h-full border-0"
                                src="https://www.youtube.com/embed/u_ALY_ffpVM?rel=0"
                                title="Mock GPS Pro — Official App Setup &amp; Demo Tutorial"
                                width="1280"
                                height="720"
                                loading="lazy"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen>
                            </iframe>
                        </div>

                        <div class="mt-3.5 px-1 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-400">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 font-bold">
                                    ✓ No Root Required
                                </span>
                                <span>Tested on Samsung, Xiaomi, Vivo, Oppo, OnePlus, Motorola &amp; Pixel (Android 8–16)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Video 2: 9:16 Vertical YouTube Short — Settings Setup Guide (4 cols) -->
                    <div class="lg:col-span-4 rounded-3xl bg-slate-900/90 border border-emerald-500/30 p-3 sm:p-5 shadow-2xl shadow-emerald-950/40 flex flex-col justify-between">
                        <div class="mb-3 flex items-center justify-between gap-2 px-1">
                            <div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-bold">
                                    ⚙️ 60s Settings Guide
                                </span>
                                <h3 class="mt-1.5 text-sm sm:text-base font-bold text-white">Developer Options &amp; 24/7 Lock</h3>
                            </div>
                            <a href="https://youtube.com/shorts/zXLgjHipYtY"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-1 text-xs text-emerald-400 hover:text-emerald-300 font-semibold transition-colors shrink-0">
                                <span>Shorts</span>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>

                        <div class="mx-auto w-full max-w-[240px] overflow-hidden rounded-2xl bg-slate-950 border-2 border-slate-800 shadow-lg" style="aspect-ratio: 9 / 16;">
                            <iframe
                                class="w-full h-full border-0"
                                src="https://www.youtube.com/embed/zXLgjHipYtY?rel=0"
                                title="Mock GPS Pro Settings Setup on Android (No Root) — 60s Guide"
                                width="360"
                                height="640"
                                loading="lazy"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen>
                            </iframe>
                        </div>

                        <p class="mt-3.5 px-1 text-center text-xs text-slate-400">
                            Quick step-by-step phone settings for <strong class="text-emerald-300">Mock Location App</strong> &amp; <strong class="text-emerald-300">24/7 Battery Lock</strong>.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 4. DEEP TECHNICAL FEATURES + REAL-WORLD USE CASES (SEO KEYWORD HUB)   -->
        <!-- ===================================================================== -->
        <section id="features" aria-labelledby="features-heading" class="py-16 sm:py-20 border-t border-slate-800/80 bg-slate-900/30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <span class="px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/30 text-sky-300 text-xs font-bold uppercase tracking-wider">
                        Under the Hood Architecture
                    </span>
                    <h2 id="features-heading" class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                        6 Engineering Breakthroughs Built Into Mock GPS Pro
                    </h2>
                    <p class="text-sm sm:text-base text-slate-400">
                        Designed from scratch in native Kotlin for modern Android 12, 13, 14, and 15+ location fusion pipelines.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <article class="p-6 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-sky-500/40 transition-colors space-y-3">
                        <div class="w-11 h-11 rounded-xl bg-sky-500/15 border border-sky-500/30 flex items-center justify-center text-xl" aria-hidden="true">🛰️</div>
                        <h3 class="text-lg font-bold text-white">2 Hz Triple-Provider Fused Sync</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Pushes fresh timestamps &amp; elapsed realtime nanoseconds every 500ms into <code class="text-sky-300 font-mono-code">FusedLocationProviderClient</code>, <code class="text-sky-300 font-mono-code">GPS</code>, and <code class="text-sky-300 font-mono-code">NETWORK</code> so WhatsApp Live Location &amp; Google Maps lock onto your mocked pin immediately.
                        </p>
                    </article>

                    <article class="p-6 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-emerald-500/40 transition-colors space-y-3">
                        <div class="w-11 h-11 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-xl" aria-hidden="true">🚗</div>
                        <h3 class="text-lg font-bold text-white">Real Road Polyline Driving</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Enter any Origin &amp; Destination to simulate realistic driving along actual Google Directions road geometry with custom duration (15 mins to 12 hours), live speed, and accurate turn-by-turn compass bearing.
                        </p>
                    </article>

                    <article class="p-6 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-indigo-500/40 transition-colors space-y-3">
                        <div class="w-11 h-11 rounded-xl bg-indigo-500/15 border border-indigo-500/30 flex items-center justify-center text-xl" aria-hidden="true">⚡</div>
                        <h3 class="text-lg font-bold text-white">On-Device Wireless ADB Engine</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Embedded RSA + TLS 1.3 Wireless Debugging client automatically authorizes <code class="text-indigo-300 font-mono-code">OPSTR_MOCK_LOCATION</code> right on your phone—zero laptop, zero USB cable, and zero root required.
                        </p>
                    </article>

                    <article class="p-6 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-amber-500/40 transition-colors space-y-3">
                        <div class="w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-500/30 flex items-center justify-center text-xl" aria-hidden="true">🌍</div>
                        <h3 class="text-lg font-bold text-white">44 World Cities Auto-Teleport</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Cycle automatically across 44 iconic global cities (Tokyo, New York, London, Dubai, Paris, Singapore, Sydney &amp; more) with natural ±1.5m micro-jitter and notification skip controls.
                        </p>
                    </article>

                    <article class="p-6 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-rose-500/40 transition-colors space-y-3">
                        <div class="w-11 h-11 rounded-xl bg-rose-500/15 border border-rose-500/30 flex items-center justify-center text-xl" aria-hidden="true">🔋</div>
                        <h3 class="text-lg font-bold text-white">24/7 Foreground WakeLock</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Protected by an Android foreground location service, Partial CPU WakeLock, and automatic reboot recovery so OEM battery savers never interrupt overnight spoofing sessions.
                        </p>
                    </article>

                    <article class="p-6 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-emerald-500/40 transition-colors space-y-3">
                        <div class="w-11 h-11 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-xl" aria-hidden="true">🛡️</div>
                        <h3 class="text-lg font-bold text-white">100% Ad-Free + In-App Updates</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Clean 3-Tab Material UI (Map Studio, Pro Plan, Engine Settings) with zero banner or video ads, WhatsApp OTP login, and automatic 1-tap in-app version updates.
                        </p>
                    </article>
                </div>

                <!-- Built For / Use Cases Sub-Grid -->
                <div class="pt-6 border-t border-slate-800/70 space-y-8">
                    <div class="text-center max-w-2xl mx-auto space-y-2">
                        <h3 class="text-xl sm:text-2xl font-extrabold text-white">Who Uses Mock GPS Pro?</h3>
                        <p class="text-xs sm:text-sm text-slate-400">Trusted daily across India &amp; worldwide for testing, simulation, and personal location privacy.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="p-5 rounded-2xl bg-slate-950/80 border border-slate-800/90 space-y-2">
                            <div class="text-xs font-bold uppercase tracking-wider text-sky-400">📱 App QA &amp; Developers</div>
                            <p class="text-xs text-slate-300 leading-relaxed">Test geofencing, delivery tracking, ride-hailing routes, and regional GPS edge cases without physically driving.</p>
                        </div>
                        <div class="p-5 rounded-2xl bg-slate-950/80 border border-slate-800/90 space-y-2">
                            <div class="text-xs font-bold uppercase tracking-wider text-emerald-400">🔒 Personal GPS Privacy</div>
                            <p class="text-xs text-slate-300 leading-relaxed">Prevent intrusive background apps from harvesting your real home or workplace coordinates 24/7.</p>
                        </div>
                        <div class="p-5 rounded-2xl bg-slate-950/80 border border-slate-800/90 space-y-2">
                            <div class="text-xs font-bold uppercase tracking-wider text-indigo-400">🛣️ Transit &amp; Route Demos</div>
                            <p class="text-xs text-slate-300 leading-relaxed">Demonstrate live fleet movement, ETA tracking, and turn-by-turn navigation workflows seamlessly.</p>
                        </div>
                        <div class="p-5 rounded-2xl bg-slate-950/80 border border-slate-800/90 space-y-2">
                            <div class="text-xs font-bold uppercase tracking-wider text-amber-400">🌐 Global Geo-Preview</div>
                            <p class="text-xs text-slate-300 leading-relaxed">Explore location-based content, local map results, and regional app behavior across 44 world capitals.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 5. PRICING & 3-DAY FREE TRIAL SECTION                                 -->
        <!-- ===================================================================== -->
        <section id="pricing" aria-labelledby="pricing-heading" class="py-16 sm:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto rounded-3xl bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 border border-slate-800 p-6 sm:p-10 lg:p-12 shadow-2xl relative overflow-hidden">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-sky-500/15 blur-3xl rounded-full pointer-events-none" aria-hidden="true"></div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 space-y-5">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-bold">
                            <span>🎁 Instant {{ $trialDays }}-Day Free Trial via WhatsApp OTP</span>
                        </div>

                        <h2 id="pricing-heading" class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                            Try Every Pro Feature Free for {{ $trialDays }} Days.
                        </h2>

                        <p class="text-sm sm:text-base text-slate-300">
                            No credit card or upfront payment needed. Verify your WhatsApp number inside the app for <strong class="text-white">{{ $trialDays }} days of unrestricted Pro access</strong>, then continue anytime for just ₹{{ $monthlyPrice }}/{{ $subDays }} days via UPI or Card.
                        </p>

                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-slate-200 pt-1">
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold">✓</span>
                                <span>WhatsApp &amp; Maps 2 Hz Fused GPS</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold">✓</span>
                                <span>Real Road Driving up to 12 Hours</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold">✓</span>
                                <span>44 World Cities Auto-Teleport</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold">✓</span>
                                <span>1-Tap Wireless ADB Auto-Setup</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold">✓</span>
                                <span>24/7 Screen-Off Foreground Run</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold">✓</span>
                                <span>100% Ad-Free Forever</span>
                            </li>
                        </ul>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="p-6 sm:p-8 rounded-2xl bg-slate-950/90 border border-slate-800 text-center space-y-5 shadow-xl">
                            <div class="text-xs font-bold uppercase tracking-wider text-sky-400">{{ $settings->plan_name ?? 'Monthly All-Access Plan' }}</div>
                            <div class="flex items-baseline justify-center gap-1">
                                <span class="text-4xl sm:text-5xl font-extrabold text-white">₹{{ $monthlyPrice }}</span>
                                <span class="text-sm text-slate-400 font-medium">/ {{ $subDays }} days</span>
                            </div>
                            <p class="text-xs text-emerald-400 font-semibold">
                                Start with ₹0 Today ({{ $trialDays }}-Day Free Trial)
                            </p>

                            <a href="{{ $downloadUrl }}"
                               data-track-apk-download="Pricing Card Download CTA"
                               class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-sm font-extrabold text-slate-950 bg-gradient-to-r from-emerald-400 to-sky-400 hover:brightness-110 transition-all shadow-lg shadow-emerald-500/20">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                <span>Download APK &amp; Start Free Trial</span>
                            </a>
                            <p class="text-[11px] text-slate-400">
                                Version {{ $appVersionName }} ({{ $apkSizeMb }} MB) • Updated {{ $apkUpdatedDate }} • Instant UPI / Razorpay Auto-Activation
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 6. SEO-ENRICHED EXCLUSIVE ACCORDION FAQ (<details name="faq">)        -->
        <!-- ===================================================================== -->
        <section id="faq" aria-labelledby="faq-heading" class="py-16 sm:py-20 border-t border-slate-800/80 bg-slate-900/20">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="text-center space-y-2">
                    <h2 id="faq-heading" class="text-2xl sm:text-3xl font-extrabold text-white">Frequently Asked Questions</h2>
                    <p class="text-sm text-slate-400">Everything you need to know about Android Fused GPS mocking, safety, and setup.</p>
                </div>

                <div class="space-y-3">
                    <details name="faq" open class="group rounded-2xl bg-slate-900/80 border border-slate-800 px-5 py-4">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-bold text-sm sm:text-base text-white">
                            <span>Why does Mock GPS Pro work on WhatsApp Live Location &amp; Google Maps when other fake GPS apps fail?</span>
                            <span class="text-sky-400 transition-transform group-open:rotate-45 text-xl leading-none" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                            Standard fake GPS apps only override Android's legacy <code class="text-sky-300 font-mono-code">GPS_PROVIDER</code>, so apps using Google Play Services snap back to your real Wi-Fi/Cell tower coordinates. Mock GPS Pro injects coordinates every 500ms (2 Hz) into Google Play <code class="text-sky-300 font-mono-code">FusedLocationProviderClient</code>, <code class="text-sky-300 font-mono-code">fused</code>, <code class="text-sky-300 font-mono-code">gps</code>, and <code class="text-sky-300 font-mono-code">network</code> providers simultaneously with natural ±1.5m micro-jitter.
                        </p>
                    </details>

                    <details name="faq" class="group rounded-2xl bg-slate-900/80 border border-slate-800 px-5 py-4">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-bold text-sm sm:text-base text-white">
                            <span>Do I need Root access or a PC, and will my Banking / UPI apps stay safe?</span>
                            <span class="text-sky-400 transition-transform group-open:rotate-45 text-xl leading-none" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                            Zero root and zero PC are required! Because your phone's bootloader and Play Integrity remain 100% untouched, Indian banking apps and UPI apps (Google Pay, PhonePe, Paytm, BHIM) continue working without any security warnings. You can authorize Mock Location manually in Developer Options or use our built-in <strong class="text-white">⚡ 1-Tap Wireless ADB Auto-Set</strong> engine directly on Android 11–15+.
                        </p>
                    </details>

                    <details name="faq" class="group rounded-2xl bg-slate-900/80 border border-slate-800 px-5 py-4">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-bold text-sm sm:text-base text-white">
                            <span>Will my mocked GPS location stop when I lock my phone screen or open other apps?</span>
                            <span class="text-sky-400 transition-transform group-open:rotate-45 text-xl leading-none" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                            No. Mock GPS Pro runs inside a high-priority 24/7 Foreground Location Service equipped with a Partial CPU WakeLock and reboot auto-resume. Once you grant Unrestricted Battery in the Settings tab, your fixed location or 12-hour route simulation runs continuously even when your screen is locked overnight.
                        </p>
                    </details>

                    <details name="faq" class="group rounded-2xl bg-slate-900/80 border border-slate-800 px-5 py-4">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-bold text-sm sm:text-base text-white">
                            <span>How does Real Road Route Driving Simulation work?</span>
                            <span class="text-sky-400 transition-transform group-open:rotate-45 text-xl leading-none" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                            Switch to the <strong class="text-white">🚗 Route</strong> tab, enter any Origin and Destination, and choose your trip duration from 15 minutes up to 12 hours. Mock GPS Pro calculates real Google Directions road curves and smoothly advances your vehicle position, speed (km/h), and compass bearing every second.
                        </p>
                    </details>

                    <details name="faq" class="group rounded-2xl bg-slate-900/80 border border-slate-800 px-5 py-4">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-bold text-sm sm:text-base text-white">
                            <span>How does the {{ $trialDays }}-Day Free Trial &amp; ₹{{ $monthlyPrice }} monthly renewal work?</span>
                            <span class="text-sky-400 transition-transform group-open:rotate-45 text-xl leading-none" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                            Install the APK, enter your 10-digit WhatsApp mobile number, and verify the 6-digit OTP sent to your WhatsApp. Your {{ $trialDays }}-day Pro trial starts immediately with all features unlocked. Whenever you wish to extend, pay ₹{{ $monthlyPrice }} via UPI, Card, or NetBanking inside the app—Razorpay HMAC-SHA256 verification activates your {{ $subDays }}-day pass in under 1 second.
                        </p>
                    </details>

                    <details name="faq" class="group rounded-2xl bg-slate-900/80 border border-slate-800 px-5 py-4">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-bold text-sm sm:text-base text-white">
                            <span>How do I update the app when a new version is released?</span>
                            <span class="text-sky-400 transition-transform group-open:rotate-45 text-xl leading-none" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                            Mock GPS Pro features built-in automatic update detection. Whenever a newer release is published, an <strong class="text-white">⬇ UPDATE APP</strong> banner appears right inside the app so you can upgrade in-place without losing your login session, saved routes, or subscription.
                        </p>
                    </details>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer (Admin Login stays strictly in the bottom footer as requested) -->
    <footer class="border-t border-slate-800/80 bg-slate-950 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2.5">
                <span class="font-bold text-slate-200">Mock GPS Pro (v{{ $appVersionName }})</span>
                <span>•</span>
                <span>Engineered by Leena IT Solutions</span>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-5">
                <a href="#simulator" class="hover:text-slate-200 transition-colors">Simulator</a>
                <a href="#why-pro" class="hover:text-slate-200 transition-colors">Why Pro</a>
                <a href="#video-tutorial" class="hover:text-slate-200 transition-colors">Video Guide</a>
                <a href="{{ $downloadUrl }}" data-track-apk-download="Footer Download Link" class="hover:text-slate-200 transition-colors">Download APK</a>
                <a href="#pricing" class="hover:text-slate-200 transition-colors">Pricing</a>
                <a href="https://wa.me/?text={{ $whatsappShareText }}" target="_blank" rel="noopener noreferrer" class="text-emerald-400 hover:text-emerald-300 font-semibold transition-colors">Share on WhatsApp</a>
                @auth
                    @if(strtolower(auth()->user()->role ?: 'user') === 'admin')
                        <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800 text-sky-400 font-semibold hover:bg-slate-800 transition-colors">
                            <span>🛡️ Admin Dashboard</span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800 text-slate-300 font-semibold hover:text-white hover:bg-slate-800 transition-colors">
                        <span>🔒 Admin Login</span>
                    </a>
                @endauth
            </div>
        </div>
    </footer>

    <!-- Mobile-Only Sticky Bottom Conversion Bar -->
    <aside aria-label="Quick Android App Download" class="fixed bottom-0 inset-x-0 z-40 sm:hidden border-t border-slate-800 bg-slate-950/95 backdrop-blur-xl px-4 py-2.5 flex items-center justify-between gap-3">
        <div class="min-w-0">
            <div class="text-xs font-extrabold text-white truncate">Mock GPS Pro v{{ $appVersionName }}</div>
            <div class="text-[11px] text-emerald-400 font-semibold truncate">🎁 {{ $trialDays }}-Day Free Trial • No Root</div>
        </div>
        <a href="{{ $downloadUrl }}"
           data-track-apk-download="Mobile Sticky Bottom CTA"
           class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-extrabold text-slate-950 bg-gradient-to-r from-emerald-400 to-sky-400 shadow-lg shadow-emerald-500/20">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            <span>Download APK</span>
        </a>
    </aside>

    <!-- Zero-Dependency Vanilla JS Interactive GPS Simulator & Meta Pixel Conversion Beacon -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Meta Pixel Lead + Purchase Conversion Tracking on APK Downloads
            document.querySelectorAll('[data-track-apk-download]').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    var sourceLabel = link.getAttribute('data-track-apk-download') || 'APK Download';
                    var targetUrl = link.getAttribute('href');
                    if (typeof window.fbq === 'function') {
                        e.preventDefault();
                        window.fbq('track', 'Lead', {
                            content_name: 'Mock GPS Pro APK v{{ $appVersionName }}',
                            content_category: sourceLabel,
                            value: {{ (float) $settings->monthly_price }},
                            currency: 'INR'
                        });
                        window.fbq('track', 'Purchase', {
                            content_name: 'Mock GPS Pro APK v{{ $appVersionName }}',
                            content_type: 'product',
                            value: {{ (float) $settings->monthly_price }},
                            currency: 'INR'
                        });
                        setTimeout(function () {
                            window.location.href = targetUrl;
                        }, 250);
                    }
                });
            });

            // 2. Live Interactive 3-Mode GPS Simulator
            var state = {
                mode: 'fixed',
                isPlaying: true,
                tickCount: 1420,
                lat: 19.065800,
                lng: 72.868200,
                speed: '0.0',
                bearing: 68,
                accuracy: '1.6',
                markerX: 46,
                markerY: 54,
                cityLabel: 'Mumbai BKC',
                fixedIndex: 0,
                routeProgress: 12,
                routeSpeed: 60,
                cityIndex: 0
            };

            var fixedSpots = [
                { name: 'Mumbai BKC', lat: 19.065800, lng: 72.868200, x: 46, y: 54 },
                { name: 'Delhi CP', lat: 28.631500, lng: 77.216700, x: 64, y: 36 },
                { name: 'Bengaluru MG', lat: 12.975600, lng: 77.606600, x: 34, y: 66 }
            ];

            var routeWaypoints = [
                { x: 15, y: 69, lat: 19.017600, lng: 72.856200, brg: 52 },
                { x: 28, y: 58, lat: 19.041200, lng: 72.865400, brg: 44 },
                { x: 42, y: 43, lat: 19.068500, lng: 72.877100, brg: 68 },
                { x: 56, y: 45, lat: 19.089100, lng: 72.889500, brg: 85 },
                { x: 72, y: 31, lat: 19.113600, lng: 72.905200, brg: 58 },
                { x: 86, y: 26, lat: 19.138000, lng: 72.921000, brg: 78 }
            ];

            var worldCities = [
                { name: 'Tokyo, JP', lat: 35.676400, lng: 139.650000, x: 78, y: 38 },
                { name: 'London, UK', lat: 51.507200, lng: -0.127600, x: 26, y: 34 },
                { name: 'New York, US', lat: 40.712800, lng: -74.006000, x: 22, y: 58 },
                { name: 'Dubai, AE', lat: 25.204800, lng: 55.270800, x: 54, y: 48 },
                { name: 'Singapore, SG', lat: 1.352100, lng: 103.819800, x: 68, y: 64 },
                { name: 'Sydney, AU', lat: -33.868800, lng: 151.209300, x: 82, y: 72 }
            ];

            var elMarker = document.getElementById('sim-marker');
            var elLat = document.getElementById('sim-lat');
            var elLng = document.getElementById('sim-lng');
            var elSpeed = document.getElementById('sim-speed');
            var elBearing = document.getElementById('sim-bearing');
            var elAccuracy = document.getElementById('sim-accuracy');
            var elTicks = document.getElementById('sim-ticks');
            var elCityLabel = document.getElementById('sim-city-label');
            var elTipPill = document.getElementById('sim-tip-pill');
            var elRouteLine = document.getElementById('sim-route-line');
            var elRouteNodes = document.getElementById('sim-route-nodes');
            var elRouteProgress = document.getElementById('sim-route-progress');
            var elRouteSpeedLabel = document.getElementById('sim-route-speed-label');
            var elSpeedSlider = document.getElementById('speed-slider');
            var elToggleBtn = document.getElementById('btn-toggle-sim');
            var elStatusDot = document.getElementById('sim-status-dot');
            var elStatusText = document.getElementById('sim-status-text');
            var elMapCanvas = document.getElementById('sim-map-canvas');
            var tabButtons = Array.prototype.slice.call(document.querySelectorAll('[data-sim-tab]'));
            var spotButtons = Array.prototype.slice.call(document.querySelectorAll('[data-fixed-spot]'));

            function renderTelemetry() {
                if (elMarker) {
                    elMarker.style.left = state.markerX + '%';
                    elMarker.style.top = state.markerY + '%';
                }
                if (elLat) elLat.textContent = state.lat.toFixed(6);
                if (elLng) elLng.textContent = state.lng.toFixed(6);
                if (elSpeed) elSpeed.textContent = state.speed + ' km/h';
                if (elBearing) elBearing.textContent = state.bearing + '°';
                if (elAccuracy) elAccuracy.textContent = state.accuracy;
                if (elTicks) elTicks.textContent = 'Ticks: ' + state.tickCount;
                if (elCityLabel) elCityLabel.textContent = state.cityLabel;
                if (elRouteProgress) elRouteProgress.textContent = '(' + state.routeProgress + '% completed)';
            }

            function highlightFixedSpotButton(activeIndex) {
                spotButtons.forEach(function (btn) {
                    var idx = parseInt(btn.getAttribute('data-fixed-spot'), 10);
                    if (idx === activeIndex) {
                        btn.className = 'px-2.5 py-1 rounded-lg text-xs font-semibold border bg-emerald-500/20 border-emerald-500/50 text-emerald-300 transition-colors';
                    } else {
                        btn.className = 'px-2.5 py-1 rounded-lg text-xs font-semibold border bg-slate-950 border-slate-800 text-slate-400 hover:text-white transition-colors';
                    }
                });
            }

            function selectFixedSpot(idx) {
                state.fixedIndex = idx;
                var spot = fixedSpots[idx];
                state.lat = spot.lat;
                state.lng = spot.lng;
                state.markerX = spot.x;
                state.markerY = spot.y;
                state.cityLabel = spot.name;
                state.speed = '0.0';
                highlightFixedSpotButton(idx);
                renderTelemetry();
            }

            function jumpNextCity() {
                state.cityIndex = (state.cityIndex + 1) % worldCities.length;
                var city = worldCities[state.cityIndex];
                state.lat = city.lat;
                state.lng = city.lng;
                state.markerX = city.x;
                state.markerY = city.y;
                state.cityLabel = city.name;
                state.speed = '0.0';
                state.bearing = Math.floor(20 + Math.random() * 320);
                renderTelemetry();
            }

            function switchMode(newMode) {
                state.mode = newMode;
                tabButtons.forEach(function (btn) {
                    var isSelected = btn.getAttribute('data-sim-tab') === newMode;
                    btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                });

                var panels = {
                    fixed: document.getElementById('panel-fixed'),
                    route: document.getElementById('panel-route'),
                    random: document.getElementById('panel-random')
                };
                Object.keys(panels).forEach(function (key) {
                    if (panels[key]) {
                        panels[key].hidden = (key !== newMode);
                    }
                });

                if (elRouteLine) {
                    elRouteLine.setAttribute('stroke-opacity', newMode === 'route' ? '0.92' : '0.22');
                }
                if (elRouteNodes) {
                    elRouteNodes.style.display = newMode === 'route' ? '' : 'none';
                }

                if (newMode === 'fixed') {
                    if (elTipPill) elTipPill.textContent = '💡 Tip: Click anywhere on the map to teleport pin';
                    selectFixedSpot(state.fixedIndex >= 0 ? state.fixedIndex : 0);
                } else if (newMode === 'route') {
                    if (elTipPill) elTipPill.textContent = '🛣️ Interpolating Google Directions polyline + bearing';
                    state.cityLabel = 'Mumbai Highway Route';
                    state.routeProgress = 12;
                    state.speed = Number(state.routeSpeed).toFixed(1);
                    renderTelemetry();
                } else if (newMode === 'random') {
                    if (elTipPill) elTipPill.textContent = '🌐 Auto-jumping 44 global cities with micro-jitter';
                    jumpNextCity();
                }
            }

            // Tab Click & Arrow-Key Navigation (Selection Follows Focus)
            tabButtons.forEach(function (btn, index) {
                btn.addEventListener('click', function () {
                    switchMode(btn.getAttribute('data-sim-tab'));
                });
                btn.addEventListener('keydown', function (e) {
                    if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
                        e.preventDefault();
                        var dir = e.key === 'ArrowRight' ? 1 : -1;
                        var nextIndex = (index + dir + tabButtons.length) % tabButtons.length;
                        tabButtons[nextIndex].focus();
                        switchMode(tabButtons[nextIndex].getAttribute('data-sim-tab'));
                    }
                });
            });

            spotButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    selectFixedSpot(parseInt(btn.getAttribute('data-fixed-spot'), 10));
                });
            });

            if (elSpeedSlider) {
                elSpeedSlider.addEventListener('input', function () {
                    state.routeSpeed = parseInt(elSpeedSlider.value, 10) || 60;
                    if (elRouteSpeedLabel) elRouteSpeedLabel.textContent = state.routeSpeed + ' km/h';
                    if (state.mode === 'route') {
                        state.speed = Number(state.routeSpeed).toFixed(1);
                        renderTelemetry();
                    }
                });
            }

            var btnJumpCity = document.getElementById('btn-jump-city');
            if (btnJumpCity) {
                btnJumpCity.addEventListener('click', jumpNextCity);
            }

            if (elMapCanvas) {
                elMapCanvas.addEventListener('click', function (event) {
                    var rect = elMapCanvas.getBoundingClientRect();
                    var xPct = Math.max(8, Math.min(92, ((event.clientX - rect.left) / rect.width) * 100));
                    var yPct = Math.max(12, Math.min(88, ((event.clientY - rect.top) / rect.height) * 100));
                    if (state.mode !== 'fixed') {
                        switchMode('fixed');
                    }
                    state.fixedIndex = -1;
                    highlightFixedSpotButton(-1);
                    state.markerX = xPct;
                    state.markerY = yPct;
                    state.lat = 19.010000 + ((100 - yPct) * 0.0018);
                    state.lng = 72.820000 + (xPct * 0.0018);
                    state.cityLabel = 'Custom Pin Drop';
                    state.speed = '0.0';
                    renderTelemetry();
                });
            }

            if (elToggleBtn) {
                elToggleBtn.addEventListener('click', function () {
                    state.isPlaying = !state.isPlaying;
                    elToggleBtn.textContent = state.isPlaying ? 'Pause Sim' : 'Resume Sim';
                    if (elStatusText) {
                        elStatusText.textContent = state.isPlaying ? 'MOCK ENGINE: RUNNING' : 'MOCK ENGINE: PAUSED';
                        elStatusText.className = state.isPlaying
                            ? 'text-xs font-bold tracking-wide uppercase text-emerald-400'
                            : 'text-xs font-bold tracking-wide uppercase text-amber-400';
                    }
                    if (elStatusDot) {
                        elStatusDot.className = state.isPlaying
                            ? 'w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping'
                            : 'w-2.5 h-2.5 rounded-full bg-amber-400';
                    }
                });
            }

            setInterval(function () {
                if (!state.isPlaying) return;
                state.tickCount++;
                var jitterLat = (Math.random() - 0.5) * 0.000045;
                var jitterLng = (Math.random() - 0.5) * 0.000045;
                state.accuracy = (1.4 + Math.random() * 0.9).toFixed(1);

                if (state.mode === 'fixed') {
                    state.lat += jitterLat;
                    state.lng += jitterLng;
                    state.speed = '0.0';
                } else if (state.mode === 'route') {
                    state.routeProgress = (state.routeProgress + 4) % 100;
                    var scaled = (state.routeProgress / 100) * (routeWaypoints.length - 1);
                    var idx = Math.floor(scaled);
                    var nextIdx = Math.min(idx + 1, routeWaypoints.length - 1);
                    var frac = scaled - idx;
                    var p1 = routeWaypoints[idx];
                    var p2 = routeWaypoints[nextIdx];

                    state.markerX = p1.x + (p2.x - p1.x) * frac;
                    state.markerY = p1.y + (p2.y - p1.y) * frac;
                    state.lat = p1.lat + (p2.lat - p1.lat) * frac + jitterLat;
                    state.lng = p1.lng + (p2.lng - p1.lng) * frac + jitterLng;
                    state.bearing = p1.brg;
                    state.speed = Number(state.routeSpeed).toFixed(1);
                } else if (state.mode === 'random') {
                    state.lat += jitterLat;
                    state.lng += jitterLng;
                    state.speed = '0.0';
                    if (state.tickCount % 6 === 0) {
                        jumpNextCity();
                        return;
                    }
                }
                renderTelemetry();
            }, 800);
        });
    </script>
</body>
</html>

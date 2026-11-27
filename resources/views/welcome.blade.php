@php
    $settings = \App\Models\AppSetting::current();
    $monthlyPrice = number_format((float) $settings->monthly_price, 0);
    $trialDays = (int) $settings->trial_days;
    $subDays = (int) $settings->subscription_days;
    $appVersionName = $settings->app_version_name ?: '1.3.2';
    $appVersionCode = (int) ($settings->app_version_code ?: 6);
    $appReleaseNotes = $settings->app_release_notes ?: 'Added 2Hz Google Play FusedLocationProvider support for WhatsApp Live Location & Google Maps, 1-Tap Wireless ADB Auto-Setup, and 3-Day Free Trial + ₹99/mo Razorpay instant activation.';
    $apkFilePath = public_path('downloads/LITS-Mock-GPS-Pro.apk');
    $apkSizeMb = file_exists($apkFilePath) ? round(filesize($apkFilePath) / 1048576, 2) : 7.1;
    $apkUpdatedDate = file_exists($apkFilePath) ? date('d M Y', filemtime($apkFilePath)) : now()->format('d M Y');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'LITS Mock GPS Pro') }} — 24/7 Background GPS Mocking & Route Simulator</title>
    <meta name="description" content="100% Ad-Free 24/7 Android GPS Mocking Engine with Google Play Fused Location Provider support for WhatsApp, Maps, Route Driving Simulation, and 44 World Cities Auto-Jump.">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|jetbrains-mono:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-mono-code {
            font-family: 'JetBrains Mono', monospace;
        }
        /* Accessible Tab Underline (WCAG 1.4.1 shape indicator via pseudo-element border) */
        [role="tab"] {
            position: relative;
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
            .float-slow {
                animation: floatSlow 5s ease-in-out infinite;
            }
        }
        @keyframes radarPulse {
            0% { transform: scale(0.85); opacity: 0.85; }
            70% { transform: scale(2.35); opacity: 0; }
            100% { transform: scale(2.35); opacity: 0; }
        }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        details[name="faq"] summary::-webkit-details-marker {
            display: none;
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 antialiased selection:bg-sky-500 selection:text-white overflow-x-hidden">

    <!-- Ambient Background Glow -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden -z-10" aria-hidden="true">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[900px] h-[450px] bg-gradient-to-tr from-sky-500/20 via-indigo-500/15 to-emerald-500/15 blur-3xl rounded-full"></div>
        <div class="absolute top-[45%] -left-40 w-[500px] h-[500px] bg-sky-600/10 blur-3xl rounded-full"></div>
        <div class="absolute bottom-10 -right-40 w-[500px] h-[500px] bg-indigo-600/10 blur-3xl rounded-full"></div>
    </div>

    <!-- Top Sticky Navigation Header -->
    <header class="sticky top-0 z-50 border-b border-slate-800/80 bg-slate-950/80 backdrop-blur-xl">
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
                        <span class="font-extrabold text-base sm:text-lg tracking-tight text-white">LITS Mock GPS</span>
                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-full bg-sky-500/15 text-sky-300 border border-sky-500/30">PRO</span>
                    </div>
                    <p class="text-[11px] text-slate-400 hidden sm:block">24/7 Fused Location &amp; Route Engine</p>
                </div>
            </a>

            <nav aria-label="Primary Navigation" class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-300">
                <a href="#simulator" class="hover:text-sky-400 transition-colors">Live Simulator</a>
                <a href="#download-app" class="text-emerald-400 hover:text-emerald-300 font-semibold transition-colors">Download &amp; Update APK</a>
                <a href="#features" class="hover:text-sky-400 transition-colors">Engine Features</a>
                <a href="#pricing" class="hover:text-sky-400 transition-colors">Pricing</a>
                <a href="#faq" class="hover:text-sky-400 transition-colors">FAQ</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-2.5">
                <a href="{{ route('app.download') }}" class="inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-xl text-xs sm:text-sm font-bold text-emerald-300 bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-500/30 transition-all" title="Download or Update Android APK v{{ $appVersionName }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Download APK v{{ $appVersionName }}</span>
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
        <!-- HERO + INTERACTIVE LIVE GPS SIMULATOR -->
        <section class="relative pt-8 pb-16 sm:py-16 lg:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
                 x-data="gpsSimulator()"
                 x-init="initSimulator()">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                <!-- Left Column: Copy, Value Proposition & Interactive Controls -->
                <div class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-slate-900/90 border border-slate-800 text-xs font-semibold text-sky-300 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse" aria-hidden="true"></span>
                        <span>Works with WhatsApp Live Location, Google Maps &amp; All Apps</span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-[52px] font-extrabold tracking-tight text-white leading-[1.12]">
                        Precision Android GPS Mocking.
                        <span class="block mt-1 bg-gradient-to-r from-sky-400 via-emerald-300 to-indigo-400 bg-clip-text text-transparent">
                            Zero Ads. 24/7 Reliable.
                        </span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-300 leading-relaxed max-w-xl">
                        Inject hardware-grade coordinates at <strong class="text-white font-semibold">2 Hz (every 500ms)</strong> across Android <code class="px-1.5 py-0.5 rounded bg-slate-800 text-sky-300 text-xs font-mono-code">GPS</code>, <code class="px-1.5 py-0.5 rounded bg-slate-800 text-sky-300 text-xs font-mono-code">NETWORK</code>, and Google Play <code class="px-1.5 py-0.5 rounded bg-slate-800 text-emerald-300 text-xs font-mono-code">FusedLocationProvider</code> simultaneously.
                    </p>

                    <!-- Quick Interactive Preset Pill Switcher -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-slate-900/80 border border-slate-800/90 space-y-3.5 shadow-xl">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Try Live Interactive Preview</span>
                            <span class="text-[11px] font-mono-code text-emerald-400 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                2.0 Hz Fused Stream Active
                            </span>
                        </div>

                        <!-- Accessible Tablist for the 3 GPS Modes -->
                        <div role="tablist" aria-label="GPS Mocking Modes" class="grid grid-cols-3 gap-2">
                            <button type="button"
                                    role="tab"
                                    id="tab-fixed"
                                    :aria-selected="mode === 'fixed' ? 'true' : 'false'"
                                    @click="switchMode('fixed')"
                                    class="px-3 py-2.5 rounded-xl text-xs sm:text-sm font-bold border transition-colors flex flex-col sm:flex-row items-center justify-center gap-1.5"
                                    :class="mode === 'fixed' ? 'bg-sky-500/15 border-sky-500/50 text-white' : 'bg-slate-950/70 border-slate-800 text-slate-400 hover:text-slate-200'">
                                <span aria-hidden="true">📍</span>
                                <span>Fixed Pin</span>
                            </button>

                            <button type="button"
                                    role="tab"
                                    id="tab-route"
                                    :aria-selected="mode === 'route' ? 'true' : 'false'"
                                    @click="switchMode('route')"
                                    class="px-3 py-2.5 rounded-xl text-xs sm:text-sm font-bold border transition-colors flex flex-col sm:flex-row items-center justify-center gap-1.5"
                                    :class="mode === 'route' ? 'bg-sky-500/15 border-sky-500/50 text-white' : 'bg-slate-950/70 border-slate-800 text-slate-400 hover:text-slate-200'">
                                <span aria-hidden="true">🚗</span>
                                <span>Route Drive</span>
                            </button>

                            <button type="button"
                                    role="tab"
                                    id="tab-random"
                                    :aria-selected="mode === 'random' ? 'true' : 'false'"
                                    @click="switchMode('random')"
                                    class="px-3 py-2.5 rounded-xl text-xs sm:text-sm font-bold border transition-colors flex flex-col sm:flex-row items-center justify-center gap-1.5"
                                    :class="mode === 'random' ? 'bg-sky-500/15 border-sky-500/50 text-white' : 'bg-slate-950/70 border-slate-800 text-slate-400 hover:text-slate-200'">
                                <span aria-hidden="true">🌍</span>
                                <span>44 Cities</span>
                            </button>
                        </div>

                        <!-- Mode-specific interactive sub-controls -->
                        <div role="tabpanel" aria-labelledby="tab-fixed" x-show="mode === 'fixed'" class="pt-1">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-300">
                                <span>Click a hotspot or tap anywhere on the interactive map:</span>
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="(spot, idx) in fixedSpots" :key="spot.name">
                                        <button type="button"
                                                @click="selectFixedSpot(idx)"
                                                class="px-2.5 py-1 rounded-lg text-xs font-semibold border transition-all"
                                                :class="fixedIndex === idx ? 'bg-emerald-500/20 border-emerald-500/50 text-emerald-300' : 'bg-slate-950 border-slate-800 text-slate-400 hover:text-white'"
                                                x-text="spot.name"></button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div role="tabpanel" aria-labelledby="tab-route" x-show="mode === 'route'" style="display: none;" class="pt-1">
                            <div class="flex flex-wrap items-center justify-between gap-3 text-xs">
                                <div class="text-slate-300">
                                    <span class="font-semibold text-white">Mumbai Express Highway</span>
                                    <span class="text-slate-400 ml-1" x-text="'(' + routeProgress + '% completed)'"></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <label for="speed-slider" class="text-slate-400 font-medium">Speed:</label>
                                    <input id="speed-slider" type="range" min="20" max="120" step="5" x-model="routeSpeed" class="w-24 accent-sky-400 cursor-pointer">
                                    <span class="font-mono-code text-sky-300 font-bold" x-text="routeSpeed + ' km/h'"></span>
                                </div>
                            </div>
                        </div>

                        <div role="tabpanel" aria-labelledby="tab-random" x-show="mode === 'random'" style="display: none;" class="pt-1">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="text-slate-300">
                                    Jumping across <strong class="text-white">44 Global Cities</strong> cleanly:
                                </span>
                                <button type="button"
                                        @click="jumpNextCity()"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-500/20 hover:bg-indigo-500/30 border border-indigo-500/40 text-indigo-200 font-bold transition-colors">
                                    <span>⚡ Teleport Next City Now</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Primary CTAs: Download App & Update Existing App -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-2">
                        <a href="{{ route('app.download') }}" class="inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-2xl text-sm sm:text-base font-extrabold text-slate-950 bg-gradient-to-r from-emerald-400 via-sky-400 to-indigo-400 hover:brightness-110 shadow-xl shadow-sky-500/20 transition-all">
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>Download Android App (v{{ $appVersionName }})</span>
                        </a>
                        <a href="#download-app" class="inline-flex items-center justify-center gap-2 px-5 py-4 rounded-2xl text-sm sm:text-base font-bold text-sky-300 bg-slate-900/90 hover:bg-slate-800 border border-sky-500/30 transition-colors">
                            <svg class="w-5 h-5 shrink-0 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            <span>Update Existing App</span>
                        </a>
                    </div>

                    <!-- Trust Metrics Bar -->
                    <dl class="grid grid-cols-3 gap-4 pt-4 border-t border-slate-800/80 text-left">
                        <div>
                            <dt class="text-xs text-slate-400">Fused Injection Rate</dt>
                            <dd class="text-lg sm:text-xl font-extrabold text-white font-mono-code mt-0.5">500 ms (2 Hz)</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-400">Free Trial Included</dt>
                            <dd class="text-lg sm:text-xl font-extrabold text-emerald-400 mt-0.5">{{ $trialDays }} Days Full Pro</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-400">Monthly Subscription</dt>
                            <dd class="text-lg sm:text-xl font-extrabold text-sky-400 mt-0.5">₹{{ $monthlyPrice }} / {{ $subDays }}d</dd>
                        </div>
                    </dl>
                </div>

                <!-- Right Column: Interactive Simulated Android Device & Radar Map -->
                <div class="lg:col-span-6">
                    <div class="relative mx-auto max-w-lg rounded-3xl bg-slate-900/95 border border-slate-800 shadow-2xl shadow-sky-950/50 overflow-hidden">

                        <!-- Device Top Status Bar -->
                        <div class="px-5 py-3.5 bg-slate-950/90 border-b border-slate-800/90 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full" :class="isPlaying ? 'bg-emerald-400 animate-ping' : 'bg-amber-400'" aria-hidden="true"></span>
                                <span class="text-xs font-bold tracking-wide uppercase text-emerald-400" x-text="isPlaying ? 'MOCK ENGINE: RUNNING' : 'MOCK ENGINE: PAUSED'"></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-md bg-slate-800 text-[11px] font-mono-code text-sky-300" x-text="activeCityLabel"></span>
                                <!-- WCAG 2.2.2 Pause/Play Control for persistent animation -->
                                <button type="button"
                                        @click="togglePlay()"
                                        class="px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-colors"
                                        :class="isPlaying ? 'bg-slate-800 border-slate-700 text-slate-200 hover:bg-slate-700' : 'bg-emerald-500/20 border-emerald-500/40 text-emerald-300'">
                                    <span x-text="isPlaying ? 'Pause Sim' : 'Resume Sim'"></span>
                                </button>
                            </div>
                        </div>

                        <!-- Interactive Map Canvas Area (Click anywhere to move pin in Fixed Mode!) -->
                        <div class="relative h-72 sm:h-80 bg-slate-950 overflow-hidden select-none cursor-crosshair"
                             @click="handleMapClick($event)"
                             title="Click anywhere on the map to teleport pin">

                            <!-- Decorative Stylized Dark Vector Map Grid & Roads SVG -->
                            <svg class="w-full h-full object-cover opacity-80" viewBox="0 0 600 360" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <rect width="600" height="360" fill="#070d19"/>
                                <!-- Lat/Lng Grid lines -->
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
                                <!-- Water Body Contour -->
                                <path d="M0 260 C120 240, 210 290, 340 270 C450 250, 520 310, 600 290 L600 360 L0 360 Z" fill="#0c192c"/>
                                <!-- Background Arterial Roads -->
                                <path d="M-20 90 Q 180 140 350 80 T 620 130" stroke="#1e293b" stroke-width="8" stroke-linecap="round"/>
                                <path d="M80 -10 Q 220 180 280 370" stroke="#1e293b" stroke-width="6" stroke-linecap="round"/>
                                <path d="M440 -10 Q 390 180 510 370" stroke="#1e293b" stroke-width="5" stroke-linecap="round"/>

                                <!-- Route Polyline (Highlighted in Route Mode) -->
                                <path d="M 90 250 C 170 230, 220 140, 310 155 C 395 170, 440 105, 515 95"
                                      stroke="#38bdf8"
                                      :stroke-opacity="mode === 'route' ? '0.9' : '0.22'"
                                      stroke-width="5"
                                      stroke-dasharray="10 6"
                                      stroke-linecap="round"/>

                                <!-- Start & End Flag Nodes for Route Mode -->
                                <g x-show="mode === 'route'">
                                    <circle cx="90" cy="250" r="7" fill="#10b981" stroke="#020617" stroke-width="2"/>
                                    <circle cx="515" cy="95" r="7" fill="#f43f5e" stroke="#020617" stroke-width="2"/>
                                </g>
                            </svg>

                            <!-- Live Floating Mode Instruction Pill -->
                            <div class="absolute top-3 left-3 right-3 flex items-center justify-between pointer-events-none">
                                <div class="px-3 py-1 rounded-full bg-slate-900/90 border border-slate-700/80 text-[11px] font-semibold text-slate-200 shadow">
                                    <span x-show="mode === 'fixed'">💡 Tip: Click anywhere on the map to teleport pin</span>
                                    <span x-show="mode === 'route'">🛣️ Interpolating Google Directions polyline + bearing</span>
                                    <span x-show="mode === 'random'">🌐 Auto-jumping 44 global cities with micro-jitter</span>
                                </div>
                                <div class="px-2.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-[11px] font-mono-code font-bold text-emerald-300">
                                    ±<span x-text="accuracy"></span>m
                                </div>
                            </div>

                            <!-- Animated GPS Marker Pin (Positioned dynamically via CSS percentages) -->
                            <div class="absolute -translate-x-1/2 -translate-y-1/2 transition-all duration-300 ease-out pointer-events-none"
                                 :style="`left: ${markerX}%; top: ${markerY}%;`">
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
                                <span class="px-2 py-0.5 rounded bg-slate-900/90 border border-slate-700 text-[10px] font-mono-code text-slate-300" x-text="'Ticks: ' + tickCount"></span>
                            </div>
                        </div>

                        <!-- Live Telemetry Readout Grid -->
                        <div class="p-5 bg-slate-900/95 border-t border-slate-800 space-y-4">
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                <div class="p-2.5 rounded-xl bg-slate-950/90 border border-slate-800/90">
                                    <div class="text-[10px] font-semibold uppercase text-slate-400">Latitude</div>
                                    <div class="text-xs sm:text-sm font-bold font-mono-code text-white mt-0.5" x-text="lat.toFixed(6)">19.076090</div>
                                </div>
                                <div class="p-2.5 rounded-xl bg-slate-950/90 border border-slate-800/90">
                                    <div class="text-[10px] font-semibold uppercase text-slate-400">Longitude</div>
                                    <div class="text-xs sm:text-sm font-bold font-mono-code text-white mt-0.5" x-text="lng.toFixed(6)">72.877426</div>
                                </div>
                                <div class="p-2.5 rounded-xl bg-slate-950/90 border border-slate-800/90">
                                    <div class="text-[10px] font-semibold uppercase text-slate-400">Speed</div>
                                    <div class="text-xs sm:text-sm font-bold font-mono-code text-sky-400 mt-0.5" x-text="currentSpeed + ' km/h'">0.0 km/h</div>
                                </div>
                                <div class="p-2.5 rounded-xl bg-slate-950/90 border border-slate-800/90">
                                    <div class="text-[10px] font-semibold uppercase text-slate-400">Bearing</div>
                                    <div class="text-xs sm:text-sm font-bold font-mono-code text-emerald-400 mt-0.5" x-text="bearing + '°'">68°</div>
                                </div>
                            </div>

                            <!-- Simulated In-App Developer Options & ADB Auto-Set Bar -->
                            <div class="p-3 rounded-xl bg-slate-950/80 border border-slate-800 flex flex-wrap items-center justify-between gap-2 text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 border border-emerald-500/30 font-bold text-[11px]">DEV OPTIONS: ON</span>
                                    <span class="text-slate-300 font-medium">Built-in Wireless ADB Auto-Setter</span>
                                </div>
                                <span class="text-[11px] font-mono-code text-sky-400">appops setallow MOCK ✓</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ANDROID APP DOWNLOAD & IN-PLACE UPDATE HUB SECTION -->
        <section id="download-app" class="py-14 sm:py-20 border-t border-slate-800/80 bg-gradient-to-b from-slate-900/60 to-slate-950"
                 x-data="{
                    installedVer: '1.3.0',
                    latestVer: '{{ $appVersionName }}',
                    get needsUpdate() {
                        return this.installedVer.trim() !== '' && this.installedVer.trim() !== this.latestVer;
                    }
                 }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl bg-slate-900/90 border border-slate-800 p-6 sm:p-10 shadow-2xl">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

                        <!-- Left: New Install & Release Notes -->
                        <div class="lg:col-span-7 space-y-5">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-bold uppercase tracking-wider">
                                    Official Android APK
                                </span>
                                <span class="px-3 py-1 rounded-full bg-sky-500/15 border border-sky-500/30 text-sky-300 text-xs font-mono-code font-bold">
                                    Version {{ $appVersionName }} (Build {{ $appVersionCode }})
                                </span>
                                <span class="text-xs text-slate-400">
                                    • {{ $apkSizeMb }} MB • Updated {{ $apkUpdatedDate }}
                                </span>
                            </div>

                            <h2 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                                Download or Update LITS Mock GPS Pro
                            </h2>

                            <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                                Install the official Android app for fresh devices, or install the latest update right over your existing app <strong class="text-white">without losing your saved routes, bound device ID, or active subscription</strong>.
                            </p>

                            <div class="p-4 rounded-2xl bg-slate-950/80 border border-slate-800/90 space-y-2">
                                <div class="text-xs font-bold uppercase tracking-wider text-sky-400">
                                    ✨ What's New in v{{ $appVersionName }}
                                </div>
                                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                                    {{ $appReleaseNotes }}
                                </p>
                            </div>

                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-1">
                                <a href="{{ route('app.download') }}"
                                   class="inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-2xl text-sm sm:text-base font-extrabold text-slate-950 bg-gradient-to-r from-emerald-400 to-sky-400 hover:brightness-110 shadow-xl shadow-emerald-500/20 transition-all">
                                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    <span>Download Fresh APK (v{{ $appVersionName }})</span>
                                </a>

                                <a href="{{ route('app.download') }}"
                                   class="inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-2xl text-sm sm:text-base font-bold text-white bg-indigo-600 hover:bg-indigo-500 shadow-lg shadow-indigo-600/25 transition-all">
                                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    <span>Update to v{{ $appVersionName }} ({{ $apkSizeMb }} MB)</span>
                                </a>
                            </div>
                        </div>

                        <!-- Right: Interactive Version Update Checker Card -->
                        <div class="lg:col-span-5">
                            <div class="p-6 rounded-2xl bg-slate-950/90 border border-slate-800 space-y-4 shadow-xl">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Interactive Update Checker</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold"
                                          :class="needsUpdate ? 'bg-amber-500/20 text-amber-300 border border-amber-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30'"
                                          x-text="needsUpdate ? 'Update Available' : 'Up to Date'"></span>
                                </div>

                                <div>
                                    <label for="installed-version-select" class="block text-xs font-semibold text-slate-300 mb-1.5">
                                        Select your currently installed app version:
                                    </label>
                                    <select id="installed-version-select"
                                            x-model="installedVer"
                                            class="w-full rounded-xl bg-slate-900 border border-slate-700 px-3.5 py-2.5 text-sm font-mono-code text-white focus:border-sky-400 focus:outline-none">
                                        <option value="1.0.0">v1.0.0 (Initial Build)</option>
                                        <option value="1.2.0">v1.2.0 (Route Engine Build)</option>
                                        <option value="1.3.0">v1.3.0 (Wireless ADB Build)</option>
                                        <option value="1.3.1">v1.3.1 (Subscription Build)</option>
                                        <option value="{{ $appVersionName }}">v{{ $appVersionName }} (Latest Release)</option>
                                    </select>
                                </div>

                                <div class="p-3.5 rounded-xl border text-xs leading-relaxed"
                                     :class="needsUpdate ? 'bg-amber-500/10 border-amber-500/30 text-amber-200' : 'bg-emerald-500/10 border-emerald-500/30 text-emerald-200'">
                                    <template x-if="needsUpdate">
                                        <div>
                                            <strong class="font-bold block text-amber-300 mb-0.5">⚡ Newer Version v{{ $appVersionName }} Available!</strong>
                                            Tap the Update button below and open the downloaded APK on your phone. Android will select <strong>"Update"</strong> automatically and keep all your data intact.
                                        </div>
                                    </template>
                                    <template x-if="!needsUpdate">
                                        <div>
                                            <strong class="font-bold block text-emerald-300 mb-0.5">✅ You are on the latest v{{ $appVersionName }} release!</strong>
                                            Need to reinstall or install on another phone? You can still download the APK anytime below.
                                        </div>
                                    </template>
                                </div>

                                <a href="{{ route('app.download') }}"
                                   class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl text-xs sm:text-sm font-extrabold transition-all"
                                   :class="needsUpdate ? 'bg-gradient-to-r from-amber-400 to-sky-400 text-slate-950 shadow-lg shadow-amber-500/20' : 'bg-slate-800 hover:bg-slate-700 text-white border border-slate-700'">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    <span x-text="needsUpdate ? 'Download & Install v{{ $appVersionName }} Update Now' : 'Re-Download APK v{{ $appVersionName }}'"></span>
                                </a>

                                <div class="pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                                    <span>Android 8.0+ (API 26–35)</span>
                                    <span>No Root Required</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- CORE ENGINE FEATURES SECTION -->
        <section id="features" class="py-16 sm:py-20 border-t border-slate-800/80 bg-slate-900/30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <span class="px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/30 text-sky-300 text-xs font-bold uppercase tracking-wider">
                        Engineered for Modern Android
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                        Why Standard Mock GPS Apps Fail — And Why LITS Works Everywhere
                    </h2>
                    <p class="text-sm sm:text-base text-slate-400">
                        Most mock location apps only override the legacy <code class="text-slate-300 font-mono-code">GPS_PROVIDER</code>. LITS Mock GPS Pro synchronizes every location layer on your device.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Feature 1 -->
                    <article class="p-6 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-sky-500/40 transition-colors space-y-3">
                        <div class="w-11 h-11 rounded-xl bg-sky-500/15 border border-sky-500/30 flex items-center justify-center text-xl" aria-hidden="true">
                            🛰️
                        </div>
                        <h3 class="text-lg font-bold text-white">WhatsApp &amp; Google Maps Ready</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Directly injects into Google Play Services <code class="text-sky-300 font-mono-code">FusedLocationProviderClient</code> alongside Android <code class="text-sky-300 font-mono-code">GPS</code>, <code class="text-sky-300 font-mono-code">NETWORK</code>, and <code class="text-sky-300 font-mono-code">FUSED</code> providers at 2 Hz.
                        </p>
                    </article>

                    <!-- Feature 2 -->
                    <article class="p-6 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-emerald-500/40 transition-colors space-y-3">
                        <div class="w-11 h-11 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-xl" aria-hidden="true">
                            🚗
                        </div>
                        <h3 class="text-lg font-bold text-white">Real Road Route Simulation</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Pick any Origin &amp; Destination to drive along real Google Directions road polylines with configurable speed (km/h), duration up to 12 hours, and realistic bearing.
                        </p>
                    </article>

                    <!-- Feature 3 -->
                    <article class="p-6 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-indigo-500/40 transition-colors space-y-3">
                        <div class="w-11 h-11 rounded-xl bg-indigo-500/15 border border-indigo-500/30 flex items-center justify-center text-xl" aria-hidden="true">
                            ⚡
                        </div>
                        <h3 class="text-lg font-bold text-white">1-Tap Wireless ADB Auto-Setup</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Includes an embedded TLS 1.3 Wireless Debugging ADB engine that automatically grants <code class="text-indigo-300 font-mono-code">OPSTR_MOCK_LOCATION</code> without needing a PC or root.
                        </p>
                    </article>

                    <!-- Feature 4 -->
                    <article class="p-6 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-amber-500/40 transition-colors space-y-3">
                        <div class="w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-500/30 flex items-center justify-center text-xl" aria-hidden="true">
                            🌍
                        </div>
                        <h3 class="text-lg font-bold text-white">44 World Cities Auto-Jump</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Automatically cycle across 44 major international hubs on your custom minute interval with organic ±2 meter micro-jitter so sensors never appear frozen.
                        </p>
                    </article>

                    <!-- Feature 5 -->
                    <article class="p-6 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-rose-500/40 transition-colors space-y-3">
                        <div class="w-11 h-11 rounded-xl bg-rose-500/15 border border-rose-500/30 flex items-center justify-center text-xl" aria-hidden="true">
                            🔋
                        </div>
                        <h3 class="text-lg font-bold text-white">24/7 Foreground WakeLock</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Runs inside a persistent high-priority foreground service with CPU WakeLock and auto-boot recovery so Android never kills your active spoofing session.
                        </p>
                    </article>

                    <!-- Feature 6 -->
                    <article class="p-6 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-sky-500/40 transition-colors space-y-3">
                        <div class="w-11 h-11 rounded-xl bg-sky-500/15 border border-sky-500/30 flex items-center justify-center text-xl" aria-hidden="true">
                            🛡️
                        </div>
                        <h3 class="text-lg font-bold text-white">100% Ad-Free &amp; Cloud Synced</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Zero popups, zero banner ads, and instant Razorpay HMAC-SHA256 subscription activation synced across your Android app and web dashboard.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- PRICING & 3-DAY FREE TRIAL SECTION -->
        <section id="pricing" class="py-16 sm:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto rounded-3xl bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 border border-slate-800 p-6 sm:p-10 lg:p-12 shadow-2xl relative overflow-hidden">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-sky-500/15 blur-3xl rounded-full pointer-events-none" aria-hidden="true"></div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 space-y-5">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-bold">
                            <span>🎁 Instant {{ $trialDays }}-Day Free Trial on Registration</span>
                        </div>

                        <h2 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                            One Simple Plan. Every Pro Feature Unlocked.
                        </h2>

                        <p class="text-sm sm:text-base text-slate-300">
                            Register with your email and mobile number to unlock <strong class="text-white">{{ $trialDays }} days of unrestricted Pro access</strong> immediately. Continue anytime for just ₹{{ $monthlyPrice }}/{{ $subDays }} days via Razorpay.
                        </p>

                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-slate-200 pt-1">
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold">✓</span>
                                <span>Fixed Pin + Organic Micro-Jitter</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold">✓</span>
                                <span>Route Driving up to 12 Hours</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold">✓</span>
                                <span>44 World Cities Auto-Jump</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold">✓</span>
                                <span>WhatsApp &amp; Maps Fused GPS</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold">✓</span>
                                <span>In-App Wireless ADB Auto-Set</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold">✓</span>
                                <span>100% Ad-Free Forever</span>
                            </li>
                        </ul>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="p-6 sm:p-8 rounded-2xl bg-slate-950/90 border border-slate-800 text-center space-y-5 shadow-xl">
                            <div class="text-xs font-bold uppercase tracking-wider text-sky-400">{{ $settings->plan_name ?? 'LITS Mock GPS Pro' }}</div>
                            <div class="flex items-baseline justify-center gap-1">
                                <span class="text-4xl sm:text-5xl font-extrabold text-white">₹{{ $monthlyPrice }}</span>
                                <span class="text-sm text-slate-400 font-medium">/ {{ $subDays }} days</span>
                            </div>
                            <p class="text-xs text-emerald-400 font-semibold">
                                Includes {{ $trialDays }}-Day Free Trial on Sign Up
                            </p>

                            <a href="{{ route('app.download') }}" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-sm font-extrabold text-slate-950 bg-gradient-to-r from-emerald-400 to-sky-400 hover:brightness-110 transition-all">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                <span>Download App to Start Free Trial</span>
                            </a>
                            <p class="text-[11px] text-slate-400">
                                Install the Android APK and register inside the app to activate your {{ $trialDays }}-Day Free Trial.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- EXCLUSIVE ACCORDION FAQ SECTION (Native <details name="faq">) -->
        <section id="faq" aria-labelledby="faq-heading" class="py-16 sm:py-20 border-t border-slate-800/80 bg-slate-900/20">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="text-center space-y-2">
                    <h2 id="faq-heading" class="text-2xl sm:text-3xl font-extrabold text-white">Frequently Asked Questions</h2>
                    <p class="text-sm text-slate-400">Everything you need to know about setting up and using LITS Mock GPS Pro.</p>
                </div>

                <div class="space-y-3">
                    <details name="faq" open class="group rounded-2xl bg-slate-900/80 border border-slate-800 px-5 py-4">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-bold text-sm sm:text-base text-white">
                            <span>Does it work with WhatsApp Live Location and Google Maps?</span>
                            <span class="text-sky-400 transition-transform group-open:rotate-45 text-xl leading-none" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                            Yes! Unlike basic spoofers that only mock the legacy GPS provider, LITS Mock GPS Pro injects coordinates into Google Play Services <code class="text-sky-300 font-mono-code">FusedLocationProviderClient</code> and Android's <code class="text-sky-300 font-mono-code">fused</code>, <code class="text-sky-300 font-mono-code">gps</code>, and <code class="text-sky-300 font-mono-code">network</code> providers every 500ms.
                        </p>
                    </details>

                    <details name="faq" class="group rounded-2xl bg-slate-900/80 border border-slate-800 px-5 py-4">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-bold text-sm sm:text-base text-white">
                            <span>How does the {{ $trialDays }}-Day Free Trial work?</span>
                            <span class="text-sky-400 transition-transform group-open:rotate-45 text-xl leading-none" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                            The moment you register inside the Android app, your account is automatically activated with a {{ $trialDays }}-day free trial. You get full access to Fixed Mode, Route Simulation, and 44 World Cities with zero upfront payment required.
                        </p>
                    </details>

                    <details name="faq" class="group rounded-2xl bg-slate-900/80 border border-slate-800 px-5 py-4">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-bold text-sm sm:text-base text-white">
                            <span>Do I need Root access or a PC to set the Mock Location App?</span>
                            <span class="text-sky-400 transition-transform group-open:rotate-45 text-xl leading-none" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                            No root or PC is required. You can either select LITS Mock GPS inside Android Developer Options manually or use our built-in <strong class="text-white">⚡ Auto-Set via ADB Engine</strong> directly on your phone using Android 11+ Wireless Debugging.
                        </p>
                    </details>

                    <details name="faq" class="group rounded-2xl bg-slate-900/80 border border-slate-800 px-5 py-4">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-bold text-sm sm:text-base text-white">
                            <span>How fast is my subscription activated after paying ₹{{ $monthlyPrice }}?</span>
                            <span class="text-sky-400 transition-transform group-open:rotate-45 text-xl leading-none" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                            Instantly! As soon as your Razorpay payment completes (UPI, Card, or NetBanking), our server verifies the cryptographic HMAC-SHA256 signature and activates your {{ $subDays }}-day Pro pass within 1 second.
                        </p>
                    </details>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800/80 bg-slate-950 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <div class="flex items-center gap-2.5">
                <span class="font-bold text-slate-200">{{ config('app.name', 'LITS Mock GPS Pro') }}</span>
                <span>•</span>
                <span>Powered by Leena IT Solutions</span>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-5">
                <a href="#simulator" class="hover:text-slate-200 transition-colors">Simulator</a>
                <a href="#download-app" class="hover:text-slate-200 transition-colors">Download &amp; Update APK</a>
                <a href="#features" class="hover:text-slate-200 transition-colors">Features</a>
                <a href="#pricing" class="hover:text-slate-200 transition-colors">Pricing</a>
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

    <!-- AlpineJS Interactive Simulator Logic -->
    <script>
        function gpsSimulator() {
            return {
                mode: 'fixed',
                isPlaying: true,
                tickCount: 1420,
                lat: 19.076090,
                lng: 72.877426,
                currentSpeed: '0.0',
                bearing: 68,
                accuracy: '1.8',
                markerX: 48,
                markerY: 52,
                activeCityLabel: 'Mumbai, IN',

                fixedIndex: 0,
                fixedSpots: [
                    { name: 'Mumbai BKC', lat: 19.065800, lng: 72.868200, x: 46, y: 54 },
                    { name: 'Delhi Connaught', lat: 28.631500, lng: 77.216700, x: 64, y: 36 },
                    { name: 'Bengaluru MG Rd', lat: 12.975600, lng: 77.606600, x: 34, y: 66 },
                ],

                routeProgress: 0,
                routeSpeed: 55,
                routeWaypoints: [
                    { x: 15, y: 69, lat: 19.0176, lng: 72.8562, brg: 52 },
                    { x: 28, y: 58, lat: 19.0412, lng: 72.8654, brg: 44 },
                    { x: 42, y: 43, lat: 19.0685, lng: 72.8771, brg: 68 },
                    { x: 56, y: 45, lat: 19.0891, lng: 72.8895, brg: 85 },
                    { x: 72, y: 31, lat: 19.1136, lng: 72.9052, brg: 58 },
                    { x: 86, y: 26, lat: 19.1380, lng: 72.9210, brg: 78 },
                ],

                cityIndex: 0,
                worldCities: [
                    { name: 'Tokyo, JP', lat: 35.676400, lng: 139.650000, x: 78, y: 38 },
                    { name: 'London, UK', lat: 51.507200, lng: -0.127600, x: 26, y: 34 },
                    { name: 'New York, US', lat: 40.712800, lng: -74.006000, x: 22, y: 58 },
                    { name: 'Dubai, AE', lat: 25.204800, lng: 55.270800, x: 54, y: 48 },
                    { name: 'Singapore, SG', lat: 1.352100, lng: 103.819800, x: 68, y: 64 },
                    { name: 'Sydney, AU', lat: -33.868800, lng: 151.209300, x: 82, y: 72 },
                ],

                initSimulator() {
                    this.selectFixedSpot(0);
                    setInterval(() => {
                        if (!this.isPlaying) return;
                        this.tickCount++;
                        const jitterLat = (Math.random() - 0.5) * 0.000045;
                        const jitterLng = (Math.random() - 0.5) * 0.000045;
                        this.accuracy = (1.4 + Math.random() * 1.1).toFixed(1);

                        if (this.mode === 'fixed') {
                            this.lat += jitterLat;
                            this.lng += jitterLng;
                            this.currentSpeed = '0.0';
                        } else if (this.mode === 'route') {
                            this.routeProgress = (this.routeProgress + 4) % 100;
                            const idx = Math.floor((this.routeProgress / 100) * (this.routeWaypoints.length - 1));
                            const nextIdx = Math.min(idx + 1, this.routeWaypoints.length - 1);
                            const frac = ((this.routeProgress / 100) * (this.routeWaypoints.length - 1)) - idx;
                            const p1 = this.routeWaypoints[idx];
                            const p2 = this.routeWaypoints[nextIdx];

                            this.markerX = p1.x + (p2.x - p1.x) * frac;
                            this.markerY = p1.y + (p2.y - p1.y) * frac;
                            this.lat = p1.lat + (p2.lat - p1.lat) * frac + jitterLat;
                            this.lng = p1.lng + (p2.lng - p1.lng) * frac + jitterLng;
                            this.bearing = p1.brg;
                            this.currentSpeed = Number(this.routeSpeed).toFixed(1);
                        } else if (this.mode === 'random') {
                            this.lat += jitterLat;
                            this.lng += jitterLng;
                            this.currentSpeed = '0.0';
                            if (this.tickCount % 6 === 0) {
                                this.jumpNextCity();
                            }
                        }
                    }, 800);
                },

                switchMode(newMode) {
                    this.mode = newMode;
                    if (newMode === 'fixed') {
                        this.selectFixedSpot(this.fixedIndex);
                    } else if (newMode === 'route') {
                        this.activeCityLabel = 'Mumbai Highway Route';
                        this.routeProgress = 12;
                    } else if (newMode === 'random') {
                        this.jumpNextCity();
                    }
                },

                selectFixedSpot(idx) {
                    this.fixedIndex = idx;
                    const spot = this.fixedSpots[idx];
                    this.lat = spot.lat;
                    this.lng = spot.lng;
                    this.markerX = spot.x;
                    this.markerY = spot.y;
                    this.activeCityLabel = spot.name;
                    this.currentSpeed = '0.0';
                },

                handleMapClick(event) {
                    const rect = event.currentTarget.getBoundingClientRect();
                    const xPct = Math.max(8, Math.min(92, ((event.clientX - rect.left) / rect.width) * 100));
                    const yPct = Math.max(12, Math.min(88, ((event.clientY - rect.top) / rect.height) * 100));
                    this.mode = 'fixed';
                    this.markerX = xPct;
                    this.markerY = yPct;
                    this.lat = 19.010000 + ((100 - yPct) * 0.0018);
                    this.lng = 72.820000 + (xPct * 0.0018);
                    this.activeCityLabel = 'Custom Pin Drop';
                    this.currentSpeed = '0.0';
                },

                jumpNextCity() {
                    this.cityIndex = (this.cityIndex + 1) % this.worldCities.length;
                    const city = this.worldCities[this.cityIndex];
                    this.lat = city.lat;
                    this.lng = city.lng;
                    this.markerX = city.x;
                    this.markerY = city.y;
                    this.activeCityLabel = city.name;
                    this.bearing = Math.floor(20 + Math.random() * 320);
                },

                togglePlay() {
                    this.isPlaying = !this.isPlaying;
                }
            };
        }
    </script>
</body>
</html>

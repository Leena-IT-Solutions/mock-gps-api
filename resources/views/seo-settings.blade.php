@php
    $settings = \App\Models\AppSetting::current();
    $reqHost = request()->getHost();
    $isLocal = in_array($reqHost, ['localhost', '127.0.0.1'], true);
    $publicBase = $isLocal ? 'https://mgps.infoleena.com' : ('https://' . request()->getHttpHost());
    $liveBase = ($isLocal ? request()->getScheme() : 'https') . '://' . request()->getHttpHost();

    $indexNowKey = $settings->indexnow_key ?: '';
    $endpoints = [
        [
            'label' => 'XML Sitemap (Submit to Google & Bing)',
            'desc' => 'Includes Homepage, OG Image & YouTube Demo Video metadata.',
            'public_url' => $publicBase . '/sitemap.xml',
            'open_url' => $liveBase . '/sitemap.xml',
        ],
        [
            'label' => 'Robots.txt Crawler Rules',
            'desc' => 'Allows Googlebot, Bingbot & AI crawlers; blocks private admin routes.',
            'public_url' => $publicBase . '/robots.txt',
            'open_url' => $liveBase . '/robots.txt',
        ],
        [
            'label' => 'AI Search File (llms.txt)',
            'desc' => 'Structured USP & pricing brief for ChatGPT, Gemini & Perplexity.',
            'public_url' => $publicBase . '/llms.txt',
            'open_url' => $liveBase . '/llms.txt',
        ],
        [
            'label' => 'Web App Manifest & 48x48 Search Icons',
            'desc' => 'Helps Google Search display your brand pin icon next to search results.',
            'public_url' => $publicBase . '/site.webmanifest',
            'open_url' => $liveBase . '/site.webmanifest',
        ],
        [
            'label' => 'IndexNow Verification Key File',
            'desc' => 'Auto-verifies instant indexing for Bing, DuckDuckGo, Yahoo & Yandex.',
            'public_url' => $publicBase . '/' . $indexNowKey . '.txt',
            'open_url' => $liveBase . '/' . $indexNowKey . '.txt',
        ],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-xl text-gray-900 dark:text-white leading-tight">
                    {{ __('Search Engines, Sitemap & SEO Configuration') }}
                </h2>
                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                    Verify ownership on Google Search Console &amp; Bing Webmaster Tools, inspect your live Sitemap &amp; Robots.txt, and trigger instant IndexNow crawling.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="https://search.google.com/search-console" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 px-3.5 py-2 text-xs font-bold text-white shadow-sm transition">
                    <span>Open Google Search Console ↗</span>
                </a>
                <a href="https://www.bing.com/webmasters" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-sky-600 hover:bg-sky-500 px-3.5 py-2 text-xs font-bold text-white shadow-sm transition">
                    <span>Open Bing Webmaster ↗</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8 space-y-6 max-w-5xl">
        @if (session('status'))
            <div role="status" aria-live="polite" class="rounded-2xl bg-emerald-500/10 border border-emerald-500/30 px-4 py-3 text-sm font-medium text-emerald-600 dark:text-emerald-400">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error_status'))
            <div role="alert" class="rounded-2xl bg-amber-500/10 border border-amber-500/30 px-4 py-3 text-sm font-medium text-amber-600 dark:text-amber-300">
                {{ session('error_status') }}
            </div>
        @endif

        <div id="copy-toast" role="status" aria-live="polite" class="sr-only"></div>

        <!-- Card 1: Live Technical SEO Files (Sitemap, Robots.txt, llms.txt, IndexNow) -->
        <section class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 sm:p-8 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">1. Live Search Engine Files (Ready to Submit)</h3>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        All required crawler configuration files are automatically generated and kept in sync with your latest APK version.
                    </p>
                </div>
                <a href="https://search.google.com/test/rich-results?url={{ urlencode($publicBase . '/') }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-500/15 border border-emerald-500/30 px-3 py-1.5 text-xs font-bold text-emerald-600 dark:text-emerald-400 hover:bg-emerald-500/25 transition">
                    <span>✓ Test Google Rich Results ↗</span>
                </a>
            </div>

            <div class="mt-5 divide-y divide-gray-200 dark:divide-gray-800 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden">
                @foreach($endpoints as $ep)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-gray-50/60 dark:bg-gray-950/40">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center rounded-md bg-emerald-500/15 border border-emerald-500/30 px-2 py-0.5 text-[10px] font-bold uppercase text-emerald-600 dark:text-emerald-400">Live</span>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $ep['label'] }}</p>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ $ep['desc'] }}</p>
                            <code class="mt-1.5 block truncate text-xs font-mono text-indigo-600 dark:text-indigo-400">{{ $ep['public_url'] }}</code>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <button type="button"
                                    data-copy-url="{{ $ep['public_url'] }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 px-3 py-2 text-xs font-semibold text-gray-700 dark:text-gray-200 transition">
                                <span>Copy URL</span>
                            </button>
                            <a href="{{ $ep['open_url'] }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1 rounded-xl bg-indigo-500/10 border border-indigo-500/25 hover:bg-indigo-500/20 px-3 py-2 text-xs font-semibold text-indigo-600 dark:text-indigo-300 transition">
                                <span>View ↗</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Card 2: Search Console Verification Meta Tags & Google Analytics 4 -->
        <section class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 sm:p-8 shadow-sm">
            <h3 id="seo-verify-heading" class="text-base font-bold text-gray-900 dark:text-white">
                2. Website Ownership Verification &amp; Google Analytics 4
            </h3>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Paste either the full <code class="text-indigo-500 dark:text-indigo-400">&lt;meta name="..." content="..."&gt;</code> tag OR just the verification code. We automatically extract the clean token and place it inside your homepage <code class="text-indigo-500 dark:text-indigo-400">&lt;head&gt;</code>.
            </p>

            <form method="POST" action="{{ route('seo.settings.update') }}" aria-labelledby="seo-verify-heading" class="mt-6 space-y-5">
                @csrf

                <div>
                    <div class="flex items-center justify-between gap-2">
                        <x-input-label for="google_site_verification" :value="__('Google Search Console Verification Code (HTML Tag method)')" />
                        @if(!empty($settings->google_site_verification))
                            <span class="rounded-md bg-emerald-500/15 border border-emerald-500/30 px-2 py-0.5 text-[10px] font-bold uppercase text-emerald-500">Active in &lt;head&gt;</span>
                        @endif
                    </div>
                    <x-text-input id="google_site_verification"
                                  name="google_site_verification"
                                  type="text"
                                  class="mt-1.5 block w-full font-mono text-sm"
                                  :value="old('google_site_verification', $settings->google_site_verification)"
                                  autocorrect="off"
                                  autocapitalize="none"
                                  spellcheck="false"
                                  aria-describedby="gsc-help"
                                  placeholder='Paste <meta name="google-site-verification" content="..." /> or token' />
                    <p id="gsc-help" class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                        In Google Search Console → Add Property → choose <strong>URL prefix</strong> (<code class="font-mono">{{ $publicBase }}</code>) → expand <strong>HTML tag</strong> → copy &amp; paste here → Save → click <strong>Verify</strong> in Google.
                    </p>
                </div>

                <div>
                    <div class="flex items-center justify-between gap-2">
                        <x-input-label for="bing_site_verification" :value="__('Bing Webmaster Tools Verification Code (Powers Bing, Yahoo, DuckDuckGo & ChatGPT Search)')" />
                        @if(!empty($settings->bing_site_verification))
                            <span class="rounded-md bg-emerald-500/15 border border-emerald-500/30 px-2 py-0.5 text-[10px] font-bold uppercase text-emerald-500">Active in &lt;head&gt;</span>
                        @endif
                    </div>
                    <x-text-input id="bing_site_verification"
                                  name="bing_site_verification"
                                  type="text"
                                  class="mt-1.5 block w-full font-mono text-sm"
                                  :value="old('bing_site_verification', $settings->bing_site_verification)"
                                  autocorrect="off"
                                  autocapitalize="none"
                                  spellcheck="false"
                                  aria-describedby="bing-help"
                                  placeholder='Paste <meta name="msvalidate.01" content="..." /> or token (Optional if importing from GSC)' />
                    <p id="bing-help" class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                        Tip: After verifying Google Search Console, you can click <strong>"Import from Google Search Console"</strong> inside Bing Webmaster Tools to verify in 1 click without even needing a code!
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <x-input-label for="google_analytics_id" :value="__('Google Analytics 4 Measurement ID (Optional)')" />
                            @if(!empty($settings->google_analytics_id))
                                <span class="rounded-md bg-emerald-500/15 border border-emerald-500/30 px-2 py-0.5 text-[10px] font-bold uppercase text-emerald-500">Tracking Live</span>
                            @endif
                        </div>
                        <x-text-input id="google_analytics_id"
                                      name="google_analytics_id"
                                      type="text"
                                      class="mt-1.5 block w-full font-mono text-sm"
                                      :value="old('google_analytics_id', $settings->google_analytics_id)"
                                      autocorrect="off"
                                      autocapitalize="characters"
                                      spellcheck="false"
                                      aria-describedby="ga4-help"
                                      placeholder="G-XXXXXXXXXX" />
                        <x-input-error :messages="$errors->get('google_analytics_id')" class="mt-1.5" />
                        <p id="ga4-help" class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Automatically loads GA4 <code class="font-mono">gtag.js</code> on the Welcome Page when filled.
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <x-input-label for="yandex_site_verification" :value="__('Yandex Webmaster Verification (Optional)')" />
                            @if(!empty($settings->yandex_site_verification))
                                <span class="rounded-md bg-emerald-500/15 border border-emerald-500/30 px-2 py-0.5 text-[10px] font-bold uppercase text-emerald-500">Active</span>
                            @endif
                        </div>
                        <x-text-input id="yandex_site_verification"
                                      name="yandex_site_verification"
                                      type="text"
                                      class="mt-1.5 block w-full font-mono text-sm"
                                      :value="old('yandex_site_verification', $settings->yandex_site_verification)"
                                      autocorrect="off"
                                      autocapitalize="none"
                                      spellcheck="false"
                                      placeholder='Paste yandex-verification token' />
                    </div>
                </div>

                <div class="pt-2">
                    <x-primary-button>{{ __('Save Verification & Analytics Settings') }}</x-primary-button>
                </div>
            </form>
        </section>

        <!-- Card 3: 1-Click IndexNow Instant Indexing -->
        <section class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 sm:p-8 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2">
                        <h3 id="indexnow-heading" class="text-base font-bold text-gray-900 dark:text-white">
                            3. Instant Search Engine Notification (IndexNow Protocol)
                        </h3>
                        <span class="rounded-md bg-sky-500/15 border border-sky-500/30 px-2 py-0.5 text-[10px] font-bold uppercase text-sky-500">Auto-Configured</span>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 max-w-2xl">
                        IndexNow immediately notifies <strong>Microsoft Bing, DuckDuckGo, Yahoo, Ecosia, Yandex &amp; Naver</strong> whenever your website updates—no account required. Your server also auto-pings IndexNow whenever you upload a new APK release.
                    </p>
                    @if($settings->indexnow_last_pinged_at || $settings->indexnow_last_status)
                        <p class="pt-1 text-xs font-mono text-gray-600 dark:text-gray-300">
                            Last Ping:
                            <span class="font-semibold text-indigo-600 dark:text-indigo-400">
                                {{ $settings->indexnow_last_pinged_at ? $settings->indexnow_last_pinged_at->format('d M Y, h:i A') : 'Not yet recorded' }}
                            </span>
                            @if($settings->indexnow_last_status)
                                — {{ $settings->indexnow_last_status }}
                            @endif
                        </p>
                    @endif
                </div>

                <form method="POST" action="{{ route('seo.settings.ping') }}" aria-labelledby="indexnow-heading" class="shrink-0">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 hover:bg-emerald-500 px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-emerald-600/20 transition">
                        <span>🚀 Ping Search Engines Now</span>
                    </button>
                </form>
            </div>
        </section>

        <!-- Card 4: Exact 5-Minute Step-by-Step Submission Guide -->
        <section class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 sm:p-8 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 dark:text-white">4. Step-by-Step Search Engine Submission Checklist (5 Minutes)</h3>
            <ol class="mt-4 space-y-3 text-xs sm:text-sm text-gray-700 dark:text-gray-300 list-decimal list-inside">
                <li>
                    <strong>Google Search Console:</strong> Open <a href="https://search.google.com/search-console" target="_blank" rel="noopener noreferrer" class="text-indigo-600 dark:text-indigo-400 underline font-semibold">search.google.com/search-console</a> → click <strong>Add property</strong> → choose the right-side <strong>URL prefix</strong> box and enter <code class="font-mono text-indigo-500">{{ $publicBase }}</code>.
                </li>
                <li>
                    <strong>Verify Ownership:</strong> Expand <strong>Other verification methods → HTML tag</strong> → copy the meta tag → paste it into Field #2 above → click <strong>Save</strong> → return to Google and click <strong>Verify</strong>.
                </li>
                <li>
                    <strong>Submit Sitemap in Google:</strong> In Google Search Console's left menu, click <strong>Sitemaps</strong> → type <code class="font-mono text-emerald-500">sitemap.xml</code> → click <strong>Submit</strong>.
                </li>
                <li>
                    <strong>Request Instant Homepage Crawl:</strong> Paste <code class="font-mono text-indigo-500">{{ $publicBase }}/</code> into the top <strong>Inspect any URL</strong> bar in Google Search Console → click <strong>Request Indexing</strong>.
                </li>
                <li>
                    <strong>Bing + Yahoo + DuckDuckGo + ChatGPT Search (1 Click):</strong> Open <a href="https://www.bing.com/webmasters" target="_blank" rel="noopener noreferrer" class="text-sky-600 dark:text-sky-400 underline font-semibold">bing.com/webmasters</a> → click <strong>Import from Google Search Console</strong> → select <code class="font-mono">{{ $publicBase }}</code>. Bing automatically imports your verification and <code class="font-mono">sitemap.xml</code>! Then click <strong>🚀 Ping Search Engines Now</strong> above.
                </li>
            </ol>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toast = document.getElementById('copy-toast');
            document.querySelectorAll('[data-copy-url]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var url = btn.getAttribute('data-copy-url') || '';
                    if (!url || !navigator.clipboard) return;
                    navigator.clipboard.writeText(url).then(function () {
                        var original = btn.innerHTML;
                        btn.textContent = '✓ Copied!';
                        if (toast) {
                            toast.textContent = 'Copied ' + url + ' to clipboard.';
                        }
                        setTimeout(function () {
                            btn.innerHTML = original;
                        }, 1800);
                    });
                });
            });
        });
    </script>
</x-app-layout>

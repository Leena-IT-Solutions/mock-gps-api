@php
    $settings = \App\Models\AppSetting::current();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-gray-900 dark:text-white leading-tight">
                {{ __('Monthly Subscription & Razorpay Configuration') }}
            </h2>
            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                Configure your single all-features monthly price (₹99), 3-Day Free Trial, and Razorpay auto-approval keys.
            </p>
        </div>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8 space-y-6">
        @if (session('status'))
            <div class="rounded-2xl bg-emerald-500/10 border border-emerald-500/30 px-4 py-3 text-sm font-medium text-emerald-400">
                {{ session('status') }}
            </div>
        @endif

        <div class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 sm:p-8 shadow-sm max-w-3xl">
            <form method="POST" action="{{ route('subscription.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <x-input-label for="plan_name" :value="__('Subscription Plan Name')" />
                    <x-text-input id="plan_name" name="plan_name" type="text" class="mt-1 block w-full" :value="old('plan_name', $settings->plan_name)" required />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <x-input-label for="monthly_price" :value="__('Monthly Price (₹ INR)')" />
                        <x-text-input id="monthly_price" name="monthly_price" type="number" step="0.01" class="mt-1 block w-full" :value="old('monthly_price', $settings->monthly_price)" required />
                    </div>

                    <div>
                        <x-input-label for="trial_days" :value="__('Free Trial Days on Signup')" />
                        <x-text-input id="trial_days" name="trial_days" type="number" class="mt-1 block w-full" :value="old('trial_days', $settings->trial_days)" required />
                    </div>

                    <div>
                        <x-input-label for="subscription_days" :value="__('Billing Cycle (Days)')" />
                        <x-text-input id="subscription_days" name="subscription_days" type="number" class="mt-1 block w-full" :value="old('subscription_days', $settings->subscription_days)" required />
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-200 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">Razorpay Auto-Approval Credentials</h3>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Enter your Razorpay Live or Test Key ID & Secret. Payments made in the Android app are verified via HMAC-SHA256 and auto-approved immediately.
                    </p>

                    <div class="mt-4 space-y-4">
                        <div>
                            <x-input-label for="razorpay_key_id" :value="__('Razorpay Key ID (e.g. rzp_live_... or rzp_test_...)')" />
                            <x-text-input id="razorpay_key_id" name="razorpay_key_id" type="text" class="mt-1 block w-full font-mono" :value="old('razorpay_key_id', $settings->razorpay_key_id)" placeholder="rzp_live_xxxxxxxxxxxxxx" />
                        </div>

                        <div>
                            <x-input-label for="razorpay_key_secret" :value="__('Razorpay Key Secret')" />
                            <x-text-input id="razorpay_key_secret" name="razorpay_key_secret" type="password" class="mt-1 block w-full font-mono" :value="old('razorpay_key_secret', $settings->razorpay_key_secret)" placeholder="••••••••••••••••••••••••" />
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-200 dark:border-gray-800">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <h3 class="text-base font-bold text-gray-900 dark:text-white">📱 Android App APK Download & Update Release</h3>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Manage the latest Android APK version available for download and update on the Welcome Page.
                            </p>
                        </div>
                        @php $resolvedApk = \App\Models\AppSetting::resolvedApkPath(); @endphp
                        @if(file_exists($resolvedApk))
                            <a href="{{ route('app.download', ['v' => $settings->app_version_code]) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-500/15 border border-emerald-500/30 px-3 py-1.5 text-xs font-bold text-emerald-400 hover:bg-emerald-500/25 transition">
                                <span>⬇ Download Current APK ({{ round(filesize($resolvedApk) / 1048576, 2) }} MB)</span>
                            </a>
                        @endif
                    </div>

                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="app_version_name" :value="__('Latest App Version Name (e.g. 1.3.2)')" />
                            <x-text-input id="app_version_name" name="app_version_name" type="text" class="mt-1 block w-full font-mono" :value="old('app_version_name', $settings->app_version_name ?: '1.3.2')" required />
                        </div>

                        <div>
                            <x-input-label for="app_version_code" :value="__('Version Build Code (Integer, e.g. 6)')" />
                            <x-text-input id="app_version_code" name="app_version_code" type="number" class="mt-1 block w-full font-mono" :value="old('app_version_code', $settings->app_version_code ?: 6)" required />
                        </div>
                    </div>

                    <div class="mt-4">
                        <x-input-label for="app_release_notes" :value="__('What\'s New / Update Release Notes')" />
                        <textarea id="app_release_notes" name="app_release_notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 shadow-sm text-sm">{{ old('app_release_notes', $settings->app_release_notes) }}</textarea>
                    </div>

                    <div class="mt-4">
                        <x-input-label for="apk_file" :value="__('Upload New APK File (Optional — replaces LITS-Mock-GPS-Pro.apk)')" />
                        <input id="apk_file" name="apk_file" type="file" accept=".apk,application/vnd.android.package-archive" class="mt-1 block w-full text-xs text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 cursor-pointer" />
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-200 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">📈 Meta Pixel (Facebook &amp; Instagram Ads Conversion Tracking)</h3>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Paste your 15-digit Meta Pixel ID below. The Welcome Page will automatically track <code class="text-indigo-400">PageView</code> and fire <code class="text-emerald-400">Lead</code> + <code class="text-sky-400">Purchase</code> conversion events whenever a visitor clicks "Download Android App".
                    </p>

                    <div class="mt-4">
                        <x-input-label for="meta_pixel_id" :value="__('Meta Pixel ID (e.g. 1515698802113566)')" />
                        <x-text-input id="meta_pixel_id" name="meta_pixel_id" type="text" class="mt-1 block w-full font-mono" :value="old('meta_pixel_id', $settings->meta_pixel_id)" placeholder="Enter 15-digit Meta Pixel ID" />
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-200 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">💬 Meta WhatsApp Business Cloud API (OTP Verification &amp; Forgot Password)</h3>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Credentials for automated WhatsApp 6-digit OTP verification on New User 3-Day Free Trial registration and Forgot Password reset.
                    </p>

                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="whatsapp_phone_number_id" :value="__('WhatsApp Phone Number ID')" />
                            <x-text-input id="whatsapp_phone_number_id" name="whatsapp_phone_number_id" type="text" class="mt-1 block w-full font-mono" :value="old('whatsapp_phone_number_id', $settings->whatsapp_phone_number_id)" placeholder="1235536072981098" />
                        </div>

                        <div>
                            <x-input-label for="whatsapp_business_account_id" :value="__('WhatsApp Business Account ID (WABA ID)')" />
                            <x-text-input id="whatsapp_business_account_id" name="whatsapp_business_account_id" type="text" class="mt-1 block w-full font-mono" :value="old('whatsapp_business_account_id', $settings->whatsapp_business_account_id)" placeholder="2934433673575027" />
                        </div>
                    </div>

                    <div class="mt-4">
                        <x-input-label for="whatsapp_otp_template" :value="__('Authentication OTP Template Name')" />
                        <x-text-input id="whatsapp_otp_template" name="whatsapp_otp_template" type="text" class="mt-1 block w-full font-mono" :value="old('whatsapp_otp_template', $settings->whatsapp_otp_template ?: 'otp_turf_booking')" placeholder="otp_turf_booking" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="whatsapp_access_token" :value="__('Permanent System User Access Token')" />
                        <textarea id="whatsapp_access_token" name="whatsapp_access_token" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 shadow-sm text-xs font-mono">{{ old('whatsapp_access_token', $settings->whatsapp_access_token) }}</textarea>
                    </div>
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <x-primary-button>{{ __('Save Settings & Publish Release') }}</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

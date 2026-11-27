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
            <form method="POST" action="{{ route('subscription.settings.update') }}" class="space-y-6">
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

                <div class="flex items-center gap-4 pt-2">
                    <x-primary-button>{{ __('Save Subscription & Razorpay Settings') }}</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

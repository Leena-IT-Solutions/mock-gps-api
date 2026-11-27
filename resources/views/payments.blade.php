@php
    $subscriptions = \App\Models\Subscription::with('user')->latest()->limit(100)->get();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-900 dark:text-white leading-tight">
                    {{ __('Payments & Trial Subscriptions') }}
                </h2>
                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                    All auto-approved Razorpay transactions and 3-Day Free Trial activations.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 sm:p-8 shadow-sm overflow-x-auto">
            @if($subscriptions->isEmpty())
                <div class="py-8 text-center text-sm text-gray-500">
                    No subscription or trial records yet.
                </div>
            @else
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-800 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                            <th class="pb-3">Date</th>
                            <th class="pb-3">User</th>
                            <th class="pb-3">Plan / Type</th>
                            <th class="pb-3">Amount</th>
                            <th class="pb-3">Razorpay Payment / Order ID</th>
                            <th class="pb-3">Status</th>
                            <th class="pb-3">Valid Until</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @foreach($subscriptions as $sub)
                            <tr>
                                <td class="py-3.5 pr-4 text-xs text-gray-400">
                                    {{ $sub->created_at->format('d M Y, h:i A') }}
                                </td>
                                <td class="py-3.5 pr-4">
                                    <div class="font-semibold text-gray-900 dark:text-white">{{ $sub->user?->name ?? 'Deleted User' }}</div>
                                    <div class="text-xs text-gray-500">{{ $sub->user?->mobile }}</div>
                                </td>
                                <td class="py-3.5 pr-4">
                                    <span class="font-medium text-gray-800 dark:text-gray-200">{{ $sub->plan_name }}</span>
                                    <span class="block text-[11px] uppercase text-indigo-400">{{ $sub->type }}</span>
                                </td>
                                <td class="py-3.5 pr-4 font-bold text-gray-900 dark:text-white">
                                    ₹{{ number_format($sub->amount, 2) }}
                                </td>
                                <td class="py-3.5 pr-4 font-mono text-xs text-gray-400">
                                    @if($sub->razorpay_payment_id)
                                        <span class="text-emerald-400">Pay: {{ $sub->razorpay_payment_id }}</span>
                                    @endif
                                    @if($sub->razorpay_order_id)
                                        <span class="block text-[11px] text-gray-500">Ord: {{ $sub->razorpay_order_id }}</span>
                                    @endif
                                    @if(!$sub->razorpay_payment_id && !$sub->razorpay_order_id)
                                        <span>—</span>
                                    @endif
                                </td>
                                <td class="py-3.5 pr-4">
                                    @if($sub->status === 'paid')
                                        <span class="rounded-lg bg-emerald-500/15 px-2.5 py-1 text-xs font-bold text-emerald-400">PAID / ACTIVE</span>
                                    @elseif($sub->status === 'failed')
                                        <span class="rounded-lg bg-red-500/15 px-2.5 py-1 text-xs font-bold text-red-400">FAILED</span>
                                    @else
                                        <span class="rounded-lg bg-amber-500/15 px-2.5 py-1 text-xs font-bold text-amber-400">CREATED</span>
                                    @endif
                                </td>
                                <td class="py-3.5 text-xs text-gray-300">
                                    {{ $sub->expires_at ? $sub->expires_at->format('d M Y, h:i A') : '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</x-app-layout>

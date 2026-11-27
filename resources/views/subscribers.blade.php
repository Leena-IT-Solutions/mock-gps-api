@php
    $settings = \App\Models\AppSetting::current();
    $users = \App\Models\User::latest()->get();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-gray-900 dark:text-white leading-tight">
                    {{ __('Subscribers & Bound Devices') }}
                </h2>
                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                    Check user subscription expiry dates, bound Android phone IDs, live mocking status, and perform quick actions.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8 space-y-6">
        @if (session('status'))
            <div class="rounded-2xl bg-emerald-500/10 border border-emerald-500/30 px-4 py-3 text-sm font-medium text-emerald-400">
                {{ session('status') }}
            </div>
        @endif

        <div class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 sm:p-8 shadow-sm overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-800 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                        <th class="pb-3">Subscriber</th>
                        <th class="pb-3">Role</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Valid Until</th>
                        <th class="pb-3">Bound Android Device</th>
                        <th class="pb-3">Live Mocking</th>
                        <th class="pb-3 text-end">Quick Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @foreach($users as $u)
                        @php
                            $summary = $u->subscriptionSummary();
                            $status = $summary['status'];
                            $userRole = strtolower($u->role ?: 'user');
                        @endphp
                        <tr>
                            <td class="py-4 pr-4">
                                <div class="font-semibold text-gray-900 dark:text-white">{{ $u->name }}</div>
                                <div class="text-xs text-gray-500">{{ $u->email }}</div>
                                <div class="text-xs text-indigo-400 font-medium">{{ $u->mobile }}</div>
                            </td>
                            <td class="py-4 pr-4">
                                @if($userRole === 'admin')
                                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-purple-500/15 border border-purple-500/30 px-2.5 py-1 text-xs font-bold text-purple-300">
                                        🛡️ ADMIN
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-sky-500/15 border border-sky-500/30 px-2.5 py-1 text-xs font-bold text-sky-300">
                                        👤 USER
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 pr-4">
                                @if($status === 'active')
                                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-500/15 px-3 py-1 text-xs font-bold text-emerald-400">
                                        👑 ACTIVE ({{ $summary['days_remaining'] }}d left)
                                    </span>
                                @elseif($status === 'trial')
                                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-amber-500/15 px-3 py-1 text-xs font-bold text-amber-400">
                                        🎁 TRIAL ({{ $summary['days_remaining'] }}d left)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-red-500/15 px-3 py-1 text-xs font-bold text-red-400">
                                        ⚠️ EXPIRED
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 pr-4 text-xs text-gray-600 dark:text-gray-300">
                                {{ $u->subscription_ends_at ? $u->subscription_ends_at->format('d M Y, h:i A') : 'Not set' }}
                                <span class="block text-[11px] text-gray-400">
                                    {{ $u->subscription_ends_at ? $u->subscription_ends_at->diffForHumans() : '' }}
                                </span>
                            </td>
                            <td class="py-4 pr-4 text-xs">
                                @if($u->device_id)
                                    <span class="font-semibold text-gray-800 dark:text-gray-200">{{ $u->device_model ?: 'Android Phone' }}</span>
                                    <span class="block font-mono text-[11px] text-gray-400">ID: {{ $u->device_id }}</span>
                                    @if($u->app_version)
                                        <span class="block text-[11px] text-gray-500">App v{{ $u->app_version }} • Android {{ $u->android_version }}</span>
                                    @endif
                                @else
                                    <span class="text-gray-400 italic">No device bound yet</span>
                                @endif
                            </td>
                            <td class="py-4 pr-4 text-xs">
                                @if($u->is_mocking)
                                    <span class="inline-flex items-center gap-1.5 text-emerald-400 font-bold">
                                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-ping"></span>
                                        {{ strtoupper($u->current_mock_mode ?: 'FIXED') }}
                                    </span>
                                    @if($u->last_mock_lat && $u->last_mock_lng)
                                        <a href="https://www.google.com/maps?q={{ $u->last_mock_lat }},{{ $u->last_mock_lng }}" target="_blank" class="block font-mono text-[11px] text-sky-400 hover:underline">
                                            {{ number_format($u->last_mock_lat, 4) }}, {{ number_format($u->last_mock_lng, 4) }} ↗
                                        </a>
                                    @endif
                                @else
                                    <span class="text-gray-500">Idle</span>
                                    @if($u->last_seen_at)
                                        <span class="block text-[11px] text-gray-400">Seen {{ $u->last_seen_at->diffForHumans() }}</span>
                                    @endif
                                @endif
                            </td>
                            <td class="py-4 text-end">
                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('subscribers.toggle-role', $u) }}">
                                        @csrf
                                        <button type="submit" class="rounded-xl bg-purple-500/15 hover:bg-purple-500/25 border border-purple-500/30 px-3 py-1.5 text-xs font-semibold text-purple-300 transition">
                                            {{ $userRole === 'admin' ? 'Make User' : 'Make Admin' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('subscribers.extend', $u) }}">
                                        @csrf
                                        <button type="submit" class="rounded-xl bg-indigo-600 hover:bg-indigo-500 px-3 py-1.5 text-xs font-semibold text-white transition">
                                            +{{ $settings->subscription_days }}d Extend
                                        </button>
                                    </form>

                                    @if($u->device_id)
                                        <form method="POST" action="{{ route('subscribers.reset-device', $u) }}">
                                            @csrf
                                            <button type="submit" class="rounded-xl bg-gray-800 hover:bg-gray-700 border border-gray-700 px-3 py-1.5 text-xs font-semibold text-gray-200 transition">
                                                Reset Device
                                            </button>
                                        </form>
                                    @endif

                                    @if($summary['is_active'])
                                        <form method="POST" action="{{ route('subscribers.expire', $u) }}">
                                            @csrf
                                            <button type="submit" class="rounded-xl bg-red-500/15 hover:bg-red-500/25 border border-red-500/30 px-3 py-1.5 text-xs font-semibold text-red-400 transition">
                                                Expire
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

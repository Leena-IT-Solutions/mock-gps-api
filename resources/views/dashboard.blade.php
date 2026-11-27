@php
    $settings = \App\Models\AppSetting::current();
    $totalUsers = \App\Models\User::count();
    $activeSubscribers = \App\Models\User::where('subscription_ends_at', '>', now())->where('subscription_status', 'active')->count();
    $trialUsers = \App\Models\User::where('subscription_ends_at', '>', now())->where('subscription_status', 'trial')->count();
    $expiredUsers = \App\Models\User::where(function ($q) {
        $q->whereNull('subscription_ends_at')->orWhere('subscription_ends_at', '<=', now());
    })->count();
    $totalRevenue = \App\Models\Subscription::where('status', 'paid')->where('type', 'monthly')->sum('amount');
    $recentSubscribers = \App\Models\User::latest()->limit(8)->get();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-gray-900 dark:text-white leading-tight flex items-center gap-2.5">
                    <span>{{ __('Subscription & Live Telemetry Dashboard') }}</span>
                    @if(strtolower(auth()->user()->role ?: 'user') === 'admin')
                        <span class="rounded-lg bg-purple-500/15 border border-purple-500/30 px-2.5 py-0.5 text-xs font-bold uppercase text-purple-400">🛡️ Admin</span>
                    @else
                        <span class="rounded-lg bg-sky-500/15 border border-sky-500/30 px-2.5 py-0.5 text-xs font-bold uppercase text-sky-400">👤 User</span>
                    @endif
                </h2>
                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                    Welcome back, {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role ?: 'user') }}) • Plan: ₹{{ number_format($settings->monthly_price, 0) }}/month ({{ $settings->trial_days }}-Day Free Trial on registration)
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('subscription.settings') }}" wire:navigate class="inline-flex items-center gap-2 rounded-xl bg-indigo-500/10 border border-indigo-500/20 px-3 py-1.5 text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:bg-indigo-500/20 transition">
                    ⚙️ ₹{{ number_format($settings->monthly_price, 0) }}/mo • Razorpay Auto-Approval
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Summary Metrics Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
            <div class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Users</div>
                <div class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ $totalUsers }}</div>
                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Registered app accounts</div>
            </div>

            <div class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-gray-400">Active Paid (₹{{ number_format($settings->monthly_price, 0) }})</div>
                <div class="mt-2 text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $activeSubscribers }}</div>
                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $settings->subscription_days }}-day monthly plan</div>
            </div>

            <div class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-gray-400">On {{ $settings->trial_days }}-Day Free Trial</div>
                <div class="mt-2 text-2xl font-bold text-amber-500">{{ $trialUsers }}</div>
                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Auto-activated on signup</div>
            </div>

            <div class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Revenue</div>
                <div class="mt-2 text-2xl font-bold text-indigo-600 dark:text-indigo-400">₹{{ number_format($totalRevenue, 2) }}</div>
                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Razorpay auto-approved</div>
            </div>

            <div class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-gray-400">Expired Accounts</div>
                <div class="mt-2 text-2xl font-bold text-rose-500">{{ $expiredUsers }}</div>
                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Trial or plan ended</div>
            </div>
        </div>

        <!-- Recent Subscribers Overview Card -->
        <div class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 sm:p-8 shadow-sm">
            <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-800">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">👥 Recent Subscribers & Devices</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Latest registered users, trial/paid status, and bound Android devices</p>
                </div>
                <a href="{{ route('subscribers') }}" wire:navigate class="text-xs font-semibold text-indigo-500 hover:text-indigo-400">
                    Manage All Subscribers →
                </a>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-800 text-[11px] font-semibold uppercase text-gray-400">
                            <th class="pb-3">User</th>
                            <th class="pb-3">Role</th>
                            <th class="pb-3">Status</th>
                            <th class="pb-3">Bound Device</th>
                            <th class="pb-3">Valid Until</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @foreach($recentSubscribers as $u)
                            @php
                                $summary = $u->subscriptionSummary();
                                $status = $summary['status'];
                                $role = strtolower($u->role ?: 'user');
                            @endphp
                            <tr>
                                <td class="py-3 font-medium text-gray-900 dark:text-white">
                                    {{ $u->name }}
                                    <span class="block text-xs text-gray-500">{{ $u->email }} • {{ $u->mobile }}</span>
                                </td>
                                <td class="py-3">
                                    @if($role === 'admin')
                                        <span class="rounded-lg bg-purple-500/15 border border-purple-500/30 text-purple-300 px-2.5 py-0.5 text-[11px] font-bold uppercase">Admin</span>
                                    @else
                                        <span class="rounded-lg bg-sky-500/15 border border-sky-500/30 text-sky-300 px-2.5 py-0.5 text-[11px] font-bold uppercase">User</span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    @if($status === 'active')
                                        <span class="rounded-lg bg-emerald-500/15 text-emerald-400 px-2.5 py-1 text-xs font-bold">
                                            👑 ACTIVE ({{ $summary['days_remaining'] }}d)
                                        </span>
                                    @elseif($status === 'trial')
                                        <span class="rounded-lg bg-amber-500/15 text-amber-400 px-2.5 py-1 text-xs font-bold">
                                            🎁 TRIAL ({{ $summary['days_remaining'] }}d)
                                        </span>
                                    @else
                                        <span class="rounded-lg bg-red-500/15 text-red-400 px-2.5 py-1 text-xs font-bold">
                                            ⚠️ EXPIRED
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 text-xs text-gray-600 dark:text-gray-300">
                                    {{ $u->device_model ?: 'No device bound' }}
                                    @if($u->device_id)
                                        <span class="block text-[11px] text-gray-400 font-mono">{{ $u->device_id }}</span>
                                    @endif
                                </td>
                                <td class="py-3 text-xs text-gray-500">
                                    {{ $u->subscription_ends_at?->format('d M Y, h:i A') ?? '--' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Git Self-Updater & Diagnostics Control Widget -->
        <div x-data="{
                loadingInfo: false,
                updating: false,
                info: {
                    branch: 'Loading...',
                    commit: 'Loading...',
                    remote: 'Loading...',
                    clean: true,
                    changes: '',
                    timestamp: '--'
                },
                consoleOutput: 'Ready. Click \'Refresh Status\' or \'Pull & Update\' to execute commands.',
                async fetchGitInfo() {
                    this.loadingInfo = true;
                    try {
                        const res = await fetch('{{ route('git.info') }}', {
                            headers: { 'Accept': 'application/json' }
                        });
                        const data = await res.json();
                        this.info = data;
                        this.consoleOutput = `[${data.timestamp}] Repository Diagnostics:\nBranch : ${data.branch}\nCommit : ${data.commit}\nRemote : ${data.remote}\nStatus : ${data.changes}`;
                    } catch (e) {
                        this.consoleOutput = 'Error fetching git info: ' + e.message;
                    } finally {
                        this.loadingInfo = false;
                    }
                },
                async runGitUpdate() {
                    this.updating = true;
                    this.consoleOutput = 'Executing git pull, database migrations, and cache flush...\n';
                    try {
                        const res = await fetch('{{ route('git.update') }}', {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content')
                            }
                        });
                        const data = await res.json();
                        this.consoleOutput = `[${data.timestamp}]\n` + data.output;
                        await this.fetchGitInfo();
                    } catch (e) {
                        this.consoleOutput = 'Error executing update: ' + e.message;
                    } finally {
                        this.updating = false;
                    }
                }
            }"
            x-init="fetchGitInfo()"
            class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 sm:p-8 shadow-sm">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-gray-200 dark:border-gray-800">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2.5">
                        <svg class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        <span>Git Self-Updater & Deployment Console</span>
                    </h3>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Inspect repository diagnostics, pull latest commits from origin, run database migrations, and flush caches.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <button @click="fetchGitInfo()" :disabled="loadingInfo || updating" type="button"
                            class="inline-flex items-center gap-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-4 py-2.5 text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700/80 transition disabled:opacity-50">
                        <span>Refresh Status</span>
                    </button>

                    <button @click="runGitUpdate()" :disabled="updating" type="button"
                            class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 px-4 py-2.5 text-xs font-semibold text-white shadow-md shadow-indigo-600/25 transition disabled:opacity-50">
                        <span x-text="updating ? 'Updating...' : 'Pull & Update'">Pull & Update</span>
                    </button>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-2xl bg-gray-50 dark:bg-gray-800/60 p-4 border border-gray-200/60 dark:border-gray-700/60">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Active Branch</span>
                    <p class="mt-1 font-mono text-sm font-bold text-indigo-600 dark:text-indigo-400" x-text="info.branch"></p>
                </div>

                <div class="rounded-2xl bg-gray-50 dark:bg-gray-800/60 p-4 border border-gray-200/60 dark:border-gray-700/60">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Latest Commit</span>
                    <p class="mt-1 font-mono text-xs font-medium text-gray-800 dark:text-gray-200 truncate" x-text="info.commit"></p>
                </div>

                <div class="rounded-2xl bg-gray-50 dark:bg-gray-800/60 p-4 border border-gray-200/60 dark:border-gray-700/60">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Remote Origin</span>
                    <p class="mt-1 font-mono text-xs font-medium text-gray-800 dark:text-gray-200 truncate" x-text="info.remote"></p>
                </div>
            </div>

            <div class="mt-6">
                <div class="flex items-center justify-between rounded-t-2xl bg-gray-900 px-4 py-2.5 border border-b-0 border-gray-800">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-red-500"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                        <span class="ms-2 font-mono text-xs text-gray-400">stdout — bash</span>
                    </div>
                    <span class="font-mono text-[11px] text-gray-500" x-text="info.timestamp"></span>
                </div>
                <pre class="rounded-b-2xl bg-gray-950 p-4 font-mono text-xs leading-relaxed text-emerald-400 overflow-x-auto border border-gray-800 max-h-72 overflow-y-auto" x-text="consoleOutput"></pre>
            </div>
        </div>
    </div>
</x-app-layout>

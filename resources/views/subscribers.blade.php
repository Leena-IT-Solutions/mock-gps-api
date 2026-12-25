@php
    $settings = \App\Models\AppSetting::current();
    $defaultDays = max(1, (int) $settings->subscription_days);
    $users = \App\Models\User::latest()->get();
    $presetDays = [1, 3, 7, 15, 30, 60, 90, 180, 365];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-gray-900 dark:text-white leading-tight">
                    {{ __('Subscribers & Bound Devices') }}
                </h2>
                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                    Check user subscription expiry dates, bound Android phone IDs, message users directly on WhatsApp, and extend or set custom validity days.
                </p>
            </div>
        </div>
    </x-slot>

    <style>
        /* Mandatory native modal dialog scroll containment & backdrop styling */
        dialog:modal {
            overscroll-behavior: contain;
        }
        dialog::backdrop {
            overflow: hidden;
            overscroll-behavior: contain;
            background-color: rgba(2, 6, 23, 0.75);
            backdrop-filter: blur(4px);
        }
    </style>

    <div class="py-8 px-4 sm:px-6 lg:px-8 space-y-6">
        @if (session('status'))
            <div role="status" aria-live="polite" class="rounded-2xl bg-emerald-500/10 border border-emerald-500/30 px-4 py-3 text-sm font-medium text-emerald-600 dark:text-emerald-400">
                {{ session('status') }}
            </div>
        @endif

        @if (isset($errors) && $errors->any())
            <div role="alert" class="rounded-2xl bg-red-500/10 border border-red-500/30 px-4 py-3 text-sm font-medium text-red-500 dark:text-red-400">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 sm:p-8 shadow-sm overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-800 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                        <th class="pb-3 pr-4">Subscriber</th>
                        <th class="pb-3 pr-4">Role</th>
                        <th class="pb-3 pr-4">Status</th>
                        <th class="pb-3 pr-4">Valid Until</th>
                        <th class="pb-3">Bound Android Device</th>
                    </tr>
                </thead>

                @foreach($users as $u)
                    @php
                        $summary = $u->subscriptionSummary();
                        $status = $summary['status'];
                        $userRole = strtolower($u->role ?: 'user');
                        $isFuture = $u->subscription_ends_at && $u->subscription_ends_at->isFuture();
                        $currentExpiryMs = $isFuture ? ($u->subscription_ends_at->getTimestamp() * 1000) : 0;
                        $currentExpiryLabel = $u->subscription_ends_at
                            ? $u->subscription_ends_at->format('d M Y, h:i A')
                            : 'Not set';

                        // Normalize mobile number for direct WhatsApp wa.me link (auto-prepends 91 for 10-digit Indian numbers)
                        $digits = preg_replace('/\D+/', '', (string) $u->mobile);
                        if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
                            $digits = substr($digits, 1);
                        }
                        if (strlen($digits) === 10) {
                            $waPhone = '91' . $digits;
                        } else {
                            $waPhone = $digits;
                        }

                        if ($status === 'expired') {
                            $waMsg = "Hi {$u->name}, this is Support from Mock GPS Pro. Let us know if you need any help with setup or activating your Pro plan!";
                        } elseif ($status === 'trial') {
                            $waMsg = "Hi {$u->name}, welcome to Mock GPS Pro! Let us know if you need any help setting up GPS location or Route Drive.";
                        } else {
                            $waMsg = "Hi {$u->name}, this is Support from Mock GPS Pro. How is the app working for you?";
                        }
                        $waUrl = $waPhone !== '' ? ('https://wa.me/' . $waPhone . '?text=' . rawurlencode($waMsg)) : null;
                    @endphp
                    <tbody class="border-b border-gray-200 dark:border-gray-800 last:border-b-0 hover:bg-gray-50/60 dark:hover:bg-gray-800/25 transition-colors">
                        <!-- Row 1: Subscriber Info & Device Details -->
                        <tr>
                            <td class="pt-4 pb-2 pr-4">
                                <div class="font-semibold text-gray-900 dark:text-white">{{ $u->name }}</div>
                                <div class="text-xs text-gray-500">{{ $u->email }}</div>
                                <div class="text-xs text-indigo-500 dark:text-indigo-400 font-medium">{{ $u->mobile ?: 'No mobile' }}</div>
                            </td>
                            <td class="pt-4 pb-2 pr-4">
                                @if($userRole === 'admin')
                                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-purple-500/15 border border-purple-500/30 px-2.5 py-1 text-xs font-bold text-purple-600 dark:text-purple-300">
                                        🛡️ ADMIN
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-sky-500/15 border border-sky-500/30 px-2.5 py-1 text-xs font-bold text-sky-600 dark:text-sky-300">
                                        👤 USER
                                    </span>
                                @endif
                            </td>
                            <td class="pt-4 pb-2 pr-4">
                                @if($status === 'active')
                                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-500/15 px-3 py-1 text-xs font-bold text-emerald-600 dark:text-emerald-400">
                                        👑 ACTIVE ({{ $summary['days_remaining'] }}d left)
                                    </span>
                                @elseif($status === 'trial')
                                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-amber-500/15 px-3 py-1 text-xs font-bold text-amber-600 dark:text-amber-400">
                                        🎁 TRIAL ({{ $summary['days_remaining'] }}d left)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-red-500/15 px-3 py-1 text-xs font-bold text-red-600 dark:text-red-400">
                                        ⚠️ EXPIRED
                                    </span>
                                @endif
                            </td>
                            <td class="pt-4 pb-2 pr-4 text-xs text-gray-600 dark:text-gray-300">
                                {{ $currentExpiryLabel }}
                                <span class="block text-[11px] text-gray-400">
                                    {{ $u->subscription_ends_at ? $u->subscription_ends_at->diffForHumans() : '' }}
                                </span>
                            </td>
                            <td class="pt-4 pb-2 text-xs">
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
                        </tr>

                        <!-- Row 2: Dedicated Action Buttons Row -->
                        <tr>
                            <td colspan="5" class="pt-1.5 pb-4">
                                <div class="flex flex-wrap items-center gap-2 rounded-2xl bg-gray-50/90 dark:bg-gray-950/60 border border-gray-200/70 dark:border-gray-800/80 px-3.5 py-2">
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 mr-1">
                                        Actions:
                                    </span>

                                    @if($waUrl)
                                        <a href="{{ $waUrl }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 px-3 py-1.5 text-xs font-semibold text-white shadow-sm shadow-emerald-600/20 transition">
                                            <svg class="h-3.5 w-3.5 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.95L0 24l6.33-1.66a11.88 11.88 0 005.73 1.46h.01c6.55 0 11.89-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42zM12.07 21.8h-.01a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.76.98 1-3.66-.24-.38a9.86 9.86 0 01-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.89 7c0 5.45-4.44 9.89-9.88 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35z"/>
                                            </svg>
                                            <span>WhatsApp</span>
                                        </a>
                                    @endif

                                    <button type="button"
                                            data-open-extend
                                            data-action-url="{{ route('subscribers.extend', $u) }}"
                                            data-user-name="{{ $u->name }}"
                                            data-user-contact="{{ $u->mobile ?: $u->email }}"
                                            data-user-status="{{ strtoupper($status) }}{{ $summary['is_active'] ? ' (' . $summary['days_remaining'] . 'd left)' : '' }}"
                                            data-status-type="{{ $status === 'trial' ? 'trial' : 'active' }}"
                                            data-expiry-label="{{ $currentExpiryLabel }}"
                                            data-expiry-ms="{{ $currentExpiryMs }}"
                                            class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 px-3 py-1.5 text-xs font-semibold text-white shadow-sm shadow-indigo-600/20 transition">
                                        <span>📅 +Days / Set</span>
                                    </button>

                                    @if($u->device_id)
                                        <form method="POST" action="{{ route('subscribers.reset-device', $u) }}">
                                            @csrf
                                            <button type="submit" class="rounded-xl bg-gray-800 hover:bg-gray-700 border border-gray-700 px-3 py-1.5 text-xs font-semibold text-gray-200 transition">
                                                Reset Device
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('subscribers.toggle-role', $u) }}">
                                        @csrf
                                        <button type="submit" class="rounded-xl bg-purple-500/15 hover:bg-purple-500/25 border border-purple-500/30 px-3 py-1.5 text-xs font-semibold text-purple-600 dark:text-purple-300 transition">
                                            {{ $userRole === 'admin' ? 'Make User' : 'Make Admin' }}
                                        </button>
                                    </form>

                                    @if($summary['is_active'])
                                        <form method="POST" action="{{ route('subscribers.expire', $u) }}">
                                            @csrf
                                            <button type="submit" class="rounded-xl bg-red-500/15 hover:bg-red-500/25 border border-red-500/30 px-3 py-1.5 text-xs font-semibold text-red-500 dark:text-red-400 transition">
                                                Expire
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    </tbody>
                @endforeach
            </table>
        </div>
    </div>

    <!-- Native Modal Dialog for Custom Subscription Days Extension -->
    <dialog id="extend-sub-dialog"
            closedby="any"
            aria-labelledby="extend-dialog-title"
            class="m-auto w-full max-w-lg rounded-3xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-0 text-gray-900 dark:text-gray-100 shadow-2xl">
        <div class="p-6 sm:p-7">
            <div class="flex items-start justify-between gap-4 border-b border-gray-200 dark:border-gray-800 pb-4">
                <div>
                    <h1 id="extend-dialog-title" class="text-lg font-bold text-gray-900 dark:text-white">
                        Extend or Set Subscription Days
                    </h1>
                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                        Choose a quick preset or enter any custom number of days.
                    </p>
                </div>
                <button type="button"
                        id="btn-close-extend-x"
                        aria-label="Close modal"
                        class="rounded-xl p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-800 dark:hover:text-gray-200 transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Selected Subscriber Info Banner -->
            <div class="mt-4 rounded-2xl bg-gray-50 dark:bg-gray-950/70 border border-gray-200 dark:border-gray-800 p-3.5 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <span id="modal-user-name" class="font-bold text-sm text-gray-900 dark:text-white">—</span>
                        <span id="modal-user-contact" class="block text-indigo-600 dark:text-indigo-400 font-medium">—</span>
                    </div>
                    <span id="modal-user-status" class="rounded-lg bg-indigo-500/15 border border-indigo-500/30 px-2.5 py-1 text-[11px] font-bold text-indigo-500 dark:text-indigo-300">
                        —
                    </span>
                </div>
                <div class="mt-2 pt-2 border-t border-gray-200 dark:border-gray-800 flex items-center justify-between text-gray-500 dark:text-gray-400">
                    <span>Current Valid Until:</span>
                    <span id="modal-current-expiry" class="font-mono font-semibold text-gray-700 dark:text-gray-200">—</span>
                </div>
            </div>

            <form id="extend-sub-form" method="POST" action="" aria-labelledby="extend-dialog-title" class="mt-5 space-y-5">
                @csrf

                <!-- Quick Day Presets -->
                <div>
                    <span class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Quick Day Presets</span>
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        @foreach($presetDays as $pDay)
                            <button type="button"
                                    data-preset-days="{{ $pDay }}"
                                    class="rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/80 hover:border-indigo-500 hover:bg-indigo-500/15 px-3 py-1.5 text-xs font-bold text-gray-700 dark:text-gray-200 transition">
                                +{{ $pDay }}d
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Custom Days Input -->
                <div>
                    <label for="extend-days-input" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                        Custom Number of Days <span aria-hidden="true" class="text-red-400">*</span>
                    </label>
                    <div class="mt-1.5 relative">
                        <input id="extend-days-input"
                               name="days"
                               type="number"
                               min="1"
                               max="3650"
                               step="1"
                               value="{{ $defaultDays }}"
                               required
                               autofocus
                               aria-describedby="extend-days-help"
                               class="block w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-950 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 font-mono text-base font-bold py-2.5 px-3.5" />
                    </div>
                    <p id="extend-days-help" class="mt-1 text-[11px] text-gray-500 dark:text-gray-400">
                        Enter any number from 1 to 3,650 days (e.g. 2, 5, 10, 45, 365).
                    </p>
                </div>

                <!-- Mode Selector (Add to existing vs Set exact from today) -->
                <fieldset class="space-y-2">
                    <legend class="text-xs font-semibold text-gray-700 dark:text-gray-300">How to Apply Days</legend>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1">
                        <div class="flex items-start gap-2.5 rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50/70 dark:bg-gray-950/50 p-3">
                            <input type="radio" id="mode-add" name="mode" value="add" checked class="mt-0.5 accent-indigo-600" />
                            <label for="mode-add" class="text-xs cursor-pointer">
                                <span class="font-bold block text-gray-900 dark:text-white">Add to current expiry</span>
                                <span class="text-[11px] text-gray-500 dark:text-gray-400">Adds on top of remaining days (or from today if expired).</span>
                            </label>
                        </div>
                        <div class="flex items-start gap-2.5 rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50/70 dark:bg-gray-950/50 p-3">
                            <input type="radio" id="mode-set" name="mode" value="set_from_now" class="mt-0.5 accent-indigo-600" />
                            <label for="mode-set" class="text-xs cursor-pointer">
                                <span class="font-bold block text-gray-900 dark:text-white">Set exact days from today</span>
                                <span class="text-[11px] text-gray-500 dark:text-gray-400">Resets expiry to exactly N days from right now.</span>
                            </label>
                        </div>
                    </div>
                </fieldset>

                <!-- Subscription Tier Selector -->
                <fieldset class="space-y-2">
                    <legend class="text-xs font-semibold text-gray-700 dark:text-gray-300">Subscription Status Badge</legend>
                    <div class="grid grid-cols-2 gap-2.5 pt-1">
                        <div class="flex items-center gap-2.5 rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50/70 dark:bg-gray-950/50 p-2.5">
                            <input type="radio" id="tier-active" name="status_type" value="active" checked class="accent-emerald-500" />
                            <label for="tier-active" class="text-xs font-bold text-emerald-600 dark:text-emerald-400 cursor-pointer">👑 Active Pro</label>
                        </div>
                        <div class="flex items-center gap-2.5 rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50/70 dark:bg-gray-950/50 p-2.5">
                            <input type="radio" id="tier-trial" name="status_type" value="trial" class="accent-amber-500" />
                            <label for="tier-trial" class="text-xs font-bold text-amber-600 dark:text-amber-400 cursor-pointer">🎁 Free Trial</label>
                        </div>
                    </div>
                </fieldset>

                <!-- Live Calculated Expiry Preview -->
                <div role="status" aria-live="polite" class="rounded-2xl bg-emerald-500/10 border border-emerald-500/30 px-4 py-3 flex items-center justify-between gap-2 text-xs">
                    <span class="font-medium text-emerald-700 dark:text-emerald-300">New Valid Until Preview:</span>
                    <span id="modal-new-expiry-preview" class="font-mono font-bold text-emerald-700 dark:text-emerald-300">—</span>
                </div>

                <!-- Footer Actions -->
                <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-gray-200 dark:border-gray-800">
                    <button type="button"
                            id="btn-cancel-extend"
                            class="rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 px-4 py-2.5 text-xs font-semibold text-gray-700 dark:text-gray-200 transition">
                        Cancel
                    </button>
                    <button type="submit"
                            class="rounded-xl bg-indigo-600 hover:bg-indigo-500 px-5 py-2.5 text-xs font-bold text-white shadow-md shadow-indigo-600/25 transition">
                        Save &amp; Update Days
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var dialog = document.getElementById('extend-sub-dialog');
            if (!dialog) return;

            var form = document.getElementById('extend-sub-form');
            var daysInput = document.getElementById('extend-days-input');
            var elName = document.getElementById('modal-user-name');
            var elContact = document.getElementById('modal-user-contact');
            var elStatus = document.getElementById('modal-user-status');
            var elCurrentExpiry = document.getElementById('modal-current-expiry');
            var elPreview = document.getElementById('modal-new-expiry-preview');
            var modeAdd = document.getElementById('mode-add');
            var modeSet = document.getElementById('mode-set');
            var tierActive = document.getElementById('tier-active');
            var tierTrial = document.getElementById('tier-trial');
            var presetButtons = Array.prototype.slice.call(document.querySelectorAll('[data-preset-days]'));
            var activeExpiryMs = 0;

            // Mandatory Safari / older-browser fallback for closedby="any" light-dismiss
            if (!('closedBy' in HTMLDialogElement.prototype)) {
                var pressedOutside = false;
                var isOutside = function (e) {
                    var r = dialog.getBoundingClientRect();
                    return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
                };
                dialog.addEventListener('pointerdown', function (e) {
                    pressedOutside = isOutside(e);
                });
                dialog.addEventListener('pointerup', function (e) {
                    if (pressedOutside && isOutside(e)) {
                        dialog.close();
                    }
                });
            }

            function highlightSelectedPreset(val) {
                presetButtons.forEach(function (btn) {
                    var p = parseInt(btn.getAttribute('data-preset-days'), 10);
                    if (p === val) {
                        btn.className = 'rounded-xl border border-indigo-500 bg-indigo-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm transition';
                    } else {
                        btn.className = 'rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/80 hover:border-indigo-500 hover:bg-indigo-500/15 px-3 py-1.5 text-xs font-bold text-gray-700 dark:text-gray-200 transition';
                    }
                });
            }

            function updatePreview() {
                var days = parseInt(daysInput.value, 10);
                highlightSelectedPreset(days);
                if (isNaN(days) || days < 1) {
                    elPreview.textContent = 'Enter at least 1 day';
                    return;
                }
                var nowMs = Date.now();
                var isSetFromNow = modeSet && modeSet.checked;
                var baseMs = (!isSetFromNow && activeExpiryMs > nowMs) ? activeExpiryMs : nowMs;
                var targetDate = new Date(baseMs + (days * 86400000));
                elPreview.textContent = targetDate.toLocaleString('en-IN', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                });
            }

            document.querySelectorAll('[data-open-extend]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    form.setAttribute('action', btn.getAttribute('data-action-url') || '');
                    elName.textContent = btn.getAttribute('data-user-name') || '';
                    elContact.textContent = btn.getAttribute('data-user-contact') || '';
                    elStatus.textContent = btn.getAttribute('data-user-status') || '';
                    elCurrentExpiry.textContent = btn.getAttribute('data-expiry-label') || 'Not set';
                    activeExpiryMs = parseInt(btn.getAttribute('data-expiry-ms') || '0', 10) || 0;

                    if (modeAdd) modeAdd.checked = true;
                    var defaultTier = btn.getAttribute('data-status-type') === 'trial' ? 'trial' : 'active';
                    if (tierActive) tierActive.checked = (defaultTier === 'active');
                    if (tierTrial) tierTrial.checked = (defaultTier === 'trial');

                    updatePreview();
                    dialog.showModal();
                });
            });

            presetButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    daysInput.value = btn.getAttribute('data-preset-days');
                    updatePreview();
                });
            });

            daysInput.addEventListener('input', updatePreview);
            if (modeAdd) modeAdd.addEventListener('change', updatePreview);
            if (modeSet) modeSet.addEventListener('change', updatePreview);

            var btnCloseX = document.getElementById('btn-close-extend-x');
            var btnCancel = document.getElementById('btn-cancel-extend');
            if (btnCloseX) btnCloseX.addEventListener('click', function () { dialog.close(); });
            if (btnCancel) btnCancel.addEventListener('click', function () { dialog.close(); });
        });
    </script>
</x-app-layout>

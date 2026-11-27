@php
    $logs = \App\Models\MockLog::with('user')->latest()->limit(100)->get();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-900 dark:text-white leading-tight">
                    {{ __('Live Location Mocking Telemetry Logs') }}
                </h2>
                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                    Inspect every start, heartbeat, and stop event reported by the Android Mock GPS app.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 sm:p-8 shadow-sm overflow-x-auto">
            @if($logs->isEmpty())
                <div class="py-8 text-center text-sm text-gray-500">
                    No mock location logs recorded yet.
                </div>
            @else
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-800 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                            <th class="pb-3">Timestamp</th>
                            <th class="pb-3">User</th>
                            <th class="pb-3">Event</th>
                            <th class="pb-3">Mode</th>
                            <th class="pb-3">Coordinates / Route Details</th>
                            <th class="pb-3">Device</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @foreach($logs as $log)
                            <tr>
                                <td class="py-3 pr-4 text-xs text-gray-400">
                                    {{ $log->created_at->format('d M Y, h:i:s A') }}
                                </td>
                                <td class="py-3 pr-4">
                                    <div class="font-semibold text-gray-900 dark:text-white">{{ $log->user?->name ?? 'User' }}</div>
                                    <div class="text-xs text-gray-500">{{ $log->user?->mobile }}</div>
                                </td>
                                <td class="py-3 pr-4">
                                    @if($log->action === 'start')
                                        <span class="rounded-lg bg-emerald-500/15 px-2.5 py-1 text-xs font-bold text-emerald-400">▶ START</span>
                                    @elseif($log->action === 'stop')
                                        <span class="rounded-lg bg-red-500/15 px-2.5 py-1 text-xs font-bold text-red-400">⏹ STOP</span>
                                    @else
                                        <span class="rounded-lg bg-sky-500/15 px-2.5 py-1 text-xs font-bold text-sky-400">📡 ACTIVE</span>
                                    @endif
                                </td>
                                <td class="py-3 pr-4">
                                    <span class="rounded-lg bg-indigo-500/10 text-indigo-400 px-2.5 py-1 text-xs font-bold uppercase">
                                        {{ $log->mode }}
                                    </span>
                                </td>
                                <td class="py-3 pr-4 text-xs">
                                    @if($log->latitude && $log->longitude)
                                        <a href="https://www.google.com/maps?q={{ $log->latitude }},{{ $log->longitude }}" target="_blank" class="font-mono text-sky-400 hover:underline">
                                            {{ number_format($log->latitude, 5) }}, {{ number_format($log->longitude, 5) }} ↗
                                        </a>
                                    @endif
                                    @if($log->route_origin || $log->route_destination)
                                        <div class="text-[11px] text-gray-400">
                                            🚗 {{ $log->route_origin }} → {{ $log->route_destination }}
                                        </div>
                                    @endif
                                    @if($log->city_name)
                                        <div class="text-[11px] text-gray-400">
                                            🌍 {{ $log->city_name }}
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3 text-xs text-gray-400">
                                    {{ $log->device_model ?: 'Android' }}
                                    <span class="block font-mono text-[10px] text-gray-500">{{ $log->device_id }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</x-app-layout>

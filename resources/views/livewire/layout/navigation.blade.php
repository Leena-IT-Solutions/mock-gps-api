<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

@php
    $user = auth()->user();
    $initials = collect(explode(' ', trim($user->name ?? 'U')))
        ->filter()
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<div x-data="{ sidebarOpen: false }">
    <!-- Mobile Top Header Navbar -->
    <div class="sticky top-0 z-30 flex items-center justify-between bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 px-4 py-3 lg:hidden">
        <div class="flex items-center gap-3">
            <button @click="sidebarOpen = true" type="button" class="inline-flex items-center justify-center rounded-xl p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-gray-200 focus:outline-none">
                <span class="sr-only">Open sidebar</span>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
            <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-500/20">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                </div>
                <span class="text-base font-bold tracking-tight text-gray-900 dark:text-white">{{ config('app.name', 'MocLocation') }}</span>
            </a>
        </div>

        <a href="{{ route('profile') }}" wire:navigate class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600/10 text-indigo-600 dark:bg-indigo-500/20 dark:text-indigo-300 font-semibold text-xs">
            {{ $initials }}
        </a>
    </div>

    <!-- Mobile Off-Canvas Backdrop -->
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-gray-950/70 backdrop-blur-xs lg:hidden"
         style="display: none;"></div>

    <!-- Sidebar Drawer (Mobile Off-Canvas + Desktop Fixed Left Sidebar) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 start-0 z-50 flex w-64 flex-col bg-white dark:bg-gray-900 border-e border-gray-200 dark:border-gray-800 transition-transform duration-300 ease-in-out lg:translate-x-0">

            <!-- Brand Header -->
        <div class="flex h-16 shrink-0 items-center justify-between px-5 border-b border-gray-200 dark:border-gray-800">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group" title="Go to Welcome Page">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-lg shadow-indigo-500/30 group-hover:scale-105 transition-transform">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                </div>
                <div>
                    <span class="block text-base font-bold tracking-tight text-gray-900 dark:text-white group-hover:text-indigo-400 transition-colors">{{ config('app.name', 'MocLocation') }}</span>
                    <span class="block text-[11px] font-medium text-gray-500 dark:text-gray-400">Subscription & API Panel</span>
                </div>
            </a>

            <button @click="sidebarOpen = false" type="button" class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-800 dark:hover:text-gray-200 lg:hidden">
                <span class="sr-only">Close sidebar</span>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Primary Navigation Links -->
        <nav class="flex-1 space-y-1.5 overflow-y-auto px-3 py-5">
            <a href="{{ url('/') }}"
               class="group mb-3 flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold bg-indigo-500/10 text-indigo-600 hover:bg-indigo-500/20 dark:bg-indigo-500/15 dark:text-indigo-300 dark:hover:bg-indigo-500/25 border border-indigo-500/20 transition-all">
                <div class="flex items-center gap-3">
                    <svg class="h-5 w-5 shrink-0 text-indigo-500 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    <span>{{ __('Welcome Page') }}</span>
                </div>
                <svg class="h-4 w-4 text-indigo-400 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>

            <div class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">
                Overview & Control
            </div>

            <a href="{{ route('dashboard') }}" wire:navigate
               class="group flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/25' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800/70' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-500 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                </svg>
                <span>{{ __('Dashboard') }}</span>
            </a>

            <a href="{{ route('subscribers') }}" wire:navigate
               class="group flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-medium transition-all {{ request()->routeIs('subscribers') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/25' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800/70' }}">
                <div class="flex items-center gap-3">
                    <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('subscribers') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-500 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                    <span>{{ __('Subscribers & Devices') }}</span>
                </div>
                <span class="rounded-lg px-2 py-0.5 text-[11px] font-bold {{ request()->routeIs('subscribers') ? 'bg-white/20 text-white' : 'bg-indigo-500/10 text-indigo-400' }}">
                    {{ \App\Models\User::count() }}
                </span>
            </a>

            <a href="{{ route('payments') }}" wire:navigate
               class="group flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition-all {{ request()->routeIs('payments') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/25' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800/70' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('payments') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-500 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                </svg>
                <span>{{ __('Payments & Trials') }}</span>
            </a>

            <div class="pt-4 px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">
                Configuration
            </div>

            <a href="{{ route('subscription.settings') }}" wire:navigate
               class="group flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition-all {{ request()->routeIs('subscription.settings') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/25' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800/70' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('subscription.settings') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-500 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                </svg>
                <span>{{ __('Plan & Razorpay') }}</span>
            </a>

            <a href="{{ route('seo.settings') }}" wire:navigate
               class="group flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-medium transition-all {{ request()->routeIs('seo.settings') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/25' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800/70' }}">
                <div class="flex items-center gap-3">
                    <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('seo.settings') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-500 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                    </svg>
                    <span>{{ __('Search Engines & SEO') }}</span>
                </div>
                <span class="rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase {{ request()->routeIs('seo.settings') ? 'bg-white/20 text-white' : 'bg-emerald-500/15 text-emerald-400' }}">
                    SEO
                </span>
            </a>

            <a href="{{ route('profile') }}" wire:navigate
               class="group flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition-all {{ request()->routeIs('profile') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/25' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800/70' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('profile') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-500 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
                <span>{{ __('Profile Settings') }}</span>
            </a>
        </nav>

        <!-- Bottom User Card & Vertical Menu -->
        <div class="border-t border-gray-200 dark:border-gray-800 p-3">
            <div class="rounded-2xl bg-gray-50 dark:bg-gray-800/60 p-3 border border-gray-200/60 dark:border-gray-700/60">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-600 text-white font-bold text-sm shadow-sm">
                        {{ $initials }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-1.5">
                            <p class="truncate text-sm font-semibold text-gray-900 dark:text-white"
                               x-data="{{ json_encode(['name' => $user->name]) }}"
                               x-text="name"
                               x-on:profile-updated.window="name = $event.detail.name"></p>
                            @if(strtolower($user->role ?: 'user') === 'admin')
                                <span class="shrink-0 rounded-md bg-purple-500/15 border border-purple-500/30 px-1.5 py-0.5 text-[10px] font-bold uppercase text-purple-400">Admin</span>
                            @else
                                <span class="shrink-0 rounded-md bg-sky-500/15 border border-sky-500/30 px-1.5 py-0.5 text-[10px] font-bold uppercase text-sky-400">User</span>
                            @endif
                        </div>
                        <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                        @if($user->mobile)
                            <p class="truncate text-[11px] text-indigo-600 dark:text-indigo-400 font-medium">{{ $user->mobile }}</p>
                        @endif
                    </div>
                </div>

                <!-- Vertical Action Menu -->
                <div class="mt-3 pt-2.5 border-t border-gray-200 dark:border-gray-700/70 space-y-1">
                    <a href="{{ route('profile') }}" wire:navigate
                       class="flex items-center gap-2.5 rounded-xl px-2.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-200/70 dark:text-gray-300 dark:hover:bg-gray-700/60 transition">
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ __('Profile Settings') }}</span>
                    </a>

                    <button wire:click="logout" type="button"
                            class="flex w-full items-center gap-2.5 rounded-xl px-2.5 py-2 text-xs font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                        <span>{{ __('Log Out') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </aside>
</div>

<script setup>
import { ref, watch } from 'vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);
const page = usePage();
const dismissedFlash = ref(false);

watch(
    () => [page.props.flash?.success, page.props.flash?.error],
    () => {
        dismissedFlash.value = false;
    }
);
</script>

<template>
    <div class="min-h-screen bg-[#f7f4ee] text-stone-800 antialiased">
        <!-- Top Navigation Bar -->
        <nav class="border-b border-[#e6decb] bg-white/95 backdrop-blur-md sticky top-0 z-40">
            <div class="mx-auto max-w-7xl px-3.5 sm:px-6 lg:px-8">
                <div class="flex h-14 sm:h-16 justify-between items-center gap-3">
                    <div class="flex items-center gap-6 lg:gap-8 min-w-0">
                        <!-- Academy Brand Mark -->
                        <Link :href="route('dashboard')" class="flex items-center gap-2.5 sm:gap-3 group min-w-0">
                            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-gradient-to-br from-[#1d3557] to-[#2e5863] ring-1 ring-[#d4b475]/60 flex items-center justify-center shadow-sm shrink-0 group-hover:scale-105 transition-transform">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#efdbac] fill-current" viewBox="0 0 24 24">
                                    <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <span class="font-serif font-bold text-[#1d3557] text-sm block leading-tight tracking-wide truncate">
                                    Harmonic Grace 2026
                                </span>
                                <span class="text-[9.5px] sm:text-[10px] text-[#4e8a88] tracking-[0.14em] uppercase font-semibold block truncate">
                                    Academy Portal
                                </span>
                            </div>
                        </Link>

                        <!-- Desktop Navigation Links -->
                        <div class="hidden md:flex items-center space-x-6 lg:space-x-7 h-16">
                            <NavLink :href="route('dashboard')" :active="route().current('dashboard')">
                                Dashboard
                            </NavLink>
                            <NavLink :href="route('guests.index')" :active="route().current('guests.*')">
                                Guests
                            </NavLink>
                            <NavLink :href="route('guestbook.index')" :active="route().current('guestbook.*')">
                                Guestbook
                            </NavLink>
                            <NavLink :href="route('settings.index')" :active="route().current('settings.*')">
                                Settings
                            </NavLink>
                        </div>
                    </div>

                    <!-- Desktop Right Actions -->
                    <div class="hidden md:flex items-center gap-2.5">
                        <a
                            :href="route('invitation.general')"
                            target="_blank"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#faf6ee] text-[#1d3557] border border-[#d4b475]/65 text-xs font-semibold hover:bg-[#f2ead8] transition-colors shadow-2xs"
                        >
                            <svg class="w-3.5 h-3.5 fill-none stroke-current text-[#4e8a88]" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <span>/HAMDA Invite</span>
                            <svg class="w-3 h-3 opacity-60 fill-none stroke-current" viewBox="0 0 24 24" stroke-width="2">
                                <path d="M7 17 17 7M7 7h10v10" />
                            </svg>
                        </a>

                        <div class="relative">
                            <Dropdown align="right" width="48">
                                <template #trigger>
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-2 rounded-xl border border-[#e6decb] bg-white px-3 py-1.5 text-xs font-medium text-stone-700 shadow-2xs hover:bg-stone-50 hover:text-stone-900 focus:outline-none transition-colors cursor-pointer"
                                    >
                                        <span class="w-5 h-5 rounded-full bg-[#1d3557]/10 border border-[#d4b475]/60 flex items-center justify-center text-[10px] font-bold text-[#1d3557]">
                                            {{ $page.props.auth.user.name?.charAt(0) || 'A' }}
                                        </span>
                                        <span class="max-w-[120px] truncate">{{ $page.props.auth.user.name }}</span>
                                        <svg class="h-3.5 w-3.5 text-stone-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </template>

                                <template #content>
                                    <a
                                        :href="route('invitation.print')"
                                        target="_blank"
                                        class="block w-full px-4 py-2 text-start text-sm leading-5 text-stone-700 transition hover:bg-stone-100"
                                    >
                                        Print Card ↗
                                    </a>
                                    <DropdownLink :href="route('profile.edit')">
                                        Account Profile
                                    </DropdownLink>
                                    <DropdownLink :href="route('logout')" method="post" as="button">
                                        Log Out
                                    </DropdownLink>
                                </template>
                            </Dropdown>
                        </div>
                    </div>

                    <!-- Mobile Top-Right Account Menu Button -->
                    <div class="flex items-center gap-2 md:hidden shrink-0">
                        <a
                            :href="route('invitation.general')"
                            target="_blank"
                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-[#faf6ee] text-[#1d3557] border border-[#d4b475]/65 text-[11px] font-semibold"
                        >
                            <span>/HAMDA</span>
                            <svg class="w-3 h-3 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M7 17 17 7M7 7h10v10" />
                            </svg>
                        </a>
                        <button
                            type="button"
                            @click="showingNavigationDropdown = !showingNavigationDropdown"
                            aria-label="Toggle Menu"
                            class="inline-flex items-center justify-center rounded-xl p-2 text-stone-600 hover:bg-stone-100 hover:text-stone-900 focus:outline-none transition-colors"
                        >
                            <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Slide-Down Drawer -->
            <div v-show="showingNavigationDropdown" class="md:hidden border-t border-[#e6decb] bg-white shadow-lg">
                <div class="space-y-0.5 pb-2 pt-2">
                    <ResponsiveNavLink :href="route('dashboard')" :active="route().current('dashboard')" @click="showingNavigationDropdown = false">
                        Dashboard
                    </ResponsiveNavLink>
                    <ResponsiveNavLink :href="route('guests.index')" :active="route().current('guests.*')" @click="showingNavigationDropdown = false">
                        Guests
                    </ResponsiveNavLink>
                    <ResponsiveNavLink :href="route('guestbook.index')" :active="route().current('guestbook.*')" @click="showingNavigationDropdown = false">
                        Guestbook
                    </ResponsiveNavLink>
                    <ResponsiveNavLink :href="route('settings.index')" :active="route().current('settings.*')" @click="showingNavigationDropdown = false">
                        Settings
                    </ResponsiveNavLink>
                    <a
                        :href="route('invitation.print')"
                        target="_blank"
                        class="flex items-center justify-between w-full ps-3 pe-4 py-2.5 border-l-4 border-transparent text-start text-sm font-medium text-[#82612b] hover:bg-[#faf6ee]"
                    >
                        <span>Print Card</span>
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M7 17 17 7M7 7h10v10" />
                        </svg>
                    </a>
                </div>

                <div class="border-t border-[#e6decb] pb-3 pt-3">
                    <div class="px-4">
                        <div class="text-sm font-semibold text-stone-900">{{ $page.props.auth.user.name }}</div>
                        <div class="text-xs text-stone-500">{{ $page.props.auth.user.email }}</div>
                    </div>
                    <div class="mt-2 space-y-0.5">
                        <ResponsiveNavLink :href="route('profile.edit')">Account Profile</ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('logout')" method="post" as="button">Log Out</ResponsiveNavLink>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Heading -->
        <header class="bg-white border-b border-[#e6decb]" v-if="$slots.header">
            <div class="mx-auto max-w-7xl px-3.5 py-4 sm:px-6 sm:py-5 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <!-- Dismissible Flash Messages -->
        <div v-if="!dismissedFlash && $page.props.flash?.success" class="mx-auto max-w-7xl mt-3.5 px-3.5 sm:px-6 lg:px-8">
            <div class="p-3.5 rounded-xl bg-emerald-50/95 border border-emerald-200 text-emerald-900 text-xs font-medium flex items-center justify-between gap-3 shadow-2xs">
                <div class="flex items-center gap-2.5 min-w-0">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    <span>{{ $page.props.flash.success }}</span>
                </div>
                <button type="button" @click="dismissedFlash = true" class="text-emerald-700/70 hover:text-emerald-900 p-1 shrink-0 cursor-pointer" aria-label="Dismiss">✕</button>
            </div>
        </div>
        <div v-if="!dismissedFlash && $page.props.flash?.error" class="mx-auto max-w-7xl mt-3.5 px-3.5 sm:px-6 lg:px-8">
            <div class="p-3.5 rounded-xl bg-rose-50/95 border border-rose-200 text-rose-900 text-xs font-medium flex items-center justify-between gap-3 shadow-2xs">
                <div class="flex items-center gap-2.5 min-w-0">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span>{{ $page.props.flash.error }}</span>
                </div>
                <button type="button" @click="dismissedFlash = true" class="text-rose-700/70 hover:text-rose-900 p-1 shrink-0 cursor-pointer" aria-label="Dismiss">✕</button>
            </div>
        </div>

        <!-- Page Content -->
        <main class="pb-24 md:pb-10">
            <slot />
        </main>

        <!-- Mobile Bottom App Dock -->
        <nav
            aria-label="Mobile Admin Navigation"
            class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-lg border-t border-[#e6decb] px-1.5 pt-1.5 shadow-[0_-6px_28px_rgba(16,25,39,0.08)] pb-[max(0.5rem,env(safe-area-inset-bottom))]"
        >
            <div class="grid grid-cols-5 items-center gap-0.5 max-w-md mx-auto">
                <Link
                    :href="route('dashboard')"
                    class="flex flex-col items-center justify-center py-1.5 px-0.5 rounded-xl transition-all active:scale-95"
                    :class="route().current('dashboard') ? 'bg-[#1d3557]/10 text-[#1d3557] font-bold' : 'text-stone-400 hover:text-stone-700'"
                >
                    <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                        <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                    </svg>
                    <span class="text-[9.5px] mt-1 leading-none">Home</span>
                </Link>

                <Link
                    :href="route('guests.index')"
                    class="flex flex-col items-center justify-center py-1.5 px-0.5 rounded-xl transition-all active:scale-95"
                    :class="route().current('guests.*') ? 'bg-[#1d3557]/10 text-[#1d3557] font-bold' : 'text-stone-400 hover:text-stone-700'"
                >
                    <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <span class="text-[9.5px] mt-1 leading-none">Guests</span>
                </Link>

                <Link
                    :href="route('guestbook.index')"
                    class="flex flex-col items-center justify-center py-1.5 px-0.5 rounded-xl transition-all active:scale-95"
                    :class="route().current('guestbook.*') ? 'bg-[#1d3557]/10 text-[#1d3557] font-bold' : 'text-stone-400 hover:text-stone-700'"
                >
                    <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                    </svg>
                    <span class="text-[9.5px] mt-1 leading-none">Guestbook</span>
                </Link>

                <Link
                    :href="route('settings.index')"
                    class="flex flex-col items-center justify-center py-1.5 px-0.5 rounded-xl transition-all active:scale-95"
                    :class="route().current('settings.*') ? 'bg-[#1d3557]/10 text-[#1d3557] font-bold' : 'text-stone-400 hover:text-stone-700'"
                >
                    <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                    </svg>
                    <span class="text-[9.5px] mt-1 leading-none">Settings</span>
                </Link>

                <a
                    :href="route('invitation.general')"
                    target="_blank"
                    class="flex flex-col items-center justify-center py-1.5 px-0.5 rounded-xl text-[#4e8a88] hover:text-[#1d3557] transition-all active:scale-95"
                >
                    <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <span class="text-[9.5px] mt-1 leading-none font-semibold text-[#1d3557]">Invite</span>
                </a>
            </div>
        </nav>
    </div>
</template>

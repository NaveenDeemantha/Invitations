<script setup>
import { Link } from '@inertiajs/vue3';
import MusicalNotationRibbon from '@/Components/Invitation/MusicalNotationRibbon.vue';
</script>

<template>
    <div
        class="auth-theme relative flex min-h-[100dvh] flex-col items-center justify-center overflow-hidden px-4 py-24 sm:py-28 bg-cover bg-center"
        style="background-image: url('/images/concert/chapters/chapter_indigo_violet.jpg');"
    >
        <div class="pointer-events-none absolute inset-0 bg-[#0d1624]/55" aria-hidden="true"></div>

        <!-- Upright Musical Notation Ribbons Framed Clear at Top & Bottom -->
        <div class="pointer-events-none absolute top-2 sm:top-4 inset-x-0 z-0">
            <MusicalNotationRibbon variant="treble" tone="ivory" :opacity="0.38" />
        </div>
        <div class="pointer-events-none absolute bottom-1 sm:bottom-3 inset-x-0 z-0">
            <MusicalNotationRibbon variant="bass" tone="ivory" :opacity="0.34" :flip="true" />
        </div>

        <div class="relative z-20 w-full max-w-md enter-up">
            <!-- Heading -->
            <div class="mb-6 text-center text-[#faf8f3]">
                <Link :href="route('invitation.general')" class="inline-block group">
                    <p class="font-card text-[10px] font-medium tracking-[0.3em] text-[#e3c37b] uppercase">
                        Academy Administration
                    </p>
                    <h1 class="mt-2 font-editorial text-3xl sm:text-4xl font-normal tracking-[0.08em] uppercase text-white group-hover:text-[#f5dfa8] transition-colors">
                        Harmonic Grace 2026
                    </h1>
                </Link>
                <p class="mt-1 font-serif italic text-sm sm:text-base text-[#d2d9e4]">
                    Harmonious Academy of Music, Dance &amp; Art
                </p>
            </div>

            <!-- Frosted Parchment Card -->
            <div class="rounded-2xl sm:rounded-3xl border border-[#e3c37b]/45 bg-[#faf8f3]/96 backdrop-blur-md px-6 py-7 sm:px-9 sm:py-9 shadow-[0_28px_70px_rgba(0,0,0,0.5)]">
                <slot />
            </div>

            <p class="mt-5 text-center font-serif italic text-xs sm:text-sm text-[#e3c37b]/85">
                “Artistry in every note &amp; gesture”
            </p>
        </div>
    </div>
</template>

<style>
.auth-theme label {
    color: #3f3830;
    font-weight: 600;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.14em;
}
.auth-theme input[type='email'],
.auth-theme input[type='text'],
.auth-theme input[type='password'] {
    border-radius: 0.75rem;
    border: 1px solid rgba(184, 154, 100, 0.55);
    background: #ffffff;
    padding: 0.7rem 0.9rem;
    font-size: 0.9rem;
    color: #141c28;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.auth-theme input[type='email']:focus,
.auth-theme input[type='text']:focus,
.auth-theme input[type='password']:focus {
    border-color: #1d3557;
    box-shadow: 0 0 0 2px rgba(29, 53, 87, 0.14);
    outline: none;
}
.auth-theme input[type='checkbox'] {
    color: #1d3557;
    border-color: #b89a64;
    border-radius: 0.25rem;
}
.auth-theme .enter-up {
    animation: authUp 0.65s ease-out both;
}
@keyframes authUp {
    from { opacity: 0; transform: translateY(14px); }
    to { opacity: 1; transform: none; }
}
</style>

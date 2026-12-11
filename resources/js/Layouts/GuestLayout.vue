<script setup>
import { Link } from '@inertiajs/vue3';
import MusicalNotationRibbon from '@/Components/Invitation/MusicalNotationRibbon.vue';
</script>

<template>
    <div class="auth-theme relative flex min-h-screen flex-col items-center justify-center overflow-hidden px-4 py-12 bg-[#101927]">
        <!-- Engraved Burnished-Gold Musical Notation Ribbons -->
        <div class="pointer-events-none absolute top-10 inset-x-0 z-0">
            <MusicalNotationRibbon variant="treble" tone="ivory" :opacity="0.38" />
        </div>
        <div class="pointer-events-none absolute bottom-8 inset-x-0 z-0">
            <MusicalNotationRibbon variant="bass" tone="ivory" :opacity="0.34" :flip="true" />
        </div>

        <div class="pointer-events-none absolute inset-4 sm:inset-8 border border-[#c4a462]/20" aria-hidden="true"></div>

        <div class="relative z-20 w-full max-w-md enter-up">
            <!-- Heading -->
            <div class="mb-7 text-center text-[#faf8f3]">
                <Link href="/" class="inline-block">
                    <p class="font-card text-[10px] font-medium tracking-[0.34em] text-[#c4a462] uppercase">
                        Academy Administration
                    </p>
                    <h1 class="mt-2.5 font-editorial text-3xl sm:text-4xl font-normal tracking-[0.1em] uppercase text-white">
                        Harmonic Grace 2026
                    </h1>
                </Link>
                <p class="mt-1.5 font-serif italic text-base text-[#b9c2cf]">
                    Harmonious Academy of Music, Dance &amp; Art
                </p>
            </div>

            <!-- Card -->
            <div class="border border-[#c4a462]/45 bg-[#faf8f3] px-7 py-8 sm:px-9 sm:py-10 shadow-[0_30px_80px_rgba(0,0,0,0.5)]">
                <slot />
            </div>

            <p class="mt-6 text-center font-serif italic text-sm text-[#c4a462]/80">
                “Artistry in every note &amp; gesture”
            </p>
        </div>
    </div>
</template>

<style>
.auth-theme label { color: #3f3830; font-weight: 600; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.14em; }
.auth-theme input[type='email'],
.auth-theme input[type='text'],
.auth-theme input[type='password'] {
    border-radius: 0;
    border: 1px solid rgba(184, 154, 100, 0.55);
    background: #ffffff;
    padding: 0.72rem 0.9rem;
    color: #141c28;
    transition: border-color .2s;
}
.auth-theme input[type='email']:focus,
.auth-theme input[type='text']:focus,
.auth-theme input[type='password']:focus {
    border-color: #131d2d;
    box-shadow: none;
    outline: none;
}
.auth-theme input[type='checkbox'] { color: #131d2d; border-color: #b89a64; border-radius: 0; }
.auth-theme .enter-up { animation: authUp .7s ease-out both; }
@keyframes authUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
</style>

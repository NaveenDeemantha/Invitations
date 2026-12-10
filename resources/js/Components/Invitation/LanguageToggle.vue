<template>
    <div class="fixed top-3 left-3 sm:top-4 sm:left-4 z-[60]">
        <div
            class="flex items-center p-0.5 sm:p-1 rounded-full bg-[#0f1826]/88 text-[#faf6ee] shadow-md border border-[#e3c37b]/40 backdrop-blur-md select-none"
            role="group"
            aria-label="Language selection"
        >
            <button
                type="button"
                @click="setLanguage('en')"
                :class="[
                    'px-2.5 sm:px-3 py-1 rounded-full font-card text-[9.5px] sm:text-[10px] font-semibold uppercase tracking-[0.12em] transition-all cursor-pointer',
                    !isSinhala ? 'bg-[#e3c37b] text-[#0f1826]' : 'text-[#d7d0c4] hover:text-white'
                ]"
            >
                EN
            </button>
            <button
                type="button"
                @click="setLanguage('si')"
                :class="[
                    'px-2.5 sm:px-3 py-1 rounded-full font-serif text-[11px] sm:text-xs font-bold transition-all cursor-pointer',
                    isSinhala ? 'bg-[#e3c37b] text-[#0f1826]' : 'text-[#d7d0c4] hover:text-white'
                ]"
            >
                සිංහල
            </button>
        </div>
    </div>
</template>

<script setup>
import { useLanguage } from '@/composables/useLanguage';

const { isSinhala, setLanguage } = useLanguage();
</script>

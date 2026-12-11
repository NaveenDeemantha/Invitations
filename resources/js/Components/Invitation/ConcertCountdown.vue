<template>
    <section
        id="countdown"
        class="relative pt-32 pb-24 sm:pt-44 sm:pb-32 px-4 sm:px-10 bg-cover bg-center text-[#faf8f3] scroll-mt-10 overflow-hidden"
        style="background-image: url('/images/concert/chapters/chapter_indigo_violet.jpg');"
    >
        <!-- Top & Bottom Organic Wave Transitions -->
        <svg class="pointer-events-none absolute -top-px inset-x-0 w-full h-10 sm:h-14 text-[#faf6ee] rotate-180" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
            <path d="M0,42 C320,84 620,6 960,44 C1180,68 1340,36 1440,24 L1440,80 L0,80 Z" />
        </svg>
        <svg class="pointer-events-none absolute -bottom-px inset-x-0 w-full h-10 sm:h-14 text-[#f8f4ec]" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
            <path d="M0,36 C360,82 780,8 1120,52 C1280,72 1380,44 1440,32 L1440,80 L0,80 Z" />
        </svg>

        <!-- Glowing Champagne-Gold Twisting Musical Notation Ribbon Clear Above Countdown Title -->
        <div class="pointer-events-none absolute top-9 sm:top-12 inset-x-0 z-0">
            <MusicalNotationRibbon variant="crescendo" tone="ivory" :opacity="0.54" />
        </div>

        <div class="relative z-10 max-w-4xl mx-auto text-center">
            <p class="font-card text-[10.5px] sm:text-xs uppercase tracking-[0.36em] font-medium text-[#e3c37b]">
                {{ t('countdown', 'eyebrow') }}
            </p>
            <h2 class="mt-2.5 font-editorial text-3xl sm:text-5xl font-normal text-white tracking-wide drop-shadow">
                {{ t('countdown', 'heading') }}
            </h2>

            <!-- Frosted Twilight-Glass Spotlight Countdown Plinths (Single Crisp 4-Column Row on Mobile & Desktop) -->
            <div class="mt-8 sm:mt-12 grid grid-cols-4 gap-2 sm:gap-6">
                <div
                    v-for="u in units"
                    :key="u.key"
                    class="py-4 px-1.5 sm:py-8 sm:px-4 rounded-xl sm:rounded-2xl bg-white/[0.08] backdrop-blur-md border border-[#e3c37b]/35 shadow-[0_18px_45px_rgba(0,0,0,0.3)] flex flex-col items-center hover:bg-white/[0.12] hover:border-[#e3c37b]/65 transition-all duration-300"
                >
                    <span class="font-serif font-light text-3xl sm:text-6xl md:text-7xl text-[#f7e7c0] leading-none tabular-nums drop-shadow">
                        {{ String(timeLeft[u.key]).padStart(2, '0') }}
                    </span>
                    <span class="w-4 sm:w-6 h-px bg-[#e3c37b]/50 my-2 sm:my-3"></span>
                    <span class="font-card text-[8.5px] sm:text-[11px] tracking-[0.12em] sm:tracking-[0.26em] font-medium text-[#d5deea] uppercase">
                        {{ t('countdown', u.key) }}
                    </span>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import MusicalNotationRibbon from '@/Components/Invitation/MusicalNotationRibbon.vue';
import { useLanguage } from '@/composables/useLanguage';

const { t } = useLanguage();

const props = defineProps({
    concertDate: {
        type: String,
        default: '2026-12-27 14:00:00',
    },
});

const units = [
    { key: 'days' },
    { key: 'hours' },
    { key: 'minutes' },
    { key: 'seconds' },
];

const timeLeft = ref({ days: 0, hours: 0, minutes: 0, seconds: 0 });
let timer = null;

const calculateTime = () => {
    try {
        const target = new Date((props.concertDate || '2026-12-27 14:00:00').replace(/-/g, '/')).getTime();
        const diff = target - Date.now();
        if (isNaN(diff) || diff <= 0) {
            timeLeft.value = { days: 0, hours: 0, minutes: 0, seconds: 0 };
            return;
        }
        timeLeft.value = {
            days: Math.floor(diff / (1000 * 60 * 60 * 24)),
            hours: Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)),
            minutes: Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60)),
            seconds: Math.floor((diff % (1000 * 60)) / 1000),
        };
    } catch {
        timeLeft.value = { days: 0, hours: 0, minutes: 0, seconds: 0 };
    }
};

onMounted(() => {
    calculateTime();
    timer = setInterval(calculateTime, 1000);
});

onUnmounted(() => {
    if (timer) clearInterval(timer);
});
</script>

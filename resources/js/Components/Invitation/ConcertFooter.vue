<template>
    <footer
        class="relative overflow-hidden bg-cover bg-center text-[#faf8f3] pt-32 pb-32 sm:pt-44 sm:pb-36 px-4 sm:px-10 text-center"
        style="background-image: url('/images/concert/chapters/chapter_indigo_violet.jpg');"
    >
        <!-- Top Organic Watercolor Wave Transition -->
        <svg class="pointer-events-none absolute -top-px inset-x-0 w-full h-10 sm:h-14 text-[#f8f4ec] rotate-180" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
            <path d="M0,42 C320,84 620,6 960,44 C1180,68 1340,36 1440,24 L1440,80 L0,80 Z" />
        </svg>

        <!-- Glowing Gold Engraved Musical Notation Ribbon Clear Above Finale Text -->
        <div class="pointer-events-none absolute top-9 sm:top-12 inset-x-0 z-0">
            <MusicalNotationRibbon variant="crescendo" tone="ivory" :opacity="0.54" />
        </div>

        <div class="relative z-10 max-w-2xl mx-auto">
            <p class="font-card text-[10px] uppercase tracking-[0.38em] text-[#e3c37b] font-semibold">
                {{ t('footer', 'saveTheDate') }}
            </p>

            <p class="mt-4 font-serif font-light text-4xl sm:text-6xl tracking-[0.22em] text-white drop-shadow">
                {{ parsedDate.day }} · {{ parsedDate.monthNum }} · {{ parsedDate.year }}
            </p>

            <div class="w-16 h-px bg-gradient-to-r from-transparent via-[#e3c37b] to-transparent mx-auto my-6"></div>

            <h3 class="font-editorial text-2xl sm:text-4xl tracking-[0.12em] uppercase text-white">
                {{ isSinhala ? concertTitleSi : concertTitle }}
            </h3>

            <p class="mt-2.5 font-serif italic text-lg sm:text-xl text-[#e2d6be]">
                “{{ isSinhala ? concertTaglineSi : concertTagline }}”
            </p>

            <p class="mt-5 font-card text-[11px] uppercase tracking-[0.28em] text-[#88c4be] font-semibold">
                {{ isSinhala ? 'හෝල් ඩි ගෝල් · ගාල්ල' : `${venueName} · Galle, Sri Lanka` }}
            </p>

            <p class="mt-8 font-serif italic text-sm text-[#c7d1df]">
                {{ t('footer', 'presentedBy') }} {{ isSinhala ? academyNameSi : academyName }}
            </p>
        </div>
    </footer>
</template>

<script setup>
import { computed } from 'vue';
import MusicalNotationRibbon from '@/Components/Invitation/MusicalNotationRibbon.vue';
import { useLanguage, parseDateParts } from '@/composables/useLanguage';

const { t, isSinhala } = useLanguage();

const props = defineProps({
    academyName: { type: String, default: 'Harmonious Academy of Music, Dance & Art' },
    academyNameSi: { type: String, default: 'හාමෝනියස් සංගීත, නර්තන හා කලා ඇකඩමිය' },
    concertTitle: { type: String, default: 'HARMONIC GRACE 2026' },
    concertTitleSi: { type: String, default: 'හාමෝනික් ග්‍රේස් 2026' },
    concertTagline: { type: String, default: 'Artistry in every note & gesture' },
    concertTaglineSi: { type: String, default: 'සෑම ස්වරයකම සහ චලනයකම කලාත්මක බව' },
    concertDate: { type: String, default: '2026-12-27 14:00:00' },
    venueName: { type: String, default: 'Hall De Galle' },
});

const parsedDate = computed(() => parseDateParts(props.concertDate));
</script>

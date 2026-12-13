<template>
    <section id="invitation" class="relative overflow-hidden bg-[#faf6ee] pt-28 pb-16 sm:pt-36 sm:pb-24 px-4 sm:px-10 scroll-mt-10">
        <!-- Sweeping Bass-Clef Engraved Musical Notation Ribbon Above Section Content -->
        <div class="pointer-events-none absolute top-1 sm:top-3 inset-x-0 z-0">
            <MusicalNotationRibbon variant="bass" tone="ink" :opacity="0.42" direction="right" />
        </div>

        <div class="relative z-10 max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <!-- Left Theatrical Column: Personalized Formal Dedication -->
            <div class="lg:col-span-7 text-center lg:text-left">
                <p class="font-card text-[10.5px] sm:text-xs uppercase tracking-[0.34em] font-semibold text-[#4e8a88]">
                    {{ t('hero', 'cordiallyInvites') }}
                </p>

                <h2 class="mt-2.5 font-serif italic text-[2rem] sm:text-5xl md:text-6xl font-medium text-[#121e31] leading-[1.12] break-words">
                    {{ displayGuestName }}
                </h2>

                <div v-if="guestCategory" class="mt-4 flex flex-wrap items-center justify-center lg:justify-start gap-2.5">
                    <span
                        class="px-3.5 py-1 rounded-full bg-[#1d3557]/10 text-[#1d3557] font-card text-[10px] uppercase tracking-[0.22em] font-semibold"
                    >
                        {{ guestCategory }}
                    </span>
                </div>

                <div class="w-16 h-px bg-gradient-to-r from-[#b8924a] to-transparent mx-auto lg:mx-0 my-7"></div>

                <p class="font-serif text-lg sm:text-xl text-[#38332c] leading-[1.8]">
                    {{ aboutConcert }}
                </p>
            </div>

            <!-- Right Theatrical Column: 3 Interactive Musical Discipline Spotlight Cards -->
            <div class="lg:col-span-5 space-y-4">
                <p class="font-card text-[10px] uppercase tracking-[0.28em] text-[#8a7043] font-semibold text-center lg:text-left">
                    Three Pillars of Artistry — Tap to Hear
                </p>

                <button
                    v-for="pillar in pillars"
                    :key="pillar.id"
                    type="button"
                    @click="soundPillar(pillar)"
                    class="w-full text-left p-4 sm:p-5 rounded-2xl border backdrop-blur-sm transition-all duration-300 flex items-center justify-between gap-3.5 cursor-pointer group active:scale-[0.99] sm:hover:-translate-y-0.5 hover:shadow-[0_18px_38px_-16px_rgba(20,34,58,0.2)]"
                    :class="activePillar === pillar.id
                        ? 'bg-[#162742] text-white border-[#d4b475]/70 shadow-lg'
                        : 'bg-white/80 hover:bg-white text-[#121e31] border-[#d4b475]/45'"
                >
                    <div class="flex items-center gap-4">
                        <div
                            class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 transition-colors"
                            :style="{
                                backgroundColor: activePillar === pillar.id ? 'rgba(212,180,117,0.2)' : pillar.tintBg,
                                color: activePillar === pillar.id ? '#e8d5a8' : pillar.tintFg,
                            }"
                        >
                            <svg v-if="pillar.id === 'music'" class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z" />
                            </svg>
                            <svg v-else-if="pillar.id === 'dance'" class="w-5 h-5 fill-none stroke-current" viewBox="0 0 24 24" stroke-width="1.8">
                                <path d="M12 2l2.4 7.2L22 12l-7.6 2.8L12 22l-2.4-7.2L2 12l7.6-2.8L12 2z" />
                            </svg>
                            <svg v-else class="w-5 h-5 fill-none stroke-current" viewBox="0 0 24 24" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M8 15c1.5-3 6.5-3 8 0M9 9.5h.01M15 9.5h.01" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-editorial text-xl font-normal tracking-wide">
                                {{ pillar.title }}
                            </h3>
                            <p
                                class="font-serif italic text-sm mt-0.5"
                                :class="activePillar === pillar.id ? 'text-[#d8ccb5]' : 'text-[#5b5246]'"
                            >
                                {{ pillar.subtitle }}
                            </p>
                        </div>
                    </div>

                    <div class="shrink-0">
                        <span v-if="activePillar === pillar.id" class="inline-flex items-end gap-0.5 h-3.5">
                            <span class="w-0.5 bg-[#e8d5a8] eq-1"></span>
                            <span class="w-0.5 bg-[#e8d5a8] eq-2"></span>
                            <span class="w-0.5 bg-[#e8d5a8] eq-3"></span>
                        </span>
                        <span v-else class="font-card text-[10px] uppercase tracking-[0.2em] text-[#8a7043] group-hover:text-[#162742]">
                            ♪
                        </span>
                    </div>
                </button>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, computed } from 'vue';
import MusicalNotationRibbon from '@/Components/Invitation/MusicalNotationRibbon.vue';
import { playActMotif } from '@/Utils/concertSynth';
import { useLanguage } from '@/composables/useLanguage';

const { t } = useLanguage();

const props = defineProps({
    guestName: { type: String, default: 'Honored Guest & Family' },
    guestGreeting: { type: String, default: '' },
    guestCategory: { type: String, default: '' },
    aboutConcert: { type: String, default: '' },
});

const activePillar = ref(null);
let timer = null;

const pillars = [
    {
        id: 'music',
        motif: 'music',
        title: 'Music',
        subtitle: 'Piano, violin, vocal harmony & orchestra',
        tintBg: 'rgba(29, 53, 87, 0.11)',
        tintFg: '#1d3557',
    },
    {
        id: 'dance',
        motif: 'dance',
        title: 'Dance',
        subtitle: 'Classical grace & contemporary rhythm',
        tintBg: 'rgba(124, 106, 150, 0.14)',
        tintFg: '#634d82',
    },
    {
        id: 'art',
        motif: 'reception',
        title: 'Artistry',
        subtitle: 'Visual storytelling in every gesture',
        tintBg: 'rgba(78, 138, 136, 0.14)',
        tintFg: '#356d6b',
    },
];

const soundPillar = (p) => {
    playActMotif(p.motif);
    activePillar.value = p.id;
    if (timer) clearTimeout(timer);
    timer = setTimeout(() => {
        activePillar.value = null;
    }, 1150);
};

const displayGuestName = computed(() => props.guestGreeting || props.guestName || 'Honored Guest & Family');
</script>

<style scoped>
.eq-1 { height: 6px; animation: pillarEq 0.55s ease-in-out infinite alternate; }
.eq-2 { height: 12px; animation: pillarEq 0.4s ease-in-out infinite alternate-reverse; }
.eq-3 { height: 8px; animation: pillarEq 0.65s ease-in-out infinite alternate; }
@keyframes pillarEq { from { height: 3px; } to { height: 13px; } }
</style>

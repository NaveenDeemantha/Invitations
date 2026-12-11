<template>
    <div
        v-if="!hasFinished"
        class="fixed inset-0 z-50 overflow-hidden select-none"
        :class="isFadingOut ? 'pointer-events-none' : ''"
    >
        <!-- Left & Right Parting Twilight Watercolor Stage Curtains -->
        <div
            class="absolute inset-y-0 left-0 w-1/2 overflow-hidden transition-transform duration-[1300ms] ease-[cubic-bezier(0.76,0,0.24,1)]"
            :class="isOpening ? '-translate-x-full' : 'translate-x-0'"
        >
            <div
                class="w-[200%] h-full bg-cover bg-center"
                style="background-image: url('/images/concert/chapters/chapter_indigo_violet.jpg');"
            ></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#0b1322]/45 via-transparent to-[#0b1322]/65"></div>
            <div class="absolute inset-y-0 right-0 w-px bg-gradient-to-b from-transparent via-[#d4b475]/70 to-transparent"></div>
        </div>

        <div
            class="absolute inset-y-0 right-0 w-1/2 overflow-hidden transition-transform duration-[1300ms] ease-[cubic-bezier(0.76,0,0.24,1)]"
            :class="isOpening ? 'translate-x-full' : 'translate-x-0'"
        >
            <div
                class="w-[200%] -ml-[100%] h-full bg-cover bg-center"
                style="background-image: url('/images/concert/chapters/chapter_indigo_violet.jpg');"
            ></div>
            <div class="absolute inset-0 bg-gradient-to-l from-[#0b1322]/45 via-transparent to-[#0b1322]/65"></div>
            <div class="absolute inset-y-0 left-0 w-px bg-gradient-to-b from-transparent via-[#d4b475]/70 to-transparent"></div>
        </div>

        <!-- Glowing Golden Twisting Musical Notation Ribbons Framed Cleanly at Top & Bottom Curtain Edges -->
        <div
            class="pointer-events-none absolute top-11 sm:top-3 inset-x-0 z-10 transition-opacity duration-700"
            :class="isOpening ? 'opacity-0' : 'opacity-100'"
        >
            <MusicalNotationRibbon variant="treble" tone="ivory" :opacity="0.55" />
        </div>
        <div
            class="pointer-events-none absolute bottom-1 sm:bottom-3 inset-x-0 z-10 transition-opacity duration-700"
            :class="isOpening ? 'opacity-0' : 'opacity-100'"
        >
            <MusicalNotationRibbon variant="bass" tone="ivory" :opacity="0.48" :flip="true" />
        </div>

        <!-- Discreet Skip Button (Desktop top-right; on mobile placed cleanly below CTA to avoid top-bar crowding) -->
        <button
            v-if="!isOpening"
            type="button"
            @click.stop="partCurtains"
            class="hidden sm:inline-flex fixed top-4 right-28 z-[65] px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-[#f3e5c3] border border-[#e3c37b]/40 text-[10px] font-card uppercase tracking-[0.22em] backdrop-blur-md transition-colors cursor-pointer"
        >
            {{ t('cover', 'skip') }} →
        </button>

        <!-- Center Stage Invitation Crest (Clear of Top & Bottom Notation Ribbons) -->
        <div
            class="relative z-20 w-full h-[100dvh] flex flex-col items-center justify-center px-5 pt-28 pb-24 sm:py-28 text-center transition-all duration-700 overflow-y-auto"
            :class="isOpening ? 'opacity-0 scale-95' : 'opacity-100 scale-100'"
        >
            <div class="max-w-md sm:max-w-xl mx-auto w-full flex flex-col items-center">
                <!-- Academy Name -->
                <p class="font-card text-[9.5px] sm:text-xs uppercase tracking-[0.24em] sm:tracking-[0.34em] text-[#e3c37b] font-medium leading-relaxed px-2">
                    {{ isSinhala ? academyNameSi : academyName }}
                </p>

                <div class="w-14 h-px bg-gradient-to-r from-transparent via-[#e3c37b]/80 to-transparent my-3.5 sm:my-5"></div>

                <!-- Concert Title -->
                <h1 class="font-editorial text-[2.25rem] sm:text-6xl md:text-7xl font-normal text-white tracking-[0.06em] sm:tracking-[0.08em] uppercase leading-[1.08] drop-shadow-[0_6px_28px_rgba(0,0,0,0.45)]">
                    {{ isSinhala ? concertTitleSi : concertTitle }}
                </h1>

                <p class="mt-2.5 sm:mt-3 font-serif italic text-base sm:text-2xl text-[#e6dbc5] font-light">
                    “{{ isSinhala ? concertTaglineSi : concertTagline }}”
                </p>

                <!-- Glowing Frosted Glass Guest Dedication Plaque -->
                <div class="mt-6 sm:mt-10 w-full max-w-sm sm:max-w-md px-5 sm:px-10 py-4 sm:py-5 rounded-2xl bg-white/[0.08] backdrop-blur-md border border-[#e3c37b]/40 shadow-[0_20px_50px_rgba(0,0,0,0.35)]">
                    <p class="font-card text-[9px] sm:text-[9.5px] uppercase tracking-[0.26em] text-[#e3c37b] font-semibold">
                        {{ t('cover', 'cordiallyInvites') }}
                    </p>
                    <h2 class="mt-1 font-serif italic text-xl sm:text-3xl text-white font-medium leading-snug break-words">
                        {{ displayGuestName }}
                    </h2>
                    <p v-if="guestCategory" class="mt-1 font-card text-[9.5px] uppercase tracking-[0.22em] text-[#88c4be]">
                        {{ guestCategory }}
                    </p>
                </div>

                <!-- Interactive Part-Curtains Action -->
                <button
                    type="button"
                    @click="partCurtains"
                    class="mt-6 sm:mt-10 group w-full max-w-[280px] sm:w-auto sm:max-w-none inline-flex items-center justify-center gap-2.5 px-7 sm:px-8 py-3.5 sm:py-4 rounded-full bg-gradient-to-r from-[#d4b475] via-[#ecd399] to-[#c9a358] hover:brightness-105 text-[#111926] font-card text-[11px] sm:text-xs uppercase tracking-[0.2em] sm:tracking-[0.24em] font-bold shadow-[0_14px_38px_rgba(212,180,117,0.35)] transition-all active:scale-95 cursor-pointer"
                >
                    <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24">
                        <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z" />
                    </svg>
                    <span>{{ t('cover', 'openEnvelope') }}</span>
                    <span class="transition-transform group-hover:translate-x-1">→</span>
                </button>

                <p class="mt-3.5 font-card text-[9.5px] sm:text-[10px] uppercase tracking-[0.2em] sm:tracking-[0.26em] text-[#c7d1df]/85">
                    {{ isSinhala ? parsedDate.fullSi : parsedDate.fullEn }} · {{ venueName }}
                </p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue';
import MusicalNotationRibbon from '@/Components/Invitation/MusicalNotationRibbon.vue';
import { playHarpGlissando } from '@/Utils/concertSynth';
import { useLanguage, parseDateParts } from '@/composables/useLanguage';

const { t, isSinhala } = useLanguage();

const props = defineProps({
    guestName: { type: String, default: 'Honored Guest & Family' },
    guestGreeting: { type: String, default: '' },
    guestCategory: { type: String, default: '' },
    academyName: { type: String, default: 'Harmonious Academy of Music, Dance & Art' },
    academyNameSi: { type: String, default: 'හාමෝනියස් සංගීත, නර්තන හා කලා ඇකඩමිය' },
    concertTitle: { type: String, default: 'HARMONIC GRACE 2026' },
    concertTitleSi: { type: String, default: 'හාමෝනික් ග්‍රේස් 2026' },
    concertTagline: { type: String, default: 'Artistry in every note & gesture' },
    concertTaglineSi: { type: String, default: 'සෑම ස්වරයකම සහ චලනයකම කලාත්මක බව' },
    concertDate: { type: String, default: '2026-12-27 14:00:00' },
    venueName: { type: String, default: 'Hall De Galle' },
});

const emit = defineEmits(['opened']);

const isOpening = ref(false);
const isFadingOut = ref(false);
const hasFinished = ref(false);
let timers = [];

const parsedDate = computed(() => parseDateParts(props.concertDate));

const displayGuestName = computed(() => {
    if (isSinhala.value && (!props.guestName || props.guestName === 'Honored Guest & Family')) {
        return 'ගෞරවනීය ආරාධිත අමුත්තන් සහ පවුලේ සැම';
    }
    return props.guestGreeting || props.guestName || 'Honored Guest & Family';
});

const partCurtains = () => {
    if (isOpening.value) return;
    isOpening.value = true;
    playHarpGlissando();
    emit('opened');

    timers.push(setTimeout(() => {
        isFadingOut.value = true;
    }, 900));

    timers.push(setTimeout(() => {
        hasFinished.value = true;
    }, 1350));
};

onMounted(() => {
    if (typeof window !== 'undefined' && !hasFinished.value) {
        document.body.style.overflow = 'hidden';
    }
});

watch(hasFinished, (done) => {
    if (done && typeof window !== 'undefined') {
        document.body.style.overflow = '';
        window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
    }
});

onBeforeUnmount(() => {
    timers.forEach((id) => clearTimeout(id));
    if (typeof window !== 'undefined') {
        document.body.style.overflow = '';
    }
});
</script>

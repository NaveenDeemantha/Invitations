<template>
    <section
        id="program"
        class="relative overflow-hidden pt-28 pb-28 sm:pt-40 sm:pb-40 px-4 sm:px-10 bg-cover bg-center scroll-mt-10"
        style="background-image: url('/images/concert/chapters/chapter_teal_gold.jpg');"
    >
        <!-- Soft luminous paper veil for effortless readability -->
        <div
            class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 75% 70% at 50% 50%, rgba(250,246,238,0.72) 0%, rgba(250,246,238,0.28) 72%, rgba(250,246,238,0.12) 100%);"
            aria-hidden="true"
        ></div>

        <!-- Sweeping Engraved Musical Notation Ribbons Framed Clear at Top & Bottom Margins -->
        <div class="pointer-events-none absolute top-1 sm:top-3 inset-x-0 z-0">
            <MusicalNotationRibbon variant="treble" tone="ink" :opacity="0.48" :flip="true" />
        </div>
        <div class="pointer-events-none absolute bottom-1 sm:bottom-3 inset-x-0 z-0">
            <MusicalNotationRibbon variant="bass" tone="gold" :opacity="0.54" />
        </div>

        <div class="relative z-10 max-w-5xl mx-auto">
            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="font-card text-[10.5px] sm:text-xs uppercase tracking-[0.34em] font-semibold text-[#3c7674]">
                    {{ t('program', 'eyebrow') }}
                </p>
                <h2 class="mt-2 font-editorial text-3xl sm:text-5xl font-normal text-[#121e31] tracking-wide">
                    {{ t('program', 'heading') }}
                </h2>
                <div class="w-16 h-px bg-[#b8924a]/75 mx-auto my-5"></div>
                <p class="font-serif italic text-lg text-[#453d34] leading-relaxed">
                    {{ t('program', 'subtitle') }}
                </p>
            </div>

            <!-- Interactive Movement Selector Ribbon (Balanced 2x2 Grid on Mobile, Inline Pill Row on Desktop) -->
            <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center justify-center gap-2 sm:gap-3 mb-6 sm:mb-8">
                <button
                    v-for="(event, idx) in programItems"
                    :key="'tab-' + idx"
                    type="button"
                    @click="selectAct(event, idx)"
                    class="px-3 sm:px-4 py-2.5 sm:py-2 rounded-xl sm:rounded-full font-card text-[9.5px] sm:text-[10.5px] uppercase tracking-[0.1em] sm:tracking-[0.18em] font-semibold transition-all cursor-pointer border truncate text-center active:scale-95"
                    :class="selectedIndex === idx
                        ? 'bg-[#162742] text-[#faf6ee] border-[#162742] shadow-md'
                        : 'bg-white/80 hover:bg-white text-[#162742] border-[#c4a462]/50 backdrop-blur-sm'"
                >
                    {{ romanNumeral(idx) }} · {{ event.tag || `Act ${idx + 1}` }}
                </button>
            </div>

            <!-- Spotlight Featured Movement Stage Card -->
            <div
                v-if="activeEvent"
                class="mb-0 sm:mb-8 p-5 sm:p-10 rounded-2xl sm:rounded-3xl bg-white/85 backdrop-blur-md border border-[#c4a462]/55 shadow-[0_24px_60px_-24px_rgba(20,34,58,0.24)] grid grid-cols-1 md:grid-cols-[1fr_auto] gap-5 sm:gap-6 items-center"
            >
                <div class="text-left">
                    <div class="flex flex-wrap items-center gap-3 mb-2">
                        <span class="font-serif italic text-3xl text-[#9e7e43] leading-none">{{ romanNumeral(selectedIndex) }}</span>
                        <span class="font-card text-xs uppercase tracking-[0.2em] font-bold text-[#162742]">
                            {{ isSinhala ? formatTimeSinhala(activeEvent.time) : activeEvent.time }}
                        </span>
                        <span class="text-[#c4a462]">·</span>
                        <span class="font-serif italic text-sm text-[#4e8a88] font-medium">
                            {{ getTempoMarking(activeEvent, selectedIndex) }}
                        </span>
                    </div>

                    <h3 class="font-editorial text-2xl sm:text-4xl font-normal text-[#101c2f] leading-tight">
                        {{ activeEvent.name }}
                    </h3>

                    <p v-if="activeEvent.dress_code" class="font-serif italic text-lg text-[#564c40] mt-2">
                        {{ activeEvent.dress_code }}
                    </p>

                    <p class="font-serif text-base text-[#3b342c] mt-3 leading-relaxed max-w-2xl">
                        {{ getStageNote(activeEvent, selectedIndex) }}
                    </p>

                    <p class="mt-4 font-card text-[10.5px] uppercase tracking-[0.22em] text-[#7a633b] font-semibold">
                        {{ activeEvent.venue }} · {{ activeEvent.date || '27th December 2026' }}
                    </p>
                </div>

                <!-- Interactive Musical Motif Player Button -->
                <div class="flex flex-row md:flex-col items-center gap-3 shrink-0">
                    <button
                        type="button"
                        @click="previewMotif(activeEvent, selectedIndex)"
                        class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-gradient-to-br from-[#162742] to-[#264663] text-[#f2d99b] border-2 border-[#d4b475]/80 shadow-xl flex items-center justify-center transition-transform hover:scale-105 active:scale-95 cursor-pointer"
                        :title="`Listen to ${activeEvent.name} musical motif`"
                    >
                        <span v-if="playingIndex === selectedIndex" class="inline-flex items-end gap-1 h-6">
                            <span class="w-1 bg-[#f2d99b] eq-bar-1"></span>
                            <span class="w-1 bg-[#f2d99b] eq-bar-2"></span>
                            <span class="w-1 bg-[#f2d99b] eq-bar-3"></span>
                        </span>
                        <svg v-else class="w-7 h-7 fill-current translate-x-0.5" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z" />
                        </svg>
                    </button>
                    <span class="font-card text-[9.5px] uppercase tracking-[0.22em] text-[#162742] font-semibold">
                        {{ playingIndex === selectedIndex ? (isSinhala ? 'වාදනය වේ' : 'Sounding Motif') : (isSinhala ? 'නාදය අසන්න' : 'Hear Motif') }}
                    </span>
                </div>
            </div>

            <!-- All 4 Movements Overview Grid (Tablet/Desktop; Mobile uses crisp 2x2 selector above to avoid clutter) -->
            <div class="hidden sm:grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <button
                    v-for="(event, idx) in programItems"
                    :key="'card-' + idx"
                    type="button"
                    @click="selectAct(event, idx)"
                    class="text-left p-5 rounded-2xl border backdrop-blur-sm transition-all duration-300 flex flex-col justify-between cursor-pointer"
                    :class="selectedIndex === idx
                        ? 'bg-[#162742] text-white border-[#d4b475]/75 shadow-lg -translate-y-1'
                        : 'bg-white/75 hover:bg-white/95 text-[#121e31] border-[#c4a462]/45 hover:-translate-y-0.5'"
                >
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-serif italic text-xl" :class="selectedIndex === idx ? 'text-[#e3c37b]' : 'text-[#9e7e43]'">
                                {{ romanNumeral(idx) }}
                            </span>
                            <span class="font-card text-[10px] uppercase tracking-[0.16em] font-semibold" :class="selectedIndex === idx ? 'text-[#88c4be]' : 'text-[#4e8a88]'">
                                {{ isSinhala ? formatTimeSinhala(event.time) : event.time }}
                            </span>
                        </div>
                        <h4 class="font-editorial text-base font-normal leading-snug">
                            {{ event.name }}
                        </h4>
                    </div>
                    <p class="mt-3 font-serif italic text-xs truncate" :class="selectedIndex === idx ? 'text-[#d8ccb5]' : 'text-[#6a6054]'">
                        {{ event.venue }}
                    </p>
                </button>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, computed } from 'vue';
import MusicalNotationRibbon from '@/Components/Invitation/MusicalNotationRibbon.vue';
import { playActMotif } from '@/Utils/concertSynth';
import { useLanguage, formatTimeSinhala } from '@/composables/useLanguage';

const { t, isSinhala } = useLanguage();

const props = defineProps({
    events: {
        type: Array,
        default: () => [],
    },
});

const selectedIndex = ref(1);
const playingIndex = ref(null);
let playTimer = null;

const numerals = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII'];
const romanNumeral = (idx) => numerals[idx] || String(idx + 1);

const programItems = computed(() => {
    if (props.events && props.events.length > 0) {
        return props.events;
    }
    return [
        {
            name: 'Doors Open & Guest Reception',
            date: '27th December 2026',
            time: '1:30 PM',
            venue: 'Hall De Galle Foyer',
            dress_code: 'Smart Formal / Cultural Attire',
            tag: 'Arrival',
            icon: 'reception',
        },
        {
            name: 'Opening Overture & Musical Recital',
            date: '27th December 2026',
            time: '2:00 PM',
            venue: 'Main Auditorium',
            dress_code: 'Piano, Violin, Vocal & Classical Ensembles',
            tag: 'Act I · Music',
            icon: 'music',
        },
        {
            name: 'Rhythm & Gesture: Dance Showcase',
            date: '27th December 2026',
            time: '3:30 PM',
            venue: 'Main Auditorium',
            dress_code: 'Traditional & Contemporary Choreography',
            tag: 'Act II · Dance',
            icon: 'dance',
        },
        {
            name: 'Grand Finale & Appreciation',
            date: '27th December 2026',
            time: '5:00 PM',
            venue: 'Main Auditorium',
            dress_code: 'Academy Orchestra, Choir & Curtain Call',
            tag: 'Finale',
            icon: 'finale',
        },
    ];
});

const activeEvent = computed(() => programItems.value[selectedIndex.value] || programItems.value[0]);

const resolveMotifStyle = (event, idx) => {
    if (event?.icon) return event.icon;
    const lower = (event?.name || '').toLowerCase();
    if (lower.includes('dance') || lower.includes('gesture')) return 'dance';
    if (lower.includes('finale') || lower.includes('orchestra')) return 'finale';
    if (lower.includes('door') || lower.includes('reception')) return 'reception';
    return ['reception', 'music', 'dance', 'finale'][idx % 4];
};

const getTempoMarking = (event, idx) => {
    const style = resolveMotifStyle(event, idx);
    return {
        reception: 'Andante Sostenuto',
        music: 'Moderato Espressivo',
        dance: 'Allegro Grazioso',
        finale: 'Maestoso con Spirito',
    }[style] || 'Espressivo';
};

const getStageNote = (event, idx) => {
    const style = resolveMotifStyle(event, idx);
    return {
        reception: 'Guests are welcomed in the Hall De Galle foyer with chamber ambiance and printed keepsake programmes before auditorium seating.',
        music: 'Featured soloists and chamber ensembles perform classical repertoire across piano, violin, vocal harmony, and acoustic accompaniment.',
        dance: 'Expressive traditional and contemporary choreography uniting rhythm, storytelling, and graceful stage movement.',
        finale: 'The academy orchestra, choir, and performing artists unite on stage for the closing Harmonic Grace finale and curtain call.',
    }[style] || '';
};

const previewMotif = (event, idx) => {
    playActMotif(resolveMotifStyle(event, idx));
    playingIndex.value = idx;
    if (playTimer) clearTimeout(playTimer);
    playTimer = setTimeout(() => {
        playingIndex.value = null;
    }, 1150);
};

const selectAct = (event, idx) => {
    selectedIndex.value = idx;
    previewMotif(event, idx);
};
</script>

<style scoped>
.eq-bar-1 { height: 10px; animation: eqPulse 0.55s ease-in-out infinite alternate; }
.eq-bar-2 { height: 22px; animation: eqPulse 0.42s ease-in-out infinite alternate-reverse; }
.eq-bar-3 { height: 14px; animation: eqPulse 0.62s ease-in-out infinite alternate; }
@keyframes eqPulse { from { height: 5px; } to { height: 24px; } }
</style>

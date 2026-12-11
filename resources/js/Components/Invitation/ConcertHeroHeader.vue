<template>
    <section
        id="hero"
        class="relative min-h-[100svh] w-full flex flex-col justify-center overflow-hidden bg-cover bg-center pt-32 sm:pt-40 pb-28 sm:pb-36 px-4 sm:px-8"
        style="background-image: url('/images/concert/chapters/hero_watercolor_stage.jpg');"
    >
        <!-- Soft Luminous Center Veil so Typography Reads Effortlessly Over Lush Watercolor Edges -->
        <div
            class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 68% 66% at 50% 48%, rgba(250,246,238,0.72) 0%, rgba(250,246,238,0.22) 68%, rgba(20,34,58,0.08) 100%);"
            aria-hidden="true"
        ></div>

        <!-- Sweeping Engraved Musical Notation Ribbons Framed Cleanly Above Title & Below Piano -->
        <div class="pointer-events-none absolute top-11 sm:top-3 inset-x-0 z-0">
            <MusicalNotationRibbon variant="treble" tone="ink" :opacity="0.62" />
        </div>
        <div class="pointer-events-none absolute bottom-6 sm:bottom-8 inset-x-0 z-0">
            <MusicalNotationRibbon variant="crescendo" tone="gold" :opacity="0.55" :flip="true" />
        </div>

        <!-- Theatrical Center Stage Content -->
        <div class="relative z-10 max-w-5xl mx-auto w-full text-center flex flex-col items-center">
            <!-- Academy Name -->
            <p class="font-card text-[9.5px] sm:text-xs uppercase tracking-[0.22em] sm:tracking-[0.34em] font-semibold text-[#1d3557] leading-relaxed max-w-xs sm:max-w-none drop-shadow-[0_1px_1px_rgba(255,255,255,0.85)]">
                {{ isSinhala ? academyNameSi : academyName }}
            </p>

            <!-- Fine Watercolor Gold Divider -->
            <div class="my-3 sm:my-4 flex items-center justify-center gap-3">
                <span class="w-10 sm:w-16 h-px bg-gradient-to-r from-transparent to-[#9e7e43]"></span>
                <svg class="w-3.5 h-3.5 text-[#9e7e43] fill-current" viewBox="0 0 24 24">
                    <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z" />
                </svg>
                <span class="w-10 sm:w-16 h-px bg-gradient-to-l from-transparent to-[#9e7e43]"></span>
            </div>

            <!-- Monumental Concert Title -->
            <h1 class="font-editorial font-normal text-[#101c2f] leading-[1.04] drop-shadow-[0_2px_18px_rgba(255,255,255,0.75)]">
                <template v-if="isSinhala">
                    <span class="block text-3xl sm:text-6xl md:text-7xl font-semibold">{{ concertTitleSi }}</span>
                </template>
                <template v-else>
                    <span class="block text-[2.45rem] sm:text-7xl md:text-[5.8rem] uppercase tracking-[0.05em] sm:tracking-[0.07em]">
                        {{ titleMain }}
                    </span>
                    <span
                        v-if="titleYear"
                        class="block font-serif italic font-normal text-2xl sm:text-5xl md:text-[3.6rem] text-[#8d6b2d] tracking-[0.18em] sm:tracking-[0.2em] mt-0.5 sm:mt-1"
                    >
                        {{ titleYear }}
                    </span>
                </template>
            </h1>

            <!-- Tagline -->
            <p class="mt-3 sm:mt-4 font-serif italic text-lg sm:text-2xl md:text-[1.8rem] text-[#2b3442] font-medium px-2">
                “{{ isSinhala ? concertTaglineSi : concertTagline }}”
            </p>

            <!-- Frosted Watercolor Glass Event Spotlight Bar (Always Crisp 3-Column Row on Mobile & Desktop!) -->
            <div class="mt-6 sm:mt-10 w-full max-w-3xl rounded-2xl bg-white/72 backdrop-blur-md border border-[#c4a462]/45 shadow-[0_18px_45px_-20px_rgba(20,34,58,0.22)] grid grid-cols-3 divide-x divide-[#c4a462]/35">
                <div class="py-3.5 px-2 sm:py-4 sm:px-5 flex flex-col items-center justify-center">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#9e7e43] mb-1 sm:mb-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <rect x="3" y="4.5" width="18" height="16.5" rx="2" />
                        <line x1="16" y1="2.5" x2="16" y2="6.5" /><line x1="8" y1="2.5" x2="8" y2="6.5" />
                        <line x1="3" y1="9.5" x2="21" y2="9.5" />
                    </svg>
                    <span class="font-card text-[10px] sm:text-sm font-bold tracking-[0.05em] sm:tracking-[0.12em] text-[#121e31] uppercase leading-tight">
                        {{ isSinhala ? parsedDate.cardDateSi : `${parsedDate.dayOrdinalEn} ${parsedDate.monthEn.slice(0,3)} ${parsedDate.year}` }}
                    </span>
                    <span class="font-serif italic text-[11px] sm:text-xs text-[#4e5c6e] mt-0.5">
                        {{ isSinhala ? parsedDate.dayOfWeekSi : properWeekday }}
                    </span>
                </div>

                <div class="py-3.5 px-2 sm:py-4 sm:px-5 flex flex-col items-center justify-center">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#9e7e43] mb-1 sm:mb-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <circle cx="12" cy="12" r="9.5" />
                        <polyline points="12 7 12 12 15.5 14" />
                    </svg>
                    <span class="font-card text-[10px] sm:text-sm font-bold tracking-[0.05em] sm:tracking-[0.12em] text-[#121e31] uppercase leading-tight">
                        {{ isSinhala ? formattedTimeSi : concertTime }}
                    </span>
                    <span class="font-serif italic text-[11px] sm:text-xs text-[#4e5c6e] mt-0.5">
                        {{ isSinhala ? 'දොරටු 1.30 ට' : 'Doors 1.30 P.M.' }}
                    </span>
                </div>

                <a href="#venue" class="py-3.5 px-2 sm:py-4 sm:px-5 flex flex-col items-center justify-center group hover:bg-white/40 transition-colors rounded-r-2xl">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#4e8a88] group-hover:text-[#1d3557] mb-1 sm:mb-1.5 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <path d="M20 10c0 5.5-8 12-8 12s-8-6.5-8-12a8 8 0 1 1 16 0z" />
                        <circle cx="12" cy="10" r="2.8" />
                    </svg>
                    <span class="font-card text-[10px] sm:text-sm font-bold tracking-[0.05em] sm:tracking-[0.12em] text-[#121e31] uppercase leading-tight">
                        {{ isSinhala ? 'හෝල් ඩි ගෝල්' : venueName }}
                    </span>
                    <span class="font-serif italic text-[11px] sm:text-xs text-[#3b7270] mt-0.5 group-hover:underline">
                        {{ isSinhala ? 'ගාල්ල ↓' : 'Galle · Map ↓' }}
                    </span>
                </a>
            </div>

            <!-- Theatrical CTAs (Balanced Side-by-Side on Mobile) -->
            <div class="mt-6 sm:mt-7 w-full max-w-sm sm:max-w-none grid grid-cols-2 sm:flex sm:flex-wrap items-center justify-center gap-2.5 sm:gap-3.5">
                <a
                    href="#rsvp"
                    class="px-3 sm:px-8 py-3 sm:py-3.5 rounded-full bg-[#162742] hover:bg-[#1f365a] text-[#faf6ee] font-card text-[10px] sm:text-[11px] uppercase tracking-[0.14em] sm:tracking-[0.22em] font-semibold shadow-[0_12px_30px_rgba(22,39,66,0.28)] border border-[#d4b475]/45 transition-all active:scale-95 text-center"
                >
                    {{ isSinhala ? 'ආසන වෙන් කරන්න' : 'Reserve Seats' }}
                </a>
                <a
                    href="#program"
                    class="px-3 sm:px-7 py-3 sm:py-3.5 rounded-full bg-white/80 hover:bg-white text-[#162742] font-card text-[10px] sm:text-[11px] uppercase tracking-[0.14em] sm:tracking-[0.22em] font-semibold border border-[#162742]/20 backdrop-blur-sm transition-all active:scale-95 text-center"
                >
                    {{ isSinhala ? 'වැඩසටහන' : 'Programme' }}
                </a>
            </div>

            <!-- Playable Grand Piano Interactive Strip Integrated into the Watercolor Stage -->
            <PlayablePianoStrip />
        </div>

        <!-- Subtle Organic Wave Bottom Transition into Chapter 2 -->
        <svg class="pointer-events-none absolute -bottom-px inset-x-0 w-full h-10 sm:h-14 text-[#faf6ee]" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
            <path d="M0,42 C320,84 620,6 960,44 C1180,68 1340,36 1440,24 L1440,80 L0,80 Z" />
        </svg>
    </section>
</template>

<script setup>
import { computed } from 'vue';
import MusicalNotationRibbon from '@/Components/Invitation/MusicalNotationRibbon.vue';
import PlayablePianoStrip from '@/Components/Invitation/PlayablePianoStrip.vue';
import { useLanguage, parseDateParts, formatTimeSinhala } from '@/composables/useLanguage';

const { isSinhala } = useLanguage();

const props = defineProps({
    academyName: { type: String, default: 'Harmonious Academy of Music, Dance & Art' },
    academyNameSi: { type: String, default: 'හාමෝනියස් සංගීත, නර්තන හා කලා ඇකඩමිය' },
    concertTitle: { type: String, default: 'HARMONIC GRACE 2026' },
    concertTitleSi: { type: String, default: 'හාමෝනික් ග්‍රේස් 2026' },
    concertTagline: { type: String, default: 'Artistry in every note & gesture' },
    concertTaglineSi: { type: String, default: 'සෑම ස්වරයකම සහ චලනයකම කලාත්මක බව' },
    concertDate: { type: String, default: '2026-12-27 14:00:00' },
    concertTime: { type: String, default: '2.00 P.M ONWARDS' },
    venueName: { type: String, default: 'Hall De Galle' },
    venueAddress: { type: String, default: 'Galle, Sri Lanka' },
});

const parsedDate = computed(() => parseDateParts(props.concertDate));
const formattedTimeSi = computed(() => formatTimeSinhala(props.concertTime || '2.00 P.M ONWARDS'));

const titleMain = computed(() => {
    const raw = (props.concertTitle || 'HARMONIC GRACE 2026').trim();
    const m = raw.match(/^(.*?)\s+(\d{4})$/);
    return m ? m[1] : raw;
});

const titleYear = computed(() => {
    const raw = (props.concertTitle || 'HARMONIC GRACE 2026').trim();
    const m = raw.match(/(\d{4})$/);
    return m ? m[1] : '';
});

const properWeekday = computed(() => {
    const w = parsedDate.value.dayOfWeekEn || 'SUNDAY';
    return w.charAt(0) + w.slice(1).toLowerCase();
});
</script>

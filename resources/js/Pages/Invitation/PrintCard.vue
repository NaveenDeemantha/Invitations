<template>
    <Head :title="`Print Concert Invitation — ${settings.concert_title || 'HARMONIC GRACE 2026'}`" />

    <div class="min-h-screen bg-[#f3eee4] text-[#1f242d] font-sans print:bg-white print:p-0">
        <!-- Screen-only Controls Header -->
        <header class="no-print sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-[#e5dac3] px-4 py-3 sm:px-8 shadow-sm">
            <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <Link
                        :href="backUrl"
                        class="p-2 rounded-full hover:bg-stone-100 text-[#1d3557] transition-colors cursor-pointer"
                        title="Back"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </Link>
                    <div>
                        <h1 class="font-serif text-lg sm:text-xl font-bold text-[#1d3557]">
                            Concert Invitation Print Card
                        </h1>
                        <p class="text-xs text-stone-500">
                            Single-Page Watercolor Stationery · {{ settings.concert_title || 'HARMONIC GRACE 2026' }}
                        </p>
                    </div>
                </div>

                <!-- Print Toolbar -->
                <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-xs font-medium">
                    <!-- Format Toggle -->
                    <div class="inline-flex rounded-lg border border-stone-200 bg-stone-50 p-0.5">
                        <button
                            type="button"
                            @click="cardFormat = '5x7'"
                            class="px-3 py-1.5 rounded-md transition-all cursor-pointer"
                            :class="cardFormat === '5x7' ? 'bg-white shadow text-[#1d3557] font-semibold' : 'text-stone-600 hover:text-stone-900'"
                        >
                            5" × 7" (Classic)
                        </button>
                        <button
                            type="button"
                            @click="cardFormat = 'a5'"
                            class="px-3 py-1.5 rounded-md transition-all cursor-pointer"
                            :class="cardFormat === 'a5' ? 'bg-white shadow text-[#1d3557] font-semibold' : 'text-stone-600 hover:text-stone-900'"
                        >
                            A5 Sheet
                        </button>
                    </div>

                    <!-- QR Code Toggle -->
                    <button
                        type="button"
                        @click="showQr = !showQr"
                        class="px-3 py-1.5 rounded-lg border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 cursor-pointer"
                        :class="{ 'border-[#1d3557] text-[#1d3557] font-semibold': showQr }"
                    >
                        QR Code {{ showQr ? 'ON' : 'OFF' }}
                    </button>

                    <!-- Crop Marks Toggle -->
                    <button
                        type="button"
                        @click="showCropMarks = !showCropMarks"
                        class="px-3 py-1.5 rounded-lg border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 cursor-pointer"
                        :class="{ 'border-[#1d3557] text-[#1d3557] font-semibold': showCropMarks }"
                    >
                        Crop Marks {{ showCropMarks ? 'ON' : 'OFF' }}
                    </button>

                    <!-- Primary Print Button -->
                    <button
                        type="button"
                        @click="triggerPrint"
                        class="px-5 py-2 rounded-full bg-[#1d3557] hover:bg-[#13243b] text-[#faf6ee] border border-[#d4b475]/50 font-semibold shadow-md flex items-center gap-2 cursor-pointer transition-all transform hover:scale-105"
                    >
                        <svg class="w-4 h-4 fill-current text-[#e3c37b]" viewBox="0 0 24 24">
                            <path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/>
                        </svg>
                        <span>Print / Save PDF (1 Page)</span>
                    </button>
                </div>
            </div>
        </header>

        <!-- Screen-only Helper Bar -->
        <div class="no-print max-w-4xl mx-auto mt-4 px-4">
            <div class="bg-[#faf6ee] border border-[#d4b475]/60 text-[#1d3557] rounded-xl p-3 text-xs flex flex-wrap items-center justify-between gap-3 shadow-xs">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-[#b8924a] fill-current shrink-0" viewBox="0 0 24 24">
                        <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z" />
                    </svg>
                    <div>
                        <strong>Watercolor Concert Stationery:</strong> Enable <em>Background Graphics</em> in your browser print dialog to preserve the watercolor washes &amp; musical staves.
                    </div>
                </div>

                <!-- Live Guest Name Input -->
                <div class="flex items-center gap-2">
                    <label for="customGuest" class="font-semibold text-[#1d3557]">Invitee Line:</label>
                    <input
                        id="customGuest"
                        v-model="guestInput"
                        type="text"
                        placeholder="Leave blank for dotted line"
                        class="px-2.5 py-1 text-xs border border-[#d4b475]/70 rounded-md focus:ring-1 focus:ring-[#1d3557] focus:border-[#1d3557] bg-white w-52"
                    />
                </div>
            </div>
        </div>

        <!-- Master Printable Card Container (STRICTLY ONE PAGE) -->
        <main class="py-8 px-4 flex items-center justify-center print:p-0 print:m-0 print:block">
            <section
                class="card-wrapper"
                :class="[
                    cardFormat === '5x7' ? 'card-5x7' : 'card-a5',
                    { 'with-crop-marks': showCropMarks }
                ]"
            >
                <!-- Trimming Crop Marks -->
                <div v-if="showCropMarks" class="crop-mark top-left"></div>
                <div v-if="showCropMarks" class="crop-mark top-right"></div>
                <div v-if="showCropMarks" class="crop-mark bottom-left"></div>
                <div v-if="showCropMarks" class="crop-mark bottom-right"></div>

                <!-- Card Face: Original Illustrated Watercolor & Vector Musical Stationery -->
                <div class="card-face relative overflow-hidden shadow-2xl print:shadow-none bg-[#faf6ee]">
                    <ConcertWatercolorArtwork />
                    <div class="relative z-10 w-full h-full flex flex-col justify-between px-8 py-6 text-center text-[#1c222b]">
                        <!-- Top Musical Staff Clearance -->
                        <div class="h-[16%] shrink-0"></div>

                        <!-- Inner Typography Block (Mirrors Attached Sample Card) -->
                        <div class="flex-1 flex flex-col items-center justify-between py-1 max-w-[88%] mx-auto w-full">
                            <!-- 1. Academy Name & Cordially Invites -->
                            <div class="space-y-1.5">
                                <p class="font-card text-[11.5px] sm:text-[13px] tracking-[0.14em] uppercase font-medium text-[#1c222b] leading-snug">
                                    <span class="block">{{ academyLineOne }}</span>
                                    <span v-if="academyLineTwo" class="block">{{ academyLineTwo }}</span>
                                </p>
                                <p class="font-card text-[10.5px] sm:text-[11.5px] tracking-[0.18em] uppercase font-medium text-[#222933] pt-0.5">
                                    CORDIALLY INVITES
                                </p>
                            </div>

                            <!-- 2. Guest Line (Dotted or Filled) -->
                            <div class="w-full max-w-[94%] mx-auto py-1">
                                <p
                                    v-if="guestInput.trim()"
                                    class="font-serif text-[16px] sm:text-[18px] font-bold text-[#1d3557] tracking-wide leading-tight mb-0.5"
                                >
                                    {{ guestInput.trim() }}
                                </p>
                                <div class="w-full border-b-2 border-dotted border-[#2d333d]/80" :class="guestInput.trim() ? 'mt-0.5' : 'mt-4'"></div>
                            </div>

                            <!-- 3. Concert Title, Tagline & Date -->
                            <div class="space-y-1.5">
                                <h2 class="font-card text-[23px] sm:text-[26px] font-medium tracking-[0.06em] text-[#141920] uppercase leading-tight">
                                    {{ settings.concert_title || 'HARMONIC GRACE 2026' }}
                                </h2>
                                <p class="font-serif italic text-[16px] sm:text-[18px] text-[#1f242d] font-medium leading-snug">
                                    “{{ settings.concert_tagline || 'Artistry in every note & gesture' }}”
                                </p>
                                <p class="font-card text-[13.5px] sm:text-[15px] tracking-[0.09em] font-medium text-[#1b212a] uppercase pt-1">
                                    {{ dateParts.cardDateEn }}
                                </p>
                            </div>

                            <!-- 4. 3-Column Icon Row -->
                            <div class="grid grid-cols-3 gap-2 w-full max-w-[95%] mx-auto pt-2 pb-1 items-start">
                                <!-- Date -->
                                <div class="flex flex-col items-center">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7 text-[#9e845c] mb-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="4.5" width="18" height="16.5" rx="2" />
                                        <line x1="16" y1="2.5" x2="16" y2="6.5" />
                                        <line x1="8" y1="2.5" x2="8" y2="6.5" />
                                        <line x1="3" y1="9.5" x2="21" y2="9.5" />
                                        <rect x="7" y="12.5" width="2" height="2" fill="currentColor" stroke="none" />
                                        <rect x="11" y="12.5" width="2" height="2" fill="currentColor" stroke="none" />
                                        <rect x="15" y="12.5" width="2" height="2" fill="currentColor" stroke="none" />
                                    </svg>
                                    <p class="font-card text-[9.5px] sm:text-[10.5px] leading-snug tracking-[0.06em] font-medium text-[#1b212a] uppercase">
                                        {{ dateParts.dayOrdinalEn }}<br />{{ dateParts.monthEn }}<br />{{ dateParts.year }}
                                    </p>
                                </div>

                                <!-- Time -->
                                <div class="flex flex-col items-center">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7 text-[#9e845c] mb-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9.5" />
                                        <polyline points="12 7.5 12 12 15.2 13.8" />
                                    </svg>
                                    <p class="font-card text-[9.5px] sm:text-[10.5px] leading-snug tracking-[0.06em] font-medium text-[#1b212a] uppercase">
                                        <span class="block">{{ timeLineOne }}</span>
                                        <span v-if="timeLineTwo" class="block">{{ timeLineTwo }}</span>
                                    </p>
                                </div>

                                <!-- Venue -->
                                <div class="flex flex-col items-center">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7 text-[#9e845c] mb-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 10c0 5.5-8 12-8 12s-8-6.5-8-12a8 8 0 1 1 16 0z" />
                                        <circle cx="12" cy="10" r="2.8" />
                                    </svg>
                                    <p class="font-card text-[9.5px] sm:text-[10.5px] leading-snug tracking-[0.06em] font-medium text-[#1b212a] uppercase">
                                        <span class="block">{{ venueLineOne }}</span>
                                        <span v-if="venueLineTwo" class="block">{{ venueLineTwo }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Watercolor Staff Clearance + Optional Corner QR -->
                        <div class="h-[11.5%] shrink-0 relative flex items-end justify-end">
                            <div
                                v-if="showQr && qrData"
                                class="absolute -top-3 right-0 flex flex-col items-center bg-white/90 p-1 rounded-md border border-[#d4b475]/70 shadow-xs"
                            >
                                <div class="w-10 h-10">
                                    <svg :viewBox="`0 0 ${qrData.size} ${qrData.size}`" class="w-full h-full" shape-rendering="crispEdges">
                                        <path :d="qrData.path" fill="#1d3557" />
                                    </svg>
                                </div>
                                <span class="text-[6.5px] font-card uppercase tracking-wider text-[#1d3557] font-semibold mt-0.5">Scan RSVP</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import ConcertWatercolorArtwork from '@/Components/Invitation/ConcertWatercolorArtwork.vue';
import { generateQrSvgPath } from '@/Utils/qrcode.js';
import { parseDateParts } from '@/composables/useLanguage';

const props = defineProps({
    settings: { type: Object, required: true },
    guest: { type: Object, default: null },
    invitationUrl: { type: String, default: '' },
    backUrl: { type: String, default: '/preview' },
});

const dateParts = computed(() => parseDateParts(props.settings?.concert_date));

const academyLineOne = computed(() => {
    const raw = (props.settings?.academy_name || 'Harmonious Academy of Music, Dance & Art').trim();
    const idx = raw.toLowerCase().indexOf(' of ');
    return idx > 0 ? raw.slice(0, idx) : raw;
});
const academyLineTwo = computed(() => {
    const raw = (props.settings?.academy_name || 'Harmonious Academy of Music, Dance & Art').trim();
    const idx = raw.toLowerCase().indexOf(' of ');
    return idx > 0 ? raw.slice(idx + 1) : '';
});

const timeLineOne = computed(() => {
    const raw = (props.settings?.concert_time || '2.00 P.M ONWARDS').trim();
    const match = raw.match(/^(.*?)(\s+ONWARDS)$/i);
    return match ? match[1] : raw;
});
const timeLineTwo = computed(() => {
    const raw = (props.settings?.concert_time || '2.00 P.M ONWARDS').trim();
    const match = raw.match(/^(.*?)(\s+ONWARDS)$/i);
    return match ? match[2].trim() : '';
});

const venueLineOne = computed(() => {
    const words = (props.settings?.venue_name || 'Hall De Galle').trim().split(/\s+/);
    if (words.length >= 3) return words.slice(0, 2).join(' ');
    return words[0] || '';
});
const venueLineTwo = computed(() => {
    const words = (props.settings?.venue_name || 'Hall De Galle').trim().split(/\s+/);
    if (words.length >= 3) return words.slice(2).join(' ');
    if (words.length === 2) return words[1];
    return '';
});

const cardFormat = ref('5x7');
const showQr = ref(true);
const showCropMarks = ref(false);
const guestInput = ref(props.guest?.name || '');

const fullUrl = computed(() => {
    if (props.invitationUrl) return props.invitationUrl;
    if (typeof window !== 'undefined') {
        return window.location.origin + (props.guest?.slug ? `/invite/${props.guest.slug}` : '/preview');
    }
    return 'http://localhost:8000/preview';
});

const qrData = computed(() => {
    try {
        return generateQrSvgPath(fullUrl.value, 0);
    } catch {
        return null;
    }
});

const triggerPrint = () => {
    window.print();
};
</script>

<style scoped>
.card-wrapper {
    position: relative;
    box-sizing: border-box;
    margin: 0 auto;
}

.card-5x7 {
    width: 390px;
    height: 546px;
}

@media (min-width: 640px) {
    .card-5x7 {
        width: 455px;
        height: 637px;
    }
}

.card-a5 {
    width: 400px;
    height: 566px;
}

@media (min-width: 640px) {
    .card-a5 {
        width: 475px;
        height: 672px;
    }
}

.card-face {
    width: 100%;
    height: 100%;
    border-radius: 10px;
    border: 1px solid rgba(212, 180, 117, 0.48);
}

.crop-mark {
    position: absolute;
    width: 14px;
    height: 14px;
    pointer-events: none;
    z-index: 20;
}
.crop-mark.top-left { top: -10px; left: -10px; border-right: 1px solid #78716c; border-bottom: 1px solid #78716c; }
.crop-mark.top-right { top: -10px; right: -10px; border-left: 1px solid #78716c; border-bottom: 1px solid #78716c; }
.crop-mark.bottom-left { bottom: -10px; left: -10px; border-right: 1px solid #78716c; border-top: 1px solid #78716c; }
.crop-mark.bottom-right { bottom: -10px; right: -10px; border-left: 1px solid #78716c; border-top: 1px solid #78716c; }

@media print {
    .no-print {
        display: none !important;
    }

    body, html {
        background: #ffffff !important;
        margin: 0 !important;
        padding: 0 !important;
        height: 100% !important;
        overflow: hidden !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    @page {
        size: auto;
        margin: 0;
    }

    .card-wrapper {
        margin: 0 auto !important;
        page-break-inside: avoid !important;
        page-break-after: avoid !important;
        break-inside: avoid !important;
        break-after: avoid !important;
    }

    .card-5x7 {
        width: 5in !important;
        height: 7in !important;
    }

    .card-a5 {
        width: 148mm !important;
        height: 210mm !important;
    }

    .card-face {
        box-shadow: none !important;
        border: none !important;
        border-radius: 0 !important;
    }
}
</style>

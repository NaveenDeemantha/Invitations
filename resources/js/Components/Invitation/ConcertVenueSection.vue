<template>
    <section id="venue" class="relative overflow-hidden bg-[#faf6ee] pt-28 pb-16 sm:pt-40 sm:pb-24 px-4 sm:px-10 scroll-mt-10">
        <!-- Subtle Engraved Musical Notation Ribbon Clear Above Venue Title -->
        <div class="pointer-events-none absolute top-1 sm:top-3 inset-x-0 z-0">
            <MusicalNotationRibbon variant="crescendo" tone="ink" :opacity="0.44" />
        </div>

        <div class="relative z-10 max-w-6xl mx-auto">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="font-card text-[10.5px] sm:text-xs uppercase tracking-[0.34em] font-semibold text-[#4e8a88]">
                    {{ t('venue', 'eyebrow') }}
                </p>
                <h2 class="mt-2 font-editorial text-3xl sm:text-5xl font-normal text-[#121e31] tracking-wide">
                    {{ t('venue', 'heading') }}
                </h2>
                <div class="w-16 h-px bg-[#b8924a]/75 mx-auto mt-5"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <!-- Left Venue Spotlight Card -->
                <div class="lg:col-span-5 p-6 sm:p-10 rounded-2xl sm:rounded-3xl bg-white/85 backdrop-blur-md border border-[#c4a462]/50 shadow-[0_20px_50px_-24px_rgba(20,34,58,0.18)] flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-[#4e8a88]/12 text-[#336b69] font-card text-[10px] uppercase tracking-[0.22em] font-semibold">
                            {{ t('venue', 'auditorium') }}
                        </span>

                        <h3 class="mt-4 font-editorial text-3xl sm:text-4xl font-normal text-[#101c2f] leading-tight">
                            {{ displayVenueName }}
                        </h3>
                        <p class="mt-1.5 font-serif italic text-lg text-[#5c5144]">
                            {{ displayAddress }}
                        </p>

                        <div class="w-12 h-px bg-[#c4a462]/70 my-6"></div>

                        <dl class="space-y-4">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-[#9e7e43] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                    <rect x="3" y="4.5" width="18" height="16.5" rx="2" />
                                    <line x1="16" y1="2.5" x2="16" y2="6.5" /><line x1="8" y1="2.5" x2="8" y2="6.5" />
                                    <line x1="3" y1="9.5" x2="21" y2="9.5" />
                                </svg>
                                <div>
                                    <dt class="font-card text-[9.5px] uppercase tracking-[0.22em] text-[#8a7043] font-semibold">{{ isSinhala ? 'දිනය' : 'Date' }}</dt>
                                    <dd class="font-serif text-lg text-[#121e31]">{{ isSinhala ? parsedDate.fullSi : parsedDate.fullEn }}</dd>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-[#9e7e43] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                    <circle cx="12" cy="12" r="9.5" /><polyline points="12 7 12 12 15.5 14" />
                                </svg>
                                <div>
                                    <dt class="font-card text-[9.5px] uppercase tracking-[0.22em] text-[#8a7043] font-semibold">{{ isSinhala ? 'වේලාව' : 'Performance Time' }}</dt>
                                    <dd class="font-serif text-lg text-[#121e31]">{{ isSinhala ? formatTimeSinhala(concertTime) : concertTime }}</dd>
                                </div>
                            </div>
                        </dl>

                        <p class="mt-6 pt-5 border-t border-[#c4a462]/30 font-serif italic text-base text-[#564c40] leading-relaxed">
                            {{ t('venue', 'doorsNote') }}
                        </p>
                    </div>

                    <div class="mt-8">
                        <a
                            :href="venueMapUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-[#162742] hover:bg-[#1f365a] text-[#faf6ee] font-card text-[11px] uppercase tracking-[0.22em] font-semibold shadow-md transition-all hover:-translate-y-0.5"
                        >
                            <span>{{ t('venue', 'getDirections') }}</span>
                        </a>
                    </div>
                </div>

                <!-- Right Glass-Framed Live Map -->
                <div class="lg:col-span-7 rounded-2xl sm:rounded-3xl overflow-hidden border border-[#c4a462]/50 shadow-[0_20px_50px_-24px_rgba(20,34,58,0.18)] bg-white flex flex-col">
                    <div class="relative w-full h-64 sm:h-96 lg:h-full sm:min-h-[360px] flex-1">
                        <iframe
                            class="w-full h-full border-0"
                            loading="lazy"
                            allowfullscreen
                            referrerpolicy="no-referrer-when-downgrade"
                            :src="embedMapUrl"
                            :title="`${venueName} map`"
                        ></iframe>
                    </div>
                    <div class="px-6 py-3.5 bg-[#faf6ee] border-t border-[#c4a462]/30 flex items-center justify-between text-[11px] font-card uppercase tracking-[0.2em]">
                        <span class="text-[#5c5144] font-semibold">{{ displayVenueName }}</span>
                        <a :href="venueMapUrl" target="_blank" rel="noopener noreferrer" class="text-[#162742] hover:text-[#4e8a88] font-bold">
                            {{ t('venue', 'openInMaps') }} ↗
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed } from 'vue';
import MusicalNotationRibbon from '@/Components/Invitation/MusicalNotationRibbon.vue';
import { useLanguage, parseDateParts, formatTimeSinhala, translateVenueName, translateAddress } from '@/composables/useLanguage';

const { t, isSinhala } = useLanguage();

const props = defineProps({
    venueName: { type: String, default: 'Hall De Galle' },
    venueAddress: { type: String, default: 'Galle, Sri Lanka' },
    venueMapUrl: { type: String, default: 'https://maps.google.com/?q=Hall+De+Galle+Galle+Sri+Lanka' },
    concertDate: { type: String, default: '2026-12-27 14:00:00' },
    concertTime: { type: String, default: '2.00 P.M ONWARDS' },
});

const parsedDate = computed(() => parseDateParts(props.concertDate));
const displayVenueName = computed(() => isSinhala.value ? translateVenueName(props.venueName) : props.venueName);
const displayAddress = computed(() => isSinhala.value ? translateAddress(props.venueAddress) : props.venueAddress);

const embedMapUrl = computed(() => {
    const query = encodeURIComponent(`${props.venueName || 'Hall De Galle'}, ${props.venueAddress || 'Galle, Sri Lanka'}`);
    return `https://maps.google.com/maps?q=${query}&t=&z=16&ie=UTF8&iwloc=&output=embed`;
});
</script>

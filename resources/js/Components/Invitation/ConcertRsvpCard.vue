<template>
    <section
        id="rsvp"
        class="relative overflow-hidden pt-32 pb-24 sm:pt-44 sm:pb-32 px-4 sm:px-10 bg-cover bg-center text-[#faf8f3] scroll-mt-10"
        style="background-image: url('/images/concert/chapters/chapter_indigo_violet.jpg');"
    >
        <!-- Top & Bottom Organic Wave Transitions -->
        <svg class="pointer-events-none absolute -top-px inset-x-0 w-full h-10 sm:h-14 text-[#faf6ee] rotate-180" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
            <path d="M0,42 C320,84 620,6 960,44 C1180,68 1340,36 1440,24 L1440,80 L0,80 Z" />
        </svg>
        <svg class="pointer-events-none absolute -bottom-px inset-x-0 w-full h-10 sm:h-14 text-[#f8f4ec]" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
            <path d="M0,36 C360,82 780,8 1120,52 C1280,72 1380,44 1440,32 L1440,80 L0,80 Z" />
        </svg>

        <!-- Glowing Golden Treble Musical Notation Ribbon Clear Above RSVP Heading -->
        <div class="pointer-events-none absolute top-9 sm:top-12 inset-x-0 z-0">
            <MusicalNotationRibbon variant="treble" tone="ivory" :opacity="0.54" />
        </div>

        <div class="relative z-10 max-w-6xl mx-auto">
            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="font-card text-[10.5px] sm:text-xs uppercase tracking-[0.36em] font-medium text-[#e3c37b]">
                    {{ t('rsvp', 'eyebrow') }}
                </p>
                <h2 class="mt-2 font-editorial text-3xl sm:text-5xl font-normal text-white tracking-wide">
                    {{ t('rsvp', 'heading') }}
                </h2>
                <div class="w-16 h-px bg-[#e3c37b]/70 mx-auto my-5"></div>
                <p class="font-serif italic text-lg text-[#dce3ee] leading-relaxed">
                    {{ t('rsvp', 'subtitle') }}
                </p>
                <p v-if="rsvpDeadline" class="font-card text-[10.5px] uppercase tracking-[0.24em] text-[#e3c37b] mt-2">
                    {{ t('rsvp', 'respondBy', rsvpDeadline) }}
                </p>
            </div>

            <!-- Theatrical 2-Column Split: RSVP Form + Always-Live 3D Gold-Foil Concert Pass -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <!-- Left: Frosted Luminous RSVP Card -->
                <div class="lg:col-span-6 rounded-2xl sm:rounded-3xl bg-[#faf6ee]/95 backdrop-blur-md text-[#121e31] border border-[#e3c37b]/55 p-5 sm:p-9 shadow-[0_24px_60px_rgba(0,0,0,0.4)]">
                    <!-- Confirmed State (Personalized Guest or General Invitation) -->
                    <div v-if="(guestStatus !== 'pending' || generalConfirmed) && !isEditing" class="text-center py-4">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-100 text-emerald-900 font-card text-[10px] uppercase tracking-[0.22em] font-semibold">
                            {{ (generalConfirmed ? form.status : guestStatus) === 'attending' ? 'Attendance Confirmed' : 'Response Recorded' }}
                        </span>
                        <h3 class="mt-3 font-editorial text-2xl sm:text-3xl text-[#101c2f]">
                            {{ (generalConfirmed ? form.status : guestStatus) === 'attending' ? t('rsvp', 'confirmedAttending') : t('rsvp', 'confirmedDeclined') }}
                        </h3>
                        <p class="mt-3 font-serif text-base text-[#4f463c] leading-relaxed">
                            {{ (generalConfirmed ? form.status : guestStatus) === 'attending' ? t('rsvp', 'attendingMessage') : t('rsvp', 'declinedMessage') }}
                        </p>
                        <div v-if="isGeneral && rsvpPhone" class="mt-5">
                            <a
                                :href="generalWhatsappRsvpUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 py-2.5 px-5 rounded-full bg-[#208a52] hover:bg-[#176e40] text-white font-card text-[10.5px] uppercase tracking-[0.2em] font-semibold shadow-sm transition-colors"
                            >
                                Confirm via Academy WhatsApp ↗
                            </a>
                        </div>
                        <button
                            type="button"
                            @click="isEditing = true; generalConfirmed = false"
                            class="mt-5 block mx-auto font-card text-[10.5px] uppercase tracking-[0.22em] text-[#8a7043] underline underline-offset-4 hover:text-[#101c2f] cursor-pointer"
                        >
                            {{ t('rsvp', 'changeResponse') }}
                        </button>
                    </div>

                    <!-- RSVP Form -->
                    <form v-else @submit.prevent="submitRsvp" class="space-y-5">
                        <div class="pb-4 border-b border-[#c4a462]/35 text-center sm:text-left">
                            <p class="font-card text-[9.5px] uppercase tracking-[0.26em] text-[#4e8a88] font-semibold">
                                {{ t('rsvp', 'reservedFor') }}
                            </p>
                            <h3 class="mt-1 font-serif italic text-2xl sm:text-3xl text-[#101c2f]">
                                {{ displayGuestName }}
                            </h3>
                        </div>

                        <div>
                            <label class="block font-card text-[10px] uppercase tracking-[0.22em] font-semibold text-[#4c443a] mb-2">
                                {{ t('rsvp', 'willYouAttend') }}
                            </label>
                            <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                                <button
                                    type="button"
                                    @click="form.status = 'attending'"
                                    class="py-3 px-2 sm:px-3 rounded-xl border text-center font-card text-[10px] sm:text-[11px] uppercase tracking-[0.06em] sm:tracking-[0.14em] font-semibold transition-all cursor-pointer leading-snug"
                                    :class="form.status === 'attending'
                                        ? 'bg-[#162742] text-[#faf6ee] border-[#162742] shadow-sm'
                                        : 'bg-white text-[#2a3444] border-[#d4b475]/55 hover:border-[#162742]'"
                                >
                                    {{ t('rsvp', 'joyfullyAccept') }}
                                </button>
                                <button
                                    type="button"
                                    @click="form.status = 'declined'"
                                    class="py-3 px-2 sm:px-3 rounded-xl border text-center font-card text-[10px] sm:text-[11px] uppercase tracking-[0.06em] sm:tracking-[0.14em] font-semibold transition-all cursor-pointer leading-snug"
                                    :class="form.status === 'declined'
                                        ? 'bg-[#5a5044] text-white border-[#5a5044] shadow-sm'
                                        : 'bg-white text-[#2a3444] border-[#d4b475]/55 hover:border-[#5a5044]'"
                                >
                                    {{ t('rsvp', 'regretfullyDecline') }}
                                </button>
                            </div>
                        </div>

                        <div v-if="form.status === 'attending'">
                            <label class="block font-card text-[10px] uppercase tracking-[0.22em] font-semibold text-[#4c443a] mb-1.5">
                                {{ t('rsvp', 'specialRequests') }}
                            </label>
                            <input
                                type="text"
                                v-model="form.special_requests"
                                :placeholder="t('rsvp', 'specialPlaceholder')"
                                class="w-full text-sm rounded-xl border-[#d4b475]/60 focus:border-[#162742] focus:ring-[#162742] bg-white py-2.5 px-3.5 font-serif text-[#121e31]"
                            />
                        </div>

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full py-3.5 px-6 rounded-full bg-gradient-to-r from-[#162742] via-[#1f365a] to-[#162742] hover:brightness-110 text-[#faf6ee] border border-[#d4b475]/60 text-[11px] uppercase tracking-[0.24em] font-card font-semibold shadow-lg transition-all disabled:opacity-50 cursor-pointer"
                        >
                            {{ form.processing ? t('rsvp', 'recording') : t('rsvp', 'sendRsvp') }}
                        </button>
                    </form>

                    <!-- Academy Contact Line -->
                    <div v-if="rsvpPhone" class="mt-6 pt-5 border-t border-[#c4a462]/30 text-center">
                        <p class="font-serif italic text-xs sm:text-sm text-[#665b4e]">
                            {{ t('rsvp', 'contactInquiries') }}
                            <span v-if="rsvpContactName" class="not-italic font-semibold text-[#162742]"> {{ rsvpContactName }}</span>
                        </p>
                        <div class="mt-2.5 flex items-center justify-center gap-5 text-[11px] font-card uppercase tracking-[0.18em]">
                            <a :href="`tel:${cleanPhone}`" class="text-[#162742] hover:text-[#4e8a88] font-bold">
                                {{ rsvpPhone }}
                            </a>
                            <span class="text-[#c4a462]">·</span>
                            <a
                                :href="`https://wa.me/${whatsappDigits}?text=${encodeURIComponent(`Hello ${academyName}, regarding our Harmonic Grace 2026 concert invitation:`)}`"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="text-[#208a52] hover:text-[#146138] font-bold"
                            >
                                WhatsApp ↗
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right: Interactive 3D Gold-Foil Digital Concert Invitation -->
                <div class="lg:col-span-6 flex flex-col items-center">
                    <p class="font-card text-[10px] uppercase tracking-[0.28em] text-[#e3c37b] mb-4">
                        Your Digital Concert Keepsake · Tilt to Inspect
                    </p>
                    <ConcertPassTicket
                        :guest-name="displayGuestName"
                        :academy-name="academyName"
                    />
                    <p class="mt-4 font-serif italic text-sm text-[#c7d1df] text-center max-w-sm">
                        We look forward to welcoming you at Hall De Galle for Harmonic Grace 2026.
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import MusicalNotationRibbon from '@/Components/Invitation/MusicalNotationRibbon.vue';
import ConcertPassTicket from '@/Components/Invitation/ConcertPassTicket.vue';
import { playHarpGlissando } from '@/Utils/concertSynth';
import { useLanguage } from '@/composables/useLanguage';

const { t } = useLanguage();

const props = defineProps({
    guestSlug: { type: String, default: '' },
    guestName: { type: String, default: 'Honored Guest & Family' },
    guestGreeting: { type: String, default: '' },
    guestStatus: { type: String, default: 'pending' },
    specialRequests: { type: String, default: '' },
    isPreview: { type: Boolean, default: false },
    isGeneral: { type: Boolean, default: false },
    rsvpPhone: { type: String, default: '+94 77 123 4567' },
    rsvpContactName: { type: String, default: 'Academy Secretariat' },
    rsvpDeadline: { type: String, default: '20th December 2026' },
    academyName: { type: String, default: 'Harmonious Academy of Music, Dance & Art' },
});

const displayGuestName = computed(() => props.guestGreeting || props.guestName);

const cleanPhone = computed(() => (props.rsvpPhone || '').replace(/\s+/g, ''));
const whatsappDigits = computed(() => (props.rsvpPhone || '').replace(/[^0-9]/g, ''));
const isEditing = ref(false);
const generalConfirmed = ref(false);

const form = useForm({
    status: props.guestStatus === 'pending' ? 'attending' : props.guestStatus,
    attending_count: 1,
    special_requests: props.specialRequests || '',
});

const generalWhatsappRsvpUrl = computed(() => {
    const responseLabel = form.status === 'attending' ? 'attending' : 'unable to attend';
    const note = form.special_requests ? ` Note: ${form.special_requests}` : '';
    const msg = `Hello ${props.academyName}, I would like to confirm that I will be ${responseLabel} HARMONIC GRACE 2026.${note}`;
    return `https://wa.me/${whatsappDigits.value}?text=${encodeURIComponent(msg)}`;
});

const submitRsvp = () => {
    if (form.status === 'attending') {
        playHarpGlissando();
    }
    if (props.isGeneral) {
        generalConfirmed.value = true;
        isEditing.value = false;
        return;
    }
    if (props.isPreview) {
        alert('Preview Mode: Concert RSVP confirmed! (Use a personalized guest link to save live responses.)');
        return;
    }

    form.post(route('invitation.rsvp', props.guestSlug), {
        preserveScroll: true,
        onSuccess: () => {
            isEditing.value = false;
        },
    });
};
</script>

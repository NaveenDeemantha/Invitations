<template>
    <Head>
        <title>{{ `${settings.concert_title || 'HARMONIC GRACE 2026'} — ${settings.academy_name || 'Harmonious Academy'}` }}</title>
        <meta property="og:title" :content="`${settings.concert_title || 'HARMONIC GRACE 2026'} | ${guest.name || 'Honored Guest'}`" />
        <meta property="og:description" :content="`“${settings.concert_tagline || 'Artistry in every note & gesture'}” — 27th December 2026 · ${settings.concert_time || '2.00 P.M ONWARDS'} · ${settings.venue_name || 'Hall De Galle'}.`" />
        <meta property="og:image" content="/images/concert/og_whatsapp.jpg" />
        <meta name="twitter:image" content="/images/concert/og_whatsapp.jpg" />
    </Head>

    <div class="relative min-h-screen bg-[#faf6ee] text-[#121e31] font-sans selection:bg-[#d4b475]/35 selection:text-[#121e31] overflow-x-hidden">
        <!-- Theatrical Twilight Watercolor Parting Curtain Entrance -->
        <WatercolorStageCover
            :guest-name="guest.name"
            :guest-greeting="guest.custom_greeting"
            :guest-category="guest.guest_category"
            :academy-name="settings.academy_name"
            :academy-name-si="settings.academy_name_si"
            :concert-title="settings.concert_title"
            :concert-title-si="settings.concert_title_si"
            :concert-tagline="settings.concert_tagline"
            :concert-tagline-si="settings.concert_tagline_si"
            :concert-date="settings.concert_date"
            :venue-name="settings.venue_name"
            @opened="onCurtainsOpened"
        />

        <!-- Conductor Score Top Progress & Movement Navigation Rail -->
        <ConductorScrollRail />

        <!-- Frosted Glass Bilingual Switcher & Live Equalizer Sound Control -->
        <LanguageToggle />
        <MusicPlayer ref="musicPlayerRef" :music-url="settings.music_url" />

        <!-- Floating Frosted Stage Navigation Dock -->
        <BottomFloatingDock />

        <!-- Admin Preview Bar (Clears fixed top-left/top-right mobile controls cleanly) -->
        <div v-if="isPreview" class="relative z-30 bg-[#101927] text-[#e3d5b8] text-[10.5px] sm:text-[11px] pt-14 pb-2.5 sm:py-2 px-4 text-center flex flex-wrap items-center justify-center gap-x-4 gap-y-1.5 border-b border-[#e3c37b]/25">
            <span class="font-card tracking-[0.14em] uppercase">
                Preview · <strong class="text-white">{{ guest.name }}</strong>
            </span>
            <Link :href="route('invitation.print')" class="font-card uppercase tracking-[0.16em] text-[#e3c37b] hover:text-white transition-colors">
                Print Card ↗
            </Link>
            <Link :href="route('dashboard')" class="font-card uppercase tracking-[0.16em] text-[#88c4be] hover:text-white underline underline-offset-4">
                Academy Portal
            </Link>
        </div>

        <!-- Full-Bleed Theatrical Watercolor Story Chapters -->
        <main ref="mainRef" class="relative w-full">
            <!-- Chapter 1 (100vh): Full-Bleed Multi-Color Watercolor Stage + Playable Grand Piano -->
            <ConcertHeroHeader
                :academy-name="settings.academy_name"
                :academy-name-si="settings.academy_name_si"
                :concert-title="settings.concert_title"
                :concert-title-si="settings.concert_title_si"
                :concert-tagline="settings.concert_tagline"
                :concert-tagline-si="settings.concert_tagline_si"
                :concert-date="settings.concert_date"
                :concert-time="settings.concert_time"
                :venue-name="settings.venue_name"
                :venue-address="settings.venue_address"
            />

            <!-- Chapter 2: Personal Invitee Dedication & 3 Interactive Artistry Pillars -->
            <GuestWelcomeSection
                :guest-name="guest.name"
                :guest-greeting="guest.custom_greeting"
                :guest-category="guest.guest_category"
                :max-guests="guest.max_guests"
                :about-concert="settings.about_concert"
            />

            <!-- Chapter 3: Nocturnal Twilight Indigo & Violet Countdown Stage -->
            <ConcertCountdown
                :concert-date="settings.concert_date"
            />

            <!-- Chapter 4: Luminous Seafoam Teal & Honey Gold Interactive Concert Programme -->
            <ConcertProgramList
                :events="settings.events"
            />

            <!-- Chapter 5: Hall De Galle Watercolor Venue & Live Map -->
            <ConcertVenueSection
                :venue-name="settings.venue_name"
                :venue-address="settings.venue_address"
                :venue-map-url="settings.venue_map_url"
                :concert-date="settings.concert_date"
                :concert-time="settings.concert_time"
            />

            <!-- Chapter 6: Nocturnal Twilight Watercolor RSVP + Live 3D Gold-Foil Seat Pass -->
            <ConcertRsvpCard
                :guest-slug="guest.slug"
                :guest-name="guest.name"
                :guest-greeting="guest.custom_greeting"
                :guest-status="guest.status"
                :attending-count="guest.attending_count"
                :max-guests="guest.max_guests"
                :special-requests="guest.special_requests || guest.dietary_notes || ''"
                :is-preview="isPreview"
                :rsvp-phone="settings.rsvp_phone"
                :rsvp-contact-name="settings.rsvp_contact_name"
                :rsvp-deadline="settings.rsvp_deadline"
                :academy-name="settings.academy_name"
            />

            <!-- Chapter 7: Sunlit Watercolor Audience Applause Guestbook -->
            <AudienceWishesGuestbook
                :wishes="wishes"
                :guest-slug="guest.slug"
                :guest-name="guest.name"
                :is-preview="isPreview"
            />

            <!-- Chapter 8: Twilight Indigo & Gold Musical Notation Finale -->
            <ConcertFooter
                :academy-name="settings.academy_name"
                :academy-name-si="settings.academy_name_si"
                :concert-title="settings.concert_title"
                :concert-title-si="settings.concert_title_si"
                :concert-tagline="settings.concert_tagline"
                :concert-tagline-si="settings.concert_tagline_si"
                :concert-date="settings.concert_date"
                :venue-name="settings.venue_name"
            />
        </main>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import WatercolorStageCover from '@/Components/Invitation/WatercolorStageCover.vue';
import ConcertHeroHeader from '@/Components/Invitation/ConcertHeroHeader.vue';
import GuestWelcomeSection from '@/Components/Invitation/GuestWelcomeSection.vue';
import ConcertCountdown from '@/Components/Invitation/ConcertCountdown.vue';
import ConcertProgramList from '@/Components/Invitation/ConcertProgramList.vue';
import ConcertVenueSection from '@/Components/Invitation/ConcertVenueSection.vue';
import ConcertRsvpCard from '@/Components/Invitation/ConcertRsvpCard.vue';
import AudienceWishesGuestbook from '@/Components/Invitation/AudienceWishesGuestbook.vue';
import ConcertFooter from '@/Components/Invitation/ConcertFooter.vue';
import BottomFloatingDock from '@/Components/Invitation/BottomFloatingDock.vue';
import ConductorScrollRail from '@/Components/Invitation/ConductorScrollRail.vue';
import MusicPlayer from '@/Components/Invitation/MusicPlayer.vue';
import LanguageToggle from '@/Components/Invitation/LanguageToggle.vue';

defineProps({
    guest: { type: Object, required: true },
    settings: { type: Object, required: true },
    wishes: { type: Array, default: () => [] },
    isPreview: { type: Boolean, default: false },
});

const musicPlayerRef = ref(null);
const mainRef = ref(null);

const onCurtainsOpened = () => {
    if (musicPlayerRef.value) {
        musicPlayerRef.value.playDirectly();
    }
};

onMounted(() => {
    const els = Array.from(mainRef.value?.children || []).slice(1, -1);
    els.forEach((el) => el.classList.add('reveal'));
    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    e.target.classList.add('reveal-in');
                    io.unobserve(e.target);
                }
            });
        },
        { threshold: 0.08 }
    );
    els.forEach((el) => io.observe(el));
});
</script>

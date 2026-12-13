<script setup>
import { ref, computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    metrics: { type: Object, required: true },
    recentRsvps: { type: Array, default: () => [] },
    recentWishes: { type: Array, default: () => [] },
    settings: { type: Object, required: true },
    previewUrl: { type: String, required: true },
    generalUrl: { type: String, default: '/HAMDA' },
});

const copiedGeneral = ref(false);
const copyGeneralLink = () => {
    navigator.clipboard.writeText(props.generalUrl).then(() => {
        copiedGeneral.value = true;
        setTimeout(() => (copiedGeneral.value = false), 2200);
    });
};

const deletingWishId = ref(null);
const deleteWish = (wish) => {
    if (!confirm(`Remove feedback note from "${wish.guest_name}"?`)) return;
    deletingWishId.value = wish.id;
    router.delete(route('wishes.destroy', wish.id), {
        preserveScroll: true,
        onFinish: () => {
            deletingWishId.value = null;
        },
    });
};

const responseRate = computed(() => {
    const total = props.metrics?.total_guests || 0;
    if (!total) return 0;
    const responded = (props.metrics.attending_count || 0) + (props.metrics.declined_count || 0);
    return Math.round((responded / total) * 100);
});

const formatDate = (dateStr) => {
    if (!dateStr) return '—';
    try {
        const d = new Date(dateStr);
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
    } catch {
        return dateStr;
    }
};

const formatConcertDate = (dateStr) => {
    if (!dateStr) return '—';
    try {
        const cleaned = dateStr.replace(' ', 'T');
        const d = new Date(cleaned);
        if (isNaN(d.getTime())) return dateStr;

        const weekday = d.toLocaleDateString('en-US', { weekday: 'long' });
        const day = d.getDate();
        const month = d.toLocaleDateString('en-US', { month: 'long' });
        const year = d.getFullYear();

        const suffix = (day % 10 === 1 && day !== 11) ? 'st' :
                       (day % 10 === 2 && day !== 12) ? 'nd' :
                       (day % 10 === 3 && day !== 13) ? 'rd' : 'th';

        return `${weekday}, ${day}${suffix} ${month} ${year}`;
    } catch {
        return dateStr;
    }
};
</script>

<template>
    <Head title="Concert Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-2 h-2 rounded-full bg-[#4e8a88] shrink-0"></span>
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-widest text-stone-500 truncate">
                            {{ settings.academy_name }}
                        </span>
                    </div>
                    <h2 class="font-serif text-xl sm:text-2xl font-bold leading-tight text-[#1d3557] mt-0.5 sm:mt-1">
                        {{ settings.concert_title || 'HARMONIC GRACE 2026' }} — Dashboard
                    </h2>
                    <p class="text-xs text-stone-500 mt-0.5 hidden sm:block">
                        Real-time overview of concert invitations, RSVPs, private guest feedback, and settings
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:flex sm:items-center gap-2">
                    <Link
                        :href="route('guests.index')"
                        class="col-span-2 sm:col-span-1 px-4 py-2.5 sm:py-2 rounded-xl bg-[#1d3557] hover:bg-[#13243b] active:scale-[0.98] text-white font-semibold text-xs shadow-2xs transition-all flex items-center justify-center gap-2"
                    >
                        <svg class="w-3.5 h-3.5 text-[#25D366] shrink-0" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                        <span>Send WhatsApp Invites</span>
                    </Link>
                    <a
                        :href="generalUrl"
                        target="_blank"
                        class="px-3 py-2 sm:px-3.5 rounded-xl bg-white border border-stone-200 text-stone-700 font-medium text-xs shadow-2xs hover:bg-stone-50 transition-colors flex items-center justify-center gap-1.5"
                    >
                        <span>Open /HAMDA</span>
                        <svg class="w-3 h-3 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M7 17 17 7M7 7h10v10" />
                        </svg>
                    </a>
                    <a
                        :href="route('invitation.print')"
                        target="_blank"
                        class="px-3 py-2 sm:px-3.5 rounded-xl bg-white border border-[#d4b475]/70 text-[#82612b] font-semibold text-xs shadow-2xs hover:bg-[#faf6ee] transition-colors flex items-center justify-center gap-1.5"
                    >
                        <svg class="w-3.5 h-3.5 fill-none stroke-current" viewBox="0 0 24 24" stroke-width="1.8">
                            <polyline points="6 9 6 2 18 2 18 9"></polyline>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                            <rect x="6" y="14" width="12" height="8"></rect>
                        </svg>
                        <span>Print Card</span>
                    </a>
                </div>
            </div>
        </template>

        <div class="py-5 sm:py-8">
            <div class="mx-auto max-w-7xl px-3.5 sm:px-6 lg:px-8 space-y-5 sm:space-y-7">
                <!-- Balanced 2x2 / 4-Column Executive Metrics Bar -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    <!-- Total Invitees -->
                    <Link :href="route('guests.index')" class="bg-white p-4 sm:p-5 rounded-2xl border border-[#e8e1d4] hover:border-[#1d3557]/40 shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex flex-col justify-between transition-all">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-stone-500">Invitees</span>
                            <div class="w-7 h-7 rounded-lg bg-[#1d3557]/10 flex items-center justify-center text-[#1d3557]">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                    <polyline points="22,6 12,13 2,6" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="font-serif text-2xl sm:text-3xl font-bold text-[#1d3557] block leading-tight">{{ metrics.total_guests }}</span>
                            <span class="text-[10px] sm:text-[11px] text-stone-500 mt-0.5 block">{{ metrics.opened_count }} opened link</span>
                        </div>
                    </Link>

                    <!-- Confirmed Attending -->
                    <Link :href="route('guests.index', { status: 'attending' })" class="bg-white p-4 sm:p-5 rounded-2xl border border-emerald-100 hover:border-emerald-300 shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex flex-col justify-between transition-all">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-emerald-800">Attending</span>
                            <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="font-serif text-2xl sm:text-3xl font-bold text-emerald-900 block leading-tight">{{ metrics.attending_count }}</span>
                            <span class="text-[10px] sm:text-[11px] text-emerald-700 mt-0.5 block">{{ responseRate }}% RSVP response rate</span>
                        </div>
                    </Link>

                    <!-- Pending Responses -->
                    <Link :href="route('guests.index', { status: 'pending' })" class="bg-white p-4 sm:p-5 rounded-2xl border border-amber-100 hover:border-amber-300 shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex flex-col justify-between transition-all">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-amber-800">Pending</span>
                            <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10" /><polyline points="12 6 12 12 16 14" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="font-serif text-2xl sm:text-3xl font-bold text-amber-900 block leading-tight">{{ metrics.pending_count }}</span>
                            <span class="text-[10px] sm:text-[11px] text-amber-700 mt-0.5 block">{{ metrics.declined_count }} declined</span>
                        </div>
                    </Link>

                    <!-- Private Guest Feedbacks -->
                    <Link :href="route('guestbook.index')" class="bg-white p-4 sm:p-5 rounded-2xl border border-[#d4b475]/55 hover:border-[#b8924a] shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex flex-col justify-between transition-all">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-[#82612b]">Guestbook</span>
                            <div class="w-7 h-7 rounded-lg bg-[#faf6ee] text-[#82612b] flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="font-serif text-2xl sm:text-3xl font-bold text-[#1d3557] block leading-tight">{{ metrics.total_wishes }}</span>
                            <span class="text-[10px] sm:text-[11px] text-stone-500 mt-0.5 block">Private guestbook notes</span>
                        </div>
                    </Link>
                </div>

                <!-- Concert Overview + General /HAMDA Link Share Card -->
                <div class="bg-gradient-to-br from-white via-[#fcfaf5] to-[#f4efe4] rounded-2xl sm:rounded-3xl border border-[#d4b475]/45 p-5 sm:p-7 shadow-[0_6px_24px_rgba(29,53,87,0.04)]">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                        <div class="space-y-1.5">
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#1d3557]/8 text-[#1d3557] text-[10px] font-semibold uppercase tracking-widest">
                                <span>{{ settings.academy_name }}</span>
                            </div>
                            <h3 class="font-card text-xl sm:text-3xl font-bold text-[#1d3557] tracking-wider uppercase">
                                {{ settings.concert_title }}
                            </h3>
                            <p v-if="settings.concert_tagline" class="font-serif italic text-sm sm:text-base text-[#6a5b47]">
                                “{{ settings.concert_tagline }}”
                            </p>
                            <div class="flex flex-wrap items-center gap-y-1.5 gap-x-4 text-xs text-stone-600 pt-1">
                                <span class="flex items-center gap-1.5 font-medium text-stone-900">
                                    <svg class="w-3.5 h-3.5 text-[#b8924a] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2" />
                                        <line x1="16" y1="2" x2="16" y2="6" /><line x1="8" y1="2" x2="8" y2="6" /><line x1="3" y1="10" x2="21" y2="10" />
                                    </svg>
                                    {{ formatConcertDate(settings.concert_date) }} · {{ settings.concert_time }}
                                </span>
                                <span class="flex items-center gap-1.5 font-medium text-[#1d3557]">
                                    <svg class="w-3.5 h-3.5 text-[#4e8a88] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" /><circle cx="12" cy="10" r="3" />
                                    </svg>
                                    {{ settings.venue_name }}, {{ settings.venue_address }}
                                </span>
                            </div>
                        </div>

                        <!-- Quick Share General Link Box -->
                        <div class="w-full lg:w-auto lg:min-w-[320px] bg-white/90 rounded-2xl border border-[#e6decb] p-3.5 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#4e8a88]">General Public Invite Link</span>
                                <a :href="generalUrl" target="_blank" class="text-[11px] font-semibold text-[#1d3557] hover:underline">Open ↗</a>
                            </div>
                            <div class="flex items-center gap-2">
                                <code class="flex-1 text-[11px] font-mono bg-[#faf6ee] border border-[#e6decb] rounded-lg px-2.5 py-2 text-[#1d3557] truncate">
                                    {{ generalUrl }}
                                </code>
                                <button
                                    type="button"
                                    @click="copyGeneralLink"
                                    class="px-3.5 py-2 rounded-lg text-xs font-semibold shrink-0 transition-colors cursor-pointer"
                                    :class="copiedGeneral ? 'bg-emerald-600 text-white' : 'bg-[#1d3557] hover:bg-[#13243b] text-white'"
                                >
                                    {{ copiedGeneral ? 'Copied!' : 'Copy' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Two-Column Layout: Recent RSVPs & Private Guest Feedback Inbox -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-7">
                    <!-- Recent RSVPs -->
                    <div class="bg-white rounded-2xl sm:rounded-3xl border border-[#e8e1d4] shadow-[0_2px_12px_rgba(0,0,0,0.02)] p-5 sm:p-7 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between pb-4 border-b border-stone-100 mb-2">
                                <div>
                                    <h3 class="font-serif text-lg font-bold text-[#1d3557]">Recent RSVP Activity</h3>
                                    <p class="text-xs text-stone-400">Latest attendance confirmations &amp; notes</p>
                                </div>
                                <Link :href="route('guests.index')" class="text-xs font-semibold text-[#4e8a88] hover:text-[#1d3557] shrink-0">
                                    All guests &rarr;
                                </Link>
                            </div>

                            <div v-if="recentRsvps.length > 0" class="divide-y divide-stone-100">
                                <div v-for="guest in recentRsvps" :key="guest.id" class="py-3.5 flex items-start sm:items-center justify-between gap-3">
                                    <div class="flex items-start gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-full bg-[#1d3557]/10 border border-[#d4b475]/50 flex items-center justify-center text-xs font-bold text-[#1d3557] shrink-0 mt-0.5">
                                            {{ guest.name?.charAt(0) || 'G' }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-xs text-stone-900 flex items-center gap-1.5 flex-wrap">
                                                <span class="truncate">{{ guest.name }}</span>
                                                <span v-if="guest.guest_category" class="px-1.5 py-0.5 rounded bg-[#faf6ee] border border-[#d4b475]/50 text-[10px] text-[#82612b]">
                                                    {{ guest.guest_category }}
                                                </span>
                                            </p>
                                            <p class="text-[11px] text-stone-400 mt-0.5">
                                                Responded {{ formatDate(guest.rsvp_at) }}
                                            </p>
                                            <p v-if="guest.special_requests || guest.dietary_notes" class="text-[11px] text-stone-600 mt-0.5 italic">
                                                “{{ guest.special_requests || guest.dietary_notes }}”
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span v-if="guest.status === 'attending'" class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200/70">
                                            Attending
                                        </span>
                                        <span v-else class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-stone-100 text-stone-600 border border-stone-200">
                                            Declined
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="text-center py-10 text-stone-400 text-xs italic">
                                No RSVP responses received yet. Share personalized invitation links via WhatsApp to start tracking attendance.
                            </div>
                        </div>

                        <div class="pt-4 border-t border-stone-100 mt-4 flex items-center justify-between text-xs text-stone-500">
                            <span>Confirmed Attending: <strong class="text-[#1d3557]">{{ metrics.attending_count }}</strong></span>
                            <Link :href="route('guests.index')" class="text-[#4e8a88] hover:underline font-medium">Manage guest list</Link>
                        </div>
                    </div>

                    <!-- Private Guest Feedback & Wishes (Backend Inbox) -->
                    <div id="feedbacks" class="bg-white rounded-2xl sm:rounded-3xl border border-[#e8e1d4] shadow-[0_2px_12px_rgba(0,0,0,0.02)] p-5 sm:p-7 flex flex-col justify-between scroll-mt-20">
                        <div>
                            <div class="flex items-center justify-between pb-4 border-b border-stone-100 mb-4 gap-2">
                                <div>
                                    <h3 class="font-serif text-lg font-bold text-[#1d3557]">Guest Feedback &amp; Wishes</h3>
                                    <p class="text-xs text-stone-400">Private notes received from the invitation guestbook</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-[#faf6ee] border border-[#d4b475]/55 text-[11px] font-semibold text-[#82612b] shrink-0">
                                    {{ metrics.total_wishes }} received
                                </span>
                            </div>

                            <div v-if="recentWishes.length > 0" class="space-y-3 max-h-[420px] overflow-y-auto pr-1">
                                <div v-for="wish in recentWishes" :key="wish.id" class="p-4 rounded-2xl bg-[#faf8f4] border border-[#eae2d3] group">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <div class="w-6 h-6 rounded-full bg-[#1d3557]/10 border border-[#d4b475]/60 flex items-center justify-center text-[10px] font-bold text-[#1d3557] shrink-0">
                                                {{ wish.guest_name?.charAt(0) || '♪' }}
                                            </div>
                                            <h4 class="font-semibold text-[#1d3557] text-xs truncate">{{ wish.guest_name }}</h4>
                                        </div>
                                        <div class="flex items-center gap-2 shrink-0">
                                            <span class="text-[10px] text-stone-400">{{ formatDate(wish.created_at) }}</span>
                                            <button
                                                type="button"
                                                @click="deleteWish(wish)"
                                                :disabled="deletingWishId === wish.id"
                                                title="Remove feedback"
                                                class="text-stone-400 hover:text-rose-600 p-1 rounded-md hover:bg-rose-50 transition-colors cursor-pointer disabled:opacity-40"
                                            >
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="3 6 5 6 21 6" />
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <p class="text-xs text-stone-600 mt-2 italic leading-relaxed pl-8 break-words">
                                        “{{ wish.message }}”
                                    </p>
                                </div>
                            </div>
                            <div v-else class="text-center py-10 text-stone-400 text-xs italic">
                                No guest feedback or wishes submitted yet.
                            </div>
                        </div>

                        <div class="pt-4 border-t border-stone-100 mt-4 text-xs text-stone-400 flex items-center justify-between gap-2">
                            <span>Private to Academy Portal</span>
                            <Link :href="route('guestbook.index')" class="text-[#4e8a88] hover:underline font-semibold shrink-0">Open Guestbook Tab &rarr;</Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

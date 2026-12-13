<script setup>
import { ref, watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    wishes: { type: Object, required: true },
    filters: { type: Object, default: () => ({ search: '' }) },
    metrics: { type: Object, required: true },
    generalUrl: { type: String, default: '/HAMDA' },
});

const search = ref(props.filters.search || '');
let searchTimer = null;

watch(search, () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        router.get(
            route('guestbook.index'),
            { search: search.value || undefined },
            { preserveState: true, replace: true }
        );
    }, 320);
});

const deletingId = ref(null);
const deleteEntry = (wish) => {
    if (!confirm(`Delete the guestbook message from "${wish.guest_name}"?`)) return;
    deletingId.value = wish.id;
    router.delete(route('guestbook.destroy', wish.id), {
        preserveScroll: true,
        onFinish: () => {
            deletingId.value = null;
        },
    });
};

const formatDate = (dateStr) => {
    if (!dateStr) return '—';
    try {
        const d = new Date(dateStr);
        return d.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });
    } catch {
        return dateStr;
    }
};
</script>

<template>
    <Head title="Guestbook & Feedbacks" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-2 h-2 rounded-full bg-[#4e8a88]"></span>
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-widest text-stone-500">Private Academy Inbox</span>
                    </div>
                    <h2 class="font-serif text-xl sm:text-2xl font-bold leading-tight text-[#1d3557] mt-0.5 sm:mt-1">
                        Concert Guestbook &amp; Feedbacks
                    </h2>
                    <p class="text-xs text-stone-500 mt-0.5 hidden sm:block">
                        All private wishes and feedback submitted by guests from the concert invitation
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:flex sm:items-center gap-2">
                    <a
                        :href="route('guestbook.export')"
                        class="px-3.5 py-2.5 sm:py-2 rounded-xl bg-white border border-stone-200 text-stone-700 font-medium text-xs shadow-2xs hover:bg-stone-50 transition-colors flex items-center justify-center gap-1.5"
                    >
                        <svg class="w-3.5 h-3.5 text-stone-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="7 10 12 15 17 10" />
                            <line x1="12" y1="15" x2="12" y2="3" />
                        </svg>
                        <span>Export CSV</span>
                    </a>
                    <a
                        :href="`${generalUrl}#wishes`"
                        target="_blank"
                        class="px-3.5 py-2.5 sm:py-2 rounded-xl bg-[#1d3557] hover:bg-[#13243b] text-white font-semibold text-xs shadow-2xs transition-colors flex items-center justify-center gap-1.5"
                    >
                        <span>Open Form</span>
                        <svg class="w-3 h-3 opacity-80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M7 17 17 7M7 7h10v10" />
                        </svg>
                    </a>
                </div>
            </div>
        </template>

        <div class="py-5 sm:py-8">
            <div class="mx-auto max-w-7xl px-3.5 sm:px-6 lg:px-8 space-y-5">
                <!-- Metrics Strip -->
                <div class="grid grid-cols-3 gap-2.5 sm:gap-4">
                    <div class="bg-white p-3.5 sm:p-5 rounded-2xl border border-[#e8e1d4] shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
                        <span class="text-[9.5px] sm:text-[11px] uppercase tracking-wider font-semibold text-stone-500">Total Notes</span>
                        <div class="font-serif text-2xl sm:text-3xl font-bold text-[#1d3557] mt-1">{{ metrics.total_notes }}</div>
                    </div>
                    <div class="bg-white p-3.5 sm:p-5 rounded-2xl border border-[#d4b475]/50 shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
                        <span class="text-[9.5px] sm:text-[11px] uppercase tracking-wider font-semibold text-[#82612b]">Unique Guests</span>
                        <div class="font-serif text-2xl sm:text-3xl font-bold text-[#1d3557] mt-1">{{ metrics.unique_senders }}</div>
                    </div>
                    <div class="bg-white p-3.5 sm:p-5 rounded-2xl border border-emerald-100 shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
                        <span class="text-[9.5px] sm:text-[11px] uppercase tracking-wider font-semibold text-emerald-800">Today</span>
                        <div class="font-serif text-2xl sm:text-3xl font-bold text-emerald-900 mt-1">{{ metrics.today_count }}</div>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-[#e8e1d4] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="relative w-full sm:max-w-md">
                        <input
                            type="text"
                            v-model="search"
                            placeholder="Search by guest name or message text..."
                            class="w-full pl-3.5 pr-9 py-2.5 sm:py-2 text-xs rounded-xl border border-stone-200 focus:border-[#4e8a88] focus:ring-1 focus:ring-[#4e8a88]"
                        />
                        <button
                            v-if="search"
                            type="button"
                            @click="search = ''"
                            class="absolute inset-y-0 right-0 pr-3 text-stone-400 hover:text-stone-600 cursor-pointer"
                            aria-label="Clear search"
                        >✕</button>
                    </div>
                    <span class="text-[11px] text-stone-400">
                        All submissions are private to the Academy Portal (not shown publicly).
                    </span>
                </div>

                <!-- Feedback Cards Grid -->
                <div v-if="wishes.data.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-3.5 sm:gap-5">
                    <article
                        v-for="wish in wishes.data"
                        :key="wish.id"
                        class="bg-white rounded-2xl sm:rounded-3xl border border-[#e8e1d4] p-5 sm:p-6 shadow-[0_2px_10px_rgba(0,0,0,0.02)] flex flex-col justify-between gap-4 hover:border-[#d4b475]/75 transition-colors"
                    >
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-9 h-9 rounded-full bg-[#1d3557]/10 border border-[#d4b475]/60 flex items-center justify-center text-xs font-bold text-[#1d3557] shrink-0">
                                        {{ wish.guest_name?.charAt(0)?.toUpperCase() || '♪' }}
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="font-serif font-bold text-[#1d3557] text-base leading-tight truncate">
                                            {{ wish.guest_name }}
                                        </h3>
                                        <div class="flex items-center gap-1.5 flex-wrap mt-0.5">
                                            <span
                                                v-if="wish.guest?.guest_category"
                                                class="px-2 py-0.5 rounded-full bg-[#faf6ee] border border-[#d4b475]/60 text-[10px] font-semibold text-[#82612b]"
                                            >
                                                {{ wish.guest.guest_category }}
                                            </span>
                                            <span
                                                class="px-2 py-0.5 rounded-full text-[10px] font-medium"
                                                :class="wish.guest ? 'bg-[#4e8a88]/10 text-[#336b69]' : 'bg-stone-100 text-stone-500'"
                                            >
                                                {{ wish.guest ? 'Personal Invite' : 'General /HAMDA' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    @click="deleteEntry(wish)"
                                    :disabled="deletingId === wish.id"
                                    class="p-1.5 rounded-lg text-stone-400 hover:text-rose-600 hover:bg-rose-50 transition-colors shrink-0 cursor-pointer disabled:opacity-40"
                                    title="Delete entry"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6" />
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2" />
                                    </svg>
                                </button>
                            </div>

                            <p class="font-serif italic text-base sm:text-[17px] text-[#262f3d] leading-relaxed break-words bg-[#faf8f4] border border-[#eee7d9] rounded-2xl p-4">
                                “{{ wish.message }}”
                            </p>
                        </div>

                        <div class="flex items-center justify-between text-[11px] text-stone-400 pt-1">
                            <span>{{ formatDate(wish.created_at) }}</span>
                            <a
                                v-if="wish.guest?.slug"
                                :href="`/HAMDA/${wish.guest.slug}`"
                                target="_blank"
                                class="text-[#4e8a88] hover:text-[#1d3557] font-semibold"
                            >
                                View Guest Card ↗
                            </a>
                        </div>
                    </article>
                </div>

                <!-- Empty State -->
                <div v-else class="bg-white rounded-3xl border border-[#e8e1d4] py-16 px-6 text-center space-y-2">
                    <p class="font-serif italic text-lg text-[#1d3557]">No guestbook messages found</p>
                    <p class="text-xs text-stone-400">
                        {{ search ? 'Try clearing your search filter.' : 'Feedback and wishes submitted from your concert invitations will appear here privately.' }}
                    </p>
                </div>

                <!-- Pagination -->
                <div v-if="wishes.links && wishes.links.length > 3" class="p-3.5 sm:p-4 rounded-2xl border border-[#e8e1d4] bg-white flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                    <span class="text-stone-500">Showing {{ wishes.from || 0 }} to {{ wishes.to || 0 }} of {{ wishes.total }} notes</span>
                    <div class="flex items-center gap-1 flex-wrap justify-center">
                        <Component
                            :is="link.url ? Link : 'span'"
                            v-for="(link, i) in wishes.links"
                            :key="i"
                            :href="link.url"
                            v-html="link.label"
                            class="px-3 py-1.5 rounded-lg border text-xs font-medium transition-colors"
                            :class="{
                                'bg-[#1d3557] text-white border-[#1d3557]': link.active,
                                'bg-white text-stone-700 border-stone-200 hover:bg-stone-50': !link.active && link.url,
                                'bg-stone-50 text-stone-300 border-stone-100 cursor-not-allowed': !link.url,
                            }"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

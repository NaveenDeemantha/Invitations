<script setup>
import { ref, watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';

const props = defineProps({
    guests: { type: Object, required: true },
    filters: { type: Object, default: () => ({ search: '', status: 'all' }) },
    metrics: { type: Object, required: true },
});

const search = ref(props.filters.search || '');
const currentStatus = ref(props.filters.status || 'all');

let searchTimeout = null;
watch(search, () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => applyFilters(), 350);
});

const setStatus = (status) => {
    currentStatus.value = status;
    applyFilters();
};

const applyFilters = () => {
    router.get(
        route('guests.index'),
        { search: search.value, status: currentStatus.value },
        { preserveState: true, replace: true }
    );
};

// Modals
const showAddModal = ref(false);
const showBulkModal = ref(false);
const showEditModal = ref(false);

const categoryOptions = ['Chief Guest', 'VIP Guest', 'Parent', 'Student Family', 'Alumni', 'Patron', 'General Guest'];

// Add Single Guest Form
const addForm = useForm({
    name: '',
    phone: '',
    custom_greeting: '',
    guest_category: '',
    max_guests: 2,
    notes: '',
});

const submitAdd = () => {
    addForm.post(route('guests.store'), {
        onSuccess: () => {
            showAddModal.value = false;
            addForm.reset();
            addForm.max_guests = 2;
        },
    });
};

// Bulk Add Form
const bulkForm = useForm({
    raw_list: '',
    default_max_guests: 2,
});

const submitBulk = () => {
    bulkForm.post(route('guests.bulk'), {
        onSuccess: () => {
            showBulkModal.value = false;
            bulkForm.reset();
            bulkForm.default_max_guests = 2;
        },
    });
};

// Edit Guest Form
const editForm = useForm({
    id: null,
    name: '',
    phone: '',
    custom_greeting: '',
    guest_category: '',
    max_guests: 2,
    attending_count: 1,
    status: 'pending',
    special_requests: '',
    notes: '',
});

const openEditModal = (guest) => {
    editForm.id = guest.id;
    editForm.name = guest.name;
    editForm.phone = guest.phone || '';
    editForm.custom_greeting = guest.custom_greeting || '';
    editForm.guest_category = guest.guest_category || '';
    editForm.max_guests = guest.max_guests || 2;
    editForm.attending_count = guest.attending_count || 1;
    editForm.status = guest.status;
    editForm.special_requests = guest.special_requests || guest.dietary_notes || '';
    editForm.notes = guest.notes || '';
    showEditModal.value = true;
};

const submitEdit = () => {
    editForm.put(route('guests.update', editForm.id), {
        onSuccess: () => {
            showEditModal.value = false;
        },
    });
};

const deleteGuest = (guest) => {
    if (confirm(`Are you sure you want to delete the concert invitation for ${guest.name}?`)) {
        router.delete(route('guests.destroy', guest.id));
    }
};

// WhatsApp Invitation Language mode: 'en' | 'si'
const inviteLanguage = ref(
    typeof window !== 'undefined' && window.localStorage
        ? window.localStorage.getItem('admin_concert_invite_lang') || 'en'
        : 'en'
);

const setInviteLanguage = (lang) => {
    inviteLanguage.value = lang;
    if (typeof window !== 'undefined' && window.localStorage) {
        window.localStorage.setItem('admin_concert_invite_lang', lang);
    }
};

const getGuestWhatsappUrl = (guest, lang = null) => {
    const target = lang || inviteLanguage.value;
    return target === 'si' ? (guest.whatsapp_url_si || guest.whatsapp_url) : guest.whatsapp_url;
};

const copiedId = ref(null);
const copyLink = (guest, lang = null) => {
    const target = lang || inviteLanguage.value;
    const url = `${guest.invitation_url}?lang=${target}`;
    navigator.clipboard.writeText(url).then(() => {
        copiedId.value = guest.id;
        setTimeout(() => (copiedId.value = null), 2000);
    });
};

const clearSearch = () => {
    search.value = '';
    applyFilters();
};

const updatingStatusId = ref(null);
const quickUpdateStatus = (guest, newStatus) => {
    if (guest.status === newStatus || updatingStatusId.value === guest.id) return;
    updatingStatusId.value = guest.id;
    router.put(
        route('guests.update', guest.id),
        {
            name: guest.name,
            phone: guest.phone,
            custom_greeting: guest.custom_greeting,
            guest_category: guest.guest_category,
            status: newStatus,
            notes: guest.notes,
            special_requests: guest.special_requests || guest.dietary_notes,
            max_guests: guest.max_guests || 2,
            attending_count: newStatus === 'attending' ? (guest.attending_count > 0 ? guest.attending_count : 1) : 0,
        },
        {
            preserveScroll: true,
            onFinish: () => {
                updatingStatusId.value = null;
            },
        }
    );
};

const formatDate = (dateStr) => {
    if (!dateStr) return null;
    try {
        const d = new Date(dateStr);
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
    } catch {
        return dateStr;
    }
};
</script>

<template>
    <Head title="Concert Guest List &amp; Seats" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-2 h-2 rounded-full bg-[#4e8a88]"></span>
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-widest text-stone-500">Concert Guest Directory</span>
                    </div>
                    <h2 class="font-serif text-xl sm:text-2xl font-bold leading-tight text-[#1d3557] mt-0.5 sm:mt-1">
                        Invitees, Seats &amp; Personal Links
                    </h2>
                    <p class="text-xs text-stone-500 mt-0.5 hidden sm:block">
                        Create personalized concert invitations, allocate seats, send via WhatsApp, and track RSVPs
                    </p>
                </div>
                <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 sm:gap-2.5">
                    <button
                        type="button"
                        @click="showBulkModal = true"
                        class="px-3 py-2.5 sm:px-3.5 sm:py-2 rounded-xl bg-white border border-stone-200 text-stone-700 font-medium text-xs shadow-2xs hover:bg-stone-50 transition-colors flex items-center justify-center gap-1.5"
                    >
                        <span>Bulk Import</span>
                    </button>
                    <button
                        type="button"
                        @click="showAddModal = true"
                        class="px-3.5 py-2.5 sm:px-4 sm:py-2 rounded-xl bg-[#1d3557] hover:bg-[#13243b] active:scale-[0.98] text-white font-medium text-xs shadow-2xs transition-all flex items-center justify-center gap-1.5"
                    >
                        <svg class="w-3.5 h-3.5 text-[#e3c37b] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        <span>Add Guest</span>
                    </button>
                </div>
            </div>
        </template>

        <div class="py-5 sm:py-8">
            <div class="mx-auto max-w-7xl px-3.5 sm:px-6 lg:px-8 space-y-5">
                <!-- Filterable Summary Metrics Bar -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                    <div
                        @click="setStatus('all')"
                        class="bg-white p-3.5 sm:p-4 rounded-2xl border cursor-pointer transition-all shadow-[0_2px_8px_rgba(0,0,0,0.02)]"
                        :class="currentStatus === 'all' ? 'border-[#1d3557] ring-2 ring-[#1d3557]' : 'border-[#e8e1d4] hover:border-stone-400'"
                    >
                        <span class="text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-stone-500">Total Invites</span>
                        <div class="font-serif text-2xl font-bold text-[#1d3557] mt-1">{{ metrics.total_guests }}</div>
                        <span class="text-[11px] text-stone-400 block">{{ metrics.opened_count }} opened</span>
                    </div>

                    <div
                        @click="setStatus('attending')"
                        class="bg-white p-3.5 sm:p-4 rounded-2xl border cursor-pointer transition-all shadow-[0_2px_8px_rgba(0,0,0,0.02)]"
                        :class="currentStatus === 'attending' ? 'border-emerald-600 ring-2 ring-emerald-600' : 'border-emerald-100 hover:border-emerald-300'"
                    >
                        <span class="text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-emerald-800">Attending</span>
                        <div class="font-serif text-2xl font-bold text-emerald-900 mt-1">{{ metrics.attending_count }}</div>
                        <span class="text-[11px] text-emerald-700 block">{{ metrics.total_attending_people }} confirmed seats</span>
                    </div>

                    <div
                        @click="setStatus('pending')"
                        class="bg-white p-3.5 sm:p-4 rounded-2xl border cursor-pointer transition-all shadow-[0_2px_8px_rgba(0,0,0,0.02)]"
                        :class="currentStatus === 'pending' ? 'border-amber-600 ring-2 ring-amber-600' : 'border-amber-100 hover:border-amber-300'"
                    >
                        <span class="text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-amber-800">Pending</span>
                        <div class="font-serif text-2xl font-bold text-amber-900 mt-1">{{ metrics.pending_count }}</div>
                        <span class="text-[11px] text-amber-700 block">Awaiting RSVP</span>
                    </div>

                    <div
                        @click="setStatus('declined')"
                        class="bg-white p-3.5 sm:p-4 rounded-2xl border cursor-pointer transition-all shadow-[0_2px_8px_rgba(0,0,0,0.02)]"
                        :class="currentStatus === 'declined' ? 'border-stone-600 ring-2 ring-stone-600' : 'border-[#e8e1d4] hover:border-stone-400'"
                    >
                        <span class="text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-stone-500">Declined</span>
                        <div class="font-serif text-2xl font-bold text-stone-800 mt-1">{{ metrics.declined_count }}</div>
                        <span class="text-[11px] text-stone-400 block">Unable to attend</span>
                    </div>
                </div>

                <!-- Search & Status Tabs -->
                <div class="bg-white p-3 sm:p-4 rounded-2xl border border-[#e8e1d4] space-y-3 sm:space-y-0 sm:flex sm:items-center sm:justify-between sm:gap-4">
                    <div class="relative w-full sm:w-88">
                        <input
                            type="text"
                            v-model="search"
                            placeholder="Search guest name, category, greeting, phone..."
                            class="w-full pl-3.5 pr-9 py-2 text-xs rounded-xl border border-stone-200 focus:border-[#4e8a88] focus:ring-1 focus:ring-[#4e8a88]"
                        />
                        <button v-if="search" type="button" @click="clearSearch" class="absolute inset-y-0 right-0 pr-3 text-stone-400 hover:text-stone-600">✕</button>
                    </div>

                    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
                        <button
                            v-for="st in [
                                { label: 'All', val: 'all', count: metrics.total_guests },
                                { label: 'Attending', val: 'attending', count: metrics.attending_count },
                                { label: 'Pending', val: 'pending', count: metrics.pending_count },
                                { label: 'Declined', val: 'declined', count: metrics.declined_count },
                            ]"
                            :key="st.val"
                            type="button"
                            @click="setStatus(st.val)"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors whitespace-nowrap"
                            :class="currentStatus === st.val ? 'bg-[#1d3557] text-white shadow-2xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'"
                        >
                            {{ st.label }} ({{ st.count }})
                        </button>
                    </div>
                </div>

                <!-- WhatsApp Language Toggle Bar -->
                <div class="bg-gradient-to-r from-emerald-50 via-[#fafcf9] to-white p-3 rounded-2xl border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-[#25D366] text-white flex items-center justify-center text-xs font-bold shrink-0">W</span>
                        <div class="text-xs">
                            <span class="font-bold text-stone-800">WhatsApp Concert Invite Language:</span>
                            <span class="text-stone-500 ml-1 hidden sm:inline">Sets template &amp; opens the digital invitation in that language</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-1 bg-white p-1 rounded-xl border border-emerald-200 self-start sm:self-auto">
                        <button type="button" @click="setInviteLanguage('en')" class="px-3 py-1 rounded-lg text-xs font-bold transition-all" :class="inviteLanguage === 'en' ? 'bg-[#1d3557] text-white' : 'text-stone-600'">
                            English
                        </button>
                        <button type="button" @click="setInviteLanguage('si')" class="px-3 py-1 rounded-lg text-xs font-bold transition-all" :class="inviteLanguage === 'si' ? 'bg-[#25D366] text-white' : 'text-stone-600'">
                            සිංහල
                        </button>
                    </div>
                </div>

                <!-- Mobile Guest Cards -->
                <div class="block md:hidden space-y-3">
                    <div v-for="guest in guests.data" :key="'m-' + guest.id" class="bg-white rounded-2xl border border-[#e8e1d4] p-4 shadow-2xs space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="font-serif font-bold text-[#1d3557] text-base">{{ guest.name }}</h3>
                                <div class="flex items-center gap-1.5 flex-wrap mt-0.5">
                                    <span v-if="guest.guest_category" class="px-2 py-0.5 rounded-full bg-[#faf6ee] border border-[#d4b475]/60 text-[10px] font-semibold text-[#82612b]">
                                        {{ guest.guest_category }}
                                    </span>
                                    <span class="text-[11px] text-stone-500">
                                        Seats: {{ guest.status === 'attending' ? guest.attending_count : 0 }} / {{ guest.max_guests || 2 }}
                                    </span>
                                    <span v-if="guest.opened_at" class="text-[10px] font-semibold text-[#4e8a88]">· Opened</span>
                                </div>
                            </div>
                            <span
                                class="px-2.5 py-1 rounded-full text-[11px] font-semibold capitalize"
                                :class="{
                                    'bg-emerald-50 text-emerald-800 border border-emerald-200': guest.status === 'attending',
                                    'bg-amber-50 text-amber-800 border border-amber-200': guest.status === 'pending',
                                    'bg-stone-100 text-stone-600 border border-stone-200': guest.status === 'declined',
                                }"
                            >
                                {{ guest.status }}
                            </span>
                        </div>

                        <div class="grid grid-cols-5 gap-2">
                            <a :href="getGuestWhatsappUrl(guest)" target="_blank" class="col-span-3 h-10 rounded-xl bg-[#25D366] text-white font-bold text-xs flex items-center justify-center gap-1.5">
                                <span>WhatsApp ({{ inviteLanguage === 'si' ? 'සිං' : 'EN' }})</span>
                            </a>
                            <button type="button" @click="copyLink(guest)" class="col-span-2 h-10 rounded-xl border border-stone-200 bg-white text-stone-700 font-semibold text-xs">
                                {{ copiedId === guest.id ? 'Copied!' : 'Copy Link' }}
                            </button>
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-stone-100 text-xs">
                            <div class="flex items-center gap-2">
                                <a :href="guest.invitation_url" target="_blank" class="text-[#1d3557] font-semibold">Preview ↗</a>
                                <a :href="route('invitation.guest.print', guest.slug)" target="_blank" class="text-[#82612b] font-semibold">Print</a>
                            </div>
                            <div class="flex items-center gap-3">
                                <button type="button" @click="openEditModal(guest)" class="text-stone-700 font-medium">Edit</button>
                                <button type="button" @click="deleteGuest(guest)" class="text-rose-600 font-medium">Delete</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block bg-white rounded-3xl border border-[#e8e1d4] shadow-[0_2px_12px_rgba(0,0,0,0.02)] overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-[#e8e1d4] bg-[#faf8f4] text-[11px] font-semibold text-stone-500 uppercase tracking-wider">
                                    <th class="py-4 px-5">Invitee &amp; Category</th>
                                    <th class="py-4 px-4">Contact</th>
                                    <th class="py-4 px-4">RSVP &amp; Seats</th>
                                    <th class="py-4 px-4">Envelope</th>
                                    <th class="py-4 px-5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f0ece3] text-xs text-stone-700">
                                <tr v-for="guest in guests.data" :key="guest.id" class="hover:bg-[#faf8f4]/80 transition-colors">
                                    <td class="py-4 px-5">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-semibold text-[#1d3557] text-sm">{{ guest.name }}</span>
                                            <span v-if="guest.guest_category" class="px-2 py-0.5 rounded-full bg-[#faf6ee] border border-[#d4b475]/60 text-[10px] font-semibold text-[#82612b]">
                                                {{ guest.guest_category }}
                                            </span>
                                        </div>
                                        <div v-if="guest.custom_greeting && guest.custom_greeting !== guest.name" class="text-[11px] text-[#7a6443] italic mt-0.5">
                                            “{{ guest.custom_greeting }}”
                                        </div>
                                        <div v-if="guest.notes" class="text-[10px] text-stone-400 mt-0.5">Note: {{ guest.notes }}</div>
                                    </td>

                                    <td class="py-4 px-4">
                                        <span v-if="guest.phone" class="font-mono text-xs text-stone-800">{{ guest.phone }}</span>
                                        <span v-else class="text-stone-400 italic">—</span>
                                    </td>

                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold capitalize"
                                                :class="{
                                                    'bg-emerald-50 text-emerald-800 border border-emerald-200/70': guest.status === 'attending',
                                                    'bg-amber-50 text-amber-800 border border-amber-200/70': guest.status === 'pending',
                                                    'bg-stone-100 text-stone-600 border border-stone-200': guest.status === 'declined',
                                                }"
                                            >
                                                {{ guest.status }}
                                            </span>
                                            <span class="text-[11px] font-medium text-stone-600">
                                                {{ guest.status === 'attending' ? `${guest.attending_count || 1} / ${guest.max_guests || 2}` : `Max ${guest.max_guests || 2}` }} seats
                                            </span>
                                        </div>
                                        <div v-if="guest.special_requests || guest.dietary_notes" class="text-[11px] text-[#4e8a88] mt-1 max-w-[180px] truncate" :title="guest.special_requests || guest.dietary_notes">
                                            Req: {{ guest.special_requests || guest.dietary_notes }}
                                        </div>
                                    </td>

                                    <td class="py-4 px-4">
                                        <span v-if="guest.opened_at" class="inline-flex items-center gap-1 text-[11px] text-[#4e8a88] font-semibold" :title="formatDate(guest.opened_at)">
                                            Opened
                                        </span>
                                        <span v-else class="text-[11px] text-stone-400">Unopened</span>
                                    </td>

                                    <td class="py-4 px-5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a
                                                :href="getGuestWhatsappUrl(guest)"
                                                target="_blank"
                                                class="px-2.5 py-1.5 rounded-lg bg-[#25D366] hover:bg-[#20ba59] text-white font-semibold text-[11px] flex items-center gap-1"
                                            >
                                                <span>WhatsApp</span>
                                                <span class="text-[9px] px-1 rounded bg-black/20">{{ inviteLanguage === 'si' ? 'සිං' : 'EN' }}</span>
                                            </a>

                                            <button type="button" @click="copyLink(guest)" class="px-2.5 py-1.5 rounded-lg border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 font-medium text-[11px]">
                                                {{ copiedId === guest.id ? 'Copied!' : 'Copy' }}
                                            </button>

                                            <a :href="guest.invitation_url" target="_blank" class="px-2 py-1.5 rounded-lg border border-stone-200 hover:bg-white text-[#1d3557] text-[11px] font-medium" title="Preview Invitation">
                                                View
                                            </a>

                                            <a :href="route('invitation.guest.print', guest.slug)" target="_blank" class="px-2 py-1.5 rounded-lg border border-[#d4b475]/60 hover:bg-[#faf6ee] text-[#82612b] text-[11px] font-medium" title="Print Personalized Card">
                                                Print
                                            </a>

                                            <button type="button" @click="openEditModal(guest)" class="px-2 py-1.5 rounded-lg hover:bg-stone-100 text-stone-600 text-[11px] font-medium">
                                                Edit
                                            </button>

                                            <button type="button" @click="deleteGuest(guest)" class="px-2 py-1.5 rounded-lg hover:bg-rose-50 text-stone-400 hover:text-rose-600 text-[11px] font-medium">
                                                ✕
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="guests.data.length === 0">
                                    <td colspan="5" class="py-14 text-center text-stone-400 text-xs italic">
                                        No guests found matching your criteria. Click "+ Add Guest" above to create concert invitations.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                <div v-if="guests.links && guests.links.length > 3" class="p-4 rounded-2xl border border-[#e8e1d4] bg-white flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                    <span class="text-stone-500">Showing {{ guests.from || 0 }} to {{ guests.to || 0 }} of {{ guests.total }} guests</span>
                    <div class="flex items-center gap-1 flex-wrap justify-center">
                        <Component
                            :is="link.url ? Link : 'span'"
                            v-for="(link, i) in guests.links"
                            :key="i"
                            :href="link.url"
                            v-html="link.label"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium"
                            :class="{
                                'bg-[#1d3557] text-white': link.active,
                                'text-stone-600 hover:bg-stone-200/70': !link.active && link.url,
                                'text-stone-300 pointer-events-none': !link.url,
                            }"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Guest Modal -->
        <div v-if="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/50 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-[#e8e1d4] max-h-[92vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-stone-100">
                    <div>
                        <h3 class="font-serif text-lg font-bold text-[#1d3557]">Add Concert Guest</h3>
                        <p class="text-xs text-stone-400">Generate a personalized Harmonic Grace 2026 invitation</p>
                    </div>
                    <button @click="showAddModal = false" class="text-stone-400 hover:text-stone-600 p-1">✕</button>
                </div>

                <form @submit.prevent="submitAdd" class="space-y-3.5 text-xs">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Invitee Name *</label>
                        <input type="text" v-model="addForm.name" required placeholder="e.g. Mr. & Mrs. Dilshan Perera" class="w-full py-2 px-3 rounded-xl border border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Custom Salutation on Card (Optional)</label>
                        <input type="text" v-model="addForm.custom_greeting" placeholder="e.g. Chief Guest — Prof. Ananda Wijesekera" class="w-full py-2 px-3 rounded-xl border border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Guest Category</label>
                            <select v-model="addForm.guest_category" class="w-full py-2 px-3 rounded-xl border border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]">
                                <option value="">— Select —</option>
                                <option v-for="c in categoryOptions" :key="c" :value="c">{{ c }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Allocated Seats</label>
                            <input type="number" min="1" max="20" v-model.number="addForm.max_guests" class="w-full py-2 px-3 rounded-xl border border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Phone / WhatsApp Number</label>
                        <input type="tel" v-model="addForm.phone" placeholder="+94771234567" class="w-full py-2 px-3 font-mono rounded-xl border border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Internal Note (Optional)</label>
                        <textarea v-model="addForm.notes" rows="2" placeholder="e.g. Front row VIP, student's parent..." class="w-full py-2 px-3 rounded-xl border border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-stone-100">
                        <button type="button" @click="showAddModal = false" class="px-4 py-2 rounded-xl text-stone-600 hover:bg-stone-100">Cancel</button>
                        <button type="submit" :disabled="addForm.processing" class="px-5 py-2 rounded-xl bg-[#1d3557] hover:bg-[#13243b] text-white font-semibold disabled:opacity-50">
                            {{ addForm.processing ? 'Creating...' : 'Create Invitation' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Bulk Import Modal -->
        <div v-if="showBulkModal" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/50 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-[#e8e1d4]">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-stone-100">
                    <div>
                        <h3 class="font-serif text-lg font-bold text-[#1d3557]">Bulk Import Concert Guests</h3>
                        <p class="text-xs text-stone-400">Add multiple parents, VIPs, or patrons in one step</p>
                    </div>
                    <button @click="showBulkModal = false" class="text-stone-400 hover:text-stone-600 p-1">✕</button>
                </div>

                <p class="text-xs text-stone-600 mb-3">
                    One guest per line: <code class="bg-stone-100 px-1.5 py-0.5 rounded">Name, Phone, Seats, Category</code>
                </p>

                <form @submit.prevent="submitBulk" class="space-y-4 text-xs">
                    <textarea
                        v-model="bulkForm.raw_list"
                        rows="6"
                        required
                        placeholder="Prof. Ananda Wijesekera, +94771234567, 2, Chief Guest&#10;Mr. & Mrs. Silva, +94779876543, 4, Parent&#10;Ms. Nimali Perera, , 2, Alumni"
                        class="w-full font-mono text-xs p-3 rounded-xl border border-stone-200 bg-[#faf8f4]"
                    ></textarea>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-stone-100">
                        <button type="button" @click="showBulkModal = false" class="px-4 py-2 rounded-xl text-stone-600 hover:bg-stone-100">Cancel</button>
                        <button type="submit" :disabled="bulkForm.processing" class="px-5 py-2 rounded-xl bg-[#1d3557] text-white font-semibold disabled:opacity-50">
                            {{ bulkForm.processing ? 'Importing...' : 'Import Guests' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Guest Modal -->
        <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/50 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-[#e8e1d4] max-h-[92vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-stone-100">
                    <div>
                        <h3 class="font-serif text-lg font-bold text-[#1d3557]">Edit Guest &amp; Seats</h3>
                        <p class="text-xs text-stone-400">Update seat allocation, category, or RSVP status</p>
                    </div>
                    <button @click="showEditModal = false" class="text-stone-400 hover:text-stone-600 p-1">✕</button>
                </div>

                <form @submit.prevent="submitEdit" class="space-y-3.5 text-xs">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Invitee Name</label>
                        <input type="text" v-model="editForm.name" required class="w-full py-2 px-3 rounded-xl border border-stone-200" />
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Custom Salutation</label>
                        <input type="text" v-model="editForm.custom_greeting" class="w-full py-2 px-3 rounded-xl border border-stone-200" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Category</label>
                            <select v-model="editForm.guest_category" class="w-full py-2 px-3 rounded-xl border border-stone-200">
                                <option value="">— None —</option>
                                <option v-for="c in categoryOptions" :key="c" :value="c">{{ c }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Phone / WhatsApp</label>
                            <input type="tel" v-model="editForm.phone" class="w-full py-2 px-3 font-mono rounded-xl border border-stone-200" />
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-2.5">
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">RSVP Status</label>
                            <select v-model="editForm.status" class="w-full py-2 px-2 rounded-xl border border-stone-200">
                                <option value="pending">Pending</option>
                                <option value="attending">Attending</option>
                                <option value="declined">Declined</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Max Seats</label>
                            <input type="number" min="1" max="20" v-model.number="editForm.max_guests" class="w-full py-2 px-2.5 rounded-xl border border-stone-200" />
                        </div>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Confirmed</label>
                            <input type="number" min="0" max="20" v-model.number="editForm.attending_count" class="w-full py-2 px-2.5 rounded-xl border border-stone-200" />
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Seating / Special Requests</label>
                        <input type="text" v-model="editForm.special_requests" placeholder="e.g. Aisle seat, wheelchair access" class="w-full py-2 px-3 rounded-xl border border-stone-200" />
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Internal Notes</label>
                        <textarea v-model="editForm.notes" rows="2" class="w-full py-2 px-3 rounded-xl border border-stone-200"></textarea>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-stone-100">
                        <button type="button" @click="showEditModal = false" class="px-4 py-2 rounded-xl text-stone-600 hover:bg-stone-100">Cancel</button>
                        <button type="submit" :disabled="editForm.processing" class="px-5 py-2 rounded-xl bg-[#1d3557] text-white font-semibold disabled:opacity-50">
                            {{ editForm.processing ? 'Saving...' : 'Save Changes' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

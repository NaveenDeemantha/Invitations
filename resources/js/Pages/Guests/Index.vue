<script setup>
import { ref, watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';

const props = defineProps({
    guests: { type: Object, required: true },
    filters: { type: Object, default: () => ({ search: '', status: 'all', category: 'all' }) },
    metrics: { type: Object, required: true },
    generalUrl: { type: String, default: '/HAMDA' },
});

const search = ref(props.filters.search || '');
const currentStatus = ref(props.filters.status || 'all');
const currentCategory = ref(props.filters.category || 'all');

const categoryOptions = ['Chief Guest', 'VIP Guest', 'Parent', 'Student Family', 'Alumni', 'Patron', 'General Guest'];

let searchTimeout = null;
watch(search, () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => applyFilters(), 320);
});

const setStatus = (status) => {
    currentStatus.value = status;
    applyFilters();
};

const setCategory = (category) => {
    currentCategory.value = category;
    applyFilters();
};

const applyFilters = () => {
    router.get(
        route('guests.index'),
        {
            search: search.value || undefined,
            status: currentStatus.value !== 'all' ? currentStatus.value : undefined,
            category: currentCategory.value !== 'all' ? currentCategory.value : undefined,
        },
        { preserveState: true, replace: true }
    );
};

const clearFilters = () => {
    search.value = '';
    currentStatus.value = 'all';
    currentCategory.value = 'all';
    applyFilters();
};

// Modals
const showAddModal = ref(false);
const showBulkModal = ref(false);
const showEditModal = ref(false);

// Add Single Guest Form
const addForm = useForm({
    name: '',
    phone: '',
    custom_greeting: '',
    guest_category: '',
    notes: '',
});

const submitAdd = () => {
    addForm.post(route('guests.store'), {
        preserveScroll: true,
        onSuccess: () => {
            showAddModal.value = false;
            addForm.reset();
        },
    });
};

// Bulk Add Form
const bulkForm = useForm({
    raw_list: '',
});

const submitBulk = () => {
    bulkForm.post(route('guests.bulk'), {
        preserveScroll: true,
        onSuccess: () => {
            showBulkModal.value = false;
            bulkForm.reset();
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
    editForm.status = guest.status;
    editForm.special_requests = guest.special_requests || guest.dietary_notes || '';
    editForm.notes = guest.notes || '';
    showEditModal.value = true;
};

const submitEdit = () => {
    editForm.put(route('guests.update', editForm.id), {
        preserveScroll: true,
        onSuccess: () => {
            showEditModal.value = false;
        },
    });
};

const deleteGuest = (guest) => {
    if (confirm(`Delete the concert invitation for ${guest.name}?`)) {
        router.delete(route('guests.destroy', guest.id), { preserveScroll: true });
    }
};

const copiedId = ref(null);
const copyLink = (guest) => {
    navigator.clipboard.writeText(guest.invitation_url).then(() => {
        copiedId.value = guest.id;
        setTimeout(() => (copiedId.value = null), 2000);
    });
};

const copiedGeneral = ref(false);
const copyGeneralLink = () => {
    navigator.clipboard.writeText(props.generalUrl).then(() => {
        copiedGeneral.value = true;
        setTimeout(() => (copiedGeneral.value = false), 2000);
    });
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
    <Head title="Concert Guest Directory" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-2 h-2 rounded-full bg-[#4e8a88]"></span>
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-widest text-stone-500">Concert Guest Directory</span>
                    </div>
                    <h2 class="font-serif text-xl sm:text-2xl font-bold leading-tight text-[#1d3557] mt-0.5 sm:mt-1">
                        Invitees &amp; Personal Links
                    </h2>
                    <p class="text-xs text-stone-500 mt-0.5 hidden sm:block">
                        Create personalized /HAMDA invitations, send via WhatsApp, track opens &amp; RSVPs, and export CSV
                    </p>
                </div>
                <div class="grid grid-cols-3 sm:flex sm:items-center gap-2">
                    <a
                        :href="route('guests.export')"
                        class="px-3 py-2.5 sm:py-2 rounded-xl bg-white border border-stone-200 text-stone-700 font-medium text-xs shadow-2xs hover:bg-stone-50 transition-colors flex items-center justify-center gap-1.5"
                    >
                        <svg class="w-3.5 h-3.5 text-stone-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="7 10 12 15 17 10" />
                            <line x1="12" y1="15" x2="12" y2="3" />
                        </svg>
                        <span>CSV</span>
                    </a>
                    <button
                        type="button"
                        @click="showBulkModal = true"
                        class="px-3 py-2.5 sm:px-3.5 sm:py-2 rounded-xl bg-white border border-stone-200 text-stone-700 font-medium text-xs shadow-2xs hover:bg-stone-50 transition-colors flex items-center justify-center gap-1.5 cursor-pointer"
                    >
                        <span>Bulk Import</span>
                    </button>
                    <button
                        type="button"
                        @click="showAddModal = true"
                        class="px-3 py-2.5 sm:px-4 sm:py-2 rounded-xl bg-[#1d3557] hover:bg-[#13243b] active:scale-[0.98] text-white font-semibold text-xs shadow-2xs transition-all flex items-center justify-center gap-1.5 cursor-pointer"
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
            <div class="mx-auto max-w-7xl px-3.5 sm:px-6 lg:px-8 space-y-4 sm:space-y-5">
                <!-- Filterable Summary Metrics Bar -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-4">
                    <button
                        type="button"
                        @click="setStatus('all')"
                        class="text-left bg-white p-3.5 sm:p-4 rounded-2xl border cursor-pointer transition-all shadow-[0_2px_8px_rgba(0,0,0,0.02)]"
                        :class="currentStatus === 'all' ? 'border-[#1d3557] ring-2 ring-[#1d3557]/80' : 'border-[#e8e1d4] hover:border-stone-400'"
                    >
                        <span class="text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-stone-500">All Guests</span>
                        <div class="font-serif text-2xl font-bold text-[#1d3557] mt-1">{{ metrics.total_guests }}</div>
                        <span class="text-[11px] text-stone-400 block">{{ metrics.opened_count }} opened</span>
                    </button>

                    <button
                        type="button"
                        @click="setStatus('attending')"
                        class="text-left bg-white p-3.5 sm:p-4 rounded-2xl border cursor-pointer transition-all shadow-[0_2px_8px_rgba(0,0,0,0.02)]"
                        :class="currentStatus === 'attending' ? 'border-emerald-700 ring-2 ring-emerald-700/80' : 'border-emerald-100 hover:border-emerald-300'"
                    >
                        <span class="text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-emerald-800">Attending</span>
                        <div class="font-serif text-2xl font-bold text-emerald-900 mt-1">{{ metrics.attending_count }}</div>
                        <span class="text-[11px] text-emerald-700 block">Confirmed RSVPs</span>
                    </button>

                    <button
                        type="button"
                        @click="setStatus('pending')"
                        class="text-left bg-white p-3.5 sm:p-4 rounded-2xl border cursor-pointer transition-all shadow-[0_2px_8px_rgba(0,0,0,0.02)]"
                        :class="currentStatus === 'pending' ? 'border-amber-600 ring-2 ring-amber-600/80' : 'border-amber-100 hover:border-amber-300'"
                    >
                        <span class="text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-amber-800">Pending</span>
                        <div class="font-serif text-2xl font-bold text-amber-900 mt-1">{{ metrics.pending_count }}</div>
                        <span class="text-[11px] text-amber-700 block">Awaiting RSVP</span>
                    </button>

                    <button
                        type="button"
                        @click="setStatus('declined')"
                        class="text-left bg-white p-3.5 sm:p-4 rounded-2xl border cursor-pointer transition-all shadow-[0_2px_8px_rgba(0,0,0,0.02)]"
                        :class="currentStatus === 'declined' ? 'border-stone-600 ring-2 ring-stone-600/80' : 'border-[#e8e1d4] hover:border-stone-400'"
                    >
                        <span class="text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-stone-500">Declined</span>
                        <div class="font-serif text-2xl font-bold text-stone-800 mt-1">{{ metrics.declined_count }}</div>
                        <span class="text-[11px] text-stone-400 block">Unable to attend</span>
                    </button>
                </div>

                <!-- Search, Category Filter & General Link Strip -->
                <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-[#e8e1d4] flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-1">
                        <div class="relative flex-1 sm:max-w-sm">
                            <input
                                type="text"
                                v-model="search"
                                placeholder="Search name, category, salutation, phone..."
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

                        <select
                            :value="currentCategory"
                            @change="setCategory($event.target.value)"
                            class="py-2.5 sm:py-2 px-3 text-xs rounded-xl border border-stone-200 focus:border-[#4e8a88] focus:ring-1 focus:ring-[#4e8a88] bg-white text-stone-700"
                        >
                            <option value="all">All Categories</option>
                            <option v-for="c in categoryOptions" :key="c" :value="c">{{ c }}</option>
                        </select>

                        <button
                            v-if="search || currentStatus !== 'all' || currentCategory !== 'all'"
                            type="button"
                            @click="clearFilters"
                            class="px-3 py-2 rounded-xl text-xs font-medium text-stone-500 hover:text-stone-800 hover:bg-stone-100 transition-colors cursor-pointer"
                        >
                            Reset
                        </button>
                    </div>

                    <!-- Quick Copy General /HAMDA Link -->
                    <div class="flex items-center justify-between sm:justify-end gap-2 pt-2 lg:pt-0 border-t lg:border-t-0 border-stone-100">
                        <span class="text-[11px] text-stone-500">General link:</span>
                        <button
                            type="button"
                            @click="copyGeneralLink"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold border transition-colors cursor-pointer"
                            :class="copiedGeneral
                                ? 'bg-emerald-600 text-white border-emerald-600'
                                : 'bg-[#faf6ee] hover:bg-[#f2ead8] text-[#1d3557] border-[#d4b475]/65'"
                        >
                            {{ copiedGeneral ? 'Copied /HAMDA!' : 'Copy /HAMDA Link' }}
                        </button>
                    </div>
                </div>

                <!-- Mobile Guest Cards -->
                <div class="block lg:hidden space-y-3">
                    <div v-for="guest in guests.data" :key="'m-' + guest.id" class="bg-white rounded-2xl border border-[#e8e1d4] p-4 shadow-2xs space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h3 class="font-serif font-bold text-[#1d3557] text-base leading-snug">{{ guest.name }}</h3>
                                <p v-if="guest.custom_greeting && guest.custom_greeting !== guest.name" class="text-[11px] text-[#7a6443] italic mt-0.5 truncate">
                                    “{{ guest.custom_greeting }}”
                                </p>
                                <div class="flex items-center gap-1.5 flex-wrap mt-1">
                                    <span v-if="guest.guest_category" class="px-2 py-0.5 rounded-full bg-[#faf6ee] border border-[#d4b475]/60 text-[10px] font-semibold text-[#82612b]">
                                        {{ guest.guest_category }}
                                    </span>
                                    <span v-if="guest.phone" class="text-[11px] font-mono text-stone-500">{{ guest.phone }}</span>
                                    <span v-if="guest.opened_at" class="text-[10px] font-semibold text-[#4e8a88]">· Opened</span>
                                </div>
                            </div>
                        </div>

                        <!-- 1-Tap Quick RSVP Status Selector -->
                        <div class="grid grid-cols-3 gap-1.5 bg-[#faf8f4] p-1 rounded-xl border border-[#eae2d3]">
                            <button
                                v-for="st in ['attending', 'pending', 'declined']"
                                :key="st"
                                type="button"
                                :disabled="updatingStatusId === guest.id"
                                @click="quickUpdateStatus(guest, st)"
                                class="py-1.5 rounded-lg text-[11px] font-semibold capitalize transition-all cursor-pointer"
                                :class="guest.status === st
                                    ? (st === 'attending'
                                        ? 'bg-emerald-600 text-white shadow-xs'
                                        : st === 'pending'
                                            ? 'bg-amber-500 text-white shadow-xs'
                                            : 'bg-stone-600 text-white shadow-xs')
                                    : 'text-stone-500 hover:text-stone-800'"
                            >
                                {{ st }}
                            </button>
                        </div>

                        <p v-if="guest.special_requests || guest.dietary_notes" class="text-[11px] text-[#3c7674] bg-[#f4faf9] border border-[#cde6e4] rounded-lg px-2.5 py-1.5">
                            Note: {{ guest.special_requests || guest.dietary_notes }}
                        </p>

                        <!-- Primary Mobile Actions -->
                        <div class="grid grid-cols-5 gap-2">
                            <a :href="guest.whatsapp_url" target="_blank" class="col-span-3 h-10 rounded-xl bg-[#25D366] hover:bg-[#20ba59] active:scale-[0.98] text-white font-bold text-xs flex items-center justify-center gap-1.5 shadow-2xs transition-all">
                                <span>Send WhatsApp</span>
                            </a>
                            <button
                                type="button"
                                @click="copyLink(guest)"
                                class="col-span-2 h-10 rounded-xl border font-semibold text-xs active:scale-[0.98] transition-all cursor-pointer"
                                :class="copiedId === guest.id ? 'bg-emerald-50 border-emerald-300 text-emerald-800' : 'border-stone-200 bg-white text-stone-700'"
                            >
                                {{ copiedId === guest.id ? 'Copied!' : 'Copy Link' }}
                            </button>
                        </div>

                        <!-- Secondary Mobile Links -->
                        <div class="flex items-center justify-between pt-2.5 border-t border-stone-100 text-xs">
                            <div class="flex items-center gap-3.5">
                                <a :href="guest.invitation_url" target="_blank" class="text-[#1d3557] font-semibold">Open ↗</a>
                                <a :href="route('invitation.guest.print', guest.slug)" target="_blank" class="text-[#82612b] font-semibold">Print Card</a>
                            </div>
                            <div class="flex items-center gap-3.5">
                                <button type="button" @click="openEditModal(guest)" class="text-stone-700 font-medium cursor-pointer">Edit</button>
                                <button type="button" @click="deleteGuest(guest)" class="text-rose-600 font-medium cursor-pointer">Delete</button>
                            </div>
                        </div>
                    </div>

                    <div v-if="guests.data.length === 0" class="bg-white rounded-2xl border border-[#e8e1d4] p-10 text-center text-stone-400 text-xs italic">
                        No guests match your filter. Tap "+ Add Guest" above to create personalized concert invitations.
                    </div>
                </div>

                <!-- Desktop Table -->
                <div class="hidden lg:block bg-white rounded-3xl border border-[#e8e1d4] shadow-[0_2px_12px_rgba(0,0,0,0.02)] overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-[#e8e1d4] bg-[#faf8f4] text-[11px] font-semibold text-stone-500 uppercase tracking-wider">
                                    <th class="py-4 px-5">Invitee &amp; Category</th>
                                    <th class="py-4 px-4">Contact</th>
                                    <th class="py-4 px-4">RSVP Status</th>
                                    <th class="py-4 px-4">Opened</th>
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
                                        <div v-if="guest.special_requests || guest.dietary_notes" class="text-[11px] text-[#3c7674] mt-0.5 max-w-[260px] truncate" :title="guest.special_requests || guest.dietary_notes">
                                            Guest Note: {{ guest.special_requests || guest.dietary_notes }}
                                        </div>
                                        <div v-if="guest.notes" class="text-[10px] text-stone-400 mt-0.5">Internal: {{ guest.notes }}</div>
                                    </td>

                                    <td class="py-4 px-4">
                                        <span v-if="guest.phone" class="font-mono text-xs text-stone-800">{{ guest.phone }}</span>
                                        <span v-else class="text-stone-400 italic">—</span>
                                    </td>

                                    <td class="py-4 px-4">
                                        <select
                                            :value="guest.status"
                                            :disabled="updatingStatusId === guest.id"
                                            @change="quickUpdateStatus(guest, $event.target.value)"
                                            class="py-1 pl-2.5 pr-7 rounded-full text-[11px] font-semibold border cursor-pointer focus:ring-1 focus:ring-[#1d3557]"
                                            :class="{
                                                'bg-emerald-50 text-emerald-800 border-emerald-200': guest.status === 'attending',
                                                'bg-amber-50 text-amber-800 border-amber-200': guest.status === 'pending',
                                                'bg-stone-100 text-stone-600 border-stone-200': guest.status === 'declined',
                                            }"
                                        >
                                            <option value="attending">Attending</option>
                                            <option value="pending">Pending</option>
                                            <option value="declined">Declined</option>
                                        </select>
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
                                                :href="guest.whatsapp_url"
                                                target="_blank"
                                                class="px-2.5 py-1.5 rounded-lg bg-[#25D366] hover:bg-[#20ba59] text-white font-semibold text-[11px] flex items-center gap-1"
                                            >
                                                <span>WhatsApp</span>
                                            </a>

                                            <button
                                                type="button"
                                                @click="copyLink(guest)"
                                                class="px-2.5 py-1.5 rounded-lg border font-medium text-[11px] cursor-pointer transition-colors"
                                                :class="copiedId === guest.id ? 'border-emerald-300 bg-emerald-50 text-emerald-800' : 'border-stone-200 bg-white hover:bg-stone-50 text-stone-700'"
                                            >
                                                {{ copiedId === guest.id ? 'Copied!' : 'Copy' }}
                                            </button>

                                            <a :href="guest.invitation_url" target="_blank" class="px-2.5 py-1.5 rounded-lg border border-stone-200 hover:bg-white text-[#1d3557] text-[11px] font-medium" title="Open Invitation">
                                                Open
                                            </a>

                                            <a :href="route('invitation.guest.print', guest.slug)" target="_blank" class="px-2.5 py-1.5 rounded-lg border border-[#d4b475]/60 hover:bg-[#faf6ee] text-[#82612b] text-[11px] font-medium" title="Print Personalized Card">
                                                Print
                                            </a>

                                            <button type="button" @click="openEditModal(guest)" class="px-2.5 py-1.5 rounded-lg hover:bg-stone-100 text-stone-600 text-[11px] font-medium cursor-pointer">
                                                Edit
                                            </button>

                                            <button type="button" @click="deleteGuest(guest)" class="px-2 py-1.5 rounded-lg hover:bg-rose-50 text-stone-400 hover:text-rose-600 text-[11px] font-medium cursor-pointer" title="Delete Guest">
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
                <div v-if="guests.links && guests.links.length > 3" class="p-3.5 sm:p-4 rounded-2xl border border-[#e8e1d4] bg-white flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                    <span class="text-stone-500">Showing {{ guests.from || 0 }} to {{ guests.to || 0 }} of {{ guests.total }} guests</span>
                    <div class="flex items-center gap-1 flex-wrap justify-center">
                        <Component
                            :is="link.url ? Link : 'span'"
                            v-for="(link, i) in guests.links"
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

        <!-- Add Guest Modal (Bottom Sheet on Mobile, Centered Card on Desktop) -->
        <div
            v-if="showAddModal"
            @click.self="showAddModal = false"
            class="fixed inset-0 z-50 flex items-end sm:items-center justify-center sm:p-4 bg-black/50 backdrop-blur-xs"
        >
            <div class="bg-white rounded-t-3xl sm:rounded-3xl max-w-md w-full p-5 sm:p-6 shadow-2xl border border-[#e8e1d4] max-h-[90dvh] overflow-y-auto">
                <div class="w-10 h-1 rounded-full bg-stone-200 mx-auto mb-4 sm:hidden"></div>
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-stone-100">
                    <div>
                        <h3 class="font-serif text-lg font-bold text-[#1d3557]">Add Concert Invitee</h3>
                        <p class="text-xs text-stone-400">Generates a personal /HAMDA link &amp; WhatsApp invite</p>
                    </div>
                    <button type="button" @click="showAddModal = false" class="text-stone-400 hover:text-stone-600 p-1.5 cursor-pointer">✕</button>
                </div>

                <form @submit.prevent="submitAdd" class="space-y-3.5 text-xs">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Invitee Name *</label>
                        <input type="text" v-model="addForm.name" required placeholder="e.g. Mr. & Mrs. Dilshan Perera" class="w-full py-2.5 px-3 rounded-xl border border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Card Salutation (Optional)</label>
                        <input type="text" v-model="addForm.custom_greeting" placeholder="e.g. Chief Guest — Prof. Ananda Wijesekera" class="w-full py-2.5 px-3 rounded-xl border border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Guest Category</label>
                            <select v-model="addForm.guest_category" class="w-full py-2.5 px-3 rounded-xl border border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]">
                                <option value="">— Select —</option>
                                <option v-for="c in categoryOptions" :key="c" :value="c">{{ c }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Phone / WhatsApp</label>
                            <input type="tel" v-model="addForm.phone" placeholder="+94771234567" class="w-full py-2.5 px-3 font-mono rounded-xl border border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Internal Note (Optional)</label>
                        <textarea v-model="addForm.notes" rows="2" placeholder="e.g. Student's parent, guest choreographer..." class="w-full py-2 px-3 rounded-xl border border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-stone-100">
                        <button type="button" @click="showAddModal = false" class="px-4 py-2.5 rounded-xl text-stone-600 hover:bg-stone-100 cursor-pointer">Cancel</button>
                        <button type="submit" :disabled="addForm.processing" class="px-5 py-2.5 rounded-xl bg-[#1d3557] hover:bg-[#13243b] text-white font-semibold disabled:opacity-50 cursor-pointer">
                            {{ addForm.processing ? 'Creating...' : 'Create Invitation' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Bulk Import Modal -->
        <div
            v-if="showBulkModal"
            @click.self="showBulkModal = false"
            class="fixed inset-0 z-50 flex items-end sm:items-center justify-center sm:p-4 bg-black/50 backdrop-blur-xs"
        >
            <div class="bg-white rounded-t-3xl sm:rounded-3xl max-w-lg w-full p-5 sm:p-6 shadow-2xl border border-[#e8e1d4] max-h-[90dvh] overflow-y-auto">
                <div class="w-10 h-1 rounded-full bg-stone-200 mx-auto mb-4 sm:hidden"></div>
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-stone-100">
                    <div>
                        <h3 class="font-serif text-lg font-bold text-[#1d3557]">Bulk Import Concert Guests</h3>
                        <p class="text-xs text-stone-400">Add multiple parents, VIPs, or patrons in one step</p>
                    </div>
                    <button type="button" @click="showBulkModal = false" class="text-stone-400 hover:text-stone-600 p-1.5 cursor-pointer">✕</button>
                </div>

                <p class="text-xs text-stone-600 mb-3">
                    One guest per line: <code class="bg-stone-100 px-1.5 py-0.5 rounded">Name, Phone, Category</code>
                </p>

                <form @submit.prevent="submitBulk" class="space-y-4 text-xs">
                    <textarea
                        v-model="bulkForm.raw_list"
                        rows="6"
                        required
                        placeholder="Prof. Ananda Wijesekera, +94771234567, Chief Guest&#10;Mr. & Mrs. Silva, +94779876543, Parent&#10;Ms. Nimali Perera, , Alumni"
                        class="w-full font-mono text-xs p-3 rounded-xl border border-stone-200 bg-[#faf8f4]"
                    ></textarea>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-stone-100">
                        <button type="button" @click="showBulkModal = false" class="px-4 py-2.5 rounded-xl text-stone-600 hover:bg-stone-100 cursor-pointer">Cancel</button>
                        <button type="submit" :disabled="bulkForm.processing" class="px-5 py-2.5 rounded-xl bg-[#1d3557] text-white font-semibold disabled:opacity-50 cursor-pointer">
                            {{ bulkForm.processing ? 'Importing...' : 'Import Guests' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Guest Modal -->
        <div
            v-if="showEditModal"
            @click.self="showEditModal = false"
            class="fixed inset-0 z-50 flex items-end sm:items-center justify-center sm:p-4 bg-black/50 backdrop-blur-xs"
        >
            <div class="bg-white rounded-t-3xl sm:rounded-3xl max-w-md w-full p-5 sm:p-6 shadow-2xl border border-[#e8e1d4] max-h-[90dvh] overflow-y-auto">
                <div class="w-10 h-1 rounded-full bg-stone-200 mx-auto mb-4 sm:hidden"></div>
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-stone-100">
                    <div>
                        <h3 class="font-serif text-lg font-bold text-[#1d3557]">Edit Guest Details</h3>
                        <p class="text-xs text-stone-400">Update salutation, category, contact, or RSVP status</p>
                    </div>
                    <button type="button" @click="showEditModal = false" class="text-stone-400 hover:text-stone-600 p-1.5 cursor-pointer">✕</button>
                </div>

                <form @submit.prevent="submitEdit" class="space-y-3.5 text-xs">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Invitee Name *</label>
                        <input type="text" v-model="editForm.name" required class="w-full py-2.5 px-3 rounded-xl border border-stone-200" />
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Card Salutation</label>
                        <input type="text" v-model="editForm.custom_greeting" class="w-full py-2.5 px-3 rounded-xl border border-stone-200" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Category</label>
                            <select v-model="editForm.guest_category" class="w-full py-2.5 px-3 rounded-xl border border-stone-200">
                                <option value="">— None —</option>
                                <option v-for="c in categoryOptions" :key="c" :value="c">{{ c }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">RSVP Status</label>
                            <select v-model="editForm.status" class="w-full py-2.5 px-3 rounded-xl border border-stone-200">
                                <option value="pending">Pending</option>
                                <option value="attending">Attending</option>
                                <option value="declined">Declined</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Phone / WhatsApp</label>
                        <input type="tel" v-model="editForm.phone" class="w-full py-2.5 px-3 font-mono rounded-xl border border-stone-200" />
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Guest Note</label>
                        <input type="text" v-model="editForm.special_requests" placeholder="Note submitted by guest" class="w-full py-2.5 px-3 rounded-xl border border-stone-200" />
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Internal Notes</label>
                        <textarea v-model="editForm.notes" rows="2" class="w-full py-2 px-3 rounded-xl border border-stone-200"></textarea>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-stone-100">
                        <button type="button" @click="showEditModal = false" class="px-4 py-2.5 rounded-xl text-stone-600 hover:bg-stone-100 cursor-pointer">Cancel</button>
                        <button type="submit" :disabled="editForm.processing" class="px-5 py-2.5 rounded-xl bg-[#1d3557] text-white font-semibold disabled:opacity-50 cursor-pointer">
                            {{ editForm.processing ? 'Saving...' : 'Save Changes' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    settings: { type: Object, required: true },
});

const form = useForm({
    academy_name: props.settings.academy_name || 'Harmonious Academy of Music, Dance & Art',
    academy_name_si: props.settings.academy_name_si || 'හාමෝනියස් සංගීත, නර්තන හා කලා ඇකඩමිය',
    concert_title: props.settings.concert_title || 'HARMONIC GRACE 2026',
    concert_title_si: props.settings.concert_title_si || 'හාමෝනික් ග්‍රේස් 2026',
    concert_tagline: props.settings.concert_tagline || 'Artistry in every note & gesture',
    concert_tagline_si: props.settings.concert_tagline_si || 'සෑම ස්වරයකම සහ චලනයකම කලාත්මක බව',
    concert_date: props.settings.concert_date || '2026-12-27 14:00:00',
    concert_time: props.settings.concert_time || '2.00 P.M ONWARDS',
    venue_name: props.settings.venue_name || 'Hall De Galle',
    venue_address: props.settings.venue_address || 'Galle, Sri Lanka',
    venue_map_url: props.settings.venue_map_url || 'https://maps.google.com/?q=Hall+De+Galle+Galle+Sri+Lanka',
    rsvp_phone: props.settings.rsvp_phone || '+94 77 123 4567',
    rsvp_contact_name: props.settings.rsvp_contact_name || 'Academy Secretariat',
    rsvp_deadline: props.settings.rsvp_deadline || '20th December 2026',
    about_concert: props.settings.about_concert || '',
    music_url: props.settings.music_url || '/music/concert.mp3',
    whatsapp_template: props.settings.whatsapp_template || '',
    whatsapp_template_si: props.settings.whatsapp_template_si || '',
    events: Array.isArray(props.settings.events) ? JSON.parse(JSON.stringify(props.settings.events)) : [],
});

const activeTemplateTab = ref('en');

const addEvent = () => {
    form.events.push({
        name: 'NEW PROGRAMME SEGMENT',
        date: '27th December 2026',
        time: '3:00 PM',
        venue: `Main Auditorium, ${form.venue_name}`,
        dress_code: 'Instrumental & Vocal Performance',
        tag: 'Showcase',
        icon: 'music',
    });
};

const removeEvent = (index) => {
    form.events.splice(index, 1);
};

const submit = () => {
    form.post(route('settings.update'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Concert Settings &amp; Programme" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-2 h-2 rounded-full bg-[#4e8a88]"></span>
                        <span class="text-[11px] font-semibold uppercase tracking-widest text-stone-500">Concert Configuration</span>
                    </div>
                    <h2 class="font-serif text-2xl font-bold leading-tight text-[#1d3557] mt-1">
                        Concert Details, Programme &amp; Templates
                    </h2>
                    <p class="text-xs text-stone-500 mt-0.5">
                        Customize academy identity, concert schedule, Hall De Galle venue details, and bilingual WhatsApp messages
                    </p>
                </div>
                <div>
                    <button
                        type="button"
                        @click="submit"
                        :disabled="form.processing"
                        class="px-5 py-2.5 rounded-xl bg-[#1d3557] hover:bg-[#13243b] text-white text-xs font-semibold shadow-2xs disabled:opacity-50 transition-colors"
                    >
                        {{ form.processing ? 'Saving...' : 'Save Settings' }}
                    </button>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-7">
                <form @submit.prevent="submit" novalidate class="space-y-7">
                    <!-- Success / Error Banners -->
                    <div v-if="form.recentlySuccessful" class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium">
                        Concert details, programme, and WhatsApp templates saved successfully!
                    </div>
                    <div v-if="form.hasErrors" class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs space-y-1">
                        <p class="font-bold">Please review the errors below:</p>
                        <ul class="list-disc list-inside">
                            <li v-for="(err, key) in form.errors" :key="key">{{ err }}</li>
                        </ul>
                    </div>

                    <!-- Academy & Concert Identity -->
                    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#e8e1d4] space-y-5">
                        <div class="border-b border-[#f0ece3] pb-4 flex items-center justify-between">
                            <div>
                                <h3 class="font-serif text-lg font-bold text-[#1d3557]">Academy &amp; Concert Identity</h3>
                                <p class="text-xs text-stone-500 mt-0.5">Displayed on the watercolor invitation card, envelope cover, print card, and social previews</p>
                            </div>
                            <span class="text-[10px] font-semibold uppercase tracking-widest text-[#4e8a88] bg-[#4e8a88]/10 px-2.5 py-1 rounded-full">Identity</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Academy Name (English) *</label>
                                <input type="text" v-model="form.academy_name" required class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Academy Name (සිංහල)</label>
                                <input type="text" v-model="form.academy_name_si" class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Concert Title (English) *</label>
                                <input type="text" v-model="form.concert_title" required class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Concert Title (සිංහල)</label>
                                <input type="text" v-model="form.concert_title_si" class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Tagline / Theme (English)</label>
                                <input type="text" v-model="form.concert_tagline" class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Tagline / Theme (සිංහල)</label>
                                <input type="text" v-model="form.concert_tagline_si" class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-stone-700 mb-1">About the Concert (Welcome Note)</label>
                                <textarea v-model="form.about_concert" rows="3" class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]"></textarea>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-stone-700 mb-1">Background Concert Music Path or URL (MP3)</label>
                                <input type="text" v-model="form.music_url" placeholder="/music/concert.mp3" class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                                <p class="text-[11px] text-stone-400 mt-1">Place a custom track at <code>public/music/concert.mp3</code> or paste any direct MP3 URL. If unavailable, a gentle classical chamber arpeggio plays automatically.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Date, Time, Venue & RSVP Contact -->
                    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#e8e1d4] space-y-5">
                        <div class="border-b border-[#f0ece3] pb-4 flex items-center justify-between">
                            <div>
                                <h3 class="font-serif text-lg font-bold text-[#1d3557]">Date, Concert Hall &amp; RSVP Contact</h3>
                                <p class="text-xs text-stone-500 mt-0.5">Countdown target, venue details, Google Maps link, and academy RSVP contact</p>
                            </div>
                            <span class="text-[10px] font-semibold uppercase tracking-widest text-[#82612b] bg-[#faf6ee] border border-[#d4b475]/50 px-2.5 py-1 rounded-full">Venue &amp; RSVP</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Concert Date &amp; Start (YYYY-MM-DD HH:MM:SS) *</label>
                                <input type="text" v-model="form.concert_date" required class="w-full font-mono text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Display Time Label *</label>
                                <input type="text" v-model="form.concert_time" required placeholder="2.00 P.M ONWARDS" class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Concert Hall / Venue Name *</label>
                                <input type="text" v-model="form.venue_name" required class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Venue City / Full Address</label>
                                <input type="text" v-model="form.venue_address" class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-stone-700 mb-1">Google Maps Directions URL</label>
                                <input type="url" v-model="form.venue_map_url" class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">RSVP Contact Phone / WhatsApp</label>
                                <input type="text" v-model="form.rsvp_phone" class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">RSVP Contact Person / Office</label>
                                <input type="text" v-model="form.rsvp_contact_name" class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-stone-700 mb-1">RSVP Deadline Label</label>
                                <input type="text" v-model="form.rsvp_deadline" placeholder="20th December 2026" class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                        </div>
                    </div>

                    <!-- Concert Programme Builder -->
                    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#e8e1d4] space-y-5">
                        <div class="flex items-center justify-between border-b border-[#f0ece3] pb-4">
                            <div>
                                <h3 class="font-serif text-lg font-bold text-[#1d3557]">Concert Programme &amp; Acts</h3>
                                <p class="text-xs text-stone-500 mt-0.5">Schedule highlights shown on the digital concert invitation</p>
                            </div>
                            <button type="button" @click="addEvent" class="px-3.5 py-1.5 rounded-xl bg-[#faf6ee] border border-[#d4b475]/70 text-[#1d3557] text-xs font-semibold hover:bg-[#f2ead8]">
                                + Add Segment
                            </button>
                        </div>

                        <div class="space-y-4">
                            <div v-for="(ev, idx) in form.events" :key="idx" class="p-4 sm:p-5 rounded-2xl border border-[#e8e1d4] bg-[#faf8f4] space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="font-card font-bold text-xs text-[#1d3557] uppercase tracking-wider">Segment #{{ idx + 1 }}</span>
                                    <button type="button" @click="removeEvent(idx)" class="text-stone-400 hover:text-rose-600 text-xs font-semibold">Remove</button>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                                    <div>
                                        <label class="block font-semibold text-stone-600 mb-1">Segment Title</label>
                                        <input type="text" v-model="ev.name" class="w-full text-xs rounded-xl border-stone-200 bg-white" />
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-stone-600 mb-1">Time</label>
                                        <input type="text" v-model="ev.time" class="w-full text-xs rounded-xl border-stone-200 bg-white" />
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-stone-600 mb-1">Badge / Tag</label>
                                        <input type="text" v-model="ev.tag" placeholder="Act I · Music" class="w-full text-xs rounded-xl border-stone-200 bg-white" />
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-stone-600 mb-1">Hall / Stage Area</label>
                                        <input type="text" v-model="ev.venue" class="w-full text-xs rounded-xl border-stone-200 bg-white" />
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-stone-600 mb-1">Description / Attire</label>
                                        <input type="text" v-model="ev.dress_code" class="w-full text-xs rounded-xl border-stone-200 bg-white" />
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-stone-600 mb-1">Icon Style</label>
                                        <select v-model="ev.icon" class="w-full text-xs rounded-xl border-stone-200 bg-white">
                                            <option value="reception">Doors / Welcome</option>
                                            <option value="music">Music / Recital</option>
                                            <option value="dance">Dance / Gesture</option>
                                            <option value="finale">Grand Finale</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bilingual WhatsApp Message Templates -->
                    <div class="bg-gradient-to-b from-[#fafcf9] to-white p-6 sm:p-8 rounded-3xl border-2 border-emerald-500/30 space-y-5">
                        <div class="border-b border-emerald-100 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h3 class="font-serif text-xl font-bold text-[#1d3557]">WhatsApp Concert Invitation Templates</h3>
                                <p class="text-xs text-stone-600 mt-0.5">Used when clicking WhatsApp buttons on the Guest Directory</p>
                            </div>
                            <div class="flex items-center gap-1.5 p-1 bg-stone-100 rounded-xl border border-stone-200">
                                <button type="button" @click="activeTemplateTab = 'en'" class="px-3.5 py-1.5 rounded-lg text-xs font-bold" :class="activeTemplateTab === 'en' ? 'bg-[#1d3557] text-white' : 'text-stone-600'">English</button>
                                <button type="button" @click="activeTemplateTab = 'si'" class="px-3.5 py-1.5 rounded-lg text-xs font-bold" :class="activeTemplateTab === 'si' ? 'bg-[#25D366] text-white' : 'text-stone-600'">සිංහල</button>
                            </div>
                        </div>

                        <div class="text-xs bg-white p-3.5 rounded-2xl border border-emerald-200 flex flex-wrap items-center gap-2">
                            <span class="font-bold text-stone-800">Placeholders:</span>
                            <span v-for="ph in [':greeting', ':name', ':academy', ':concert', ':date', ':time', ':venue', ':link']" :key="ph" class="px-2 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded font-mono font-bold text-[11px]">{{ ph }}</span>
                        </div>

                        <div v-show="activeTemplateTab === 'en'">
                            <textarea v-model="form.whatsapp_template" rows="10" class="w-full font-mono text-xs sm:text-sm leading-relaxed p-4 rounded-2xl border border-stone-300 bg-white"></textarea>
                        </div>
                        <div v-show="activeTemplateTab === 'si'">
                            <textarea v-model="form.whatsapp_template_si" rows="10" class="w-full font-mono text-xs sm:text-sm leading-relaxed p-4 rounded-2xl border border-emerald-300 bg-white"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" :disabled="form.processing" class="w-full sm:w-auto px-8 py-3 rounded-xl bg-[#1d3557] hover:bg-[#13243b] text-white font-semibold text-xs tracking-wider shadow-sm disabled:opacity-50">
                            {{ form.processing ? 'Saving...' : 'Save All Concert Settings' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

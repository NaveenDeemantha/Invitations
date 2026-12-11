<script setup>
import { computed, ref, watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { getBuiltInChamberBlobUrl } from '@/Utils/iosMediaAudio';

const props = defineProps({
    settings: { type: Object, required: true },
});

const form = useForm({
    academy_name: props.settings.academy_name || 'Harmonious Academy of Music, Dance & Art',
    concert_title: props.settings.concert_title || 'HARMONIC GRACE 2026',
    concert_tagline: props.settings.concert_tagline || 'Artistry in every note & gesture',
    concert_date: props.settings.concert_date || '2026-12-27 14:00:00',
    concert_time: props.settings.concert_time || '2.00 P.M ONWARDS',
    venue_name: props.settings.venue_name || 'Hall De Galle',
    venue_address: props.settings.venue_address || 'Galle, Sri Lanka',
    venue_map_url: props.settings.venue_map_url || 'https://maps.google.com/?q=Hall+De+Galle+Galle+Sri+Lanka',
    rsvp_phone: props.settings.rsvp_phone || '+94 77 123 4567',
    rsvp_contact_name: props.settings.rsvp_contact_name || 'Academy Secretariat',
    rsvp_deadline: props.settings.rsvp_deadline || '20th December 2026',
    about_concert: props.settings.about_concert || '',
    music_url: props.settings.music_url || '',
    whatsapp_template: props.settings.whatsapp_template || '',
});

watch(
    () => props.settings.music_url,
    (val) => {
        form.music_url = val || '';
    }
);

// Direct Audio File Upload Form
const musicInputRef = ref(null);
const musicUploadForm = useForm({
    music_file: null,
});
const resettingMusic = ref(false);

const onMusicFileSelected = (e) => {
    const file = e.target.files?.[0] || null;
    musicUploadForm.music_file = file;
};

const uploadMusicFile = () => {
    if (!musicUploadForm.music_file) return;
    musicUploadForm.post(route('settings.music.upload'), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            musicUploadForm.reset();
            if (musicInputRef.value) musicInputRef.value.value = '';
        },
    });
};

const resetToBuiltInMusic = () => {
    if (!confirm('Remove custom uploaded audio and restore the built-in classical chamber track?')) return;
    resettingMusic.value = true;
    router.delete(route('settings.music.reset'), {
        preserveScroll: true,
        onFinish: () => {
            resettingMusic.value = false;
        },
    });
};

const activePreviewAudioSrc = computed(() => {
    const custom = (form.music_url || '').trim();
    if (custom) return custom;
    return typeof window !== 'undefined' ? getBuiltInChamberBlobUrl() : '';
});

const activeTrackLabel = computed(() => {
    const custom = (form.music_url || '').trim();
    if (!custom) return 'Built-in Classical Piano & Chamber Harp Loop';
    return custom.split('/').pop() || custom;
});

const templateTextarea = ref(null);

const placeholders = [
    ':greeting', ':name', ':academy', ':concert',
    ':tagline', ':date', ':time', ':venue', ':address', ':link',
];

const insertPlaceholder = (ph) => {
    const el = templateTextarea.value;
    if (!el) {
        form.whatsapp_template += ph;
        return;
    }
    const start = el.selectionStart ?? form.whatsapp_template.length;
    const end = el.selectionEnd ?? start;
    form.whatsapp_template =
        form.whatsapp_template.slice(0, start) + ph + form.whatsapp_template.slice(end);
    requestAnimationFrame(() => {
        el.focus();
        el.setSelectionRange(start + ph.length, start + ph.length);
    });
};

const formattedSampleDate = computed(() => {
    try {
        const d = new Date((form.concert_date || '2026-12-27 14:00:00').replace(' ', 'T'));
        if (isNaN(d.getTime())) return 'Sunday, 27th December 2026';
        const day = d.getDate();
        const suffix = (day % 10 === 1 && day !== 11) ? 'st' : (day % 10 === 2 && day !== 12) ? 'nd' : (day % 10 === 3 && day !== 13) ? 'rd' : 'th';
        return `${d.toLocaleDateString('en-US', { weekday: 'long' })}, ${day}${suffix} ${d.toLocaleDateString('en-US', { month: 'long' })} ${d.getFullYear()}`;
    } catch {
        return 'Sunday, 27th December 2026';
    }
});

const liveWhatsappPreview = computed(() => {
    const origin = typeof window !== 'undefined' ? window.location.origin : 'https://hoomansdigital.com';
    const replacements = {
        ':greeting': 'Prof. & Mrs. Ananda Wijesekera',
        ':name': 'Prof. & Mrs. Ananda Wijesekera',
        ':academy': form.academy_name || 'Harmonious Academy of Music, Dance & Art',
        ':concert': form.concert_title || 'HARMONIC GRACE 2026',
        ':tagline': form.concert_tagline || 'Artistry in every note & gesture',
        ':date': formattedSampleDate.value,
        ':time': form.concert_time || '2.00 P.M ONWARDS',
        ':venue': form.venue_name || 'Hall De Galle',
        ':address': form.venue_address || 'Galle, Sri Lanka',
        ':link': `${origin}/HAMDA/prof-ananda-wijesekera`,
    };
    let text = form.whatsapp_template || '';
    for (const [k, v] of Object.entries(replacements)) {
        text = text.split(k).join(v);
    }
    return text;
});

const submit = () => {
    form.post(route('settings.update'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Concert Settings" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-2 h-2 rounded-full bg-[#4e8a88]"></span>
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-widest text-stone-500">Concert Configuration</span>
                    </div>
                    <h2 class="font-serif text-xl sm:text-2xl font-bold leading-tight text-[#1d3557] mt-0.5 sm:mt-1">
                        Concert Details &amp; WhatsApp Template
                    </h2>
                    <p class="text-xs text-stone-500 mt-0.5 hidden sm:block">
                        Customize academy identity, Hall De Galle venue details, music track, and WhatsApp invitation message
                    </p>
                </div>
                <button
                    type="button"
                    @click="submit"
                    :disabled="form.processing"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#1d3557] hover:bg-[#13243b] active:scale-[0.98] text-white text-xs font-semibold shadow-2xs disabled:opacity-50 transition-all cursor-pointer"
                >
                    {{ form.processing ? 'Saving...' : 'Save Settings' }}
                </button>
            </div>
        </template>

        <div class="py-5 sm:py-8">
            <div class="mx-auto max-w-5xl px-3.5 sm:px-6 lg:px-8 space-y-5 sm:space-y-7">
                <form @submit.prevent="submit" novalidate class="space-y-5 sm:space-y-7">
                    <!-- Success / Error Banners -->
                    <div v-if="form.recentlySuccessful" class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm font-medium">
                        Concert details and WhatsApp template saved successfully!
                    </div>
                    <div v-if="form.hasErrors" class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs space-y-1">
                        <p class="font-bold">Please review the errors below:</p>
                        <ul class="list-disc list-inside">
                            <li v-for="(err, key) in form.errors" :key="key">{{ err }}</li>
                        </ul>
                    </div>

                    <!-- Academy & Concert Identity -->
                    <div class="bg-white p-5 sm:p-8 rounded-2xl sm:rounded-3xl border border-[#e8e1d4] space-y-5">
                        <div class="border-b border-[#f0ece3] pb-3.5 flex items-center justify-between gap-2">
                            <div>
                                <h3 class="font-serif text-base sm:text-lg font-bold text-[#1d3557]">Academy &amp; Concert Identity</h3>
                                <p class="text-xs text-stone-500 mt-0.5">Displayed on the digital invitation, curtains, printable card, and social previews</p>
                            </div>
                            <span class="text-[10px] font-semibold uppercase tracking-widest text-[#4e8a88] bg-[#4e8a88]/10 px-2.5 py-1 rounded-full shrink-0">Identity</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-stone-700 mb-1">Academy Name *</label>
                                <input type="text" v-model="form.academy_name" required class="w-full py-2.5 text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Concert Title *</label>
                                <input type="text" v-model="form.concert_title" required class="w-full py-2.5 text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Tagline / Theme</label>
                                <input type="text" v-model="form.concert_tagline" class="w-full py-2.5 text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-stone-700 mb-1">About the Concert (Welcome Note)</label>
                                <textarea v-model="form.about_concert" rows="3" class="w-full text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Background Concert Music Upload & Audio Manager -->
                    <div class="bg-white p-5 sm:p-8 rounded-2xl sm:rounded-3xl border border-[#d4b475]/55 space-y-5">
                        <div class="border-b border-[#f0ece3] pb-3.5 flex items-center justify-between gap-2">
                            <div>
                                <h3 class="font-serif text-base sm:text-lg font-bold text-[#1d3557]">Background Concert Music</h3>
                                <p class="text-xs text-stone-500 mt-0.5">Upload any MP3, M4A, WAV, or OGG track (up to 20 MB) — plays as Media Audio on iPhone even in Silent Mode</p>
                            </div>
                            <span class="text-[10px] font-semibold uppercase tracking-widest text-[#1d3557] bg-[#faf6ee] border border-[#d4b475]/60 px-2.5 py-1 rounded-full shrink-0">Audio</span>
                        </div>

                        <!-- Current Active Track + Live Player -->
                        <div class="rounded-2xl bg-[#faf8f4] border border-[#e6decb] p-4 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#4e8a88] block">Currently Active Track</span>
                                    <p class="text-xs font-semibold text-[#1d3557] truncate mt-0.5">{{ activeTrackLabel }}</p>
                                </div>
                                <button
                                    v-if="form.music_url"
                                    type="button"
                                    @click="resetToBuiltInMusic"
                                    :disabled="resettingMusic"
                                    class="px-3 py-1.5 rounded-lg border border-rose-200 bg-white hover:bg-rose-50 text-rose-700 text-[11px] font-semibold transition-colors cursor-pointer disabled:opacity-50"
                                >
                                    {{ resettingMusic ? 'Restoring...' : 'Use Built-in Track' }}
                                </button>
                            </div>
                            <audio
                                :key="activePreviewAudioSrc"
                                :src="activePreviewAudioSrc"
                                controls
                                preload="metadata"
                                class="w-full h-10"
                            ></audio>
                        </div>

                        <!-- Upload New Audio File -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start text-xs">
                            <div class="rounded-2xl border border-dashed border-[#c4a462]/70 bg-[#fcfaf5] p-4 space-y-3">
                                <label class="block font-semibold text-[#1d3557]">Upload New Audio File</label>
                                <input
                                    ref="musicInputRef"
                                    type="file"
                                    accept=".mp3,.m4a,.wav,.ogg,.aac,audio/*"
                                    @change="onMusicFileSelected"
                                    class="block w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#1d3557] file:text-white hover:file:bg-[#13243b] file:cursor-pointer cursor-pointer"
                                />
                                <p v-if="musicUploadForm.errors.music_file" class="text-[11px] text-rose-600 font-medium">
                                    {{ musicUploadForm.errors.music_file }}
                                </p>
                                <div v-if="musicUploadForm.progress" class="w-full bg-stone-200 rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-[#4e8a88] h-full transition-all" :style="{ width: musicUploadForm.progress.percentage + '%' }"></div>
                                </div>
                                <button
                                    type="button"
                                    @click="uploadMusicFile"
                                    :disabled="!musicUploadForm.music_file || musicUploadForm.processing"
                                    class="w-full sm:w-auto px-4 py-2 rounded-xl bg-[#4e8a88] hover:bg-[#3b6e6c] text-white font-semibold text-xs transition-colors disabled:opacity-45 cursor-pointer"
                                >
                                    {{ musicUploadForm.processing ? 'Uploading...' : 'Upload & Activate Track' }}
                                </button>
                            </div>

                            <div class="rounded-2xl border border-stone-200 bg-white p-4 space-y-2.5">
                                <label class="block font-semibold text-stone-700">Or Use Direct Audio URL</label>
                                <input
                                    type="text"
                                    v-model="form.music_url"
                                    placeholder="Leave empty for built-in track, or paste /music/song.mp3 or https://..."
                                    class="w-full py-2.5 text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]"
                                />
                                <p class="text-[11px] text-stone-400 leading-relaxed">
                                    Tip: After pasting a URL, click <strong>Save Settings</strong> below. Uploading an audio file activates immediately.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Date, Venue & RSVP Contact -->
                    <div class="bg-white p-5 sm:p-8 rounded-2xl sm:rounded-3xl border border-[#e8e1d4] space-y-5">
                        <div class="border-b border-[#f0ece3] pb-3.5 flex items-center justify-between gap-2">
                            <div>
                                <h3 class="font-serif text-base sm:text-lg font-bold text-[#1d3557]">Date, Concert Hall &amp; Contact</h3>
                                <p class="text-xs text-stone-500 mt-0.5">Countdown target, Hall De Galle map link, and academy inquiry details</p>
                            </div>
                            <span class="text-[10px] font-semibold uppercase tracking-widest text-[#82612b] bg-[#faf6ee] border border-[#d4b475]/50 px-2.5 py-1 rounded-full shrink-0">Venue</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Concert Date &amp; Start (YYYY-MM-DD HH:MM:SS) *</label>
                                <input type="text" v-model="form.concert_date" required class="w-full py-2.5 font-mono text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Display Time Label *</label>
                                <input type="text" v-model="form.concert_time" required placeholder="2.00 P.M ONWARDS" class="w-full py-2.5 text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Concert Hall / Venue Name *</label>
                                <input type="text" v-model="form.venue_name" required class="w-full py-2.5 text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Venue City / Address</label>
                                <input type="text" v-model="form.venue_address" class="w-full py-2.5 text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-stone-700 mb-1">Google Maps Directions URL</label>
                                <input type="url" v-model="form.venue_map_url" class="w-full py-2.5 text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Contact Phone / WhatsApp</label>
                                <input type="text" v-model="form.rsvp_phone" class="w-full py-2.5 text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Contact Person / Office</label>
                                <input type="text" v-model="form.rsvp_contact_name" class="w-full py-2.5 text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-stone-700 mb-1">RSVP Deadline Label</label>
                                <input type="text" v-model="form.rsvp_deadline" placeholder="20th December 2026" class="w-full py-2.5 text-xs rounded-xl border-stone-200 focus:border-[#4e8a88] focus:ring-[#4e8a88]" />
                            </div>
                        </div>
                    </div>

                    <!-- WhatsApp Message Template + Live Preview -->
                    <div class="bg-gradient-to-b from-[#fafcf9] to-white p-5 sm:p-8 rounded-2xl sm:rounded-3xl border-2 border-emerald-500/30 space-y-5">
                        <div class="border-b border-emerald-100 pb-3.5">
                            <h3 class="font-serif text-lg sm:text-xl font-bold text-[#1d3557]">WhatsApp Concert Invitation Template</h3>
                            <p class="text-xs text-stone-600 mt-0.5">Tap any placeholder pill below to insert it into your message</p>
                        </div>

                        <div class="text-xs bg-white p-3 rounded-2xl border border-emerald-200 flex flex-wrap items-center gap-1.5">
                            <span class="font-bold text-stone-700 mr-1">Insert:</span>
                            <button
                                v-for="ph in placeholders"
                                :key="ph"
                                type="button"
                                @click="insertPlaceholder(ph)"
                                class="px-2 py-1 bg-emerald-50 hover:bg-emerald-100 active:scale-95 text-emerald-800 border border-emerald-200 rounded-md font-mono font-bold text-[11px] transition-all cursor-pointer"
                            >
                                {{ ph }}
                            </button>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Template Editor</label>
                                <textarea
                                    ref="templateTextarea"
                                    v-model="form.whatsapp_template"
                                    rows="12"
                                    class="w-full font-mono text-xs leading-relaxed p-3.5 rounded-2xl border border-stone-300 focus:border-emerald-600 focus:ring-emerald-600 bg-white"
                                ></textarea>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-emerald-700 mb-1.5">Live WhatsApp Preview</label>
                                <div class="rounded-2xl bg-[#e7f7ec] border border-emerald-200/80 p-4 shadow-inner">
                                    <div class="bg-white rounded-xl rounded-tl-xs p-3.5 shadow-xs text-[12px] text-stone-800 leading-relaxed whitespace-pre-wrap break-words font-sans">
                                        {{ liveWhatsappPreview }}
                                    </div>
                                    <p class="text-[10px] text-emerald-800/70 text-right mt-2">Sample preview for Prof. &amp; Mrs. Ananda Wijesekera</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-1">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full sm:w-auto px-8 py-3 rounded-xl bg-[#1d3557] hover:bg-[#13243b] active:scale-[0.99] text-white font-semibold text-xs tracking-wider shadow-sm disabled:opacity-50 cursor-pointer"
                        >
                            {{ form.processing ? 'Saving...' : 'Save All Concert Settings' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

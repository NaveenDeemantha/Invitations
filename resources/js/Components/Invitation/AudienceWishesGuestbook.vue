<template>
    <section
        id="wishes"
        class="relative overflow-hidden pt-16 pb-28 sm:pt-24 sm:pb-40 px-4 sm:px-10 bg-cover bg-center scroll-mt-10"
        style="background-image: url('/images/concert/chapters/chapter_teal_gold.jpg');"
    >
        <div
            class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 74% 72% at 50% 50%, rgba(250,246,238,0.78) 0%, rgba(250,246,238,0.34) 76%, rgba(250,246,238,0.16) 100%);"
            aria-hidden="true"
        ></div>

        <!-- Sweeping Bass-Clef Musical Notation Ribbon Clear Below Guestbook Feed -->
        <div class="pointer-events-none absolute bottom-1 sm:bottom-3 inset-x-0 z-0">
            <MusicalNotationRibbon variant="bass" tone="ink" :opacity="0.45" :flip="true" />
        </div>

        <div class="relative z-10 max-w-4xl mx-auto">
            <div class="text-center max-w-xl mx-auto mb-12">
                <p class="font-card text-[10.5px] sm:text-xs uppercase tracking-[0.34em] font-semibold text-[#3c7674]">
                    {{ t('wishes', 'eyebrow') }}
                </p>
                <h2 class="mt-2 font-editorial text-3xl sm:text-5xl font-normal text-[#121e31] tracking-wide">
                    {{ t('wishes', 'heading') }}
                </h2>
                <div class="w-16 h-px bg-[#b8924a]/75 mx-auto my-5"></div>
                <p class="font-serif italic text-lg text-[#453d34]">
                    {{ t('wishes', 'subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
                <!-- Left: Frosted Glass Applause Form -->
                <form
                    @submit.prevent="submitWish"
                    class="lg:col-span-5 rounded-3xl bg-white/85 backdrop-blur-md border border-[#c4a462]/50 p-6 sm:p-7 shadow-[0_18px_45px_-22px_rgba(20,34,58,0.2)] text-left space-y-4"
                >
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.22em] font-card font-semibold text-[#4c443a] mb-1.5">
                            {{ t('wishes', 'yourName') }}
                        </label>
                        <input
                            type="text"
                            v-model="form.guest_name"
                            required
                            :placeholder="t('wishes', 'namePlaceholder')"
                            class="w-full text-sm rounded-xl border-[#d4b475]/60 focus:border-[#162742] focus:ring-[#162742] bg-white py-2.5 px-3.5 font-serif text-[#121e31]"
                        />
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.22em] font-card font-semibold text-[#4c443a] mb-1.5">
                            {{ t('wishes', 'yourMessage') }}
                        </label>
                        <textarea
                            v-model="form.message"
                            required
                            rows="4"
                            :placeholder="t('wishes', 'messagePlaceholder')"
                            class="w-full text-sm rounded-xl border-[#d4b475]/60 focus:border-[#162742] focus:ring-[#162742] bg-white p-3.5 font-serif text-[#121e31]"
                        ></textarea>
                    </div>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-3.5 px-6 rounded-full bg-[#162742] hover:bg-[#1f365a] text-[#faf6ee] font-card text-[10.5px] uppercase tracking-[0.22em] font-semibold shadow-md transition-all disabled:opacity-50 cursor-pointer"
                    >
                        {{ form.processing ? t('wishes', 'submitting') : t('wishes', 'submit') }}
                    </button>
                </form>

                <!-- Right: Frosted Applause Cards Feed -->
                <div class="lg:col-span-7 space-y-4">
                    <article
                        v-for="wish in localWishes"
                        :key="wish.id"
                        class="p-6 rounded-2xl bg-white/82 backdrop-blur-md border border-[#c4a462]/45 shadow-xs text-left hover:bg-white transition-colors"
                    >
                        <p class="font-serif italic text-lg sm:text-xl text-[#212a38] leading-relaxed">
                            “{{ wish.message }}”
                        </p>
                        <div class="mt-4 pt-3 border-t border-[#c4a462]/25 flex items-center justify-between text-[11px] font-card uppercase tracking-[0.18em]">
                            <span class="font-bold text-[#162742]">— {{ wish.guest_name }}</span>
                            <span class="text-[#7a6b55]">{{ formatDate(wish.created_at) }}</span>
                        </div>
                    </article>

                    <div v-if="localWishes.length === 0" class="p-8 rounded-2xl bg-white/75 text-center text-[#665b4e] text-base italic font-serif">
                        {{ t('wishes', 'empty') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import MusicalNotationRibbon from '@/Components/Invitation/MusicalNotationRibbon.vue';
import { playPianoNote } from '@/Utils/concertSynth';
import { useLanguage } from '@/composables/useLanguage';

const { t } = useLanguage();

const props = defineProps({
    wishes: { type: Array, default: () => [] },
    guestSlug: { type: String, default: '' },
    guestName: { type: String, default: '' },
    isPreview: { type: Boolean, default: false },
});

const localWishes = ref([...props.wishes]);
watch(() => props.wishes, (val) => {
    localWishes.value = [...val];
});

const form = useForm({
    guest_name: props.guestName && props.guestName !== 'Honored Guest & Family' ? props.guestName : '',
    message: '',
});

const formatDate = (dateStr) => {
    if (!dateStr) return 'Just now';
    try {
        const d = new Date(dateStr);
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
    } catch {
        return '';
    }
};

const submitWish = () => {
    playPianoNote(523.25, { volume: 0.1, duration: 1.2 });
    if (props.isPreview) {
        localWishes.value.unshift({
            id: Date.now(),
            guest_name: form.guest_name,
            message: form.message,
            created_at: new Date().toISOString(),
        });
        form.reset('message');
        return;
    }

    form.post(route('invitation.wish', props.guestSlug), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset('message');
        },
    });
};
</script>

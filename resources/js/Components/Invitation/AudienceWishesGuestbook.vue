<template>
    <section
        id="wishes"
        class="relative overflow-hidden py-14 sm:py-20 px-4 sm:px-8 bg-[#f8f4ec] scroll-mt-10"
    >
        <div class="relative z-10 max-w-xl mx-auto">
            <div class="text-center mb-6">
                <p class="font-card text-[9.5px] sm:text-[10px] uppercase tracking-[0.3em] font-semibold text-[#3c7674]">
                    {{ t('wishes', 'eyebrow') }}
                </p>
                <h2 class="mt-1.5 font-editorial text-2xl sm:text-3xl font-normal text-[#121e31] tracking-wide">
                    {{ t('wishes', 'heading') }}
                </h2>
                <p class="mt-2 font-serif italic text-sm sm:text-base text-[#564d42]">
                    {{ t('wishes', 'subtitle') }}
                </p>
            </div>

            <!-- Compact Private Feedback / Guestbook Card (Delivered Directly to Academy Admin Portal) -->
            <div class="rounded-2xl bg-white/90 backdrop-blur-md border border-[#c4a462]/45 p-5 sm:p-6 shadow-[0_14px_36px_-20px_rgba(20,34,58,0.16)]">
                <div v-if="submitted" class="text-center py-4 space-y-2.5">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-emerald-100 text-emerald-800 text-lg">
                        ♪
                    </span>
                    <h3 class="font-editorial text-xl text-[#121e31]">
                        {{ t('wishes', 'sentTitle') }}
                    </h3>
                    <p class="font-serif italic text-sm text-[#564d42]">
                        {{ t('wishes', 'sentSubtitle') }}
                    </p>
                    <button
                        type="button"
                        @click="submitted = false"
                        class="mt-2 inline-block font-card text-[10px] uppercase tracking-[0.2em] text-[#8a7043] underline underline-offset-4 hover:text-[#121e31] cursor-pointer"
                    >
                        {{ t('wishes', 'sendAnother') }}
                    </button>
                </div>

                <form v-else @submit.prevent="submitWish" class="space-y-3.5 text-left">
                    <div>
                        <label class="block text-[9.5px] uppercase tracking-[0.2em] font-card font-semibold text-[#4c443a] mb-1">
                            {{ t('wishes', 'yourName') }}
                        </label>
                        <input
                            type="text"
                            v-model="form.guest_name"
                            required
                            :placeholder="t('wishes', 'namePlaceholder')"
                            class="w-full text-sm rounded-xl border-[#d4b475]/60 focus:border-[#162742] focus:ring-[#162742] bg-white py-2 px-3.5 font-serif text-[#121e31]"
                        />
                    </div>
                    <div>
                        <label class="block text-[9.5px] uppercase tracking-[0.2em] font-card font-semibold text-[#4c443a] mb-1">
                            {{ t('wishes', 'yourMessage') }}
                        </label>
                        <textarea
                            v-model="form.message"
                            required
                            rows="3"
                            :placeholder="t('wishes', 'messagePlaceholder')"
                            class="w-full text-sm rounded-xl border-[#d4b475]/60 focus:border-[#162742] focus:ring-[#162742] bg-white p-3 font-serif text-[#121e31]"
                        ></textarea>
                    </div>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-2.5 px-5 rounded-full bg-[#162742] hover:bg-[#1f365a] text-[#faf6ee] font-card text-[10px] uppercase tracking-[0.22em] font-semibold shadow-sm transition-all disabled:opacity-50 cursor-pointer"
                    >
                        {{ form.processing ? t('wishes', 'submitting') : t('wishes', 'submit') }}
                    </button>
                </form>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { playPianoNote } from '@/Utils/concertSynth';
import { useLanguage } from '@/composables/useLanguage';

const { t } = useLanguage();

const props = defineProps({
    guestSlug: { type: String, default: '' },
    guestName: { type: String, default: '' },
    isPreview: { type: Boolean, default: false },
    isGeneral: { type: Boolean, default: false },
});

const submitted = ref(false);

const form = useForm({
    guest_name: props.guestName && props.guestName !== 'Honored Guest & Family' ? props.guestName : '',
    message: '',
});

const submitWish = () => {
    playPianoNote(523.25, { volume: 0.1, duration: 1.2 });
    if (props.isPreview) {
        form.reset('message');
        submitted.value = true;
        return;
    }

    const targetRoute = props.isGeneral
        ? route('invitation.general.wish')
        : route('invitation.wish', props.guestSlug);

    form.post(targetRoute, {
        preserveScroll: true,
        onSuccess: () => {
            form.reset('message');
            submitted.value = true;
        },
    });
};
</script>

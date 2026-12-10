<template>
    <!-- Ultra-slim Burnished Brass Top Score Progress Bar -->
    <div class="fixed top-0 inset-x-0 z-[70] h-[2.5px] bg-[#b89a64]/15 pointer-events-none" aria-hidden="true">
        <div
            class="h-full bg-gradient-to-r from-[#131d2d] via-[#9e7e43] to-[#d4b475] transition-[width] duration-150 ease-out"
            :style="{ width: scrollPct + '%' }"
        ></div>
    </div>

    <!-- Desktop Right-Margin Conductor Movement Rail -->
    <aside
        aria-label="Concert movements"
        class="hidden xl:flex fixed right-6 top-1/2 -translate-y-1/2 z-30 flex-col items-end gap-3.5 select-none"
    >
        <button
            v-for="m in movements"
            :key="m.id"
            type="button"
            @click="jumpTo(m)"
            class="group flex items-center gap-2.5 cursor-pointer focus:outline-none"
        >
            <span
                class="font-card text-[9px] uppercase tracking-[0.22em] transition-all duration-300"
                :class="activeId === m.id
                    ? 'text-[#131d2d] font-semibold opacity-100 translate-x-0'
                    : 'text-[#8a7043] opacity-0 group-hover:opacity-100 translate-x-1 group-hover:translate-x-0'"
            >
                {{ m.numeral }} · {{ m.label }}
            </span>
            <span
                class="block transition-all duration-300"
                :class="activeId === m.id
                    ? 'w-7 h-[2px] bg-[#9e7e43]'
                    : 'w-3 h-[1px] bg-[#b89a64]/60 group-hover:w-5 group-hover:bg-[#131d2d]'"
            ></span>
        </button>
    </aside>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { playPianoNote } from '@/Utils/concertSynth';

const movements = [
    { id: 'hero', numeral: 'I', label: 'Overture', freq: 261.63 },
    { id: 'invitation', numeral: 'II', label: 'Invitation', freq: 293.66 },
    { id: 'countdown', numeral: 'III', label: 'Countdown', freq: 329.63 },
    { id: 'program', numeral: 'IV', label: 'Programme', freq: 392.00 },
    { id: 'venue', numeral: 'V', label: 'Hall De Galle', freq: 440.00 },
    { id: 'rsvp', numeral: 'VI', label: 'R.S.V.P.', freq: 493.88 },
    { id: 'wishes', numeral: 'VII', label: 'Applause', freq: 523.25 },
];

const scrollPct = ref(0);
const activeId = ref('hero');

const updateProgress = () => {
    const scrollY = window.scrollY || 0;
    const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
    scrollPct.value = Math.min(100, Math.max(0, (scrollY / maxScroll) * 100));

    const trigger = scrollY + window.innerHeight * 0.35;
    for (let i = movements.length - 1; i >= 0; i--) {
        const el = document.getElementById(movements[i].id);
        if (el && el.offsetTop <= trigger) {
            activeId.value = movements[i].id;
            return;
        }
    }
    activeId.value = 'hero';
};

const jumpTo = (m) => {
    playPianoNote(m.freq, { volume: 0.06, duration: 0.9, brightness: 1800 });
    const el = document.getElementById(m.id);
    if (el) {
        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
};

onMounted(() => {
    updateProgress();
    window.addEventListener('scroll', updateProgress, { passive: true });
    window.addEventListener('resize', updateProgress, { passive: true });
});

onUnmounted(() => {
    window.removeEventListener('scroll', updateProgress);
    window.removeEventListener('resize', updateProgress);
});
</script>

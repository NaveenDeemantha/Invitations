<template>
    <div class="w-full max-w-2xl mx-auto mt-7 sm:mt-11 select-none overflow-x-clip">
        <!-- Top Interactive Header Strip -->
        <div class="flex items-center justify-between gap-2 pb-2 border-b border-[#b89a64]/35 mb-2.5 px-1">
            <div class="flex items-center gap-2 min-w-0">
                <span class="font-card text-[9px] sm:text-[9.5px] uppercase tracking-[0.18em] sm:tracking-[0.26em] text-[#7a5f32] font-semibold truncate">
                    {{ isSinhala ? 'ස්වර වාදනය කරන්න' : 'Concert Keys' }}
                </span>
                <span class="hidden sm:inline font-serif italic text-xs text-[#6f6558]">
                    — {{ lastPlayedLabel || (isSinhala ? 'යතුරු මත තට්ටු කරන්න' : 'Tap any key or play the overture') }}
                </span>
            </div>

            <button
                type="button"
                @click="toggleOverture"
                class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border text-[9.5px] sm:text-[10px] font-card uppercase tracking-[0.14em] sm:tracking-[0.2em] font-semibold transition-all cursor-pointer active:scale-95"
                :class="isPlayingOverture
                    ? 'bg-[#c4a462] text-[#111926] border-[#c4a462]'
                    : 'bg-[#131d2d] hover:bg-[#1f2e47] text-[#faf8f3] border-[#131d2d]'"
            >
                <svg v-if="!isPlayingOverture" class="w-3 h-3 fill-current" viewBox="0 0 24 24">
                    <path d="M8 5v14l11-7z" />
                </svg>
                <svg v-else class="w-3 h-3 fill-current" viewBox="0 0 24 24">
                    <rect x="6" y="6" width="12" height="12" />
                </svg>
                <span>{{ isPlayingOverture ? (isSinhala ? 'නවතන්න' : 'Stop') : (isSinhala ? 'ආරම්භක නාදය' : 'Play Overture') }}</span>
            </button>
        </div>

        <!-- Sleek Ivory & Ebony 1-Octave Grand Piano Console -->
        <div class="relative rounded-xl bg-[#111926] p-1.5 sm:p-2.5 border border-[#b89a64]/55 shadow-[0_18px_40px_-20px_rgba(17,25,38,0.4)] touch-manipulation">
            <!-- Rising Note Echoes Layer -->
            <div class="pointer-events-none absolute -top-9 inset-x-0 h-10 overflow-visible z-30">
                <span
                    v-for="echo in floatingEchoes"
                    :key="echo.id"
                    class="note-rise absolute bottom-0 font-serif italic font-semibold text-sm text-[#9a7b42]"
                    :style="{ left: echo.leftPct + '%' }"
                >
                    ♪ {{ echo.label }}
                </span>
            </div>

            <!-- Brass Felt Strip Above Keys (Authentic Grand Piano Detail) -->
            <div class="h-1 w-full bg-gradient-to-r from-[#8f6e33] via-[#d7ba7a] to-[#8f6e33] mb-1"></div>

            <!-- Piano Keyboard Bed -->
            <div class="relative flex h-24 sm:h-28 w-full">
                <!-- 8 White Ivory Keys (C4 to C5) -->
                <button
                    v-for="(key, idx) in whiteKeys"
                    :key="key.note"
                    type="button"
                    @pointerdown.prevent="triggerKey(key, (idx + 0.5) * 12.5)"
                    class="relative flex-1 h-full border-r last:border-r-0 border-[#c9bba3] flex flex-col items-center justify-end pb-2 transition-all duration-150 cursor-pointer focus:outline-none"
                    :class="activeNotes.has(key.note)
                        ? 'bg-gradient-to-b from-[#f3e3bd] via-[#e9d29c] to-[#d9ba76] translate-y-[2px] shadow-inner'
                        : 'bg-gradient-to-b from-[#fffdfa] via-[#fbf8f1] to-[#efe7d8] hover:from-[#fffaf0] hover:to-[#f3ead8]'"
                    :aria-label="`Play note ${key.note}`"
                >
                    <span
                        class="font-card text-[9px] sm:text-[10px] font-semibold tracking-wider transition-colors"
                        :class="activeNotes.has(key.note) ? 'text-[#111926]' : 'text-[#8c7b60]'"
                    >
                        {{ key.label }}
                    </span>
                </button>

                <!-- 5 Black Ebony Keys Overlay -->
                <button
                    v-for="key in blackKeys"
                    :key="key.note"
                    type="button"
                    @pointerdown.prevent.stop="triggerKey(key, key.leftPct + 3.5)"
                    class="absolute top-0 z-20 w-[7.2%] h-[60%] border border-[#0b1019] flex flex-col items-center justify-end pb-1.5 transition-all duration-150 cursor-pointer shadow-[0_5px_10px_rgba(0,0,0,0.45)] focus:outline-none"
                    :style="{ left: key.leftPct + '%' }"
                    :class="activeNotes.has(key.note)
                        ? 'bg-gradient-to-b from-[#b89652] to-[#8f6f33] translate-y-[2px]'
                        : 'bg-gradient-to-b from-[#232f42] via-[#141d2c] to-[#0b1019] hover:from-[#2e3d55]'"
                    :aria-label="`Play note ${key.note}`"
                >
                    <span class="font-card text-[7.5px] text-[#d4bd8a]/85 hidden sm:inline">{{ key.label }}</span>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { PIANO_KEYS, playPianoNote, playOvertureSequence } from '@/Utils/concertSynth';
import { useLanguage } from '@/composables/useLanguage';

const { isSinhala } = useLanguage();

const whiteKeys = computed(() => PIANO_KEYS.filter((k) => k.type === 'white'));
const blackKeys = computed(() => PIANO_KEYS.filter((k) => k.type === 'black'));

const activeNotes = ref(new Set());
const floatingEchoes = ref([]);
const lastPlayedLabel = ref('');
const isPlayingOverture = ref(false);
let cancelOverture = null;
let echoId = 1;

const keyMapByNote = Object.fromEntries(PIANO_KEYS.map((k) => [k.note, k]));
const whiteIndexByNote = Object.fromEntries(
    PIANO_KEYS.filter((k) => k.type === 'white').map((k, idx) => [k.note, (idx + 0.5) * 12.5])
);

const flashKey = (noteName, leftPct) => {
    const next = new Set(activeNotes.value);
    next.add(noteName);
    activeNotes.value = next;

    const k = keyMapByNote[noteName];
    const id = echoId++;
    const xPct = leftPct ?? (k?.type === 'black' ? k.leftPct + 3.5 : whiteIndexByNote[noteName] ?? 50);

    floatingEchoes.value.push({ id, label: k?.label || noteName, leftPct: xPct });
    lastPlayedLabel.value = `${noteName} · ${Math.round(k?.freq || 0)} Hz`;

    setTimeout(() => {
        const s = new Set(activeNotes.value);
        s.delete(noteName);
        activeNotes.value = s;
    }, 260);

    setTimeout(() => {
        floatingEchoes.value = floatingEchoes.value.filter((e) => e.id !== id);
    }, 950);
};

const triggerKey = (key, leftPct) => {
    playPianoNote(key.freq, { volume: 0.16, duration: 1.7 });
    flashKey(key.note, leftPct);
};

const toggleOverture = () => {
    if (isPlayingOverture.value) {
        if (cancelOverture) cancelOverture();
        isPlayingOverture.value = false;
        return;
    }

    isPlayingOverture.value = true;
    cancelOverture = playOvertureSequence(
        (noteName) => flashKey(noteName),
        () => {
            isPlayingOverture.value = false;
        }
    );
};

// Optional desktop keyboard playability (A S D F G H J K + W E T Y U) when not typing in an input
const keyboardBindings = {
    a: 'C4', w: 'C#4', s: 'D4', e: 'D#4', d: 'E4',
    f: 'F4', t: 'F#4', g: 'G4', y: 'G#4', h: 'A4',
    u: 'A#4', j: 'B4', k: 'C5',
};

const onKeyDown = (e) => {
    if (e.repeat || e.metaKey || e.ctrlKey || e.altKey) return;
    const tag = (e.target?.tagName || '').toLowerCase();
    if (tag === 'input' || tag === 'textarea' || tag === 'select') return;
    const note = keyboardBindings[e.key.toLowerCase()];
    if (note && keyMapByNote[note]) {
        triggerKey(keyMapByNote[note]);
    }
};

onMounted(() => {
    window.addEventListener('keydown', onKeyDown);
});

onUnmounted(() => {
    window.removeEventListener('keydown', onKeyDown);
    if (cancelOverture) cancelOverture();
});
</script>

<style scoped>
.note-rise {
    transform: translateX(-50%);
    animation: riseEcho 0.9s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes riseEcho {
    0% {
        opacity: 0.95;
        transform: translate(-50%, 6px) scale(0.9);
    }
    100% {
        opacity: 0;
        transform: translate(-50%, -28px) scale(1.1);
    }
}
</style>

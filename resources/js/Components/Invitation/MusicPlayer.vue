<template>
    <div class="fixed top-3 right-3 sm:top-4 sm:right-4 z-[60]">
        <button
            type="button"
            @click.stop="toggleMute"
            class="w-9 h-9 sm:w-auto sm:h-10 sm:px-3.5 rounded-full bg-[#0f1826]/88 hover:bg-[#0f1826] text-[#faf6ee] shadow-md border border-[#e3c37b]/40 backdrop-blur-md flex items-center justify-center gap-2 transition-colors cursor-pointer"
            :title="isPlaying && !isMuted ? 'Mute Concert Music' : 'Play Concert Music'"
            aria-label="Toggle Background Concert Music"
        >
            <!-- Live Animated Acoustic Equalizer Bars When Playing -->
            <span v-if="isPlaying && !isMuted" class="inline-flex items-end gap-[2.5px] h-3.5" aria-hidden="true">
                <span class="w-[2px] bg-[#e3c37b] music-bar-1"></span>
                <span class="w-[2px] bg-[#88c4be] music-bar-2"></span>
                <span class="w-[2px] bg-[#e3c37b] music-bar-3"></span>
                <span class="w-[2px] bg-[#faf6ee] music-bar-4"></span>
            </span>
            <svg v-else class="w-4 h-4 fill-current text-[#d7d0c4]" viewBox="0 0 24 24">
                <path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/>
            </svg>
            <span class="hidden sm:inline font-card text-[9.5px] uppercase tracking-[0.2em] font-semibold text-[#f3e5c3]">
                {{ isPlaying && !isMuted ? 'Sound On' : 'Sound' }}
            </span>

            <audio
                ref="audioRef"
                :src="effectiveMusicUrl"
                loop
                preload="none"
                playsinline
                @ended="isPlaying = false"
                @pause="onAudioPause"
                @play="isPlaying = true"
                @error="onAudioError"
            ></audio>
        </button>
    </div>
</template>

<script setup>
import { ref, computed, onUnmounted } from 'vue';

const props = defineProps({
    musicUrl: {
        type: String,
        default: '/music/concert.mp3',
    },
});

const isPlaying = ref(false);
const isMuted = ref(false);
const isUserMuted = ref(false);
const useSynthFallback = ref(false);
const audioRef = ref(null);

let audioCtx = null;
let synthTimer = null;
let noteIndex = 0;

const chordSequence = [
    261.63, 329.63, 392.00, 493.88, 523.25, 392.00, 329.63, 261.63,
    220.00, 261.63, 329.63, 392.00, 440.00, 329.63, 261.63, 220.00,
    174.61, 220.00, 261.63, 329.63, 349.23, 261.63, 220.00, 174.61,
    196.00, 246.94, 293.66, 392.00, 440.00, 392.00, 293.66, 246.94,
];

const playSynthNote = () => {
    if (!audioCtx || audioCtx.state !== 'running') return;
    const freq = chordSequence[noteIndex % chordSequence.length];
    noteIndex++;

    const now = audioCtx.currentTime;
    const osc = audioCtx.createOscillator();
    const osc2 = audioCtx.createOscillator();
    const gain = audioCtx.createGain();

    osc.type = 'sine';
    osc2.type = 'triangle';
    osc.frequency.setValueAtTime(freq, now);
    osc2.frequency.setValueAtTime(freq * 2, now);

    gain.gain.setValueAtTime(0.0001, now);
    gain.gain.exponentialRampToValueAtTime(0.04, now + 0.06);
    gain.gain.exponentialRampToValueAtTime(0.0001, now + 1.4);

    const subGain = audioCtx.createGain();
    subGain.gain.setValueAtTime(0.16, now);

    osc.connect(gain);
    osc2.connect(subGain);
    subGain.connect(gain);
    gain.connect(audioCtx.destination);

    osc.start(now);
    osc2.start(now);
    osc.stop(now + 1.5);
    osc2.stop(now + 1.5);
};

const startSynth = () => {
    if (typeof window === 'undefined') return;
    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
    if (!AudioContextClass) return;

    if (!audioCtx) audioCtx = new AudioContextClass();
    if (audioCtx.state === 'suspended') audioCtx.resume().catch(() => {});
    if (!synthTimer) {
        playSynthNote();
        synthTimer = setInterval(playSynthNote, 600);
    }
    isPlaying.value = true;
    isMuted.value = false;
};

const stopSynth = () => {
    if (synthTimer) {
        clearInterval(synthTimer);
        synthTimer = null;
    }
    if (audioCtx && audioCtx.state === 'running') {
        audioCtx.suspend().catch(() => {});
    }
    isPlaying.value = false;
};

const effectiveMusicUrl = computed(() => props.musicUrl?.trim() || '/music/concert.mp3');

const onAudioPause = () => {
    if (!useSynthFallback.value) isPlaying.value = false;
};

const onAudioError = () => {
    useSynthFallback.value = true;
    if (!isUserMuted.value && !isMuted.value) startSynth();
};

const attemptPlay = () => {
    if (isUserMuted.value) return;
    if (useSynthFallback.value) {
        startSynth();
        return;
    }
    if (!audioRef.value) return;

    audioRef.value.play().then(() => {
        isPlaying.value = true;
        isMuted.value = false;
    }).catch(() => {
        useSynthFallback.value = true;
        startSynth();
    });
};

const toggleMute = () => {
    if (isPlaying.value && !isMuted.value) {
        isMuted.value = true;
        isUserMuted.value = true;
        if (useSynthFallback.value) stopSynth();
        else if (audioRef.value) audioRef.value.pause();
        isPlaying.value = false;
    } else {
        isUserMuted.value = false;
        isMuted.value = false;
        attemptPlay();
    }
};

const playDirectly = () => {
    if (isUserMuted.value) return;
    attemptPlay();
};

onUnmounted(() => {
    stopSynth();
    if (audioCtx) audioCtx.close().catch(() => {});
});

defineExpose({
    playDirectly,
    togglePlay: toggleMute,
    toggleMute,
});
</script>

<style scoped>
.music-bar-1 { height: 6px; animation: soundWave 0.6s ease-in-out infinite alternate; }
.music-bar-2 { height: 13px; animation: soundWave 0.45s ease-in-out infinite alternate-reverse; }
.music-bar-3 { height: 9px; animation: soundWave 0.72s ease-in-out infinite alternate; }
.music-bar-4 { height: 11px; animation: soundWave 0.52s ease-in-out infinite alternate-reverse; }

@keyframes soundWave {
    from { height: 3px; }
    to { height: 14px; }
}
</style>

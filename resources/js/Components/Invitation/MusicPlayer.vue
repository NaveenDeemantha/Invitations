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

            <!-- Real HTML5 Media Audio Element (Plays as Media Audio on iPhone even when Ring/Silent switch is ON) -->
            <audio
                ref="audioRef"
                :src="activeSrc"
                loop
                preload="auto"
                playsinline
                webkit-playsinline
                @ended="isPlaying = false"
                @pause="onAudioPause"
                @play="onAudioPlay"
                @error="onAudioError"
            ></audio>
        </button>
    </div>
</template>

<script setup>
import { ref, watch, onMounted, onUnmounted } from 'vue';
import {
    getBuiltInChamberBlobUrl,
    unlockIosMediaSession,
    setConcertMediaMetadata,
} from '@/Utils/iosMediaAudio';

const props = defineProps({
    musicUrl: {
        type: String,
        default: '',
    },
});

const isPlaying = ref(false);
const isMuted = ref(false);
const isUserMuted = ref(false);
const fellBackToBuiltIn = ref(false);
const audioRef = ref(null);

const resolveInitialSrc = () => {
    const custom = (props.musicUrl || '').trim();
    if (custom) return custom;
    return typeof window !== 'undefined' ? getBuiltInChamberBlobUrl() : '';
};

const activeSrc = ref(resolveInitialSrc());

watch(
    () => props.musicUrl,
    (newUrl) => {
        fellBackToBuiltIn.value = false;
        const custom = (newUrl || '').trim();
        activeSrc.value = custom || getBuiltInChamberBlobUrl();
        if (audioRef.value) {
            audioRef.value.load();
            if (isPlaying.value && !isMuted.value) {
                audioRef.value.play().catch(() => {});
            }
        }
    }
);

onMounted(() => {
    if (!activeSrc.value) {
        activeSrc.value = getBuiltInChamberBlobUrl();
    }
});

const onAudioPlay = () => {
    isPlaying.value = true;
    isMuted.value = false;
    setConcertMediaMetadata();
};

const onAudioPause = () => {
    isPlaying.value = false;
};

const onAudioError = () => {
    // If a custom track URL fails to load, gracefully switch to the built-in PCM WAV Media loop
    if (!fellBackToBuiltIn.value) {
        fellBackToBuiltIn.value = true;
        const fallbackUrl = getBuiltInChamberBlobUrl();
        if (fallbackUrl && activeSrc.value !== fallbackUrl) {
            activeSrc.value = fallbackUrl;
            if (audioRef.value) {
                audioRef.value.src = fallbackUrl;
                audioRef.value.load();
                if (!isUserMuted.value && !isMuted.value) {
                    audioRef.value.play().catch(() => {});
                }
            }
        }
    }
};

const startMediaPlayback = () => {
    if (isUserMuted.value || !audioRef.value) return;

    // Activate iOS Media Playback audio session synchronously inside user tap
    unlockIosMediaSession();

    if (!audioRef.value.src) {
        const url = activeSrc.value || getBuiltInChamberBlobUrl();
        activeSrc.value = url;
        audioRef.value.src = url;
    }

    audioRef.value.muted = false;
    audioRef.value.volume = 0.85;

    const playPromise = audioRef.value.play();
    if (playPromise && typeof playPromise.then === 'function') {
        playPromise
            .then(() => {
                isPlaying.value = true;
                isMuted.value = false;
                setConcertMediaMetadata();
            })
            .catch(() => {
                // If custom URL failed during play, retry with built-in PCM WAV loop
                onAudioError();
            });
    }
};

const toggleMute = () => {
    if (isPlaying.value && !isMuted.value) {
        isMuted.value = true;
        isUserMuted.value = true;
        if (audioRef.value) audioRef.value.pause();
        isPlaying.value = false;
    } else {
        isUserMuted.value = false;
        isMuted.value = false;
        startMediaPlayback();
    }
};

const playDirectly = () => {
    if (isUserMuted.value) return;
    startMediaPlayback();
};

onUnmounted(() => {
    if (audioRef.value) {
        audioRef.value.pause();
    }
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

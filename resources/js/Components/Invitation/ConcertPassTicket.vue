<template>
    <div
        class="relative w-full max-w-lg mx-auto [perspective:1000px] select-none"
        @mousemove="onMove"
        @mouseleave="onLeave"
    >
        <div
            class="relative rounded-2xl overflow-hidden bg-[#101927] text-[#faf8f3] border border-[#c4a462]/70 shadow-[0_24px_60px_-20px_rgba(11,17,28,0.55)] transition-transform duration-200 ease-out"
            :style="tiltStyle"
        >
            <!-- Interactive Champagne-Gold Foil Sheen Following Cursor -->
            <div
                class="pointer-events-none absolute inset-0 transition-opacity duration-300"
                :style="sheenStyle"
                aria-hidden="true"
            ></div>

            <!-- Subtle Engraved 5-Line Staff Watermark Across Pass -->
            <svg class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.12]" viewBox="0 0 560 220" preserveAspectRatio="none" fill="none" aria-hidden="true">
                <path d="M 0 148 Q 180 118, 360 156 T 560 134" stroke="#e8d5a8" stroke-width="1" />
                <path d="M 0 156 Q 180 126, 360 164 T 560 142" stroke="#e8d5a8" stroke-width="0.9" />
                <path d="M 0 164 Q 180 134, 360 172 T 560 150" stroke="#e8d5a8" stroke-width="0.9" />
                <path d="M 0 172 Q 180 142, 360 180 T 560 158" stroke="#e8d5a8" stroke-width="0.9" />
                <path d="M 0 180 Q 180 150, 360 188 T 560 166" stroke="#e8d5a8" stroke-width="1" />
            </svg>

            <div class="relative z-10 grid grid-cols-1 sm:grid-cols-[1fr_auto]">
                <!-- Main Pass Body -->
                <div class="p-5 sm:p-7 text-left border-b sm:border-b-0 sm:border-r border-dashed border-[#c4a462]/50">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-card text-[8.5px] sm:text-[9px] uppercase tracking-[0.22em] sm:tracking-[0.28em] text-[#c4a462] font-semibold">
                            Official Concert Pass
                        </span>
                        <span class="font-card text-[9px] uppercase tracking-[0.2em] text-[#e8d5a8] border border-[#c4a462]/50 px-2 py-0.5 rounded">
                            Admit {{ seats }}
                        </span>
                    </div>

                    <h4 class="mt-2.5 sm:mt-3 font-editorial text-xl sm:text-[1.7rem] tracking-[0.08em] sm:tracking-[0.1em] uppercase text-white leading-tight">
                        Harmonic Grace 2026
                    </h4>
                    <p class="font-serif italic text-xs sm:text-sm text-[#d4c7ae] mt-0.5">
                        {{ academyName }}
                    </p>

                    <div class="w-10 h-px bg-[#c4a462]/60 my-4"></div>

                    <p class="font-card text-[8.5px] uppercase tracking-[0.24em] text-[#a7b3c4]">
                        Reserved For
                    </p>
                    <p class="font-serif italic text-xl sm:text-2xl text-[#f5e6c4] mt-0.5 leading-snug">
                        {{ guestName }}
                    </p>

                    <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1 text-[10px] font-card uppercase tracking-[0.2em] text-[#c4a462]">
                        <span>27 Dec 2026</span>
                        <span>·</span>
                        <span>2.00 P.M.</span>
                        <span>·</span>
                        <span>Hall De Galle</span>
                    </div>
                </div>

                <!-- Perforated Stub Column -->
                <div class="px-6 py-4 sm:py-7 sm:w-32 bg-[#0c1420]/70 flex sm:flex-col items-center justify-between text-center">
                    <svg class="w-6 h-6 text-[#d4b475] fill-current" viewBox="0 0 24 24">
                        <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z" />
                    </svg>
                    <div class="sm:my-4">
                        <p class="font-card text-[8.5px] uppercase tracking-[0.24em] text-[#9aa6b8]">Seats</p>
                        <p class="font-serif text-3xl text-white leading-none mt-1">{{ String(seats).padStart(2, '0') }}</p>
                    </div>
                    <p class="font-card text-[8px] uppercase tracking-[0.22em] text-[#c4a462]">
                        Galle · SL
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';

defineProps({
    guestName: { type: String, default: 'Honored Guest & Family' },
    seats: { type: Number, default: 2 },
    academyName: { type: String, default: 'Harmonious Academy of Music, Dance & Art' },
});

const rx = ref(0);
const ry = ref(0);
const gx = ref(50);
const gy = ref(50);
const hovering = ref(false);

const onMove = (e) => {
    const rect = e.currentTarget.getBoundingClientRect();
    const px = (e.clientX - rect.left) / rect.width;
    const py = (e.clientY - rect.top) / rect.height;
    ry.value = (px - 0.5) * 12;
    rx.value = (0.5 - py) * 10;
    gx.value = px * 100;
    gy.value = py * 100;
    hovering.value = true;
};

const onLeave = () => {
    rx.value = 0;
    ry.value = 0;
    hovering.value = false;
};

const tiltStyle = computed(() => ({
    transform: `rotateX(${rx.value.toFixed(2)}deg) rotateY(${ry.value.toFixed(2)}deg)`,
}));

const sheenStyle = computed(() => ({
    opacity: hovering.value ? 1 : 0,
    background: `radial-gradient(circle 220px at ${gx.value}% ${gy.value}%, rgba(232, 213, 168, 0.22), transparent 72%)`,
}));
</script>

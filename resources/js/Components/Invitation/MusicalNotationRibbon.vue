<template>
    <div
        class="pointer-events-none select-none w-full overflow-hidden"
        :class="flip ? '-scale-x-100' : ''"
        aria-hidden="true"
    >
        <svg
            class="block ribbon-sway w-[215%] -ml-[5%] sm:w-[145%] sm:-ml-[4%] lg:w-full lg:ml-0 h-auto"
            :viewBox="`0 0 ${W} ${H}`"
            preserveAspectRatio="xMinYMid meet"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            :style="{ color: strokeColor, opacity, filter: ribbonFilter }"
        >
            <!-- 5 Mathematically Smooth Twisting Silk Staff Lines (Converge, Twist & Fan Open) -->
            <g stroke="currentColor" stroke-linecap="round" fill="none">
                <path
                    v-for="(d, idx) in staffPaths"
                    :key="idx"
                    :d="d"
                    class="ribbon-line"
                    :style="{ animationDelay: `${idx * 0.14}s` }"
                    :stroke-width="idx === 0 || idx === 4 ? 1.85 : 1.4"
                    :stroke-opacity="idx === 0 || idx === 4 ? 0.98 : 0.88"
                />
            </g>

            <!-- ================= VARIANT 1: TREBLE SILK TWIST ================= -->
            <g v-if="variant === 'treble'" fill="currentColor" stroke="currentColor">
                <!-- Authentic Calligraphic Treble Clef -->
                <g :transform="anchorTransform(0.065, 0)">
                    <g transform="translate(-26, -54) scale(0.95)">
                        <path
                            d="M 32 82 C 17 82, 9 72, 11 59 C 13 44, 27 36, 35 24 C 42 13, 40 0, 31 -4 C 24 -6, 21 6, 23 19 L 29 92 C 30 102, 23 109, 15 107 C 9 105, 7 98, 12 94"
                            fill="none" stroke-width="3.1" stroke-linecap="round"
                        />
                        <path
                            d="M 32 82 C 46 81, 51 66, 43 56 C 36 48, 22 52, 21 63 C 20 71, 27 75, 34 72"
                            fill="none" stroke-width="2.9" stroke-linecap="round"
                        />
                        <circle cx="14" cy="98" r="3.6" stroke="none" />
                    </g>
                </g>

                <!-- Beamed 16th-note pair (low) -->
                <g :transform="anchorTransform(0.155, 6)">
                    <ellipse cx="-16" cy="14" rx="6.8" ry="4.8" transform="rotate(-20 -16 14)" stroke="none" />
                    <ellipse cx="16" cy="6" rx="6.8" ry="4.8" transform="rotate(-20 16 6)" stroke="none" />
                    <path d="M -10 12 L -10 -24 M 22 4 L 22 -32" stroke-width="1.9" />
                    <path d="M -10 -24 L 22 -32" stroke-width="4.4" />
                    <path d="M -10 -16 L 22 -24" stroke-width="2.6" />
                </g>

                <!-- Floating small grace eighth note above staff -->
                <g :transform="anchorTransform(0.18, -32)">
                    <ellipse cx="0" cy="0" rx="4.2" ry="3" transform="rotate(-20)" stroke="none" />
                    <path d="M 3.6 -1 L 3.6 -18 C 9 -14, 12 -9, 10 -3" fill="none" stroke-width="1.4" />
                </g>

                <!-- Open Half Note -->
                <g :transform="anchorTransform(0.245, 4)">
                    <ellipse cx="0" cy="4" rx="6.8" ry="4.6" transform="rotate(-22 0 4)" fill="none" stroke-width="2.1" />
                    <path d="M 6 2 L 6 -36" stroke-width="1.8" />
                </g>

                <!-- Dotted quarter above staff -->
                <g :transform="anchorTransform(0.23, -34)">
                    <ellipse cx="0" cy="0" rx="4.5" ry="3.2" transform="rotate(-18)" stroke="none" />
                    <path d="M 4 -1 L 4 -22" stroke-width="1.4" />
                    <circle cx="9.5" cy="-1" r="1.7" stroke="none" />
                </g>

                <!-- Rising 3-note beamed eighth run -->
                <g :transform="anchorTransform(0.32, -8)">
                    <ellipse cx="-22" cy="8" rx="5.8" ry="4" transform="rotate(-18 -22 8)" stroke="none" />
                    <ellipse cx="0" cy="2" rx="5.8" ry="4" transform="rotate(-18 0 2)" stroke="none" />
                    <ellipse cx="22" cy="8" rx="5.8" ry="4" transform="rotate(-18 22 8)" stroke="none" />
                    <path d="M -17 6 L -17 -26 M 5 0 L 5 -28 M 27 6 L 27 -24" stroke-width="1.7" />
                    <path d="M -17 -26 L 27 -24" stroke-width="3.6" />
                </g>

                <!-- Eighth Rest near ribbon twist -->
                <g :transform="anchorTransform(0.385, -14)">
                    <circle cx="-3" cy="-6" r="2.6" stroke="none" />
                    <path d="M -2 -5 C 3 -4, 6 -7, 8 -10 L 1 12" fill="none" stroke-width="1.7" stroke-linecap="round" />
                </g>

                <!-- Beamed 16th-note descending flourish across twist -->
                <g :transform="anchorTransform(0.47, -4)">
                    <ellipse cx="-14" cy="-10" rx="5.2" ry="3.6" transform="rotate(-18 -14 -10)" stroke="none" />
                    <ellipse cx="2" cy="-3" rx="5.2" ry="3.6" transform="rotate(-18 2 -3)" stroke="none" />
                    <ellipse cx="18" cy="4" rx="5.2" ry="3.6" transform="rotate(-18 18 4)" stroke="none" />
                    <path d="M -18 -8 L -18 18 M -2 -1 L -2 24 M 14 6 L 14 30" stroke-width="1.5" />
                    <path d="M -18 18 L 14 30" stroke-width="3.2" />
                    <path d="M -18 12 L 14 24" stroke-width="2" />
                </g>

                <!-- Beamed eighth pair on upper crest -->
                <g :transform="anchorTransform(0.57, 2)">
                    <ellipse cx="-14" cy="4" rx="5.8" ry="4" transform="rotate(-18 -14 4)" stroke="none" />
                    <ellipse cx="14" cy="0" rx="5.8" ry="4" transform="rotate(-18 14 0)" stroke="none" />
                    <path d="M -9 2 L -9 -28 M 19 -2 L 19 -31" stroke-width="1.7" />
                    <path d="M -9 -28 L 19 -31" stroke-width="3.6" />
                </g>

                <!-- Single flagged eighth note -->
                <g :transform="anchorTransform(0.66, -4)">
                    <ellipse cx="0" cy="0" rx="5.8" ry="4.1" transform="rotate(-18)" stroke="none" />
                    <path d="M 5 -1 L 5 -32 C 13 -27, 17 -20, 14 -12" fill="none" stroke-width="1.8" stroke-linecap="round" />
                </g>

                <!-- Hollow Whole Note -->
                <g :transform="anchorTransform(0.735, -2)">
                    <ellipse cx="0" cy="0" rx="6.4" ry="4.5" transform="rotate(-12)" fill="none" stroke-width="2.1" />
                </g>

                <!-- Double-flagged sixteenth note -->
                <g :transform="anchorTransform(0.795, 2)">
                    <ellipse cx="0" cy="4" rx="5.8" ry="4.1" transform="rotate(-18 0 4)" stroke="none" />
                    <path d="M 5 3 L 5 -30 C 13 -26, 17 -20, 15 -14 M 5 -22 C 13 -18, 17 -12, 15 -6" fill="none" stroke-width="1.8" stroke-linecap="round" />
                </g>

                <!-- Open Half Note + Beamed 3-note closing phrase -->
                <g :transform="anchorTransform(0.85, 6)">
                    <ellipse cx="0" cy="4" rx="5.6" ry="3.9" transform="rotate(-18 0 4)" fill="none" stroke-width="1.9" />
                    <path d="M 5 2 L 5 -28" stroke-width="1.6" />
                </g>

                <g :transform="anchorTransform(0.915, 8)">
                    <ellipse cx="-18" cy="4" rx="4.8" ry="3.4" transform="rotate(-18 -18 4)" stroke="none" />
                    <ellipse cx="0" cy="2" rx="4.8" ry="3.4" transform="rotate(-18 0 2)" stroke="none" />
                    <ellipse cx="18" cy="0" rx="4.8" ry="3.4" transform="rotate(-18 18 0)" stroke="none" />
                    <path d="M -14 3 L -14 -20 M 4 1 L 4 -22 M 22 -1 L 22 -24" stroke-width="1.5" />
                    <path d="M -14 -20 L 22 -24" stroke-width="3.2" />
                </g>

                <!-- Quarter Rest at phrase end -->
                <g :transform="anchorTransform(0.965, 2)">
                    <path d="M -2 -14 L 4 -6 L -3 2 L 4 10 C -1 11, -3 15, 1 18" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </g>
            </g>

            <!-- ================= VARIANT 2: BASS CLEF & DYNAMIC CASCADE ================= -->
            <g v-else-if="variant === 'bass'" fill="currentColor" stroke="currentColor">
                <!-- Engraved Bass Clef -->
                <g :transform="anchorTransform(0.08, -2)">
                    <circle cx="-12" cy="-8" r="4.5" stroke="none" />
                    <path d="M -14 -9 C -14 -24, 6 -28, 13 -16 C 20 -4, 12 14, -14 25" fill="none" stroke-width="3.4" stroke-linecap="round" />
                    <circle cx="23" cy="-13" r="2.7" stroke="none" />
                    <circle cx="23" cy="-1" r="2.7" stroke="none" />
                </g>

                <!-- Double Flat Key Signature (B-flat major / G minor elegance) -->
                <g :transform="anchorTransform(0.135, -6)">
                    <path d="M -8 -22 L -8 6 C -1 2, 2 -4, -3 -8 C -5 -9, -7 -8, -8 -6" fill="none" stroke-width="1.6" />
                    <path d="M 6 -30 L 6 -2 C 13 -6, 16 -12, 11 -16 C 9 -17, 7 -16, 6 -14" fill="none" stroke-width="1.6" />
                </g>

                <!-- Dynamic piano marking (p) beneath staff -->
                <g :transform="anchorTransform(0.22, 34)">
                    <text font-family="Georgia, serif" font-style="italic" font-weight="bold" font-size="22" stroke="none">p</text>
                </g>

                <!-- Expressive Flagged Eighth Note -->
                <g :transform="anchorTransform(0.23, -8)">
                    <ellipse cx="0" cy="0" rx="6.4" ry="4.5" transform="rotate(-18)" stroke="none" />
                    <path d="M 5.6 -1 L 5.6 -34 C 15 -28, 19 -20, 16 -11" fill="none" stroke-width="2" stroke-linecap="round" />
                </g>

                <!-- Descending 3-note beamed triplet cascade -->
                <g :transform="anchorTransform(0.36, 4)">
                    <ellipse cx="-20" cy="-6" rx="5.5" ry="3.8" transform="rotate(-16 -20 -6)" stroke="none" />
                    <ellipse cx="0" cy="0" rx="5.5" ry="3.8" transform="rotate(-16 0 0)" stroke="none" />
                    <ellipse cx="20" cy="6" rx="5.5" ry="3.8" transform="rotate(-16 20 6)" stroke="none" />
                    <path d="M -24 -4 L -24 24 M -4 2 L -4 30 M 16 8 L 16 36" stroke-width="1.6" />
                    <path d="M -24 24 L 16 36" stroke-width="3.5" />
                </g>

                <!-- Rising 4-note sixteenth run on right crest -->
                <g :transform="anchorTransform(0.76, -6)">
                    <ellipse cx="-30" cy="6" rx="6" ry="4.2" transform="rotate(-16 -30 6)" stroke="none" />
                    <ellipse cx="-10" cy="2" rx="6" ry="4.2" transform="rotate(-16 -10 2)" stroke="none" />
                    <ellipse cx="10" cy="-2" rx="6" ry="4.2" transform="rotate(-16 10 -2)" stroke="none" />
                    <ellipse cx="30" cy="-6" rx="6" ry="4.2" transform="rotate(-16 30 -6)" stroke="none" />
                    <path d="M -35 8 L -35 38 M -15 4 L -15 34 M 5 0 L 5 30 M 25 -4 L 25 26" stroke-width="1.7" />
                    <path d="M -35 38 L 25 26" stroke-width="4" />
                </g>

                <!-- Bold Quarter Note Accent -->
                <g :transform="anchorTransform(0.87, -4)">
                    <ellipse cx="0" cy="2" rx="6.6" ry="4.6" transform="rotate(-18 0 2)" stroke="none" />
                    <path d="M 6 0 L 6 -36" stroke-width="2.1" />
                </g>
            </g>

            <!-- ================= VARIANT 3: GRAND CRESCENDO / FINALE ================= -->
            <g v-else fill="currentColor" stroke="currentColor">
                <!-- Treble Clef -->
                <g :transform="anchorTransform(0.08, 0)">
                    <g transform="translate(-24, -48) scale(0.85)">
                        <path
                            d="M 32 82 C 17 82, 9 72, 11 59 C 13 44, 27 36, 35 24 C 42 13, 40 0, 31 -4 C 24 -6, 21 6, 23 19 L 29 92 C 30 102, 23 109, 15 107 C 9 105, 7 98, 12 94"
                            fill="none" stroke-width="3.1" stroke-linecap="round"
                        />
                        <path d="M 32 82 C 46 81, 51 66, 43 56 C 36 48, 22 52, 21 63 C 20 71, 27 75, 34 72" fill="none" stroke-width="2.9" stroke-linecap="round" />
                        <circle cx="14" cy="98" r="3.5" stroke="none" />
                    </g>
                </g>

                <!-- Expressive Legato Slur Phrase -->
                <g :transform="anchorTransform(0.24, 0)">
                    <ellipse cx="-24" cy="8" rx="6" ry="4.2" transform="rotate(-18 -24 8)" stroke="none" />
                    <ellipse cx="0" cy="-2" rx="6" ry="4.2" transform="rotate(-18 0 -2)" stroke="none" />
                    <ellipse cx="24" cy="4" rx="6" ry="4.2" transform="rotate(-18 24 4)" stroke="none" />
                    <path d="M -19 6 L -19 -26 M 5 -4 L 5 -32 M 29 2 L 29 -28" stroke-width="1.7" />
                    <path d="M -19 -26 L 29 -28" stroke-width="3.6" />
                    <path d="M -28 20 Q 0 36, 32 18" fill="none" stroke-width="1.3" stroke-linecap="round" />
                </g>

                <!-- Dotted Half Note -->
                <g :transform="anchorTransform(0.45, -2)">
                    <ellipse cx="0" cy="0" rx="6.2" ry="4.4" transform="rotate(-18)" fill="none" stroke-width="2" />
                    <path d="M 5.6 -2 L 5.6 -34" stroke-width="1.7" />
                    <circle cx="12" cy="0" r="2.1" stroke="none" />
                </g>

                <!-- Ascending Beamed Pair -->
                <g :transform="anchorTransform(0.72, -2)">
                    <ellipse cx="-16" cy="6" rx="6" ry="4.2" transform="rotate(-18 -16 6)" stroke="none" />
                    <ellipse cx="16" cy="-4" rx="6" ry="4.2" transform="rotate(-18 16 -4)" stroke="none" />
                    <path d="M -11 4 L -11 -28 M 21 -6 L 21 -36" stroke-width="1.8" />
                    <path d="M -11 -28 L 21 -36" stroke-width="3.8" />
                </g>

                <!-- Fermata Finale Whole Note -->
                <g :transform="anchorTransform(0.88, -4)">
                    <ellipse cx="0" cy="0" rx="6.8" ry="4.6" transform="rotate(-10)" fill="none" stroke-width="2.1" />
                    <path d="M -14 -16 Q 0 -30, 14 -16" fill="none" stroke-width="1.7" stroke-linecap="round" />
                    <circle cx="0" cy="-16" r="2.2" stroke="none" />
                </g>
            </g>
        </svg>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    variant: { type: String, default: 'treble' }, // 'treble' | 'bass' | 'crescendo'
    tone: { type: String, default: 'ink' },       // 'ink' | 'gold' | 'ivory'
    opacity: { type: Number, default: 0.16 },
    flip: { type: Boolean, default: false },
});

const W = 1440;
const H = 260;

const configs = {
    treble:    { baseY: 132, amp: 44, freq: 0.92, twistFreq: 1.32, twistPhase: 0.12, maxHalfH: 27 },
    bass:      { baseY: 128, amp: 40, freq: 0.84, twistFreq: 1.15, twistPhase: 0.52, maxHalfH: 26 },
    crescendo: { baseY: 126, amp: 34, freq: 0.72, twistFreq: 1.02, twistPhase: -0.22, maxHalfH: 25 },
};

const activeCfg = computed(() => configs[props.variant] || configs.treble);

const strokeColor = computed(() => {
    if (props.tone === 'gold') return '#8c6724';
    if (props.tone === 'ivory') return '#f5dfa8';
    return '#0d1624';
});

const ribbonFilter = computed(() => {
    if (props.tone === 'ivory') return 'drop-shadow(0 0 6px rgba(245, 223, 168, 0.45))';
    if (props.tone === 'gold') return 'drop-shadow(0 1px 2px rgba(250, 246, 238, 0.65))';
    return 'drop-shadow(0 1px 2px rgba(255, 252, 245, 0.75))';
});

const evalSpine = (t) => {
    const c = activeCfg.value;
    const x = -20 + t * (W + 40);
    const cy = c.baseY + Math.sin(t * Math.PI * 2 * c.freq + 0.45) * c.amp + Math.cos(t * Math.PI * 1.15) * (c.amp * 0.24);
    const halfH = c.maxHalfH * Math.cos(t * Math.PI * c.twistFreq + c.twistPhase);
    return { x, cy, halfH };
};

const staffPaths = computed(() => {
    const steps = 110;
    const lines = [[], [], [], [], []];
    for (let i = 0; i <= steps; i++) {
        const t = i / steps;
        const { x, cy, halfH } = evalSpine(t);
        for (let k = 0; k < 5; k++) {
            const frac = (k - 2) / 2;
            lines[k].push(`${x.toFixed(1)} ${(cy + frac * halfH).toFixed(1)}`);
        }
    }
    return lines.map((pts) => `M ${pts[0]} L ${pts.slice(1).join(' L ')}`);
});

const anchorTransform = (t, yOffset = 0) => {
    const p1 = evalSpine(t);
    const p2 = evalSpine(Math.min(1, t + 0.015));
    const angle = (Math.atan2(p2.cy - p1.cy, p2.x - p1.x) * 180) / Math.PI;
    return `translate(${p1.x.toFixed(1)}, ${(p1.cy + yOffset).toFixed(1)}) rotate(${angle.toFixed(1)})`;
};
</script>

<style scoped>
.ribbon-sway {
    animation: gentleWave 11s ease-in-out infinite;
    will-change: transform;
}

.ribbon-line {
    stroke-dasharray: 2200;
    stroke-dashoffset: 0;
    animation: inkDraw 2.2s cubic-bezier(0.22, 1, 0.36, 1) both;
}

@keyframes inkDraw {
    from {
        stroke-dashoffset: 2200;
    }
    to {
        stroke-dashoffset: 0;
    }
}

@keyframes gentleWave {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-5px);
    }
}
</style>

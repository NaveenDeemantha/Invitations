<template>
    <div
        class="pointer-events-none select-none w-full overflow-hidden score-mask"
        aria-hidden="true"
    >
        <!-- Seamless 3-Tile Gliding Musical Score Track (Exact 8:1 Uniform Aspect Ratio — Zero Stretching or Squishing!) -->
        <div
            class="score-track flex flex-nowrap w-max will-change-transform"
            :class="resolvedDirection === 'right' ? 'score-track-right' : 'score-track-left'"
            :style="{
                animationDuration: `${glideSeconds}s`,
                animationDelay: `${initialDelaySeconds}s`,
            }"
        >
            <svg
                v-for="tile in 3"
                :key="tile"
                class="block shrink-0 w-[768px] h-[96px] sm:w-[1056px] sm:h-[132px] lg:w-[1248px] lg:h-[156px] xl:w-[1376px] xl:h-[172px]"
                :viewBox="`0 20 ${W} 180`"
                preserveAspectRatio="xMidYMid meet"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                :style="{ color: strokeColor, opacity, filter: ribbonFilter }"
            >
                <!-- 5 Strictly Parallel Upright Staff Lines Flowing in a Periodic Melodic Wave (Seamless Tile Join!) -->
                <g stroke="currentColor" stroke-linecap="round" fill="none">
                    <path
                        v-for="(d, idx) in staffPaths"
                        :key="idx"
                        :d="d"
                        stroke-width="1.35"
                        stroke-opacity="0.9"
                    />
                </g>

                <!-- ================= VARIANT 1: TREBLE MELODY IN G MAJOR (4/4) ================= -->
                <g v-if="variant === 'treble'" fill="currentColor" stroke="currentColor">
                    <!-- Upright Calligraphic Treble Clef (G-Clef) -->
                    <g :transform="anchorTransform(0.055)">
                        <g class="clef-breathe" transform="translate(-26, -54) scale(0.95)">
                            <path
                                d="M 32 82 C 17 82, 9 72, 11 59 C 13 44, 27 36, 35 24 C 42 13, 40 0, 31 -4 C 24 -6, 21 6, 23 19 L 29 92 C 30 102, 23 109, 15 107 C 9 105, 7 98, 12 94"
                                fill="none" stroke-width="3.2" stroke-linecap="round"
                            />
                            <path
                                d="M 32 82 C 46 81, 51 66, 43 56 C 36 48, 22 52, 21 63 C 20 71, 27 75, 34 72"
                                fill="none" stroke-width="2.9" stroke-linecap="round"
                            />
                            <circle cx="14" cy="98" r="3.6" stroke="none" />
                        </g>
                    </g>

                    <!-- Authentic F-Sharp Key Signature on Top Staff Line -->
                    <g :transform="anchorTransform(0.095, -24)">
                        <path d="M -3 -12 L -4 12 M 4 -14 L 3 10 M -8 -4 L 8 -8 M -9 4 L 7 0" stroke-width="1.6" stroke-linecap="round" />
                    </g>

                    <!-- 4/4 Time Signature -->
                    <g :transform="anchorTransform(0.125)">
                        <text x="-7" y="-2" font-family="Georgia, serif" font-weight="bold" font-size="24" stroke="none">4</text>
                        <text x="-7" y="22" font-family="Georgia, serif" font-weight="bold" font-size="24" stroke="none">4</text>
                    </g>

                    <!-- Measure 1: Expressive mp + Rising Beamed Eighth Notes + Legato Slur -->
                    <g :transform="anchorTransform(0.185, 42)">
                        <g class="dynamic-swell" style="animation-delay: 0.2s;">
                            <text font-family="Georgia, serif" font-style="italic" font-weight="bold" font-size="18" stroke="none">mp</text>
                        </g>
                    </g>
                    <g :transform="anchorTransform(0.20)">
                        <g class="note-dance" style="animation-delay: 0s;">
                            <ellipse cx="-30" cy="12" rx="6.4" ry="4.5" transform="rotate(-18 -30 12)" stroke="none" />
                            <ellipse cx="-10" cy="0" rx="6.4" ry="4.5" transform="rotate(-18 -10 0)" stroke="none" />
                            <ellipse cx="10" cy="-12" rx="6.4" ry="4.5" transform="rotate(-18 10 -12)" stroke="none" />
                            <ellipse cx="30" cy="-24" rx="6.4" ry="4.5" transform="rotate(-18 30 -24)" stroke="none" />
                            <path d="M -24 10 L -24 -26 M -4 -2 L -4 -34 M 16 -14 L 16 -42 M 36 -26 L 36 -50" stroke-width="1.75" />
                            <path d="M -24 -26 L 36 -50" stroke-width="4.2" />
                            <path d="M -32 24 Q 0 36, 32 0" fill="none" stroke-width="1.35" stroke-linecap="round" />
                        </g>
                    </g>

                    <!-- Dotted Half Note -->
                    <g :transform="anchorTransform(0.295)">
                        <g class="note-dance" style="animation-delay: 0.6s;">
                            <ellipse cx="0" cy="-18" rx="6.8" ry="4.6" transform="rotate(-18 0 -18)" fill="none" stroke-width="2.1" />
                            <path d="M -6 -16 L -6 22" stroke-width="1.8" />
                            <circle cx="12" cy="-18" r="2.2" stroke="none" />
                        </g>
                    </g>

                    <!-- Barline 1 -->
                    <g :transform="anchorTransform(0.345)">
                        <line x1="0" y1="-24" x2="0" y2="24" stroke-width="1.45" />
                    </g>

                    <!-- Measure 2: Descending Beamed Sixteenth-Note Run -->
                    <g :transform="anchorTransform(0.415)">
                        <g class="note-dance" style="animation-delay: 1.2s;">
                            <ellipse cx="-27" cy="-12" rx="6" ry="4.2" transform="rotate(-18 -27 -12)" stroke="none" />
                            <ellipse cx="-9" cy="-6" rx="6" ry="4.2" transform="rotate(-18 -9 -6)" stroke="none" />
                            <ellipse cx="9" cy="0" rx="6" ry="4.2" transform="rotate(-18 9 0)" stroke="none" />
                            <ellipse cx="27" cy="6" rx="6" ry="4.2" transform="rotate(-18 27 6)" stroke="none" />
                            <path d="M -22 -14 L -22 -44 M -4 -8 L -4 -38 M 14 -2 L 14 -32 M 32 4 L 32 -26" stroke-width="1.65" />
                            <path d="M -22 -44 L 32 -26" stroke-width="3.8" />
                            <path d="M -22 -36 L 32 -18" stroke-width="2.4" />
                        </g>
                    </g>

                    <!-- Quarter Note + Quarter Rest -->
                    <g :transform="anchorTransform(0.50)">
                        <g class="note-dance" style="animation-delay: 1.8s;">
                            <ellipse cx="-14" cy="12" rx="6.4" ry="4.5" transform="rotate(-18 -14 12)" stroke="none" />
                            <path d="M -8 10 L -8 -26" stroke-width="1.8" />
                            <path d="M 18 -14 L 24 -6 L 17 2 L 24 10 C 19 11, 17 15, 21 18" fill="none" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" />
                        </g>
                    </g>

                    <!-- Crescendo Hairpin (<) underneath -->
                    <g :transform="anchorTransform(0.555, 42)">
                        <g class="dynamic-swell" style="animation-delay: 1.4s;">
                            <path d="M -38 0 L 38 -7 M -38 0 L 38 7" fill="none" stroke-width="1.45" stroke-linecap="round" />
                        </g>
                    </g>

                    <!-- Barline 2 -->
                    <g :transform="anchorTransform(0.59)">
                        <line x1="0" y1="-24" x2="0" y2="24" stroke-width="1.45" />
                    </g>

                    <!-- Measure 3: Forte Melody Peak -->
                    <g :transform="anchorTransform(0.62, 44)">
                        <g class="dynamic-swell" style="animation-delay: 2.1s;">
                            <text font-family="Georgia, serif" font-style="italic" font-weight="bold" font-size="20" stroke="none">f</text>
                        </g>
                    </g>
                    <g :transform="anchorTransform(0.67)">
                        <g class="note-dance" style="animation-delay: 2.4s;">
                            <ellipse cx="-24" cy="6" rx="6.4" ry="4.5" transform="rotate(-18 -24 6)" stroke="none" />
                            <ellipse cx="0" cy="-6" rx="6.4" ry="4.5" transform="rotate(-18 0 -6)" stroke="none" />
                            <ellipse cx="24" cy="-18" rx="6.4" ry="4.5" transform="rotate(-18 24 -18)" stroke="none" />
                            <path d="M -18 4 L -18 -30 M 6 -8 L 6 -38 M 30 -20 L 30 -46" stroke-width="1.75" />
                            <path d="M -18 -30 L 30 -46" stroke-width="4" />
                            <path d="M -22 -36 Q 6 -56, 34 -50" fill="none" stroke-width="1.3" stroke-linecap="round" />
                        </g>
                    </g>

                    <!-- Expressive Flagged Eighth Note + Half Note -->
                    <g :transform="anchorTransform(0.765)">
                        <g class="note-dance" style="animation-delay: 3.0s;">
                            <ellipse cx="-18" cy="-12" rx="6.2" ry="4.3" transform="rotate(-18 -18 -12)" stroke="none" />
                            <path d="M -24 -10 L -24 24 C -15 19, -12 12, -14 5" fill="none" stroke-width="1.8" stroke-linecap="round" />
                            <ellipse cx="16" cy="0" rx="6.6" ry="4.5" transform="rotate(-18 16 0)" fill="none" stroke-width="2.1" />
                            <path d="M 22 -2 L 22 -36" stroke-width="1.8" />
                        </g>
                    </g>

                    <!-- Barline 3 -->
                    <g :transform="anchorTransform(0.825)">
                        <line x1="0" y1="-24" x2="0" y2="24" stroke-width="1.45" />
                    </g>

                    <!-- Closing Cadence: Whole Note + Fermata + Final Double Barline -->
                    <g :transform="anchorTransform(0.895)">
                        <g class="fermata-glow">
                            <ellipse cx="0" cy="12" rx="7.5" ry="5" transform="rotate(-10 0 12)" fill="none" stroke-width="2.2" />
                            <path d="M -14 -32 Q 0 -46, 14 -32" fill="none" stroke-width="1.7" stroke-linecap="round" />
                            <circle cx="0" cy="-32" r="2.2" stroke="none" />
                        </g>
                    </g>

                    <g :transform="anchorTransform(0.955)">
                        <line x1="-5" y1="-24" x2="-5" y2="24" stroke-width="1.4" />
                        <line x1="1" y1="-24" x2="1" y2="24" stroke-width="3.6" />
                    </g>
                </g>

                <!-- ================= VARIANT 2: BASS CLEF WALTZ ACCOMPANIMENT (3/4 in B-Flat) ================= -->
                <g v-else-if="variant === 'bass'" fill="currentColor" stroke="currentColor">
                    <!-- Upright Engraved Bass Clef (F-Clef) -->
                    <g :transform="anchorTransform(0.06)">
                        <g class="clef-breathe">
                            <circle cx="-12" cy="-10" r="4.8" stroke="none" />
                            <path d="M -14 -11 C -14 -26, 7 -30, 14 -17 C 21 -4, 12 15, -14 25" fill="none" stroke-width="3.4" stroke-linecap="round" />
                            <circle cx="24" cy="-16" r="2.8" stroke="none" />
                            <circle cx="24" cy="-4" r="2.8" stroke="none" />
                        </g>
                    </g>

                    <!-- B-Flat & E-Flat Key Signature -->
                    <g :transform="anchorTransform(0.11)">
                        <path d="M -8 -18 L -8 10 C -1 6, 2 0, -3 -4 C -5 -5, -7 -4, -8 -2" fill="none" stroke-width="1.6" />
                        <path d="M 6 -34 L 6 -6 C 13 -10, 16 -16, 11 -20 C 9 -21, 7 -20, 6 -18" fill="none" stroke-width="1.6" />
                    </g>

                    <!-- 3/4 Time Signature -->
                    <g :transform="anchorTransform(0.15)">
                        <text x="-7" y="-2" font-family="Georgia, serif" font-weight="bold" font-size="24" stroke="none">3</text>
                        <text x="-7" y="22" font-family="Georgia, serif" font-weight="bold" font-size="24" stroke="none">4</text>
                    </g>

                    <!-- Piano Dynamic (p) -->
                    <g :transform="anchorTransform(0.20, 42)">
                        <g class="dynamic-swell" style="animation-delay: 0.3s;">
                            <text font-family="Georgia, serif" font-style="italic" font-weight="bold" font-size="20" stroke="none">p</text>
                        </g>
                    </g>

                    <!-- Waltz Measure 1 -->
                    <g :transform="anchorTransform(0.26)">
                        <g class="note-dance" style="animation-delay: 0.2s;">
                            <ellipse cx="-34" cy="12" rx="6.4" ry="4.5" transform="rotate(-18 -34 12)" stroke="none" />
                            <path d="M -28 10 L -28 -26" stroke-width="1.8" />
                            <ellipse cx="0" cy="-6" rx="6.2" ry="4.3" transform="rotate(-18 0 -6)" stroke="none" />
                            <ellipse cx="26" cy="-12" rx="6.2" ry="4.3" transform="rotate(-18 26 -12)" stroke="none" />
                            <path d="M -6 -4 L -6 30 M 20 -10 L 20 24" stroke-width="1.75" />
                            <path d="M -6 30 L 20 24" stroke-width="3.8" />
                        </g>
                    </g>

                    <g :transform="anchorTransform(0.35)">
                        <line x1="0" y1="-24" x2="0" y2="24" stroke-width="1.45" />
                    </g>

                    <!-- Waltz Measure 2 -->
                    <g :transform="anchorTransform(0.45)">
                        <g class="note-dance" style="animation-delay: 1.0s;">
                            <ellipse cx="-42" cy="12" rx="6" ry="4.2" transform="rotate(-18 -42 12)" stroke="none" />
                            <ellipse cx="-14" cy="0" rx="6" ry="4.2" transform="rotate(-18 -14 0)" stroke="none" />
                            <ellipse cx="14" cy="-12" rx="6" ry="4.2" transform="rotate(-18 14 -12)" stroke="none" />
                            <ellipse cx="42" cy="0" rx="6" ry="4.2" transform="rotate(-18 42 0)" stroke="none" />
                            <path d="M -36 10 L -36 -24 M -8 -2 L -8 -32 M 20 -14 L 20 -40 M 48 -2 L 48 -32" stroke-width="1.7" />
                            <path d="M -36 -24 L 20 -40 L 48 -32" fill="none" stroke-width="3.8" stroke-linejoin="round" />
                            <path d="M -42 24 Q 0 38, 44 16" fill="none" stroke-width="1.35" stroke-linecap="round" />
                        </g>
                    </g>

                    <g :transform="anchorTransform(0.56)">
                        <line x1="0" y1="-24" x2="0" y2="24" stroke-width="1.45" />
                    </g>

                    <!-- Waltz Measure 3: Dotted Half Chord -->
                    <g :transform="anchorTransform(0.64)">
                        <g class="note-dance" style="animation-delay: 1.8s;">
                            <ellipse cx="0" cy="12" rx="6.6" ry="4.5" transform="rotate(-18 0 12)" fill="none" stroke-width="2" />
                            <ellipse cx="0" cy="-6" rx="6.6" ry="4.5" transform="rotate(-18 0 -6)" fill="none" stroke-width="2" />
                            <path d="M 6 10 L 6 -40" stroke-width="1.8" />
                            <circle cx="13" cy="12" r="2.1" stroke="none" />
                            <circle cx="13" cy="-6" r="2.1" stroke="none" />
                        </g>
                    </g>

                    <g :transform="anchorTransform(0.72)">
                        <line x1="0" y1="-24" x2="0" y2="24" stroke-width="1.45" />
                    </g>

                    <!-- Waltz Measure 4 -->
                    <g :transform="anchorTransform(0.82)">
                        <g class="note-dance" style="animation-delay: 2.6s;">
                            <ellipse cx="-26" cy="6" rx="6.2" ry="4.3" transform="rotate(-18 -26 6)" stroke="none" />
                            <ellipse cx="0" cy="-6" rx="6.2" ry="4.3" transform="rotate(-18 0 -6)" stroke="none" />
                            <ellipse cx="26" cy="-12" rx="6.2" ry="4.3" transform="rotate(-18 26 -12)" stroke="none" />
                            <path d="M -20 4 L -20 -28 M 6 -8 L 6 -36 M 32 -14 L 32 -40" stroke-width="1.7" />
                            <path d="M -20 -28 L 32 -40" stroke-width="3.8" />
                        </g>
                    </g>

                    <g :transform="anchorTransform(0.94)">
                        <line x1="-5" y1="-24" x2="-5" y2="24" stroke-width="1.4" />
                        <line x1="1" y1="-24" x2="1" y2="24" stroke-width="3.4" />
                    </g>
                </g>

                <!-- ================= VARIANT 3: GRAND FINALE CRESCENDO & FERMATA ================= -->
                <g v-else fill="currentColor" stroke="currentColor">
                    <!-- Upright Treble Clef -->
                    <g :transform="anchorTransform(0.06)">
                        <g class="clef-breathe" transform="translate(-24, -50) scale(0.9)">
                            <path
                                d="M 32 82 C 17 82, 9 72, 11 59 C 13 44, 27 36, 35 24 C 42 13, 40 0, 31 -4 C 24 -6, 21 6, 23 19 L 29 92 C 30 102, 23 109, 15 107 C 9 105, 7 98, 12 94"
                                fill="none" stroke-width="3.2" stroke-linecap="round"
                            />
                            <path d="M 32 82 C 46 81, 51 66, 43 56 C 36 48, 22 52, 21 63 C 20 71, 27 75, 34 72" fill="none" stroke-width="2.9" stroke-linecap="round" />
                            <circle cx="14" cy="98" r="3.5" stroke="none" />
                        </g>
                    </g>

                    <!-- Expressive Rising Concerto Run (Beamed 16ths) -->
                    <g :transform="anchorTransform(0.21)">
                        <g class="note-dance" style="animation-delay: 0.2s;">
                            <ellipse cx="-30" cy="18" rx="6" ry="4.2" transform="rotate(-18 -30 18)" stroke="none" />
                            <ellipse cx="-10" cy="12" rx="6" ry="4.2" transform="rotate(-18 -10 12)" stroke="none" />
                            <ellipse cx="10" cy="6" rx="6" ry="4.2" transform="rotate(-18 10 6)" stroke="none" />
                            <ellipse cx="30" cy="0" rx="6" ry="4.2" transform="rotate(-18 30 0)" stroke="none" />
                            <path d="M -24 16 L -24 -18 M -4 10 L -4 -24 M 16 4 L 16 -30 M 36 -2 L 36 -36" stroke-width="1.65" />
                            <path d="M -24 -18 L 36 -36" stroke-width="3.8" />
                            <path d="M -24 -10 L 36 -28" stroke-width="2.4" />
                        </g>
                    </g>

                    <!-- Hairpin Crescendo -->
                    <g :transform="anchorTransform(0.34, 42)">
                        <g class="dynamic-swell" style="animation-delay: 0.9s;">
                            <path d="M -42 0 L 42 -7 M -42 0 L 42 7" fill="none" stroke-width="1.5" stroke-linecap="round" />
                        </g>
                    </g>

                    <g :transform="anchorTransform(0.39)">
                        <line x1="0" y1="-24" x2="0" y2="24" stroke-width="1.45" />
                    </g>

                    <!-- Soaring High Phrase with Slur -->
                    <g :transform="anchorTransform(0.51)">
                        <g class="note-dance" style="animation-delay: 1.5s;">
                            <ellipse cx="-26" cy="-6" rx="6.4" ry="4.5" transform="rotate(-18 -26 -6)" stroke="none" />
                            <ellipse cx="0" cy="-12" rx="6.4" ry="4.5" transform="rotate(-18 0 -12)" stroke="none" />
                            <ellipse cx="26" cy="-18" rx="6.4" ry="4.5" transform="rotate(-18 26 -18)" stroke="none" />
                            <path d="M -32 -4 L -32 30 M -6 -10 L -6 24 M 20 -16 L 20 18" stroke-width="1.75" />
                            <path d="M -32 30 L 20 18" stroke-width="4" />
                            <path d="M -28 -22 Q 0 -38, 28 -30" fill="none" stroke-width="1.35" stroke-linecap="round" />
                        </g>
                    </g>

                    <g :transform="anchorTransform(0.64)">
                        <line x1="0" y1="-24" x2="0" y2="24" stroke-width="1.45" />
                    </g>

                    <!-- Maestoso Closing Triad & Fermata -->
                    <g :transform="anchorTransform(0.77)">
                        <g class="fermata-glow">
                            <ellipse cx="0" cy="12" rx="7" ry="4.7" transform="rotate(-14 0 12)" fill="none" stroke-width="2.1" />
                            <ellipse cx="0" cy="0" rx="7" ry="4.7" transform="rotate(-14 0 0)" fill="none" stroke-width="2.1" />
                            <ellipse cx="0" cy="-12" rx="7" ry="4.7" transform="rotate(-14 0 -12)" fill="none" stroke-width="2.1" />
                            <path d="M -16 -32 Q 0 -48, 16 -32" fill="none" stroke-width="1.8" stroke-linecap="round" />
                            <circle cx="0" cy="-32" r="2.4" stroke="none" />
                        </g>
                    </g>

                    <g :transform="anchorTransform(0.91)">
                        <line x1="-6" y1="-24" x2="-6" y2="24" stroke-width="1.45" />
                        <line x1="1" y1="-24" x2="1" y2="24" stroke-width="3.8" />
                    </g>
                </g>
            </svg>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    variant: { type: String, default: 'treble' }, // 'treble' | 'bass' | 'crescendo'
    tone: { type: String, default: 'ink' },       // 'ink' | 'gold' | 'ivory'
    opacity: { type: Number, default: 0.45 },
    flip: { type: Boolean, default: false },      // Offsets wave phase & defaults direction to right WITHOUT ever mirroring clefs!
    direction: { type: String, default: 'auto' }, // 'auto' | 'left' | 'right'
});

const W = 1440;
const H = 220;
const STAFF_SPACING = 12; // Strictly parallel upright 5-line staff (-24..+24)

// Integer freq = 1 ensures 100% seamless value + slope continuity where tiles join
const configs = {
    treble:    { baseY: 112, amp: 18, freq: 1, phase: 0.25, duration: 34 },
    bass:      { baseY: 110, amp: 16, freq: 1, phase: 1.35, duration: 42 },
    crescendo: { baseY: 112, amp: 17, freq: 1, phase: 2.25, duration: 38 },
};

const activeCfg = computed(() => configs[props.variant] || configs.treble);
const glideSeconds = computed(() => activeCfg.value.duration);
const initialDelaySeconds = computed(() => (props.flip ? -(activeCfg.value.duration * 0.45) : 0));
const resolvedDirection = computed(() => {
    if (props.direction === 'left' || props.direction === 'right') return props.direction;
    return props.flip ? 'right' : 'left';
});

const strokeColor = computed(() => {
    if (props.tone === 'gold') return '#8c6724';
    if (props.tone === 'ivory') return '#f5dfa8';
    return '#0d1624';
});

const ribbonFilter = computed(() => {
    if (props.tone === 'ivory') return 'drop-shadow(0 0 6px rgba(245, 223, 168, 0.42))';
    if (props.tone === 'gold') return 'drop-shadow(0 1px 2px rgba(250, 246, 238, 0.65))';
    return 'drop-shadow(0 1px 2px rgba(255, 252, 245, 0.72))';
});

// Smooth, periodic, strictly parallel wave spine (never twists, pinches, or inverts!)
const evalSpine = (t) => {
    const c = activeCfg.value;
    const phaseShift = props.flip ? Math.PI : 0;
    const x = t * W;
    const cy = c.baseY + Math.sin(t * Math.PI * 2 * c.freq + c.phase + phaseShift) * c.amp;
    return { x, cy };
};

const staffPaths = computed(() => {
    const steps = 96;
    const lines = [[], [], [], [], []];
    for (let i = 0; i <= steps; i++) {
        const t = i / steps;
        const { x, cy } = evalSpine(t);
        for (let k = 0; k < 5; k++) {
            const offset = (k - 2) * STAFF_SPACING;
            lines[k].push(`${x.toFixed(1)} ${(cy + offset).toFixed(1)}`);
        }
    }
    return lines.map((pts) => `M ${pts[0]} L ${pts.slice(1).join(' L ')}`);
});

// Follow subtle melodic slope while keeping every clef & note strictly upright!
const anchorTransform = (t, yOffset = 0) => {
    const p1 = evalSpine(t);
    const p2 = evalSpine(Math.min(1, t + 0.015));
    const rawAngle = (Math.atan2(p2.cy - p1.cy, p2.x - p1.x) * 180) / Math.PI;
    const clampedAngle = Math.max(-7, Math.min(7, rawAngle * 0.65));
    return `translate(${p1.x.toFixed(1)}, ${(p1.cy + yOffset).toFixed(1)}) rotate(${clampedAngle.toFixed(1)})`;
};
</script>

<style scoped>
/* Soft watercolor edge fade anchored to viewport edges as the score glides through */
.score-mask {
    -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 7%, #000 93%, transparent 100%);
    mask-image: linear-gradient(to right, transparent 0%, #000 7%, #000 93%, transparent 100%);
}

/* Continuous GPU-accelerated orchestral score glide (supports both left & right flow) */
.score-track {
    animation-timing-function: linear;
    animation-iteration-count: infinite;
}

.score-track-left {
    animation-name: scoreGlideLeft;
}

.score-track-right {
    animation-name: scoreGlideRight;
}

@keyframes scoreGlideLeft {
    0% {
        transform: translate3d(0, 0, 0);
    }
    100% {
        transform: translate3d(-33.333333%, 0, 0);
    }
}

@keyframes scoreGlideRight {
    0% {
        transform: translate3d(-33.333333%, 0, 0);
    }
    100% {
        transform: translate3d(0, 0, 0);
    }
}

/* Musical phrasing animation: notes gently lift & resonate in staggered sequence */
.note-dance {
    animation: noteDance 4.2s ease-in-out infinite;
    will-change: transform, opacity;
}

@keyframes noteDance {
    0%, 100% {
        transform: translateY(0px);
        opacity: 0.86;
    }
    28% {
        transform: translateY(-4.5px);
        opacity: 1;
    }
    55% {
        transform: translateY(1px);
        opacity: 0.92;
    }
}

/* Expressive breathing on clefs */
.clef-breathe {
    animation: clefBreathe 6.5s ease-in-out infinite;
}

@keyframes clefBreathe {
    0%, 100% {
        opacity: 0.9;
    }
    50% {
        opacity: 1;
    }
}

/* Musical dynamics (mp, f, p, crescendo hairpin) softly swelling */
.dynamic-swell {
    animation: dynamicSwell 3.8s ease-in-out infinite;
}

@keyframes dynamicSwell {
    0%, 100% {
        opacity: 0.55;
        transform: translateY(0px);
    }
    50% {
        opacity: 1;
        transform: translateY(-2px);
    }
}

/* Closing cadence / fermata warm sustain pulse */
.fermata-glow {
    animation: fermataGlow 4.6s ease-in-out infinite;
}

@keyframes fermataGlow {
    0%, 100% {
        opacity: 0.8;
        transform: translateY(0px);
    }
    50% {
        opacity: 1;
        transform: translateY(-3px);
    }
}

@media (prefers-reduced-motion: reduce) {
    .score-track,
    .note-dance,
    .clef-breathe,
    .dynamic-swell,
    .fermata-glow {
        animation: none !important;
    }
}
</style>

// Warm, lush polyphonic Web Audio synthesizer modeled for a classical grand piano & concert harp.
// Pairs with iosMediaAudio.js so keys & harp glissandos play as Media Audio on iPhone even on Silent mode.
import { unlockIosMediaSession } from '@/Utils/iosMediaAudio';

let ctx = null;

function getContext() {
    if (typeof window === 'undefined') return null;
    unlockIosMediaSession();
    const AudioCtx = window.AudioContext || window.webkitAudioContext;
    if (!AudioCtx) return null;
    if (!ctx) {
        ctx = new AudioCtx();
    }
    if (ctx.state === 'suspended') {
        ctx.resume().catch(() => {});
    }
    return ctx;
}

export const PIANO_KEYS = [
    { note: 'C4', label: 'C', freq: 261.63, type: 'white' },
    { note: 'C#4', label: 'C♯', freq: 277.18, type: 'black', leftPct: 9.2 },
    { note: 'D4', label: 'D', freq: 293.66, type: 'white' },
    { note: 'D#4', label: 'D♯', freq: 311.13, type: 'black', leftPct: 21.8 },
    { note: 'E4', label: 'E', freq: 329.63, type: 'white' },
    { note: 'F4', label: 'F', freq: 349.23, type: 'white' },
    { note: 'F#4', label: 'F♯', freq: 369.99, type: 'black', leftPct: 46.8 },
    { note: 'G4', label: 'G', freq: 392.00, type: 'white' },
    { note: 'G#4', label: 'G♯', freq: 415.30, type: 'black', leftPct: 59.3 },
    { note: 'A4', label: 'A', freq: 440.00, type: 'white' },
    { note: 'A#4', label: 'A♯', freq: 466.16, type: 'black', leftPct: 71.8 },
    { note: 'B4', label: 'B', freq: 493.88, type: 'white' },
    { note: 'C5', label: 'C', freq: 523.25, type: 'white' },
];

export function playPianoNote(freq, { volume = 0.16, duration = 1.65, brightness = 2400 } = {}) {
    const audio = getContext();
    if (!audio) return;

    const now = audio.currentTime;

    // Warm acoustic low-pass filter (mellows harsh harmonics like felt hammers)
    const filter = audio.createBiquadFilter();
    filter.type = 'lowpass';
    filter.frequency.setValueAtTime(brightness, now);
    filter.frequency.exponentialRampToValueAtTime(650, now + duration * 0.85);

    const master = audio.createGain();
    master.gain.setValueAtTime(0.0001, now);
    master.gain.linearRampToValueAtTime(volume, now + 0.014);
    master.gain.exponentialRampToValueAtTime(volume * 0.45, now + 0.25);
    master.gain.exponentialRampToValueAtTime(0.0001, now + duration);

    // Fundamental + soft 2nd & 3rd piano overtones
    const partials = [
        { mult: 1, type: 'triangle', gain: 0.72 },
        { mult: 2, type: 'sine', gain: 0.24 },
        { mult: 3, type: 'sine', gain: 0.08 },
    ];

    filter.connect(master);
    master.connect(audio.destination);

    partials.forEach((p) => {
        const osc = audio.createOscillator();
        const g = audio.createGain();
        osc.type = p.type;
        osc.frequency.setValueAtTime(freq * p.mult, now);
        g.gain.setValueAtTime(p.gain, now);
        osc.connect(g);
        g.connect(filter);
        osc.start(now);
        osc.stop(now + duration + 0.05);
    });
}

// Graceful ascending concert harp glissando (envelope open / RSVP confirmation)
export function playHarpGlissando() {
    const notes = [261.63, 293.66, 329.63, 392.00, 440.00, 523.25, 587.33, 659.25];
    notes.forEach((freq, idx) => {
        setTimeout(() => {
            playPianoNote(freq, { volume: 0.085, duration: 1.5, brightness: 2800 });
        }, idx * 75);
    });
}

// Short musical motif preview for each Concert Programme Act
export function playActMotif(style = 'music') {
    const sequences = {
        reception: [
            { freq: 261.63, delay: 0 },
            { freq: 329.63, delay: 160 },
            { freq: 392.00, delay: 320 },
            { freq: 493.88, delay: 500 },
        ],
        music: [
            { freq: 329.63, delay: 0 },
            { freq: 392.00, delay: 140 },
            { freq: 440.00, delay: 280 },
            { freq: 523.25, delay: 440 },
            { freq: 493.88, delay: 620 },
            { freq: 392.00, delay: 800 },
        ],
        dance: [
            { freq: 293.66, delay: 0 },
            { freq: 349.23, delay: 120 },
            { freq: 440.00, delay: 240 },
            { freq: 392.00, delay: 380 },
            { freq: 349.23, delay: 500 },
            { freq: 440.00, delay: 620 },
            { freq: 523.25, delay: 760 },
        ],
        finale: [
            { freq: 261.63, delay: 0 },
            { freq: 329.63, delay: 70 },
            { freq: 392.00, delay: 140 },
            { freq: 523.25, delay: 240 },
            { freq: 659.25, delay: 420 },
        ],
    };

    const seq = sequences[style] || sequences.music;
    seq.forEach((item) => {
        setTimeout(() => {
            playPianoNote(item.freq, { volume: 0.12, duration: 1.35, brightness: 2500 });
        }, item.delay);
    });
}

// Self-playing graceful "Harmonic Grace" mini overture across the interactive piano keys
const OVERTURE_SCORE = [
    { note: 'C4', ms: 0 },
    { note: 'E4', ms: 260 },
    { note: 'G4', ms: 520 },
    { note: 'B4', ms: 780 },
    { note: 'C5', ms: 1080 },
    { note: 'B4', ms: 1420 },
    { note: 'G4', ms: 1680 },
    { note: 'A4', ms: 1980 },
    { note: 'F4', ms: 2260 },
    { note: 'A4', ms: 2520 },
    { note: 'C5', ms: 2780 },
    { note: 'G4', ms: 3120 },
    { note: 'E4', ms: 3420 },
    { note: 'D4', ms: 3700 },
    { note: 'E4', ms: 3960 },
    { note: 'G4', ms: 4220 },
    { note: 'C5', ms: 4540 },
];

export function playOvertureSequence(onNoteTrigger, onComplete) {
    const timers = [];
    const keyMap = Object.fromEntries(PIANO_KEYS.map((k) => [k.note, k]));

    OVERTURE_SCORE.forEach((step) => {
        const t = setTimeout(() => {
            const key = keyMap[step.note];
            if (key) {
                playPianoNote(key.freq, { volume: 0.13, duration: 1.5 });
                if (onNoteTrigger) onNoteTrigger(key.note);
            }
        }, step.ms);
        timers.push(t);
    });

    const endTimer = setTimeout(() => {
        if (onComplete) onComplete();
    }, 5100);
    timers.push(endTimer);

    return () => timers.forEach((id) => clearTimeout(id));
}

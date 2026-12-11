// Universal iOS Media Audio Session helper + Pure-JS PCM WAV Classical Chamber Loop Generator.
// Ensures both background music AND interactive Web Audio piano/harp play as Media Audio
// on iPhone/iPad even when the physical Ring/Silent switch is turned ON.

let cachedChamberBlobUrl = null;
let silentKeepaliveAudio = null;
let silentWavBlobUrl = null;

function writeAscii(view, offset, str) {
    for (let i = 0; i < str.length; i++) {
        view.setUint8(offset + i, str.charCodeAt(i));
    }
}

function encodeMonoWav16(samples, sampleRate = 22050) {
    const numSamples = samples.length;
    const buffer = new ArrayBuffer(44 + numSamples * 2);
    const view = new DataView(buffer);

    writeAscii(view, 0, 'RIFF');
    view.setUint32(4, 36 + numSamples * 2, true);
    writeAscii(view, 8, 'WAVE');
    writeAscii(view, 12, 'fmt ');
    view.setUint32(16, 16, true);           // PCM chunk size
    view.setUint16(20, 1, true);            // PCM format
    view.setUint16(22, 1, true);            // Mono
    view.setUint32(24, sampleRate, true);
    view.setUint32(28, sampleRate * 2, true);
    view.setUint16(32, 2, true);            // Block align
    view.setUint16(34, 16, true);           // Bits per sample
    writeAscii(view, 36, 'data');
    view.setUint32(40, numSamples * 2, true);

    let offset = 44;
    for (let i = 0; i < numSamples; i++) {
        const clamped = Math.max(-1, Math.min(1, samples[i]));
        view.setInt16(offset, clamped < 0 ? clamped * 0x8000 : clamped * 0x7fff, true);
        offset += 2;
    }

    return new Blob([buffer], { type: 'audio/wav' });
}

/**
 * Generates a warm, seamlessly looping 19.2-second classical piano & chamber harp WAV Blob
 * so default concert music plays through a real HTML5 <audio> Media element (bypassing iOS silent switch).
 */
export function getBuiltInChamberBlobUrl() {
    if (cachedChamberBlobUrl) return cachedChamberBlobUrl;
    if (typeof window === 'undefined') return '';

    const sampleRate = 22050;
    const stepSec = 0.6;
    const chordSequence = [
        // Cmaj7
        261.63, 329.63, 392.00, 493.88, 523.25, 392.00, 329.63, 261.63,
        // Am9
        220.00, 261.63, 329.63, 392.00, 440.00, 329.63, 261.63, 220.00,
        // Fmaj7
        174.61, 220.00, 261.63, 329.63, 349.23, 261.63, 220.00, 174.61,
        // G6
        196.00, 246.94, 293.66, 392.00, 440.00, 392.00, 293.66, 246.94,
    ];
    const bassRoots = [130.81, 110.00, 87.31, 98.00]; // C3, A2, F2, G2

    const totalSec = chordSequence.length * stepSec;
    const totalSamples = Math.floor(totalSec * sampleRate);
    const mix = new Float32Array(totalSamples);

    const addNote = (startSec, freq, amp, durSec) => {
        const startIdx = Math.floor(startSec * sampleRate);
        const noteLen = Math.floor(durSec * sampleRate);
        const twoPi = Math.PI * 2;
        const attack = Math.floor(0.018 * sampleRate);

        for (let i = 0; i < noteLen; i++) {
            const t = i / sampleRate;
            const env = i < attack
                ? i / attack
                : Math.exp(-t * (3.1 / durSec));
            // Warm felt grand piano + gentle harmonic overtones
            const sig =
                0.70 * Math.sin(twoPi * freq * t) +
                0.22 * Math.sin(twoPi * freq * 2 * t) * Math.exp(-t * 1.4) +
                0.08 * Math.sin(twoPi * freq * 3 * t) * Math.exp(-t * 2.5);

            // Wrap seamlessly across loop boundary so there is zero click on repeat
            const idx = (startIdx + i) % totalSamples;
            mix[idx] += sig * env * amp;
        }
    };

    // Arpeggiated harp/piano melody
    chordSequence.forEach((freq, i) => {
        addNote(i * stepSec, freq, 0.22, 1.9);
    });

    // Warm sustained bass chord roots at the start of each 8-beat bar
    bassRoots.forEach((rootFreq, barIdx) => {
        addNote(barIdx * 8 * stepSec, rootFreq, 0.17, 4.4);
        addNote(barIdx * 8 * stepSec + 0.04, rootFreq * 1.5, 0.08, 3.8);
    });

    // Soft-clip / normalize headroom
    let peak = 0;
    for (let i = 0; i < totalSamples; i++) {
        const a = Math.abs(mix[i]);
        if (a > peak) peak = a;
    }
    if (peak > 0.85) {
        const scale = 0.82 / peak;
        for (let i = 0; i < totalSamples; i++) {
            mix[i] *= scale;
        }
    }

    const blob = encodeMonoWav16(mix, sampleRate);
    cachedChamberBlobUrl = URL.createObjectURL(blob);
    return cachedChamberBlobUrl;
}

/**
 * Switches iOS Safari / WebKit into the Media Playback audio session so HTML5 <audio>
 * AND Web Audio API (grand piano keys, harp glissando) play loudly at Media Volume
 * even when the iPhone hardware Ring/Silent switch is ON.
 */
export function unlockIosMediaSession() {
    if (typeof window === 'undefined') return;

    // 1. Modern Safari / iOS 16.4+ Audio Session API
    try {
        if ('audioSession' in navigator && navigator.audioSession) {
            navigator.audioSession.type = 'playback';
        }
    } catch (_) {}

    // 2. Universal iOS 14-18 HTML5 <audio> Media Session primer (must run synchronously in user gesture)
    try {
        if (!silentWavBlobUrl) {
            // 0.35s silent PCM WAV — unmuted HTML5 audio forces AVAudioSessionCategoryPlayback
            const silentSamples = new Float32Array(Math.floor(8000 * 0.35));
            silentWavBlobUrl = URL.createObjectURL(encodeMonoWav16(silentSamples, 8000));
        }

        if (!silentKeepaliveAudio) {
            silentKeepaliveAudio = document.createElement('audio');
            silentKeepaliveAudio.setAttribute('playsinline', '');
            silentKeepaliveAudio.setAttribute('webkit-playsinline', '');
            silentKeepaliveAudio.src = silentWavBlobUrl;
            silentKeepaliveAudio.loop = false;
            silentKeepaliveAudio.volume = 0.01;
        }

        if (silentKeepaliveAudio.paused) {
            const p = silentKeepaliveAudio.play();
            if (p && typeof p.catch === 'function') {
                p.catch(() => {});
            }
        }
    } catch (_) {}
}

/**
 * Registers clean lock-screen / Control Center media metadata on iOS & Android.
 */
export function setConcertMediaMetadata({ title = 'Harmonic Grace 2026', artist = 'Harmonious Academy of Music, Dance & Art' } = {}) {
    if (typeof navigator === 'undefined' || !('mediaSession' in navigator)) return;
    try {
        if (typeof window.MediaMetadata !== 'undefined') {
            navigator.mediaSession.metadata = new window.MediaMetadata({
                title,
                artist,
                album: 'Official Concert Invitation',
                artwork: [
                    { src: '/images/concert/og_whatsapp.jpg', sizes: '1200x630', type: 'image/jpeg' },
                ],
            });
        }
    } catch (_) {}
}

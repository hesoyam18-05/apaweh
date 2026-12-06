import Alpine from 'alpinejs';

let cachedJpVoice = null;

function pickHarukaVoice() {
    if (typeof window === 'undefined' || !('speechSynthesis' in window)) {
        return null;
    }

    const voices = window.speechSynthesis.getVoices();
    const jpVoices = voices.filter(v => v.lang && v.lang.toLowerCase().startsWith('ja'));
    if (jpVoices.length === 0) {
        return null;
    }

    return jpVoices.find(v => /haruka/i.test(v.name)) || jpVoices[0];
}

if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
    window.speechSynthesis.addEventListener('voiceschanged', () => {
        cachedJpVoice = pickHarukaVoice();
    });
}

window.speakJp = (rawText, rate = 0.95, pitch = 1.12) => {
    if (typeof window === 'undefined' || !('speechSynthesis' in window)) {
        return;
    }

    const cleaned = String(rawText || '')
        .replace(/（[^）]*）/g, '')
        .replace(/\([^)]*\)/g, '')
        .split(/[／/]/)[0]
        .trim();

    if (!cleaned) {
        return;
    }

    const synth = window.speechSynthesis;
    synth.cancel();

    const utterance = new SpeechSynthesisUtterance(cleaned);
    utterance.lang = 'ja-JP';
    utterance.rate = rate;
    utterance.pitch = pitch;

    const voice = cachedJpVoice || pickHarukaVoice();
    if (voice) {
        cachedJpVoice = voice;
        utterance.voice = voice;
    }

    synth.speak(utterance);
};

window.Alpine = Alpine;
Alpine.start();

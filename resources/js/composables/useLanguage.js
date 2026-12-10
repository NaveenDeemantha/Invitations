import { ref, computed } from 'vue';

const getInitialLang = () => {
    if (typeof window !== 'undefined') {
        const urlParams = new URLSearchParams(window.location.search);
        const urlLang = urlParams.get('lang');
        if (urlLang === 'si' || urlLang === 'en') {
            if (window.localStorage) {
                window.localStorage.setItem('concert_lang', urlLang);
            }
            return urlLang;
        }
        if (window.localStorage) {
            const stored = window.localStorage.getItem('concert_lang');
            if (stored === 'si' || stored === 'en') {
                return stored;
            }
        }
    }
    return 'en';
};

const currentLang = ref(getInitialLang());

export const translations = {
    nav: {
        home: { en: 'Invitation', si: 'ආරාධනය' },
        program: { en: 'Program', si: 'වැඩසටහන' },
        venue: { en: 'Venue', si: 'ස්ථානය' },
        rsvp: { en: 'RSVP', si: 'පැමිණීම' },
        wishes: { en: 'Wishes', si: 'සුබ පැතුම්' },
    },
    cover: {
        presents: { en: 'Official Concert Invitation', si: 'නිල සංගීත ප්‍රසංග ආරාධනය' },
        cordiallyInvites: { en: 'Cordially Inviting', si: 'සාදරයෙන් ආරාධනා කරමු' },
        openEnvelope: { en: 'Open Invitation', si: 'ආරාධනා පත්‍රය විවෘත කරන්න' },
        tapSeal: { en: 'Tap the musical seal to unveil', si: 'විවෘත කිරීමට සංගීත මුද්‍රාව මත ඔබන්න' },
        skip: { en: 'Enter Directly', si: 'ඉදිරියට' },
    },
    hero: {
        cordiallyInvites: { en: 'CORDIALLY INVITES', si: 'සාදරයෙන් ආරාධනා කරමු' },
        onwards: { en: 'ONWARDS', si: 'සිට' },
        scrollToExplore: { en: 'SCROLL FOR PROGRAMME & RSVP', si: 'වැඩසටහන සහ RSVP සඳහා පහළට' },
    },
    countdown: {
        eyebrow: { en: 'THE CURTAIN RISES IN', si: 'ප්‍රසංගය ආරම්භ වීමට තව' },
        heading: { en: 'Counting Down to the Overture', si: 'සුමධුර සැන්දෑව උදාවන තෙක්' },
        days: { en: 'Days', si: 'දින' },
        hours: { en: 'Hours', si: 'පැය' },
        minutes: { en: 'Minutes', si: 'මිනිත්තු' },
        seconds: { en: 'Seconds', si: 'තත්පර' },
    },
    program: {
        eyebrow: { en: 'AN AFTERNOON OF MELODY & MOTION', si: 'සංගීතය, නර්තනය සහ කලාවේ සුසංයෝගය' },
        heading: { en: 'Concert Programme', si: 'ප්‍රසංග වැඩසටහන' },
        subtitle: {
            en: 'Experience a curated showcase of classical recitals, orchestral harmony, and graceful choreography performed by our academy artistes.',
            si: 'අප ඇකඩමියේ දක්ෂ සිසුන් හා ආචාර්යවරුන් ඉදිරිපත් කරන ශාස්ත්‍රීය සංගීතය, නර්තනය සහ කලා නිර්මාණ රසවිඳින්න.',
        },
    },
    venue: {
        eyebrow: { en: 'THE CONCERT HALL', si: 'ප්‍රසංග ශාලාව' },
        heading: { en: 'Venue & Directions', si: 'ස්ථානය සහ මාර්ගෝපදේශය' },
        auditorium: { en: 'Performance Auditorium', si: 'ප්‍රධාන ප්‍රසංග ශාලාව' },
        getDirections: { en: 'Get Driving Directions ↗', si: 'මාර්ග උපදෙස් ලබාගන්න ↗' },
        openInMaps: { en: 'Open in Maps', si: 'සිතියම බලන්න' },
        interactiveNav: { en: 'Interactive Google Map', si: 'සිතියම් මාර්ගෝපදේශය' },
        doorsNote: {
            en: 'Doors open 30 minutes prior to the concert. Guests are kindly requested to be seated before 2.00 P.M.',
            si: 'ප්‍රසංගය ආරම්භ වීමට මිනිත්තු 30 කට පෙර ශාලාව විවෘත කෙරේ. කරුණාකර පස්වරු 2.00 ට පෙර අසුන් ගන්න.',
        },
    },
    rsvp: {
        eyebrow: { en: 'KINDLY REPLY', si: 'ඔබගේ පැමිණීම දන්වන්න' },
        heading: { en: 'Reserve Your Seats', si: 'ඔබගේ ආසන වෙන් කරගන්න' },
        subtitle: {
            en: 'Your presence will inspire our young musicians, dancers, and artists. Kindly confirm your attendance.',
            si: 'අපගේ තරුණ කලාකරුවන් දිරිමත් කිරීමට ඔබගේ පැමිණීම ඉමහත් ශක්තියකි. කරුණාකර ඔබගේ සහභාගීත්වය තහවුරු කරන්න.',
        },
        respondBy: { en: (deadline) => `Kindly respond by ${deadline}`, si: (deadline) => `කරුණාකර ${deadline} දිනට පෙර දන්වන්න` },
        reservedFor: { en: 'Invitation Reserved For', si: 'ආරාධනය වෙන් කර ඇත' },
        reservedForCount: {
            en: (n) => `Reserved for up to ${n} ${n > 1 ? 'seats' : 'seat'}`,
            si: (n) => `ආසන ${n} ක් දක්වා වෙන් කර ඇත`,
        },
        willYouAttend: { en: 'Will you be attending?', si: 'ඔබ සහභාගී වන්නේද?' },
        joyfullyAccept: { en: 'Delighted to Attend', si: 'සතුටින් සහභාගී වෙමි' },
        regretfullyDecline: { en: 'Unable to Attend', si: 'සහභාගී විය නොහැක' },
        numberOfSeats: { en: 'Number of Seats Required', si: 'අවශ්‍ය ආසන සංඛ්‍යාව' },
        specialRequests: { en: 'Seating or Accessibility Notes (Optional)', si: 'විශේෂ ආසන හෝ ඉල්ලීම් (අත්‍යවශ්‍ය නොවේ)' },
        specialPlaceholder: { en: 'e.g. Aisle seat, wheelchair access, family seating...', si: 'උදා: විශේෂ ආසන අවශ්‍යතා ඇත්නම් සඳහන් කරන්න...' },
        sendRsvp: { en: 'Confirm Attendance', si: 'පැමිණීම තහවුරු කරන්න' },
        recording: { en: 'Confirming...', si: 'තහවුරු කරමින්...' },
        confirmedAttending: { en: 'Seats Confirmed — See You at the Concert!', si: 'ආසන තහවුරු කරන ලදී — ප්‍රසංගයේදී හමුවෙමු!' },
        confirmedDeclined: { en: 'Response Recorded — We Will Miss You', si: 'පිළිතුර සටහන් කරන ලදී' },
        attendingMessage: {
            en: 'We are truly delighted that you will join us at Hall De Galle for an unforgettable afternoon of artistry.',
            si: 'හෝල් ඩි ගෝල් හි පැවැත්වෙන මෙම සංගීත ප්‍රසංගයට ඔබ සහභාගී වීම අපට ඉමහත් සතුටකි.',
        },
        declinedMessage: {
            en: 'Thank you for letting us know. We warmly appreciate your continued support for Harmonious Academy.',
            si: 'දැනුම් දීම පිළිබඳ ස්තූතියි. හාමෝනියස් ඇකඩමිය වෙත ඔබ දක්වන සහයෝගය අපි ඉතා අගය කරමු.',
        },
        changeResponse: { en: 'Update RSVP response', si: 'පිළිතුර වෙනස් කරන්න' },
        contactInquiries: { en: 'For concert inquiries or seating assistance:', si: 'විමසීම් හෝ ආසන පිළිබඳ වැඩිදුර තොරතුරු සඳහා:' },
        call: { en: 'Call', si: 'ඇමතුම්' },
        whatsapp: { en: 'WhatsApp', si: 'WhatsApp' },
    },
    wishes: {
        eyebrow: { en: 'APPLAUSE & ENCOURAGEMENT', si: 'සුබ පැතුම් සහ දිරිගැන්වීම්' },
        heading: { en: 'Concert Guestbook', si: 'ප්‍රේක්ෂක සුබ පැතුම් පොත' },
        subtitle: {
            en: 'Leave a note of encouragement for the students, performers, and faculty of Harmonious Academy.',
            si: 'හාමෝනියස් ඇකඩමියේ සිසුන්, කලාකරුවන් සහ ආචාර්ය මණ්ඩලය වෙනුවෙන් ඔබගේ සුබ පැතුම් එක් කරන්න.',
        },
        yourName: { en: 'Your Name', si: 'ඔබගේ නම' },
        namePlaceholder: { en: 'Enter your name...', si: 'ඔබගේ නම ඇතුළත් කරන්න...' },
        yourMessage: { en: 'Message for the Performers & Academy', si: 'ඔබගේ සුබ පැතුම' },
        messagePlaceholder: {
            en: 'Wishing every young musician, dancer, and artist a radiant performance at Harmonic Grace 2026...',
            si: 'හාමෝනික් ග්‍රේස් 2026 ප්‍රසංගය අති සාර්ථක වේවායි සුබ පතමු...',
        },
        submit: { en: 'Post Encouragement', si: 'සුබ පැතුම එක් කරන්න' },
        submitting: { en: 'Posting...', si: 'එක් කරමින්...' },
        empty: { en: 'Be the first to share words of applause and encouragement.', si: 'පළමු සුබ පැතුම එක් කරන්න.' },
    },
    footer: {
        saveTheDate: { en: 'SAVE THE DATE', si: 'දිනය සටහන් කරගන්න' },
        thankYou: { en: 'Thank you for celebrating music, dance, and art with us.', si: 'සංගීතය, නර්තනය සහ කලාව අප සමඟ සැමරීම පිළිබඳ ස්තූතියි.' },
        presentedBy: { en: 'Presented with gratitude by', si: 'ගෞරවයෙන් ඉදිරිපත් කරන්නේ' },
    },
    scroll: {
        scroll: { en: 'Scroll', si: 'පහළට' },
    },
};

export const sinhalaMonths = {
    1: 'ජනවාරි', 2: 'පෙබරවාරි', 3: 'මාර්තු', 4: 'අප්‍රේල්',
    5: 'මැයි', 6: 'ජූනි', 7: 'ජූලි', 8: 'අගෝස්තු',
    9: 'සැප්තැම්බර්', 10: 'ඔක්තෝබර්', 11: 'නොවැම්බර්', 12: 'දෙසැම්බර්',
};

export const englishMonths = {
    1: 'JANUARY', 2: 'FEBRUARY', 3: 'MARCH', 4: 'APRIL',
    5: 'MAY', 6: 'JUNE', 7: 'JULY', 8: 'AUGUST',
    9: 'SEPTEMBER', 10: 'OCTOBER', 11: 'NOVEMBER', 12: 'DECEMBER',
};

export const sinhalaDays = {
    0: 'ඉරිදා', 1: 'සඳුදා', 2: 'අඟහරුවාදා', 3: 'බදාදා',
    4: 'බ්‍රහස්පතින්දා', 5: 'සිකුරාදා', 6: 'සෙනසුරාදා',
};

export const englishDays = {
    0: 'SUNDAY', 1: 'MONDAY', 2: 'TUESDAY', 3: 'WEDNESDAY',
    4: 'THURSDAY', 5: 'FRIDAY', 6: 'SATURDAY',
};

const formatSingleTimeSinhala = (str) => {
    if (!str) return '';
    const s = str.trim();
    const hasOnwards = /onwards/i.test(s);
    const cleaned = s.replace(/onwards/i, '').replace(/p\.m\.?/i, 'PM').replace(/a\.m\.?/i, 'AM').trim();

    let result = cleaned;
    const pmMatch = cleaned.match(/(\d{1,2}(?:[.:]\d{2})?)\s*PM/i);
    if (pmMatch) {
        const hour = parseInt(pmMatch[1], 10);
        const prefix = hour >= 7 && hour < 12 ? 'රාත්‍රී' : 'පස්වරු';
        result = `${prefix} ${pmMatch[1]}`;
    } else {
        const amMatch = cleaned.match(/(\d{1,2}(?:[.:]\d{2})?)\s*AM/i);
        if (amMatch) {
            result = `පෙරවරු ${amMatch[1]}`;
        }
    }

    return hasOnwards ? `${result} සිට` : result;
};

export const formatTimeSinhala = (timeStr) => {
    if (!timeStr) return '';
    const res = timeStr.trim();
    if (/\s+(?:to|-)\s+/i.test(res)) {
        const parts = res.split(/\s+(?:to|-)\s+/i);
        if (parts.length === 2) {
            return `${formatSingleTimeSinhala(parts[0])} සිට ${formatSingleTimeSinhala(parts[1])} දක්වා`;
        }
    }
    return formatSingleTimeSinhala(res);
};

export const parseDateParts = (dateString = '2026-12-27 14:00:00') => {
    const fallback = {
        day: '27',
        dayOrdinalEn: '27TH',
        monthNum: '12',
        year: '2026',
        shortYear: '26',
        monthEn: 'DECEMBER',
        monthSi: 'දෙසැම්බර්',
        dayOfWeekEn: 'SUNDAY',
        dayOfWeekSi: 'ඉරිදා',
        cardDateEn: '27TH DECEMBER 2026',
        cardDateSi: '2026 දෙසැම්බර් 27',
        fullEn: 'Sunday, 27th December 2026',
        fullSi: '2026 දෙසැම්බර් 27 ඉරිදා',
    };

    try {
        const cleaned = (dateString || '2026-12-27 14:00:00').replace(/-/g, '/');
        const d = new Date(cleaned);
        if (isNaN(d.getTime())) {
            return fallback;
        }
        const dayNum = d.getDate();
        const day = String(dayNum);
        const year = String(d.getFullYear());
        const shortYear = year.slice(-2);
        const mIdx = d.getMonth() + 1;
        const wIdx = d.getDay();
        const monthEn = englishMonths[mIdx] || 'DECEMBER';
        const monthSi = sinhalaMonths[mIdx] || 'දෙසැම්බර්';
        const dayOfWeekEn = englishDays[wIdx] || 'SUNDAY';
        const dayOfWeekSi = sinhalaDays[wIdx] || 'ඉරිදා';

        const suffix = (n) => {
            if (n >= 11 && n <= 13) return 'th';
            switch (n % 10) {
                case 1: return 'st';
                case 2: return 'nd';
                case 3: return 'rd';
                default: return 'th';
            }
        };

        const ord = `${day}${suffix(dayNum)}`;
        const monthNameProper = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'][d.getMonth()];
        const fullEn = `${['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'][wIdx]}, ${ord} ${monthNameProper} ${year}`;
        const fullSi = `${year} ${monthSi} ${day} ${dayOfWeekSi}`;

        return {
            day,
            dayOrdinalEn: ord.toUpperCase(),
            monthNum: String(mIdx).padStart(2, '0'),
            year,
            shortYear,
            monthEn,
            monthSi,
            dayOfWeekEn,
            dayOfWeekSi,
            cardDateEn: `${ord.toUpperCase()} ${monthEn} ${year}`,
            cardDateSi: `${year} ${monthSi} ${day}`,
            fullEn,
            fullSi,
        };
    } catch (_) {
        return fallback;
    }
};

export const translateVenueName = (name) => {
    if (!name) return '';
    const lower = name.toLowerCase();
    if (lower.includes('hall de galle')) return 'හෝල් ඩි ගෝල් (Hall De Galle)';
    return name;
};

export const translateAddress = (addr) => {
    if (!addr) return '';
    const lower = addr.toLowerCase();
    if (lower.includes('galle')) return 'ගාල්ල, ශ්‍රී ලංකාව';
    return addr;
};

const applyDomLanguage = (lang) => {
    if (typeof document !== 'undefined') {
        document.documentElement.lang = lang;
        if (lang === 'si') {
            document.documentElement.classList.add('lang-si');
        } else {
            document.documentElement.classList.remove('lang-si');
        }
    }
};

if (typeof window !== 'undefined') {
    applyDomLanguage(currentLang.value);
}

export function useLanguage() {
    const isSinhala = computed(() => currentLang.value === 'si');

    const toggleLanguage = () => {
        setLanguage(currentLang.value === 'en' ? 'si' : 'en');
    };

    const setLanguage = (lang) => {
        currentLang.value = lang;
        applyDomLanguage(lang);
        if (typeof window !== 'undefined' && window.localStorage) {
            window.localStorage.setItem('concert_lang', lang);
        }
    };

    const t = (section, key, ...args) => {
        const sec = translations[section];
        if (!sec || !sec[key]) return key;
        const entry = sec[key];
        const val = entry[currentLang.value] || entry.en;
        if (typeof val === 'function') {
            return val(...args);
        }
        return val;
    };

    return {
        currentLang,
        isSinhala,
        toggleLanguage,
        setLanguage,
        t,
        translations,
        formatTimeSinhala,
        parseDateParts,
    };
}

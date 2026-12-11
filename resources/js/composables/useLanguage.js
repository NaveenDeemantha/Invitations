import { ref, computed } from 'vue';

const currentLang = ref('en');

export const translations = {
    nav: {
        home: 'Invitation',
        venue: 'Venue',
        rsvp: 'RSVP',
        wishes: 'Guestbook',
    },
    cover: {
        presents: 'Official Concert Invitation',
        cordiallyInvites: 'Cordially Inviting',
        openEnvelope: 'Open Invitation',
        tapSeal: 'Tap the musical seal to unveil',
        skip: 'Enter Directly',
    },
    hero: {
        cordiallyInvites: 'CORDIALLY INVITES',
        onwards: 'ONWARDS',
        scrollToExplore: 'SCROLL FOR VENUE & RSVP',
    },
    countdown: {
        eyebrow: 'THE CURTAIN RISES IN',
        heading: 'Counting Down to the Overture',
        days: 'Days',
        hours: 'Hours',
        minutes: 'Minutes',
        seconds: 'Seconds',
    },
    venue: {
        eyebrow: 'THE CONCERT HALL',
        heading: 'Venue & Directions',
        auditorium: 'Performance Auditorium',
        getDirections: 'Get Driving Directions ↗',
        openInMaps: 'Open in Maps',
        interactiveNav: 'Interactive Google Map',
        doorsNote:
            'Doors open 30 minutes prior to the concert at 1.30 P.M. We warmly look forward to welcoming you.',
    },
    rsvp: {
        eyebrow: 'KINDLY REPLY',
        heading: 'Confirm Your Attendance',
        subtitle:
            'Your presence will inspire our young musicians, dancers, and artists. Kindly let us know if you will be joining us.',
        respondBy: (deadline) => `Kindly respond by ${deadline}`,
        reservedFor: 'Invitation For',
        willYouAttend: 'Will you be attending?',
        joyfullyAccept: 'Delighted to Attend',
        regretfullyDecline: 'Unable to Attend',
        specialRequests: 'Note for the Academy (Optional)',
        specialPlaceholder: 'e.g. Any note or greeting for the organizers...',
        sendRsvp: 'Confirm Attendance',
        recording: 'Confirming...',
        confirmedAttending: 'Thank You — See You at the Concert!',
        confirmedDeclined: 'Response Recorded — We Will Miss You',
        attendingMessage:
            'We are truly delighted that you will join us at Hall De Galle for an unforgettable afternoon of artistry.',
        declinedMessage:
            'Thank you for letting us know. We warmly appreciate your continued support for Harmonious Academy.',
        changeResponse: 'Update RSVP response',
        contactInquiries: 'For concert inquiries:',
        call: 'Call',
        whatsapp: 'WhatsApp',
    },
    wishes: {
        eyebrow: 'NOTES & FEEDBACK',
        heading: 'Concert Guestbook',
        subtitle:
            'Share a short note of encouragement or feedback for Harmonious Academy and our performers.',
        yourName: 'Your Name',
        namePlaceholder: 'Enter your name...',
        yourMessage: 'Your Message or Feedback',
        messagePlaceholder:
            'Write a short wish or feedback for our performers and academy...',
        submit: 'Send Note',
        submitting: 'Sending...',
        sentTitle: 'Thank You for Your Note!',
        sentSubtitle: 'Your message has been sent privately to Harmonious Academy.',
        sendAnother: 'Send another note',
    },
    footer: {
        saveTheDate: 'SAVE THE DATE',
        thankYou: 'Thank you for celebrating music, dance, and art with us.',
        presentedBy: 'Presented with gratitude by',
    },
    scroll: {
        scroll: 'Scroll',
    },
};

export const englishMonths = {
    1: 'JANUARY', 2: 'FEBRUARY', 3: 'MARCH', 4: 'APRIL',
    5: 'MAY', 6: 'JUNE', 7: 'JULY', 8: 'AUGUST',
    9: 'SEPTEMBER', 10: 'OCTOBER', 11: 'NOVEMBER', 12: 'DECEMBER',
};

export const englishDays = {
    0: 'SUNDAY', 1: 'MONDAY', 2: 'TUESDAY', 3: 'WEDNESDAY',
    4: 'THURSDAY', 5: 'FRIDAY', 6: 'SATURDAY',
};

export const parseDateParts = (dateString = '2026-12-27 14:00:00') => {
    const fallback = {
        day: '27',
        dayOrdinalEn: '27TH',
        monthNum: '12',
        year: '2026',
        shortYear: '26',
        monthEn: 'DECEMBER',
        dayOfWeekEn: 'SUNDAY',
        cardDateEn: '27TH DECEMBER 2026',
        fullEn: 'Sunday, 27th December 2026',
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
        const dayOfWeekEn = englishDays[wIdx] || 'SUNDAY';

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

        return {
            day,
            dayOrdinalEn: ord.toUpperCase(),
            monthNum: String(mIdx).padStart(2, '0'),
            year,
            shortYear,
            monthEn,
            dayOfWeekEn,
            cardDateEn: `${ord.toUpperCase()} ${monthEn} ${year}`,
            fullEn,
        };
    } catch (_) {
        return fallback;
    }
};

export function useLanguage() {
    const isSinhala = computed(() => false);

    const t = (section, key, ...args) => {
        const sec = translations[section];
        if (!sec || !sec[key]) return key;
        const val = sec[key];
        if (typeof val === 'function') {
            return val(...args);
        }
        return val;
    };

    return {
        currentLang,
        isSinhala,
        t,
        translations,
        parseDateParts,
    };
}

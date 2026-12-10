<template>
    <nav
        aria-label="Concert Invitation Navigation"
        class="fixed bottom-3 sm:bottom-5 left-1/2 -translate-x-1/2 z-40 w-[calc(100%-1.25rem)] max-w-[420px] sm:w-auto sm:max-w-none select-none pb-[env(safe-area-inset-bottom)]"
    >
        <div class="grid grid-cols-5 sm:flex sm:items-center gap-0.5 sm:gap-1 p-1 sm:p-1.5 rounded-2xl sm:rounded-full bg-[#0f1826]/92 backdrop-blur-lg border border-[#e3c37b]/40 shadow-[0_14px_38px_-6px_rgba(8,13,22,0.65)] text-[#d7d0c4]">
            <a
                v-for="item in navItems"
                :key="item.id"
                :href="`#${item.id}`"
                @click="scrollToSection($event, item.id)"
                :class="[
                    'transition-all duration-200 flex flex-col sm:flex-row items-center justify-center gap-0.5 sm:gap-1.5 py-1.5 px-1 sm:px-3.5 sm:py-2 rounded-xl sm:rounded-full active:scale-95',
                    activeSection === item.id
                        ? 'bg-gradient-to-r from-[#d4b475] to-[#e8ce93] text-[#0f1826] font-bold shadow-sm'
                        : 'text-[#d4cfc6] hover:text-white'
                ]"
                :aria-current="activeSection === item.id ? 'page' : undefined"
            >
                <!-- Stage / Home Icon -->
                <svg v-if="item.id === 'hero'" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 18V5l12-2v13" />
                    <circle cx="6" cy="18" r="3" />
                    <circle cx="18" cy="16" r="3" />
                </svg>
                <!-- Programme Icon -->
                <svg v-else-if="item.id === 'program'" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                    <line x1="8" y1="2" x2="8" y2="6" />
                    <line x1="16" y1="2" x2="16" y2="6" />
                    <line x1="3" y1="10" x2="21" y2="10" />
                </svg>
                <!-- Venue Icon -->
                <svg v-else-if="item.id === 'venue'" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
                <!-- RSVP Icon -->
                <svg v-else-if="item.id === 'rsvp'" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                    <path d="M13 5v2M13 17v2M13 11v2" />
                </svg>
                <!-- Applause / Wishes Icon -->
                <svg v-else class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                </svg>

                <span class="font-card text-[8.5px] sm:text-[10.5px] uppercase tracking-[0.04em] sm:tracking-[0.16em] leading-none truncate max-w-full">
                    {{ t('nav', item.labelKey) }}
                </span>
            </a>
        </div>
    </nav>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useLanguage } from '@/composables/useLanguage';

const { t } = useLanguage();

const navItems = [
    { id: 'hero', labelKey: 'home' },
    { id: 'program', labelKey: 'program' },
    { id: 'venue', labelKey: 'venue' },
    { id: 'rsvp', labelKey: 'rsvp' },
    { id: 'wishes', labelKey: 'wishes' },
];

const activeSection = ref('hero');
const sectionIds = ['wishes', 'rsvp', 'venue', 'program', 'hero'];
let sectionTops = {};

const measureSectionTops = () => {
    const scrollY = window.scrollY || window.pageYOffset || 0;
    for (const id of sectionIds) {
        const el = document.getElementById(id);
        if (el) {
            sectionTops[id] = el.getBoundingClientRect().top + scrollY;
        }
    }
};

const updateActiveSection = () => {
    const scrollY = window.scrollY || window.pageYOffset || 0;
    const windowHeight = window.innerHeight || 800;
    const docHeight = document.documentElement.scrollHeight || document.body.scrollHeight;

    if (scrollY + windowHeight >= docHeight - 120) {
        activeSection.value = 'wishes';
        return;
    }
    if (scrollY < 200) {
        activeSection.value = 'hero';
        return;
    }

    const viewportTrigger = scrollY + windowHeight * 0.4;
    for (const id of sectionIds) {
        const top = sectionTops[id];
        if (top !== undefined && viewportTrigger >= top - 60) {
            activeSection.value = id;
            return;
        }
    }
    activeSection.value = 'hero';
};

const scrollToSection = (e, id) => {
    e.preventDefault();
    const el = document.getElementById(id);
    if (el) {
        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        activeSection.value = id;
        try {
            history.replaceState(null, '', `#${id}`);
        } catch (_) {}
    }
};

let ticking = false;
const handleScroll = () => {
    if (!ticking) {
        window.requestAnimationFrame(() => {
            updateActiveSection();
            ticking = false;
        });
        ticking = true;
    }
};

const handleResize = () => {
    measureSectionTops();
    updateActiveSection();
};

onMounted(() => {
    window.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('resize', handleResize, { passive: true });
    setTimeout(handleResize, 150);
    setTimeout(handleResize, 900);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
    window.removeEventListener('resize', handleResize);
});
</script>

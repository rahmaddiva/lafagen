import { computed, ref } from 'vue';

/**
 * Mode gelap: kelas `dark` pada <html>, pilihan disimpan di localStorage,
 * default ikut preferensi sistem ('system' = otomatis).
 *
 * `version` dinaikkan setiap toggle supaya komponen yang meng-cache warna dari
 * CSS variables (mis. palet donut) tahu harus membaca ulang.
 */
const TEMA = ['light', 'dark', 'system'];
const stored = localStorage.getItem('lafagen-theme');
const mode = ref(TEMA.includes(stored) ? stored : 'system');
const version = ref(0);

const mq = window.matchMedia('(prefers-color-scheme: dark)');

function isDark() {
    return mode.value === 'dark' || (mode.value === 'system' && mq.matches);
}

function apply() {
    document.documentElement.classList.toggle('dark', isDark());
    version.value++;
}

mq.addEventListener('change', () => {
    if (mode.value === 'system') apply();
});

export function useTheme() {
    const dark = computed(() => isDark());

    function setMode(next) {
        mode.value = TEMA.includes(next) ? next : 'system';
        localStorage.setItem('lafagen-theme', mode.value);
        apply();
    }

    function toggle() {
        setMode(isDark() ? 'light' : 'dark');
    }

    return { mode, dark, version, setMode, toggle };
}

// Terapkan sekali saat modul dimuat (blade sudah memasang kelas awal, ini
// menyelaraskan jika pilihan pengguna berbeda).
apply();

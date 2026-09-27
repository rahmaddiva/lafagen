import { ref } from 'vue';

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

// Ref, bukan computed: mq.matches tidak reaktif, jadi statusnya disalin setiap
// apply() — termasuk saat preferensi OS berubah sementara mode 'system'.
const dark = ref(isDark());

function apply() {
    dark.value = isDark();
    document.documentElement.classList.toggle('dark', dark.value);
    version.value++;
}

mq.addEventListener('change', () => {
    if (mode.value === 'system') apply();
});

export function useTheme() {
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

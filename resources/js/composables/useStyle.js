import { ref } from 'vue';

/**
 * Gaya tampilan aplikasi (bukan mode terang/gelap — itu di useTheme.js).
 *
 * - `classic` : gaya shadcn-vue yang dipakai sejak awal (sudut membulat,
 *               bayangan halus).
 * - `brutal`  : neobrutalisme — garis tebal, sudut 0px, bayangan blok tanpa
 *               blur, blok warna pekat.
 *
 * Kelas `brutal` dipasang pada <html>, bukan pada elemen halaman, supaya tema
 * tetap berlaku saat berpindah halaman lewat Inertia tanpa kedipan. Karena
 * variabelnya diwariskan, seluruh halaman (termasuk sidebar dan bottom nav)
 * ikut berganti gaya.
 */
const GAYA = ['classic', 'brutal'];
const stored = localStorage.getItem('lafagen-style');
const style = ref(GAYA.includes(stored) ? stored : 'classic');

const brutal = ref(style.value === 'brutal');

function apply() {
    brutal.value = style.value === 'brutal';
    document.documentElement.classList.toggle('brutal', brutal.value);
}

export function useStyle() {
    function setStyle(next) {
        style.value = GAYA.includes(next) ? next : 'classic';
        localStorage.setItem('lafagen-style', style.value);
        apply();
    }

    function toggle() {
        setStyle(style.value === 'brutal' ? 'classic' : 'brutal');
    }

    return { style, brutal, setStyle, toggle };
}

// Selaraskan dengan kelas yang sudah dipasang blade sebelum render pertama.
apply();

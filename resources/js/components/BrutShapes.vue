<script setup>
import { computed, onBeforeUnmount, onMounted } from 'vue';

/**
 * Garnish neobrutalist untuk halaman Landing dan Login: bentuk geometris pipih
 * — bintang, tanda plus, cincin, coretan, setengah cakram, kisi titik — seperti
 * ornamen pada shapes.gallery, tetapi digambar sendiri agar sejalan dengan gaya
 * "brutal" (tanpa gradasi, garis tebal, sudut tajam).
 *
 * Murni dekoratif: `aria-hidden`, tidak menangkap klik, dan tidak memuat
 * informasi apa pun. Seluruh ornamen dikurung dalam wadah ber-overflow-hidden
 * dan tidak ada yang diposisikan sampai keluar tepi, sehingga tidak pernah
 * memunculkan gulir horizontal.
 *
 * Ornamen mengikuti gerak penunjuk (parallax): pergeseran dibaca dari
 * `clientX/clientY` lalu dibagi ke tiap bentuk lewat `--gs-depth`, sehingga
 * lapisan yang berbeda bergerak dengan kecepatan berbeda. Hanya aktif pada
 * perangkat berpenunjuk presisi (`hover: hover` + `pointer: fine`) dan
 * dimatikan saat `prefers-reduced-motion`.
 */
const props = defineProps({
    /** 'landing' (lebih ramai) atau 'login' (lebih tenang). */
    variant: { type: String, default: 'landing' },
    /** 'fad' | 'genre' — menentukan warna aksen. Kosong = aksen netral. */
    community: { type: String, default: '' },
});

/** Simpangan maksimum (px) untuk bentuk ber-`depth` 1. */
const MAX_SHIFT = 14;

/*
 * Media query di-cache di scope modul, bukan dibuat ulang tiap gerakan.
 * Gerbang parallax juga diperiksa DI DALAM handler, bukan sekali saat mount:
 * keputusan saat mount rapuh — kalau media query belum terbaca benar pada
 * waktu itu, listener tidak pernah terpasang dan parallax mati diam-diam.
 */
const mqFollow = window.matchMedia('(hover: hover) and (pointer: fine)');
const mqMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

function prefersFollow() {
    return mqFollow.matches && !mqMotion.matches;
}

let pointerX = 0;
let pointerY = 0;

function applyShift() {
    // Ditulis ke <html>, bukan ke elemen pembungkus: tidak bergantung pada
    // template ref (yang bisa null dan membuat handler keluar diam-diam),
    // dan nilainya sudah diwariskan ke seluruh ornamen di bawahnya.
    const root = document.documentElement;
    root.style.setProperty('--gs-px', `${pointerX.toFixed(2)}px`);
    root.style.setProperty('--gs-py', `${pointerY.toFixed(2)}px`);
}

function onPointerMove(event) {
    if (!prefersFollow()) return;

    // -1..1 relatif terhadap tengah viewport.
    pointerX = ((event.clientX / window.innerWidth) * 2 - 1) * MAX_SHIFT;
    pointerY = ((event.clientY / window.innerHeight) * 2 - 1) * MAX_SHIFT;

    /*
     * Diterapkan langsung, tanpa penjaga `requestAnimationFrame`. `pointermove`
     * sudah dirapatkan browser ke satu per frame, jadi rAF hanya menambah
     * status yang bisa macet: di tab yang di-throttle (latar belakang) rAF
     * berhenti menyala, penandanya tidak pernah dibersihkan, dan parallax
     * membeku permanen. Menulis dua custom property jauh lebih murah daripada
     * risikonya.
     */
    applyShift();
}

onMounted(() => {
    window.addEventListener('pointermove', onPointerMove, { passive: true });
});

onBeforeUnmount(() => {
    window.removeEventListener('pointermove', onPointerMove);

    const root = document.documentElement;
    root.style.removeProperty('--gs-px');
    root.style.removeProperty('--gs-py');
});

/*
 * Setiap bentuk cukup satu <path>: yang berisi memakai `fill`, yang berupa
 * garis memakai `stroke` tanpa isian. `box` adalah viewBox-nya.
 */
const SHAPES = {
    sparkle: { d: 'M12 0C13.2 6.8 17.2 10.8 24 12 17.2 13.2 13.2 17.2 12 24 10.8 17.2 6.8 13.2 0 12 6.8 10.8 10.8 6.8 12 0Z', box: [24, 24], fill: true },
    plus: { d: 'M9 0h6v9h9v6h-9v9H9v-9H0V9h9Z', box: [24, 24], fill: true },
    triangle: { d: 'M12 2 22.5 21H1.5Z', box: [24, 24], fill: true },
    half: { d: 'M0 24A24 24 0 0 1 48 24Z', box: [48, 24], fill: true },
    ring: { d: 'M2 12a10 10 0 1 0 20 0 10 10 0 1 0-20 0Z', box: [24, 24], w: 4 },
    squiggle: { d: 'M2 11 10 4l8 7 8-7 8 7 8-7', box: [48, 16], w: 4 },
    burst: { d: 'M12 1v7M12 16v7M1 12h7M16 12h7M4.6 4.6l5 5M14.4 14.4l5 5M19.4 4.6l-5 5M9.6 14.4l-5 5', box: [24, 24], w: 3 },
    dots: { d: 'M0 0h4v4H0zM9 0h4v4H9zM18 0h4v4h-4zM0 9h4v4H0zM9 9h4v4H9zM18 9h4v4h-4zM0 18h4v4H0zM9 18h4v4H9zM18 18h4v4h-4z', box: [22, 22], fill: true },
};

/*
 * `always: true` = tampil di semua lebar. Sisanya baru muncul dari breakpoint
 * `xl` ke atas: bentuk di sudut atas masih punya ruang di ponsel, sedangkan
 * bentuk di sisi kiri/kanan baru aman saat kartu tidak lagi memenuhi lebar
 * layar — kalau tidak, ornamen akan menimpa isi.
 *
 * `depth` = pengali simpangan parallax terhadap MAX_SHIFT. Latar belakang diberi
 * nilai kecil agar terasa jauh, latar depan nilai besar agar terasa dekat.
 */
const SETS = {
    landing: [
        { s: 'sparkle', at: { top: '6%', left: '4%' }, w: 1.75, rot: -14, tone: 'pop', always: true, depth: 1 },
        { s: 'plus', at: { top: '9%', right: '5%' }, w: 1.5, rot: 18, tone: 'accent', always: true, depth: 0.75 },
        { s: 'squiggle', at: { top: '24%', right: '3%' }, w: 5, tone: 'ink', depth: 0.4 },
        { s: 'ring', at: { top: '34%', left: '2.5%' }, w: 3.5, tone: 'accent', depth: 0.55 },
        { s: 'burst', at: { top: '50%', right: '4%' }, w: 2.25, tone: 'pop', depth: 1.15 },
        { s: 'half', at: { top: '58%', left: '3%' }, w: 3.5, rot: -90, tone: 'ink', depth: 0.7 },
        { s: 'dots', at: { bottom: '10%', right: '7%' }, w: 4, tone: 'ink', depth: 0.3 },
        { s: 'triangle', at: { bottom: '18%', left: '6%' }, w: 2.5, rot: 8, tone: 'accent', depth: 1.3 },
    ],
    login: [
        { s: 'sparkle', at: { top: '7%', left: '5%' }, w: 1.75, rot: -12, tone: 'pop', always: true, depth: 1 },
        { s: 'half', at: { top: '5%', right: '6%' }, w: 2.5, rot: 180, tone: 'accent', always: true, depth: 0.7 },
        { s: 'squiggle', at: { top: '44%', left: '3%' }, w: 4, tone: 'accent', depth: 0.45 },
        { s: 'ring', at: { top: '36%', right: '3.5%' }, w: 2.5, tone: 'pop', depth: 1.1 },
        { s: 'plus', at: { bottom: '16%', left: '6%' }, w: 1.75, rot: 20, tone: 'ink', depth: 0.65 },
        { s: 'dots', at: { bottom: '8%', right: '5%' }, w: 3.25, tone: 'ink', depth: 0.3 },
        { s: 'burst', at: { bottom: '4%', left: '13%' }, w: 2, tone: 'pop', depth: 0.5 },
    ],
};

const TONE_VAR = {
    pop: 'var(--brut-pop)',
    ink: 'var(--brut-ink)',
    accent: 'var(--brut-garnish-accent)',
};

const shapes = computed(() =>
    (SETS[props.variant] ?? SETS.landing).map((it, i) => {
        const def = SHAPES[it.s];
        const [bw, bh] = def.box;
        const tone = TONE_VAR[it.tone] ?? TONE_VAR.ink;

        return {
            key: `${props.variant}-${i}`,
            d: def.d,
            viewBox: `0 0 ${bw} ${bh}`,
            fill: !!def.fill,
            strokeWidth: def.w ?? 0,
            // Tinggi mengikuti rasio viewBox supaya bentuk tidak gepeng.
            style: {
                ...it.at,
                width: `${it.w}rem`,
                height: `${((it.w * bh) / bw).toFixed(3)}rem`,
                '--gs-tone': tone,
                '--gs-rot': `${it.rot ?? 0}deg`,
                '--gs-depth': it.depth ?? 1,
                animationDelay: `${i * 420}ms`,
            },
            // Literal, bukan dirangkai dari variabel: pemindai Tailwind hanya
            // melihat string utuh, jadi `hidden xl:block` yang dikira-kira akan
            // dibuang dari CSS dan ornamennya hilang tanpa error apa pun.
            always: !!it.always,
        };
    }),
);
</script>

<template>
    <div
        class="brut-shapes pointer-events-none absolute inset-0 z-0 overflow-hidden"
        :class="community ? `brut-block--${community}` : 'brut-shapes--public'"
        aria-hidden="true"
    >
        <svg
            v-for="sh in shapes"
            :key="sh.key"
            class="brut-shape"
            :class="sh.always ? '' : 'hidden xl:block'"
            :style="sh.style"
            :viewBox="sh.viewBox"
        >
            <g class="brut-shape-inner">
                <path
                    :d="sh.d"
                    :fill="sh.fill ? 'var(--gs-tone)' : 'none'"
                    :stroke="sh.fill ? 'none' : 'var(--gs-tone)'"
                    :stroke-width="sh.fill ? undefined : sh.strokeWidth"
                    stroke-linecap="square"
                    stroke-linejoin="miter"
                />
            </g>
        </svg>
    </div>
</template>

<style scoped>
.brut-shape {
    /* Nilai --gs-px/--gs-py ditulis oleh BrutShapes.vue ke <html> dan 
       diwariskan ke sini; --gs-depth mengatur kedalaman tiap bentuk. */
    position: absolute;
    /*
     * Semuanya lewat `transform`, bukan properti mandiri `translate`/`rotate`:
     * pada elemen <svg> ini properti `translate` tidak dapat diterapkan sama
     * sekali — nilai hasil komputasinya tetap 0px walaupun aturannya cocok,
     * custom property-nya berisi 10px, dan deklarasinya diberi `!important`
     * (inline sekalipun). `transform` terbukti bekerja, jadi dipakai untuk
     * pergeseran parallax sekaligus rotasi statis.
     *
     * Animasi mengambang TIDAK ikut di sini — ia berjalan di elemen dalam
     * (.brut-shape-inner) supaya kedua transform tidak saling menimpa.
     */
    transform: translate(
            calc(var(--gs-px, 0px) * var(--gs-depth, 1)),
            calc(var(--gs-py, 0px) * var(--gs-depth, 1))
        )
        rotate(var(--gs-rot, 0deg));
    transition: transform 220ms cubic-bezier(0.16, 1, 0.3, 1);
}

/*
 * Aksen untuk halaman Landing (tanpa komunitas): teal FAD. GENRE diwakili
 * `--brut-pop` kuning yang sudah ada, jadi cukup satu aksen tambahan.
 * Halaman Login mengirim `community`, sehingga `brut-block--*` yang memasok
 * --brut-garnish-accent sesuai komunitas dan mode terang/gelap.
 */
.brut-shapes--public {
    --brut-garnish-accent: #0d9488;
}

.dark .brut-shapes--public {
    --brut-garnish-accent: #2dd4bf;
}

/*
 * Animasi mengambang hidup di elemen dalam agar `transform`-nya tidak
 * bertabrakan dengan parallax pada <svg> pembungkusnya.
 */
@media (prefers-reduced-motion: no-preference) {
    @keyframes brut-float {
        from {
            transform: translateY(0);
        }
        to {
            transform: translateY(-10px);
        }
    }

    .brut-shape-inner {
        animation: brut-float 5s ease-in-out infinite alternate;
    }
}

@media (prefers-reduced-motion: reduce) {
    .brut-shape {
        transition: none;
    }
}
</style>

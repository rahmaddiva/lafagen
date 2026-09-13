<script setup>
import { Link } from '@inertiajs/vue3';
import { onBeforeUnmount, ref } from 'vue';
import { Users, FileText, ArrowRight } from 'lucide-vue-next';
import ThemeToggle from '@/components/ThemeToggle.vue';

const props = defineProps({
    communities: { type: Array, default: () => [] },
});

// Tagline diturunkan dari `title` config ("FAD Tanah Laut").
const tagline = (c) => `Masuk sebagai anggota ${c.title}`;

/**
 * Latar interaktif: tiga blob warna brand (teal FAD, Oxford + peach GENRE)
 * melayang pelan via CSS keyframes dan bergeser mengikuti pointer (parallax
 * lewat properti `translate` — sengaja terpisah dari `transform` animasi agar
 * keduanya saling menumpuk, bukan saling menimpa). Sorotan lembut mengikuti
 * kursor. pointer-events-none: tidak menghalangi klik kartu. Semua efek mati
 * saat prefers-reduced-motion.
 */
const stage = ref(null);
let rafId = 0;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function onPointerMove(e) {
    if (reduceMotion || rafId) return;
    rafId = requestAnimationFrame(() => {
        rafId = 0;
        const el = stage.value;
        if (!el) return;
        const r = el.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width;
        const y = (e.clientY - r.top) / r.height;
        el.style.setProperty('--mx', (x - 0.5).toFixed(3));
        el.style.setProperty('--my', (y - 0.5).toFixed(3));
        el.style.setProperty('--px', `${(x * 100).toFixed(1)}%`);
        el.style.setProperty('--py', `${(y * 100).toFixed(1)}%`);
    });
}

onBeforeUnmount(() => {
    if (rafId) cancelAnimationFrame(rafId);
});
</script>

<template>
    <div
        ref="stage"
        class="relative min-h-screen overflow-hidden bg-background"
        @pointermove="onPointerMove"
    >
        <!-- Latar: blob brand + sorotan pointer (dekoratif) -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <span class="blob blob-teal"></span>
            <span class="blob blob-navy"></span>
            <span class="blob blob-peach"></span>
            <span class="spot"></span>
        </div>

        <div
            class="pointer-events-none absolute inset-x-0 top-0 h-72 bg-gradient-to-b from-primary-soft to-transparent"
            aria-hidden="true"
        />

        <!-- Toggle tema di pojok kanan atas -->
        <div class="absolute right-4 top-4 z-10 sm:right-6 sm:top-6">
            <ThemeToggle />
        </div>

        <div class="relative mx-auto max-w-4xl px-6 py-16 text-center sm:py-24">
            <span
                class="animate-rise inline-flex items-center rounded-full bg-primary px-3 py-1 text-xs font-bold uppercase tracking-wider text-primary-foreground"
            >
                Kabupaten Tanah Laut
            </span>

            <h1
                class="animate-rise mt-5 text-4xl font-extrabold tracking-tight text-foreground sm:text-5xl"
            >
                LAFAGEN
            </h1>
            <p class="animate-rise mt-3 text-base text-muted-foreground sm:text-lg">
                Laporan FAD dan GENRE Kabupaten Tanah Laut
            </p>

            <div class="mt-12 grid gap-6 sm:grid-cols-2">
                <Link
                    v-for="(c, i) in communities"
                    :key="c.key"
                    :href="`/${c.key}/login`"
                    class="animate-rise group flex flex-col items-center rounded-2xl border bg-card p-8 text-center shadow-card transition duration-200 hover:-translate-y-1 hover:shadow-lift focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                    :style="{ animationDelay: `${i * 90}ms` }"
                >
                    <img
                        :src="c.logo"
                        :alt="`Logo ${c.name}`"
                        loading="lazy"
                        class="h-20 w-20 rounded-2xl bg-white object-contain p-1 ring-1 ring-border"
                    />

                    <h2 class="mt-4 text-xl font-bold text-foreground">{{ c.name }}</h2>
                    <p class="mt-1 text-sm text-muted-foreground">{{ tagline(c) }}</p>

                    <dl class="mt-5 flex items-center gap-4 text-sm">
                        <div class="flex items-center gap-1.5">
                            <Users class="h-4 w-4 text-muted-foreground" aria-hidden="true" />
                            <dt class="sr-only">Anggota</dt>
                            <dd class="font-semibold tabular-nums">
                                {{ c.members }}
                                <span class="font-normal text-muted-foreground">anggota</span>
                            </dd>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <FileText class="h-4 w-4 text-muted-foreground" aria-hidden="true" />
                            <dt class="sr-only">Laporan</dt>
                            <dd class="font-semibold tabular-nums">
                                {{ c.reports }}
                                <span class="font-normal text-muted-foreground">laporan</span>
                            </dd>
                        </div>
                    </dl>

                    <span
                        class="mt-6 inline-flex items-center gap-1.5 text-sm font-bold text-primary"
                    >
                        Masuk
                        <ArrowRight
                            class="h-4 w-4 transition-transform group-hover:translate-x-1"
                            aria-hidden="true"
                        />
                    </span>
                </Link>
            </div>
        </div>
    </div>
</template>

<style scoped>
/*
 * Warna brand FAD (166 75% 28%) dan GENRE (207 89% 15% / peach 43 95% 70%)
 * di sini dekoratif-sengaja: halaman landing bertema `public` (netral) tetapi
 * justru ingin memperlihatkan dua warna komunitasnya. Bukan token tema.
 */
.blob {
    position: absolute;
    border-radius: 9999px;
    filter: blur(64px);
    translate: calc(var(--mx, 0) * 26px) calc(var(--my, 0) * 20px);
    transition: translate 300ms ease-out, background-color 200ms;
}

.blob-teal {
    top: -10rem;
    left: -8rem;
    height: 24rem;
    width: 24rem;
    background: var(--blob-teal, hsl(166 75% 28% / 0.14));
    animation: drift-a 16s ease-in-out infinite alternate;
}

.blob-navy {
    top: 16%;
    right: -9rem;
    height: 28rem;
    width: 28rem;
    background: var(--blob-navy, hsl(207 89% 15% / 0.12));
    animation: drift-b 21s ease-in-out infinite alternate;
}

.blob-peach {
    bottom: -9rem;
    left: 30%;
    height: 22rem;
    width: 22rem;
    background: var(--blob-peach, hsl(43 95% 70% / 0.4));
    animation: drift-c 25s ease-in-out infinite alternate;
}

/*
 * Gelap: Oxford 15% nyaris tak terlihat di latar 4% — navy ditukar biru terang
 * semi-transparan, peach dinaikkan, teal ditebalkan.
 */
:global(.dark) {
    --blob-teal: hsl(166 70% 40% / 0.22);
    --blob-navy: hsl(207 85% 55% / 0.18);
    --blob-peach: hsl(43 95% 70% / 0.16);
}

.spot {
    position: absolute;
    inset: 0;
    background: radial-gradient(
        38rem circle at var(--px, 50%) var(--py, 28%),
        hsl(var(--primary) / 0.06),
        transparent 70%
    );
}

@media (prefers-reduced-motion: no-preference) {
    @keyframes drift-a {
        from { transform: translate3d(0, 0, 0) scale(1); }
        to   { transform: translate3d(60px, 40px, 0) scale(1.15); }
    }
    @keyframes drift-b {
        from { transform: translate3d(0, 0, 0) scale(1); }
        to   { transform: translate3d(-70px, 30px, 0) scale(1.1); }
    }
    @keyframes drift-c {
        from { transform: translate3d(0, 0, 0) scale(1); }
        to   { transform: translate3d(40px, -50px, 0) scale(1.2); }
    }
}

@media (prefers-reduced-motion: reduce) {
    .blob {
        translate: none;
        transition: none;
    }
}
</style>

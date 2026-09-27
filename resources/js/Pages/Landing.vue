<script setup>
import { Link } from '@inertiajs/vue3';
import { Users, FileText, ArrowRight } from 'lucide-vue-next';
import ThemeToggle from '@/components/ThemeToggle.vue';
import BrutShapes from '@/components/BrutShapes.vue';

defineProps({
    communities: { type: Array, default: () => [] },
});
</script>

<template>
    <div class="brut brut-canvas relative min-h-screen">
        <!-- Ornamen hiasan: murni dekoratif, tidak menangkap klik. -->
        <BrutShapes variant="landing" />

        <div class="absolute right-4 top-4 z-10 sm:right-6 sm:top-6">
            <ThemeToggle class="brut-toggle" />
        </div>

        <div class="relative mx-auto max-w-5xl px-5 py-14 sm:px-8 sm:py-20">
            <header class="flex flex-col items-center text-center">
                <span class="brut-badge animate-rise">Kabupaten Tanah Laut</span>

                <h1 class="brut-title animate-rise mt-7">Lafagen</h1>
                <p class="brut-sub animate-rise mt-5">
                    Laporan FAD dan GENRE Kabupaten Tanah Laut
                </p>
            </header>

            <div class="mt-14 grid gap-8 sm:grid-cols-2">
                <Link
                    v-for="(c, i) in communities"
                    :key="c.key"
                    :href="`/${c.key}/login`"
                    class="brut-card animate-rise group"
                    :class="`brut-block--${c.key}`"
                    :style="{ animationDelay: `${i * 90}ms` }"
                >
                    <img
                        :src="c.logo"
                        :alt="`Logo ${c.name}`"
                        loading="lazy"
                        class="brut-logo"
                    />

                    <h2 class="brut-name">{{ c.short }}</h2>
                    <p class="brut-tagline">{{ c.name }}</p>

                    <dl class="mt-6 flex flex-wrap items-center justify-center gap-2">
                        <div class="brut-chip">
                            <Users class="h-4 w-4" aria-hidden="true" />
                            <dt class="sr-only">Anggota</dt>
                            <dd class="tabular-nums">{{ c.members }} anggota</dd>
                        </div>
                        <div class="brut-chip">
                            <FileText class="h-4 w-4" aria-hidden="true" />
                            <dt class="sr-only">Laporan</dt>
                            <dd class="tabular-nums">{{ c.reports }} laporan</dd>
                        </div>
                    </dl>

                    <span class="brut-cta">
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
 * Neobrutalism: bidang warna pekat, garis tebal, bayangan blok tanpa blur,
 * sudut 0px, tipografi tebal huruf besar. Primitif bersama (.brut, .brut-canvas,
 * .brut-toggle) ada di resources/css/app.css — dipakai juga oleh halaman login.
 * Sisanya lokal ke halaman ini.
 */

/* --- Kop ------------------------------------------------------------- */

.brut-badge {
    display: inline-block;
    border: 3px solid var(--brut-ink);
    border-radius: 0;
    background: var(--brut-pop);
    color: #000000;
    padding: 0.35rem 0.9rem;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    transform: rotate(-2deg);
    box-shadow: 4px 4px 0 var(--brut-ink);
}

.brut-title {
    font-size: clamp(3.25rem, 15vw, 7.5rem);
    font-weight: 900;
    line-height: 0.85;
    letter-spacing: -0.045em;
    text-transform: uppercase;
    text-shadow: 6px 6px 0 var(--brut-pop);
}

.brut-sub {
    font-size: 0.85rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

/* --- Kartu komunitas ------------------------------------------------- */

.brut-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    border: 3px solid var(--brut-ink);
    border-radius: 0;
    background: var(--brut-block-bg);
    padding: 2rem 1.5rem;
    text-align: center;
    box-shadow: 8px 8px 0 var(--brut-ink);
    transition:
        transform 120ms linear,
        box-shadow 120ms linear;
}

/* Warna blok komunitas (--brut-ink + --brut-block-bg) ada di app.css,
   dipakai bersama panel identitas halaman login. */

@media (hover: hover) {
    .brut-card:hover {
        transform: translate(-3px, -3px);
        box-shadow: 11px 11px 0 var(--brut-ink);
    }
}

/* Tombol mekanis: kartu turun menutup bayangannya. */
.brut-card:active {
    transform: translate(8px, 8px);
    box-shadow: 0 0 0 var(--brut-ink);
}

.brut-card:focus-visible {
    outline: 3px solid var(--brut-ink);
    outline-offset: 4px;
}

.brut-logo {
    height: 5.5rem;
    width: 5.5rem;
    border: 3px solid var(--brut-ink);
    border-radius: 0;
    /* Latar putih tetap: logo ber-transparan agar terbaca di teal maupun navy. */
    background: #ffffff;
    object-fit: contain;
    padding: 0.4rem;
    box-shadow: 4px 4px 0 var(--brut-ink);
}

.brut-name {
    margin-top: 1.25rem;
    font-size: 2rem;
    font-weight: 900;
    line-height: 1;
    letter-spacing: -0.02em;
    text-transform: uppercase;
}

.brut-tagline {
    margin-top: 0.4rem;
    font-size: 0.78rem;
    font-weight: 800;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}

.brut-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    border: 2px solid var(--brut-ink);
    border-radius: 0;
    background: var(--brut-surface);
    color: var(--brut-ink);
    padding: 0.3rem 0.65rem;
    font-size: 0.8rem;
    font-weight: 800;
}

.brut-cta {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    min-height: 2.75rem;
    margin-top: 1.75rem;
    border: 3px solid var(--brut-ink);
    border-radius: 0;
    background: var(--brut-ink);
    color: var(--brut-block-bg);
    padding: 0 1.4rem;
    font-size: 0.85rem;
    font-weight: 900;
    letter-spacing: 0.14em;
    text-transform: uppercase;
}

/* --- Toggle tema ----------------------------------------------------- */
/* Gaya .brut-toggle ada di app.css (dipakai bersama halaman login). */
</style>

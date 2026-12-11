<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Users, FileText, ArrowRight } from 'lucide-vue-next';
import ThemeToggle from '@/components/ThemeToggle.vue';

const props = defineProps({
    communities: { type: Array, default: () => [] },
});

const totalMembers = computed(() => props.communities.reduce((sum, c) => sum + (c.members ?? 0), 0));
const totalReports = computed(() => props.communities.reduce((sum, c) => sum + (c.reports ?? 0), 0));
const year = new Date().getFullYear();
</script>

<template>
    <!-- Sistem visual "sticker" ada di app.css (.sticker-kit + .sk-*). -->
    <div class="sticker-kit">
        <header class="sk-nav">
            <div class="sk-nav-inner">
                <Link href="/" class="sk-brand" aria-label="Lafagen — beranda">
                    <span class="sk-mark" aria-hidden="true">
                        <img src="/favicon.png" alt="" class="h-7 w-7 object-contain" />
                    </span>
                    <span class="leading-tight">
                        <span class="sk-brand-name">Lafagen</span>
                        <span class="sk-brand-sub">Kabupaten Tanah Laut</span>
                    </span>
                </Link>

                <ThemeToggle class="sk-toggle" />
            </div>
        </header>

        <main class="relative mx-auto w-full max-w-6xl px-5 pb-16 pt-10 sm:px-8 sm:pt-14">
            <!-- Hero sticker: teks 7/12, stiker logo 5/12, watermark di latar. -->
            <section class="lp-hero sk-panel animate-rise">
                <span class="lp-watermark" aria-hidden="true">LAFAGEN</span>

                <div class="relative grid items-center gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <span class="sk-chip sk-chip--sun sk-kicker-chip">Sistem pelaporan program kerja</span>

                        <h1 class="lp-title sk-title mt-5">Lafagen<span class="lp-dot">.</span></h1>

                        <p class="lp-lead mt-4">
                            Pusat pelaporan program kerja Forum Anak Daerah (FAD) dan Generasi
                            Berencana (GENRE) Kabupaten Tanah Laut — catat kegiatan,
                            dokumentasikan dengan foto, dan rekap dalam satu tempat.
                        </p>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <Link href="/fad/login" class="sk-btn sk-btn--tomato">
                                Masuk FAD
                                <ArrowRight class="h-[18px] w-[18px]" aria-hidden="true" />
                            </Link>
                            <Link href="/genre/login" class="sk-btn sk-btn--electric">
                                Masuk GENRE
                                <ArrowRight class="h-[18px] w-[18px]" aria-hidden="true" />
                            </Link>
                        </div>

                        <dl class="mt-7 flex flex-wrap gap-2" aria-label="Ringkasan gabungan dua komunitas">
                            <div class="sk-chip sk-chip--sun">
                                <Users class="h-4 w-4" aria-hidden="true" />
                                <dt class="sr-only">Anggota</dt>
                                <dd class="tabular-nums">{{ totalMembers }} anggota</dd>
                            </div>
                            <div class="sk-chip sk-chip--mint">
                                <FileText class="h-4 w-4" aria-hidden="true" />
                                <dt class="sr-only">Laporan</dt>
                                <dd class="tabular-nums">{{ totalReports }} laporan</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="lp-visual lg:col-span-5" aria-hidden="true">
                        <svg class="lp-sparkle lp-sparkle-1" viewBox="0 0 24 24" fill="#FFC93C" stroke="#241F3A" stroke-width="1.2">
                            <path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z" />
                        </svg>
                        <svg class="lp-sparkle lp-sparkle-2" viewBox="0 0 24 24" fill="#FF5A36" stroke="#241F3A" stroke-width="1.2">
                            <path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z" />
                        </svg>

                        <span
                            v-for="(c, i) in communities"
                            :key="c.key"
                            class="lp-logo-sticker"
                            :class="`lp-logo-sticker--${i + 1}`"
                        >
                            <img :src="c.logo" :alt="`Logo ${c.name}`" loading="lazy" class="max-h-full max-w-full object-contain" />
                        </span>
                    </div>
                </div>
            </section>

            <!-- Pilihan komunitas -->
            <section class="mt-12">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="sk-kicker">Pilih komunitas</p>
                        <h2 class="sk-h2 mt-1">Masuk ke komunitasmu</h2>
                    </div>
                    <span class="sk-chip sk-chip--ink tabular-nums">{{ communities.length }} komunitas</span>
                </div>

                <div class="mt-7 grid gap-6 sm:grid-cols-2 sm:gap-8">
                    <Link
                        v-for="(c, i) in communities"
                        :key="c.key"
                        :href="`/${c.key}/login`"
                        class="sk-card group animate-rise"
                        :class="`sk-accent--${c.key}`"
                        :style="{ animationDelay: `${i * 90}ms` }"
                    >
                        <span class="sk-badge">
                            <img
                                :src="c.logo"
                                :alt="`Logo ${c.name}`"
                                loading="lazy"
                                class="max-h-full max-w-full object-contain"
                            />
                        </span>

                        <h3 class="sk-name">{{ c.short }}</h3>
                        <p class="sk-tagline">{{ c.name }}</p>

                        <dl class="mt-5 flex flex-wrap items-center justify-center gap-2">
                            <span class="sk-chip sk-chip--sun">
                                <Users class="h-4 w-4" aria-hidden="true" />
                                <dt class="sr-only">Anggota</dt>
                                <dd class="tabular-nums">{{ c.members }} anggota</dd>
                            </span>
                            <span class="sk-chip sk-chip--mint">
                                <FileText class="h-4 w-4" aria-hidden="true" />
                                <dt class="sr-only">Laporan</dt>
                                <dd class="tabular-nums">{{ c.reports }} laporan</dd>
                            </span>
                        </dl>

                        <span class="sk-cta">
                            Masuk
                            <ArrowRight
                                class="h-4 w-4 transition-transform group-hover:translate-x-1"
                                aria-hidden="true"
                            />
                        </span>
                    </Link>
                </div>
            </section>

            <footer class="sk-foot mt-12">
                &copy; {{ year }} Lafagen — FAD &amp; GENRE Kabupaten Tanah Laut
            </footer>
        </main>
    </div>
</template>

<style scoped>
/*
 * Hanya tata letak khas Landing. Token & komponen bersama (chip, tombol,
 * kartu, badge, CTA, panel, navbar, toggle) ada di app.css (.sticker-kit /
 * .sk-*). Warna brand komunitas berasal dari .sk-accent--fad/genre.
 */
.lp-hero {
    position: relative;
    overflow: hidden;
    padding: clamp(1.75rem, 4vw, 3rem);
}

.lp-watermark {
    position: absolute;
    right: -0.5rem;
    bottom: -2.75rem;
    font-family: "Bricolage Grotesque", "Plus Jakarta Sans", system-ui, sans-serif;
    font-size: clamp(5.5rem, 16vw, 11rem);
    font-weight: 800;
    letter-spacing: -0.03em;
    line-height: 0.8;
    color: var(--sk-wm);
    transform: rotate(-4deg);
    pointer-events: none;
    user-select: none;
}

.lp-title {
    font-size: clamp(2.75rem, 7vw, 4.5rem);
}

.lp-dot {
    color: var(--sk-tomato);
}

.lp-lead {
    max-width: 36rem;
    font-size: 1.05rem;
    line-height: 1.65;
    color: var(--sk-text-2);
}

.lp-visual {
    position: relative;
    min-height: 15rem;
}

.lp-logo-sticker {
    position: absolute;
    display: grid;
    place-items: center;
    width: 9.5rem;
    height: 9.5rem;
    padding: 0.9rem;
    background: var(--sk-card);
    border: 3px solid var(--sk-line);
    border-radius: 20px;
    box-shadow: var(--sk-sh-lg);
}

.lp-logo-sticker--1 {
    top: 0;
    left: 6%;
    transform: rotate(-5deg);
}

.lp-logo-sticker--2 {
    right: 6%;
    bottom: 0;
    transform: rotate(4deg);
}

@media (max-width: 1023px) {
    .lp-visual {
        display: flex;
        justify-content: center;
        gap: 1.75rem;
        min-height: 0;
        padding-block: 0.5rem;
    }

    .lp-logo-sticker {
        position: static;
        width: 8rem;
        height: 8rem;
    }
}

.lp-sparkle {
    position: absolute;
    width: 1.75rem;
    height: 1.75rem;
    animation: lp-twinkle 2s ease-in-out infinite;
}

.lp-sparkle-1 { top: 6%; right: 14%; }
.lp-sparkle-2 { bottom: 8%; left: 10%; width: 1.35rem; height: 1.35rem; animation-delay: 0.7s; }

@keyframes lp-twinkle {
    0%, 100% { opacity: 0.25; transform: scale(0.8) rotate(0deg); }
    50% { opacity: 1; transform: scale(1.1) rotate(20deg); }
}

@media (prefers-reduced-motion: reduce) {
    .lp-sparkle { animation: none; }
}
</style>

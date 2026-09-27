<script setup>
import { nextTick, onMounted } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { toast, Toaster } from 'vue-sonner';
import { ArrowLeft, LogIn, ShieldCheck, TriangleAlert } from 'lucide-vue-next';
import Button from '@/components/ui/button/Button.vue';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import ThemeToggle from '@/components/ThemeToggle.vue';
import BrutShapes from '@/components/BrutShapes.vue';

defineProps({ title: String });

const page = usePage();
const community = page.props.community;
const action = `/${community.key}/login`;

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

// `ref` pada komponen <Input> memberi instance komponen, bukan elemen DOM,
// jadi .focus() atasnya tidak melakukan apa-apa — ambil lewat id.
onMounted(() => document.getElementById('email')?.focus());

function submit() {
    form.transform((d) => ({ ...d, remember: form.remember ? 1 : 0 })).post(action, {
        preserveScroll: true,
        // onError selalu terpanggil setiap gagal — termasuk kesalahan yang sama
        // berulang (watcher `form.errors` tidak, karena nilainya tidak berubah).
        // Pesan tampil sebagai notifikasi, bukan teks di dalam kartu.
        onError: (errors) => {
            Object.values(errors).filter(Boolean).forEach((m) => toast.error(m));
            const pertama = ['email', 'password'].find((k) => errors[k]);
            if (pertama) nextTick(() => document.getElementById(pertama)?.focus());
        },
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <div class="brut brut-canvas relative flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">
        <!-- Ornamen hiasan: murni dekoratif, tidak menangkap klik. -->
        <BrutShapes variant="login" :community="community.key" />

        <div class="relative z-10 w-full max-w-5xl">
            <div class="mb-6 flex justify-end">
                <ThemeToggle class="brut-toggle" />
            </div>

            <!--
              Satu elemen identitas untuk kedua lebar: header blok di ponsel,
              panel kiri di desktop. Sengaja satu elemen — kalau dipecah menjadi
              dua blok (satu lg:hidden, satu hidden lg:flex) hanya satu yang
              punya <h1> terlihat, sehingga dokumen kehilangan heading utama.
              `brut-block--{key}` mewarnai garis, bayangan, dan panel identitas
              dengan warna komunitas (dipakai bersama kartu di Landing).
            -->
            <div
                class="brut-login-card lg:grid lg:grid-cols-[1.05fr_1fr]"
                :class="`brut-block--${community.key}`"
            >
                <div class="brut-aside flex flex-col gap-5 lg:justify-between lg:gap-8">
                    <div class="flex items-center gap-3">
                        <img
                            :src="community.logo"
                            :alt="`Logo ${community.name}`"
                            class="brut-aside-logo"
                        >
                        <span class="brut-aside-kicker">{{ community.short }}</span>
                    </div>

                    <div>
                        <h1 class="brut-aside-title">{{ community.title }}</h1>
                        <p class="mt-2 text-sm font-bold">
                            {{ community.name }} — Kabupaten Tanah Laut
                        </p>
                        <p class="mt-5 hidden max-w-sm text-sm font-medium leading-relaxed lg:block">
                            Catat program kerja, unggah dokumentasi, dan pantau capaian
                            komunitas dalam satu tempat.
                        </p>
                    </div>

                    <p class="brut-aside-chip hidden lg:inline-flex">
                        <ShieldCheck class="h-4 w-4" aria-hidden="true" />
                        Data komunitas lain tidak dapat diakses
                    </p>
                </div>

                <!-- Panel form -->
                <div class="brut-panel p-6 sm:p-8 lg:p-10">
                    <h2 class="brut-h2">Masuk</h2>
                    <p class="mt-2 text-sm font-medium text-muted-foreground">
                        Gunakan akun yang diberikan admin komunitas Anda.
                    </p>

                    <form class="brut-form mt-7 space-y-5" @submit.prevent="submit">
                        <div class="space-y-2">
                            <Label
                                for="email"
                                class="brut-field-label"
                                :class="form.errors.email ? 'brut-field-label--invalid' : ''"
                            >
                                Email
                            </Label>
                            <Input
                                id="email"
                                v-model="form.email"
                                type="email"
                                autocomplete="username"
                                required
                                aria-label="Email"
                                :aria-invalid="!!form.errors.email"
                                class="brut-input"
                                :class="form.errors.email ? 'brut-input--invalid' : ''"
                            />
                            <!--
                              Penanda galat sengaja tidak memakai border-color:
                              properti itu terbukti tidak dapat ditimpa pada
                              elemen input ini (bahkan oleh inline !important),
                              sebabnya belum ditemukan. Bayangan blok, warna
                              label, dan ikon di bawah inilah yang terlihat.
                            -->
                            <p
                                v-if="form.errors.email"
                                class="brut-field-error"
                                role="alert"
                            >
                                <TriangleAlert class="h-4 w-4 shrink-0" aria-hidden="true" />
                                {{ form.errors.email }}
                            </p>
                        </div>
                        <div class="space-y-2">
                            <Label
                                for="password"
                                class="brut-field-label"
                                :class="form.errors.password ? 'brut-field-label--invalid' : ''"
                            >
                                Password
                            </Label>
                            <Input
                                id="password"
                                v-model="form.password"
                                type="password"
                                autocomplete="current-password"
                                required
                                aria-label="Password"
                                :aria-invalid="!!form.errors.password"
                                class="brut-input"
                                :class="form.errors.password ? 'brut-input--invalid' : ''"
                            />
                            <p
                                v-if="form.errors.password"
                                class="brut-field-error"
                                role="alert"
                            >
                                <TriangleAlert class="h-4 w-4 shrink-0" aria-hidden="true" />
                                {{ form.errors.password }}
                            </p>
                        </div>

                        <label class="flex min-h-[44px] cursor-pointer items-center gap-3">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="brut-check"
                            >
                            <span class="text-sm font-bold">Ingat saya</span>
                        </label>

                        <Button
                            type="submit"
                            class="brut-submit"
                            :disabled="form.processing"
                        >
                            <Spinner v-if="form.processing" data-icon="inline-start" />
                            <LogIn v-else data-icon="inline-start" aria-hidden="true" />
                            {{ form.processing ? 'Memproses…' : 'Masuk' }}
                        </Button>
                    </form>

                    <a href="/" class="brut-back mt-5">
                        <ArrowLeft class="h-4 w-4" aria-hidden="true" />
                        Kembali pilih komunitas
                    </a>
                </div>
            </div>
        </div>
        <Toaster rich-colors position="top-center" />
    </div>
</template>

<style scoped>
/*
 * Neobrutalism, sejalan dengan Landing. Primitif bersama (.brut, .brut-canvas,
 * .brut-toggle, .brut-block--{fad,genre}) ada di resources/css/app.css; sisanya
 * lokal ke halaman ini. Warna komunitas datang dari --brut-ink /
 * --brut-block-bg yang di-set oleh kelas blok pada pembungkus kartu.
 */

/* --- Kartu ----------------------------------------------------------- */

.brut-login-card {
    border: 3px solid var(--brut-ink);
    border-radius: 0;
    background: var(--brut-surface);
    box-shadow: 12px 12px 0 var(--brut-ink);
}

/* --- Panel identitas ------------------------------------------------- */

.brut-aside {
    background: var(--brut-block-bg);
    color: var(--brut-on-block);
    border-bottom: 3px solid var(--brut-ink);
    padding: 1.75rem;
}

@media (min-width: 1024px) {
    .brut-aside {
        border-bottom: 0;
        border-right: 3px solid var(--brut-ink);
        padding: 2.5rem;
    }
}

.brut-aside-logo {
    height: 3rem;
    width: 3rem;
    border: 3px solid var(--brut-ink);
    border-radius: 0;
    /* Latar putih tetap: logo ber-transparan agar terbaca di teal maupun navy. */
    background: #ffffff;
    object-fit: contain;
    padding: 0.25rem;
    box-shadow: 4px 4px 0 var(--brut-ink);
}

.brut-aside-kicker {
    font-size: 0.8rem;
    font-weight: 900;
    letter-spacing: 0.18em;
    text-transform: uppercase;
}

.brut-aside-title {
    font-size: clamp(1.6rem, 5vw, 2.4rem);
    font-weight: 900;
    line-height: 1;
    letter-spacing: -0.02em;
    text-transform: uppercase;
}

.brut-aside-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    align-self: flex-start;
    border: 2px solid var(--brut-ink);
    border-radius: 0;
    background: var(--brut-block-muted);
    padding: 0.4rem 0.7rem;
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

/* --- Panel form ------------------------------------------------------ */

.brut-panel {
    background: var(--brut-surface);
}

.brut-h2 {
    font-size: 1.75rem;
    font-weight: 900;
    line-height: 1;
    letter-spacing: -0.01em;
    text-transform: uppercase;
}

.brut-field-label {
    font-size: 0.75rem;
    font-weight: 900;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--brut-ink);
}

/* Penanda galat yang terlihat: label + bayangan blok + ikon. Border input
   tidak dipakai karena `border-color` tidak dapat ditimpa pada elemen ini. */
.brut-field-label--invalid {
    color: var(--brut-danger);
}

.brut-field-error {
    display: flex;
    align-items: center;
    gap: 0.45rem;
    border: 2px solid var(--brut-danger);
    border-radius: 0;
    background: var(--brut-danger-soft);
    color: var(--brut-danger);
    padding: 0.4rem 0.6rem;
    font-size: 0.78rem;
    font-weight: 800;
}

/*
 * Kelas ini jatuh ke elemen <input> milik komponen Input (root-nya adalah
 * input itu sendiri), jadi selektor scoped-nya berlaku langsung tanpa :deep.
 * Utilitas bawaan komponen (`shadow-sm`, `rounded-md`, `border-input`) tidak
 * bertabrakan nama, sehingga tetap ikut ter-render; karena itu properti di
 * bawah perlu basis (0,2,0) dari selektor ber-atribut scope agar menang.
 */
.brut-form .brut-input {
    min-height: 3rem;
    border-width: 3px;
    border-style: solid;
    border-color: var(--brut-ink);
    border-radius: 0;
    background: var(--brut-canvas);
    color: var(--brut-ink);
    box-shadow: 4px 4px 0 var(--brut-ink);
    padding: 0 0.85rem;
    font-size: 0.95rem;
    font-weight: 700;
}

.brut-form .brut-input:focus-visible {
    outline: 3px solid var(--brut-pop);
    outline-offset: 2px;
    box-shadow: 4px 4px 0 var(--brut-ink);
}

/*
 * Hanya bayangan + warna teks. `border-color` pada elemen input ini tidak dapat
 * ditimpa oleh apa pun — termasuk inline !important — dan sebabnya belum
 * ditemukan, jadi border sengaja dibiarkan dan digantikan penanda di bawah.
 */
.brut-form .brut-input--invalid {
    box-shadow: 4px 4px 0 var(--brut-danger);
}

/* Checkbox bawaan dipakai apa adanya (semantik & a11y gratis), hanya
   `appearance` yang dilepas agar garis tebal dan sudut 0px berlaku. */
.brut-form .brut-check {
    appearance: none;
    height: 1.5rem;
    width: 1.5rem;
    flex-shrink: 0;
    border: 3px solid var(--brut-ink);
    border-radius: 0;
    background: var(--brut-canvas);
    box-shadow: 3px 3px 0 var(--brut-ink);
    cursor: pointer;
    background-repeat: no-repeat;
    background-position: center;
    background-size: 100%;
}

.brut-form .brut-check:checked {
    background-color: var(--brut-pop);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='4' stroke-linecap='square'%3E%3Cpath d='M4 12.5l5.5 5.5L20 6'/%3E%3C/svg%3E");
}

.brut-form .brut-check:focus-visible {
    outline: 3px solid var(--brut-pop);
    outline-offset: 2px;
}

.brut-form .brut-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    width: 100%;
    min-height: 3rem;
    border: 3px solid var(--brut-ink);
    border-radius: 0;
    background: var(--brut-ink);
    color: var(--brut-canvas);
    box-shadow: 5px 5px 0 var(--brut-pop);
    font-size: 0.85rem;
    font-weight: 900;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    transition:
        transform 120ms linear,
        box-shadow 120ms linear;
}

@media (hover: hover) {
    .brut-form .brut-submit:hover:not(:disabled) {
        transform: translate(-2px, -2px);
        box-shadow: 7px 7px 0 var(--brut-pop);
    }
}

/* Tombol mekanis: turun menutup bayangannya. */
.brut-form .brut-submit:active:not(:disabled) {
    transform: translate(5px, 5px);
    box-shadow: 0 0 0 var(--brut-pop);
}

.brut-form .brut-submit:focus-visible {
    outline: 3px solid var(--brut-pop);
    outline-offset: 3px;
}

.brut-form .brut-submit:disabled {
    cursor: not-allowed;
    opacity: 0.65;
}

.brut-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    width: 100%;
    min-height: 2.75rem;
    border: 3px solid var(--brut-ink);
    border-radius: 0;
    background: var(--brut-surface);
    color: var(--brut-ink);
    box-shadow: 4px 4px 0 var(--brut-ink);
    font-size: 0.75rem;
    font-weight: 900;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    transition:
        transform 120ms linear,
        box-shadow 120ms linear,
        background-color 120ms linear;
}

@media (hover: hover) {
    .brut-back:hover {
        background: var(--brut-pop);
        color: #000000;
    }
}

.brut-back:active {
    transform: translate(4px, 4px);
    box-shadow: 0 0 0 var(--brut-ink);
}

.brut-back:focus-visible {
    outline: 3px solid var(--brut-ink);
    outline-offset: 3px;
}
</style>

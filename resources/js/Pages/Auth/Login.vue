<script setup>
import { nextTick, onMounted, ref } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { toast, Toaster } from 'vue-sonner';
import { ArrowLeft, Eye, EyeOff, LogIn, ShieldCheck, TriangleAlert } from 'lucide-vue-next';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import ThemeToggle from '@/components/ThemeToggle.vue';

defineProps({ title: String });

const page = usePage();
const community = page.props.community;
const action = `/${community.key}/login`;

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

// `ref` pada komponen input memberi instance komponen, bukan elemen DOM, jadi
// .focus() lewat id adalah cara yang andal.
onMounted(() => document.getElementById('email')?.focus());

function submit() {
    form.transform((d) => ({ ...d, remember: form.remember ? 1 : 0 })).post(action, {
        preserveScroll: true,
        // onError selalu terpanggil setiap gagal — termasuk kesalahan yang sama
        // berulang (watcher `form.errors` tidak, karena nilainya tidak berubah).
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
    <!-- Sistem visual "sticker" bersama ada di app.css (.sticker-kit / .sk-*). -->
    <div class="sticker-kit relative flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">
        <!-- Sparkle dekoratif ringan, tidak menangkap klik. -->
        <svg class="lg-sparkle lg-sparkle-1" viewBox="0 0 24 24" fill="#FFC93C" stroke="#241F3A" stroke-width="1.2" aria-hidden="true">
            <path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z" />
        </svg>
        <svg class="lg-sparkle lg-sparkle-2" viewBox="0 0 24 24" fill="#FF5A36" stroke="#241F3A" stroke-width="1.2" aria-hidden="true">
            <path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z" />
        </svg>

        <div class="relative z-10 w-full max-w-5xl">
            <div class="mb-6 flex justify-end">
                <ThemeToggle class="sk-toggle" />
            </div>

            <!-- Satu elemen identitas untuk semua lebar: header di ponsel,
                 panel kiri di desktop (satu <h1> terlihat). -->
            <div class="lg-card" :class="`sk-accent--${community.key}`">
                <div class="lg-aside flex flex-col gap-5 lg:justify-between lg:gap-8">
                    <div class="flex items-center gap-3">
                        <span class="lg-aside-logo">
                            <img :src="community.logo" :alt="`Logo ${community.name}`" class="max-h-full max-w-full object-contain" />
                        </span>
                        <span class="lg-aside-kicker">{{ community.short }}</span>
                    </div>

                    <div>
                        <h1 class="lg-aside-title">{{ community.title }}</h1>
                        <p class="mt-2 text-sm font-semibold">{{ community.name }} — Kabupaten Tanah Laut</p>
                        <p class="mt-5 hidden max-w-sm text-sm font-medium leading-relaxed lg:block">
                            Catat program kerja, unggah dokumentasi, dan pantau capaian
                            komunitas dalam satu tempat.
                        </p>
                    </div>

                    <p class="lg-aside-chip hidden lg:inline-flex">
                        <ShieldCheck class="h-4 w-4" aria-hidden="true" />
                        Data komunitas lain tidak dapat diakses
                    </p>
                </div>

                <!-- Panel form -->
                <div class="lg-panel p-6 sm:p-8 lg:p-10">
                    <p class="sk-kicker">Masuk</p>
                    <h2 class="sk-h2 mt-1">Masuk ke akunmu</h2>
                    <p class="mt-2 text-sm font-medium" style="color: var(--sk-text-2);">
                        Gunakan akun yang diberikan admin komunitas Anda.
                    </p>

                    <form class="mt-7 space-y-5" novalidate @submit.prevent="submit">
                        <div class="space-y-2">
                            <label
                                for="email"
                                class="sk-field-label"
                                :class="form.errors.email ? 'sk-field-label--invalid' : ''"
                            >
                                Email
                            </label>
                            <input
                                id="email"
                                v-model="form.email"
                                type="email"
                                autocomplete="username"
                                required
                                aria-label="Email"
                                :aria-invalid="!!form.errors.email"
                                class="sk-input"
                                :class="form.errors.email ? 'sk-input--invalid' : ''"
                            />
                            <p v-if="form.errors.email" class="sk-error" role="alert">
                                <TriangleAlert class="h-4 w-4 shrink-0" aria-hidden="true" />
                                {{ form.errors.email }}
                            </p>
                        </div>

                        <div class="space-y-2">
                            <div class="flex items-center justify-between gap-3">
                                <label
                                    for="password"
                                    class="sk-field-label"
                                    :class="form.errors.password ? 'sk-field-label--invalid' : ''"
                                >
                                    Password
                                </label>
                                <a
                                    :href="`/${community.key}/forgot-password`"
                                    class="inline-flex min-h-[44px] items-center rounded text-xs font-bold underline underline-offset-2 hover:opacity-80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                                    style="color: var(--sk-electric);"
                                >
                                    Lupa password?
                                </a>
                            </div>
                            <div class="relative">
                                <input
                                    id="password"
                                    v-model="form.password"
                                    :type="showPassword ? 'text' : 'password'"
                                    autocomplete="current-password"
                                    required
                                    aria-label="Password"
                                    :aria-invalid="!!form.errors.password"
                                    class="sk-input"
                                    style="padding-right: 3rem;"
                                    :class="form.errors.password ? 'sk-input--invalid' : ''"
                                />
                                <button
                                    type="button"
                                    class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-r-xl text-[color:var(--sk-muted)] hover:text-[color:var(--sk-text)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[color:var(--sk-electric)]"
                                    :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                                    :aria-pressed="showPassword"
                                    @click="showPassword = !showPassword"
                                >
                                    <EyeOff v-if="showPassword" class="h-5 w-5" aria-hidden="true" />
                                    <Eye v-else class="h-5 w-5" aria-hidden="true" />
                                </button>
                            </div>
                            <p v-if="form.errors.password" class="sk-error" role="alert">
                                <TriangleAlert class="h-4 w-4 shrink-0" aria-hidden="true" />
                                {{ form.errors.password }}
                            </p>
                        </div>

                        <label class="flex min-h-[44px] cursor-pointer items-center gap-3">
                            <input v-model="form.remember" type="checkbox" class="sk-check" />
                            <span class="text-sm font-bold" style="color: var(--sk-text);">Ingat saya</span>
                        </label>

                        <button type="submit" class="sk-btn sk-btn--tomato w-full" :disabled="form.processing">
                            <Spinner v-if="form.processing" />
                            <LogIn v-else class="h-[18px] w-[18px]" aria-hidden="true" />
                            {{ form.processing ? 'Memproses…' : 'Masuk' }}
                        </button>
                    </form>

                    <a href="/" class="sk-btn sk-btn--ghost mt-4 w-full">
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
 * Tata letak khusus Login. Token & primitif (chip, tombol, field, input,
 * checkbox, toggle) ada di app.css (.sticker-kit / .sk-*). Aksen komunitas
 * dari .sk-accent--{fad,genre} pada kartu.
 */
.lg-card {
    display: grid;
    border: 3px solid var(--sk-line);
    border-radius: 20px;
    background: var(--sk-card);
    box-shadow: var(--sk-sh-lg);
    overflow: hidden;
}

@media (min-width: 1024px) {
    .lg-card { grid-template-columns: 1.05fr 1fr; }
}

/* --- Panel identitas -------------------------------------------------- */

.lg-aside {
    background: var(--sk-accent-bg);
    color: var(--sk-accent-ink);
    border-bottom: 3px solid var(--sk-line);
    padding: 1.75rem;
}

@media (min-width: 1024px) {
    .lg-aside {
        border-bottom: 0;
        border-right: 3px solid var(--sk-line);
        padding: 2.5rem;
    }
}

.lg-aside-logo {
    display: grid;
    place-items: center;
    height: 3.25rem;
    width: 3.25rem;
    padding: 0.3rem;
    border: 2px solid #241f3a;
    border-radius: 12px;
    background: #ffffff;
    box-shadow: var(--sk-sh-sm);
}

.lg-aside-kicker {
    font-size: 0.8rem;
    font-weight: 800;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.lg-aside-title {
    font-family: "Bricolage Grotesque", "Plus Jakarta Sans", system-ui, sans-serif;
    font-size: clamp(1.6rem, 5vw, 2.3rem);
    font-weight: 800;
    line-height: 1.05;
    letter-spacing: -0.02em;
}

.lg-aside-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    align-self: flex-start;
    border: 2px solid #241f3a;
    border-radius: 999px;
    background: rgb(255 255 255 / 0.55);
    color: #241f3a;
    padding: 0.4rem 0.8rem;
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 0.04em;
}

/* --- Panel form ------------------------------------------------------- */

.lg-panel {
    background: var(--sk-card);
}

/* --- Ornamen ---------------------------------------------------------- */

.lg-sparkle {
    position: absolute;
    width: 2rem;
    height: 2rem;
    opacity: 0.85;
    animation: lg-twinkle 2.4s ease-in-out infinite;
}

.lg-sparkle-1 { top: 8%; left: 7%; }
.lg-sparkle-2 { bottom: 10%; right: 8%; width: 1.5rem; height: 1.5rem; animation-delay: 0.8s; }

@keyframes lg-twinkle {
    0%, 100% { opacity: 0.3; transform: scale(0.85) rotate(0deg); }
    50% { opacity: 1; transform: scale(1.1) rotate(18deg); }
}

@media (prefers-reduced-motion: reduce) {
    .lg-sparkle { animation: none; }
}
</style>

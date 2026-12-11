<script setup>
import { computed, nextTick, onMounted } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { toast, Toaster } from 'vue-sonner';
import { ArrowLeft, KeyRound, TriangleAlert } from 'lucide-vue-next';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import ThemeToggle from '@/components/ThemeToggle.vue';

const props = defineProps({
    token: { type: String, required: true },
    email: { type: String, default: '' },
});

const page = usePage();
// Route reset bersifat global — `community` bisa null. Aksen jatuh ke default
// (FAD teal) lewat token .sticker-kit.
const community = page.props.community;
const loginHref = computed(() => (community?.key ? `/${community.key}/login` : '/'));
const accentClass = computed(() => (community?.key ? `sk-accent--${community.key}` : 'sk-accent--fad'));

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

onMounted(() => document.getElementById('password')?.focus());

function submit() {
    form.post('/reset-password', {
        preserveScroll: true,
        onError: (errors) => {
            Object.values(errors).filter(Boolean).forEach((m) => toast.error(m));
            const pertama = ['email', 'password'].find((k) => errors[k]);
            if (pertama) nextTick(() => document.getElementById(pertama)?.focus());
        },
        // Jangan bocorkan password di DOM/state setelah gagal.
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <div class="sticker-kit relative flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">
        <svg class="lg-sparkle lg-sparkle-1" viewBox="0 0 24 24" fill="#FFC93C" stroke="#241F3A" stroke-width="1.2" aria-hidden="true">
            <path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z" />
        </svg>
        <svg class="lg-sparkle lg-sparkle-2" viewBox="0 0 24 24" fill="#FF5A36" stroke="#241F3A" stroke-width="1.2" aria-hidden="true">
            <path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z" />
        </svg>

        <div class="relative z-10 w-full max-w-md">
            <div class="mb-6 flex justify-end">
                <ThemeToggle class="sk-toggle" />
            </div>

            <div class="sk-panel p-6 sm:p-8" :class="accentClass">
                <p class="sk-kicker">Atur ulang kata sandi</p>
                <h1 class="sk-h2 mt-1">Buat kata sandi baru</h1>
                <p class="mt-2 text-sm font-medium" style="color: var(--sk-text-2);">
                    Pilih kata sandi baru untuk akunmu. Minimal 8 karakter, kombinasi huruf besar & kecil serta angka.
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
                            readonly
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
                        <label
                            for="password"
                            class="sk-field-label"
                            :class="form.errors.password ? 'sk-field-label--invalid' : ''"
                        >
                            Password baru
                        </label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            autocomplete="new-password"
                            required
                            aria-label="Password baru"
                            :aria-invalid="!!form.errors.password"
                            class="sk-input"
                            :class="form.errors.password ? 'sk-input--invalid' : ''"
                        />
                        <p v-if="form.errors.password" class="sk-error" role="alert">
                            <TriangleAlert class="h-4 w-4 shrink-0" aria-hidden="true" />
                            {{ form.errors.password }}
                        </p>
                    </div>

                    <div class="space-y-2">
                        <label for="password_confirmation" class="sk-field-label">Konfirmasi password baru</label>
                        <input
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            required
                            aria-label="Konfirmasi password baru"
                            class="sk-input"
                        />
                    </div>

                    <button type="submit" class="sk-btn sk-btn--tomato w-full" :disabled="form.processing">
                        <Spinner v-if="form.processing" />
                        <KeyRound v-else class="h-[18px] w-[18px]" aria-hidden="true" />
                        {{ form.processing ? 'Menyimpan…' : 'Simpan kata sandi' }}
                    </button>
                </form>

                <a :href="loginHref" class="sk-btn sk-btn--ghost mt-4 w-full">
                    <ArrowLeft class="h-4 w-4" aria-hidden="true" />
                    Kembali ke halaman masuk
                </a>
            </div>
        </div>
        <Toaster rich-colors position="top-center" />
    </div>
</template>

<style scoped>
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

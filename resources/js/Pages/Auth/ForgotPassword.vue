<script setup>
import { onMounted, watch } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { toast, Toaster } from 'vue-sonner';
import { ArrowLeft, Send, TriangleAlert } from 'lucide-vue-next';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import ThemeToggle from '@/components/ThemeToggle.vue';

defineProps({ title: String });

const page = usePage();
const community = page.props.community;
const action = `/${community.key}/forgot-password`;

const form = useForm({ email: '' });

// Pesan sukses dikirim lewat flash setelah redirect balik ke halaman ini.
watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.success) toast.success(flash.success);
        if (flash?.error) toast.error(flash.error);
    },
    { immediate: true },
);

onMounted(() => document.getElementById('email')?.focus());

function submit() {
    form.post(action, {
        preserveScroll: true,
        onError: (errors) => {
            Object.values(errors).filter(Boolean).forEach((m) => toast.error(m));
            document.getElementById('email')?.focus();
        },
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

            <div class="sk-panel p-6 sm:p-8" :class="`sk-accent--${community.key}`">
                <p class="sk-kicker">{{ community.short }} · Lupa password</p>
                <h1 class="sk-h2 mt-1">Atur ulang kata sandi</h1>
                <p class="mt-2 text-sm font-medium" style="color: var(--sk-text-2);">
                    Masukkan email akunmu. Jika terdaftar, kami akan mengirim tautan
                    untuk membuat kata sandi baru.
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

                    <button type="submit" class="sk-btn sk-btn--tomato w-full" :disabled="form.processing">
                        <Spinner v-if="form.processing" />
                        <Send v-else class="h-[18px] w-[18px]" aria-hidden="true" />
                        {{ form.processing ? 'Mengirim…' : 'Kirim tautan reset' }}
                    </button>
                </form>

                <a :href="`/${community.key}/login`" class="sk-btn sk-btn--ghost mt-4 w-full">
                    <ArrowLeft class="h-4 w-4" aria-hidden="true" />
                    Kembali ke halaman masuk
                </a>
            </div>
        </div>
        <Toaster rich-colors position="top-center" />
    </div>
</template>

<style scoped>
/* Memakai ornamen sparkle yang didefinisikan di Login.vue tidak berlaku antar
   komponen, jadi duplikasi ringan di sini — posisi & animasi sama. */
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

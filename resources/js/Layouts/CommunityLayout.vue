<script setup>
import { computed, ref } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { toast, Toaster } from 'vue-sonner';
import { watch } from 'vue';
import { LayoutDashboard, FileText, Tags, Users, Settings, LogOut } from 'lucide-vue-next';
import {
    AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription,
    AlertDialogOverlay, AlertDialogPortal, AlertDialogRoot, AlertDialogTitle,
} from 'radix-vue';
import ThemeToggle from '@/components/ThemeToggle.vue';
import Button from '@/components/ui/button/Button.vue';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import Separator from '@/components/ui/separator/Separator.vue';
import BottomNav from '@/components/BottomNav.vue';
import NavItem from '@/components/NavItem.vue';
import { useCommunity } from '@/composables/useCommunity';

const props = defineProps({ title: { type: String, default: 'Lafagen' } });

const page = usePage();
const { community, url } = useCommunity();
const authUser = computed(() => page.props.auth.user);

const logoutForm = useForm({});
const logoutOpen = ref(false);

// Dikonfirmasi lewat dialog dulu; baru benar-benar logout di sini.
function logout() {
    logoutOpen.value = false;
    logoutForm.post(url('logout'), { preserveScroll: true });
}

function current(path) {
    return page.url.startsWith(`/${community.value.key}/${path}`);
}

const navItems = computed(() => {
    const items = [
        { key: 'dashboard', label: 'Dashboard', icon: LayoutDashboard, href: url('dashboard') },
        { key: 'reports', label: 'Laporan', icon: FileText, href: url('reports') },
    ];

    if (authUser.value.role === 'admin') {
        items.push(
            { key: 'categories', label: 'Kategori', icon: Tags, href: url('categories') },
            { key: 'users', label: 'Pengguna', icon: Users, href: url('users') },
        );
    }

    // Pengaturan akun sendiri tersedia untuk semua peran (admin & anggota).
    items.push({ key: 'profile', label: 'Pengaturan', icon: Settings, href: url('profile') });

    return items;
});

const initials = computed(() =>
    (authUser.value?.name ?? '')
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map((w) => w[0]?.toUpperCase() ?? '')
        .join(''),
);

const roleLabel = computed(() => (authUser.value.role === 'admin' ? 'Admin' : 'Anggota'));

const activeSection = computed(() => {
    const rest = page.url.slice(`/${community.value.key}/`.length);
    const seg = rest.split('/')[0] || 'dashboard';
    return seg === 'reports' && rest.includes('/create') ? 'create' : seg;
});

watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.success) toast.success(flash.success);
        if (flash?.error) toast.error(flash.error);
    },
    { immediate: true },
);
</script>

<template>
    <div class="app-shell flex min-h-screen bg-background">
        <a
            href="#konten"
            class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-primary-foreground focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2"
        >
            Lewati ke konten
        </a>

        <aside class="hidden w-64 shrink-0 flex-col gap-2 border-r bg-card p-4 md:flex">
            <Link
                :href="url('dashboard')"
                class="flex items-center gap-3 rounded-lg px-2 py-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
            >
                <img
                    :src="community.logo"
                    :alt="`Logo ${community.short}`"
                    class="h-10 w-10 shrink-0 rounded-lg object-contain"
                >
                <span class="min-w-0">
                    <span class="block truncate text-sm font-bold leading-tight">
                        {{ community.title }}
                    </span>
                    <span class="block truncate text-xs text-muted-foreground">
                        {{ community.name }}
                    </span>
                </span>
            </Link>

            <Separator class="my-1" />

            <nav class="flex flex-col gap-1" aria-label="Navigasi utama">
                <NavItem
                    v-for="item in navItems"
                    :key="item.key"
                    :href="item.href"
                    :label="item.label"
                    :icon="item.icon"
                    :active="current(item.key)"
                />
            </nav>

            <div class="mt-auto">
                <Separator class="mb-3" />
                <Link
                    :href="url('profile')"
                    :aria-current="current('profile') ? 'page' : undefined"
                    class="flex items-center gap-3 rounded-lg bg-muted/60 px-3 py-2 transition-colors hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                >
                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-bold text-primary-foreground"
                        aria-hidden="true"
                    >
                        {{ initials }}
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-semibold">{{ authUser.name }}</span>
                        <span class="block text-xs text-muted-foreground">{{ roleLabel }}</span>
                    </span>
                    <Settings class="h-4 w-4 shrink-0 text-muted-foreground" aria-hidden="true" />
                </Link>
                <Button
                    variant="outline"
                    class="mt-2 w-full focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                    :disabled="logoutForm.processing"
                    @click="logoutOpen = true"
                >
                    <Spinner v-if="logoutForm.processing" data-icon="inline-start" />
                    <LogOut v-else data-icon="inline-start" aria-hidden="true" />
                    Keluar
                </Button>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header
                class="sticky top-0 z-10 flex items-center justify-between gap-3 border-b bg-card px-4 py-3 md:px-6"
            >
                <h1 class="truncate text-lg font-bold tracking-tight">
                    {{ title }}
                </h1>

                <p class="hidden shrink-0 items-center gap-2 text-sm text-muted-foreground md:flex">
                    <span class="font-semibold text-foreground">{{ authUser.name }}</span>
                    <span
                        class="rounded-full bg-primary-soft px-2 py-0.5 text-xs font-semibold text-primary-strong"
                    >
                        {{ roleLabel }}
                    </span>
                </p>

                <span class="hidden md:inline-flex"><ThemeToggle /></span>
                <div class="flex shrink-0 items-center gap-2 md:hidden">
                    <Link
                        :href="url('profile')"
                        aria-label="Pengaturan"
                        :aria-current="current('profile') ? 'page' : undefined"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                    >
                        <Settings class="h-5 w-5" aria-hidden="true" />
                    </Link>
                    <ThemeToggle />
                    <Button
                        variant="ghost"
                        size="icon"
                        :disabled="logoutForm.processing"
                        aria-label="Keluar"
                        class="h-11 w-11 focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                        @click="logoutOpen = true"
                    >
                        <Spinner v-if="logoutForm.processing" />
                        <LogOut v-else class="h-5 w-5" aria-hidden="true" />
                    </Button>
                </div>
            </header>

            <main id="konten" class="mx-auto w-full max-w-6xl flex-1 p-4 pb-24 md:p-6 md:pb-6">
                <slot />
            </main>
        </div>

        <BottomNav :active="activeSection" />
        <Toaster rich-colors position="top-center" />

        <!-- Konfirmasi logout (dipakai tombol desktop & mobile). -->
        <AlertDialogRoot :open="logoutOpen" @update:open="(v) => (logoutOpen = v)">
            <AlertDialogPortal>
                <AlertDialogOverlay class="fixed inset-0 z-50 bg-black/50" />
                <AlertDialogContent
                    class="fixed left-1/2 top-1/2 z-50 w-[calc(100%-2rem)] max-w-sm -translate-x-1/2 -translate-y-1/2 rounded-xl border bg-card p-6 shadow-lg"
                >
                    <AlertDialogTitle class="text-lg font-bold">Keluar dari akun?</AlertDialogTitle>
                    <AlertDialogDescription class="mt-1 text-sm text-muted-foreground">
                        Anda akan keluar dari akun {{ authUser.name }}. Perlu masuk kembali untuk
                        melanjutkan.
                    </AlertDialogDescription>
                    <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <AlertDialogCancel as-child>
                            <Button variant="outline" class="min-h-[44px]">Batal</Button>
                        </AlertDialogCancel>
                        <AlertDialogAction as-child>
                            <Button
                                variant="destructive"
                                class="min-h-[44px]"
                                :disabled="logoutForm.processing"
                                @click="logout"
                            >
                                <Spinner v-if="logoutForm.processing" />
                                Keluar
                            </Button>
                        </AlertDialogAction>
                    </div>
                </AlertDialogContent>
            </AlertDialogPortal>
        </AlertDialogRoot>
    </div>
</template>

import { createApp, h } from 'vue';
import { createInertiaApp, router } from '@inertiajs/vue3';
import 'vue-sonner/style.css';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

/**
 * `data-community` dan favicon hanya di-set server-side pada initial page load
 * (resources/views/app.blade.php). Navigasi Inertia (<Link>) tidak me-render ulang
 * blade, sehingga keduanya tertinggal — mis. login GENRE lewat SPA tetap memakai
 * favicon FAD, dan halaman landing ikut komunitas terakhir. Sinkronkan setiap kali
 * props halaman berubah.
 */
const FAVICON = {
    fad: '/images/fad.png',
    genre: '/images/genre.png',
    public: '/favicon.png',
};

function syncCommunityTheme(page) {
    const key = page?.props?.community?.key ?? 'public';
    if (document.documentElement.dataset.community !== key) {
        document.documentElement.dataset.community = key;
    }

    const icon = document.getElementById('favicon');
    if (icon) {
        const href = FAVICON[key] ?? FAVICON.public;
        if (icon.getAttribute('href') !== href) icon.setAttribute('href', href);
    }

    // Manifest Web App mengikuti komunitas aktif (blade hanya menulis sekali
    // saat initial load; navigasi Inertia berikutnya disinkronkan di sini).
    const manifest = document.getElementById('manifest');
    if (manifest) {
        const href = `/manifest.webmanifest?community=${key}`;
        if (manifest.getAttribute('href') !== href) manifest.setAttribute('href', href);
    }
}

// Daftarkan service worker (PWA) hanya di build produksi & secure context
// (HTTPS/localhost). Di dev, SW bisa menyajikan aset lama/HMR basi.
if (import.meta.env.PROD && 'serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}

createInertiaApp({
    title: (title) => (title ? `${title} — Lafagen` : 'Lafagen'),
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        syncCommunityTheme(props.initialPage);
        router.on('navigate', (event) => syncCommunityTheme(event.detail.page));

        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    progress: {
        color: 'hsl(var(--primary))',
    },
});

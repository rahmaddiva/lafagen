<!DOCTYPE html>
<html lang="id" data-community="{{ data_get($page, 'props.community.key', 'public') }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title inertia>{{ data_get($page, 'props.title', 'Lafagen') }}</title>
        {{-- Pasang kelas dark sebelum render pertama (anti-FOUC); logika
             lengkap + toggle ada di resources/js/composables/useTheme.js. --}}
        <script>
            (function () {
                var m = localStorage.getItem('lafagen-theme') || 'system';
                var d = m === 'dark' || (m === 'system' && matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.classList.toggle('dark', d);
            })();
        </script>
        @php($ck = data_get($page, 'props.community.key'))
        {{-- Favicon awal per komunitas; setelah itu disinkronkan di
             resources/js/app.js setiap navigasi Inertia (blade tidak di-render
             ulang saat pindah komunitas lewat SPA). --}}
        <link
            id="favicon"
            rel="icon"
            type="image/png"
            href="{{ in_array($ck, ['fad', 'genre'], true) ? "/images/{$ck}.png" : '/favicon.png' }}"
        >
        {{-- PWA: manifest per komunitas (href disinkronkan di app.js saat pindah
             komunitas lewat SPA) + ikon Apple + warna bilah status. --}}
        <link id="manifest" rel="manifest" href="/manifest.webmanifest?community={{ in_array($ck, ['fad', 'genre'], true) ? $ck : 'public' }}">
        <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
        <meta name="theme-color" content="{{ ['fad' => '#0f766e', 'genre' => '#042948'][$ck] ?? '#241f3a' }}">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="default">
        <meta name="apple-mobile-web-app-title" content="Lafagen">
        <meta name="format-detection" content="telephone=no">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Bricolage+Grotesque:wght@600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @inertiaHead
    </head>
    <body class="min-h-screen bg-background font-sans antialiased">
        @inertia
    </body>
</html>

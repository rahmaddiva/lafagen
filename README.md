# Lafagen

Sistem pelaporan program kerja (proker) dua komunitas di Kabupaten Tanah Laut:
**FAD (Forum Anak Daerah)** dan **GENRE (Generasi Berencana)** — satu aplikasi,
dua tema/area terpisah, data antar komunitas terisolasi.

## Fitur

- Landing pemilihan komunitas dengan statistik tiap komunitas, memakai sistem
  visual **sticker kit** bersama: border ink tebal 3px, bayangan blok tanpa blur,
  sudut membulat 12–20px, chip pill, dan blok warna pekat (FAD teal, GENRE
  peach/navy). Halaman **login** serta **lupa/reset password** memakai gaya yang
  sama (panel identitas berwarna komunitas + panel form). Primitifnya satu sumber
  di blok `.sticker-kit` / kelas `.sk-*` pada `resources/css/app.css`.
- Navigasi responsif: sidebar ber-ikon di desktop, bottom bar dengan FAB tengah di
  ponsel (termasuk Kategori & Pengguna untuk admin).
- CRUD laporan proker: judul, kategori, tanggal mulai/selesai, lokasi, deskripsi,
  unggah banyak foto dokumentasi lewat dropzone seret-lepas (JPG/PNG/WEBP,
  maks 5 MB/foto, maks 10 foto).
- Filter laporan per bulan/tahun/kategori + pencarian dengan chip filter aktif,
  paginasi 15/halaman berupa tautan `<a>` sungguhan (bisa klik-tengah/Ctrl+klik).
- Dashboard: sapaan, 4 kartu statistik ber-ikon + tren vs bulan lalu, grafik batang
  per bulan, donut per kategori, panel aktivitas + streak, dan 5 laporan terbaru.
- Manajemen kategori dan pengguna (khusus admin komunitas).
- **Pengaturan akun sendiri** (`/{komunitas}/profile`, semua peran): ubah nama &
  email, serta ganti kata sandi sendiri dengan mengonfirmasi password saat ini.
- **Lupa password via email**: form `/{komunitas}/forgot-password` mengirim
  tautan reset (URL global `/reset-password/{token}`) ke email akun. Pesan
  sukses seragam untuk email tak terdaftar (anti-enumerasi); tautan hanya dikirim
  bila akun memang milik komunitas di URL. Output email lokal memakai
  `MAIL_MAILER=log` (lihat `storage/logs/laravel.log`).
- Export Excel mengikuti filter yang aktif di halaman laporan.
- Hak akses: `anggota` mengelola laporannya sendiri; `admin` mengelola seluruh
  laporan, kategori, dan pengguna dalam komunitasnya.

## Aplikasi di HP (PWA)

Aplikasi dapat dipasang ke layar utama HP (**Add to Home Screen**) sebagai PWA —
tanpa file `.apk`, tanpa Play Store. Setelah dipasang, aplikasi terbuka
`standalone` (tanpa bilah browser). **Bukan** APK native: APK (TWA/Bubblewrap)
menuntut domain HTTPS publik + `assetlinks.json` + Android SDK/JDK + signing —
tidak realistis di lingkungan lokal ini.

- **Manifest dinamis per komunitas** di `/manifest.webmanifest?community=fad|genre|public`
  (`ManifestController`): `id`/`start_url`/`scope` per komunitas (mis. `/fad/dashboard`,
  scope `/fad/`), ikon & `theme_color` sesuai komunitas, plus **`shortcuts`**
  (Dashboard / Tambah Laporan / Daftar Laporan; landing: Masuk FAD & GENRE).
- **Ikon** di `public/icons/` — 192 & 512 px, varian `any` (sudut membulat) dan
  `maskable` (safe zone ~80%), ditambah `apple-touch-icon` 180 px. Sumber: logo
  `public/images/{fad,genre}.png`; netral memakai monogram "L". Regenerate dengan
  `php scripts/gen-icons.php` (butuh ekstensi GD).
- **Service worker** `public/sw.js` — hanya aktif di build produksi
  (`import.meta.env.PROD`) dan secure context. Hanya meng-cache aset statis/build
  same-origin (GET); **tidak** meng-cache HTML/respons Inertia/XHR maupun
  non-GET, jadi tidak menyajikan halaman komunitas/terautentikasi yang salah.
  Navigasi = network-first, fallback ke `public/offline.html`.
- **iOS** mengabaikan ikon manifest → dipakai `<link rel="apple-touch-icon">` +
  `apple-mobile-web-app-capable`.
- `<head>` menambahkan `rel=manifest`, `theme-color`, meta Apple; `app.js`
  menyinkronkan `href` manifest saat berpindah komunitas lewat SPA.
- Apache diberi `AddType application/manifest+json .webmanifest` di
  `public/.htaccess`.
- **Uji nyata di HP butuh HTTPS** (mis. ngrok) atau `localhost`: membuka
  `http://<IP-LAN>:8000` **tidak** meregistrasi service worker/install prompt
  karena bukan secure context.

## Stack

Laravel 11 · PHP ≥ 8.2 (dikembangkan di 8.3) · Inertia.js v2 · Vue 3 · Vite ·
Tailwind CSS 3.4 + shadcn-vue · MySQL 8 (dev) / SQLite in-memory (test) ·
maatwebsite/excel 3.1 · PHPUnit.

## Setup

```bash
composer install
copy .env.example .env      # Windows
php artisan key:generate

mysql -u root -e "CREATE DATABASE IF NOT EXISTS lafagen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
# sesuaikan DB_DATABASE/DB_USERNAME/DB_PASSWORD di .env

php artisan migrate --seed
php artisan storage:link     # agar foto di storage/app/public bisa diakses
npm install
npm run dev                  # atau: npm run build
php artisan serve
```

### Kredensial seed

| Komunitas | Email | Password |
|---|---|---|
| FAD | `admin@lafagen.test` | `password` (atau `SEED_ADMIN_PASSWORD` di `.env`) |
| GENRE | `admin-genre@lafagen.test` | idem |

Seeder juga membuat 6 kategori default per komunitas dan 20 laporan demo
(12 FAD + 8 GENRE) agar dashboard langsung berisi grafik.

### Aset brand

Logo komunitas: `public/images/fad.png` dan `public/images/genre.png` — PNG 256×256
hasil normalisasi dari logo asli yang Anda serahkan. Ganti dua file itu dengan
versi baru — tidak ada perubahan kode yang diperlukan. Favicon tab mengikuti
komunitas aktif (logo FAD / logo GENRE; landing memakai lambang netral
`public/favicon.png`). Warna tema per komunitas diatur sebagai CSS variables di
`resources/css/app.css` (FAD teal; GENRE Oxford Blue `#042948` + Pale Peach
`#fde5a9`), sedangkan nama/logo di `config/communities.php`. File asli di
`public/logo_fad.jpg` dan `public/logo_genre.png` sudah tidak dipakai dan boleh
dihapus.

## Test

```bash
php artisan test          # 81 test: auth, lupa/reset password, profil, manifest/PWA, isolasi komunitas, laporan, dashboard, streak, kategori, pengguna, export
npm run build             # verifikasi build frontend
```

`phpunit.xml` memaksa `APP_ENV=testing` + SQLite in-memory lewat `force="true"`
**dan** blok `<server>`. Keduanya wajib: PHPUnit hanya menulis `<env>` ke
`putenv()`/`$_ENV`, sedangkan Laravel membaca `$_SERVER` lebih dulu, sehingga
tanpa mirror itu suite bisa ikut memakai MySQL pengembangan dan `RefreshDatabase`
akan menghapus isinya.

## Desain

Palet, tipografi, dan komponen mengikuti spec
`docs/superpowers/specs/2026-09-13-lafagen-ui-ux-design.md` (gaya "Energik
Sporty" untuk audiens anak & remaja). Warna tidak di-hardcode di komponen:
semua dibaca dari CSS variables (`--primary`, `--chart-1..5`, `--success`,
dst.) yang di-override per komunitas lewat atribut `data-community` pada
`<html>`. Ganti tema cukup di `resources/css/app.css`.

**Pengecualian:** halaman **Landing**, **Login**, serta **Lupa/Reset password**
memakai sistem visual **sticker kit** bersama, bukan "Energik Sporty" — jadi
bagian §7.1–7.2 spec di atas tidak lagi menggambarkan keduanya. Satu sumber
kebenaran ada di blok `.sticker-kit` (token `--sk-*`) serta kelas `.sk-*` /
`.lg-*` di `resources/css/app.css`; token itu dibuka di root `.sticker-kit` dan
mode gelap mengikuti kelas `dark` pada `<html>`. Warna panel komunitas memakai
teal FAD dan peach/navy GENRE dari logo, dengan varian untuk mode gelap —
sengaja tidak memakai token tema `public` karena tujuannya justru memamerkan
kedua warna komunitas. Ornamen ringan (sparkle SVG) di Landing/Login bersifat
dekoratif, `aria-hidden`, dan `pointer-events: none`.

**Satu gaya area aplikasi.** Halaman di dalam `CommunityLayout` (dashboard,
laporan, kategori, pengguna, pengaturan) memakai gaya shadcn-vue bawaan (sudut
membulat, bayangan halus) dengan warna dari token komunitas. Tidak ada lagi
sakelar gaya classic/brutal.

## Catatan operasional

- Foto laporan tersimpan di `storage/app/public/reports/{komunitas}/{id}/`.
  **Backup folder `storage/app/`** bersama database; `public/storage` hanya symlink.
- Password user dibuat/di-reset oleh admin komunitas. Pengguna juga dapat
  mengganti kata sandinya sendiri lewat **Pengaturan** (dengan konfirmasi password
  saat ini) dan memakai **Lupa password** di halaman login untuk meminta tautan
  reset via email. Tidak ada registrasi publik.
- **Kebijakan password** (ganti password sendiri, reset via email, serta
  pembuatan/ubah pengguna oleh admin): minimal 8
  karakter dengan **kombinasi huruf besar & kecil serta angka** (Laravel
  `Password::defaults()` di `AppServiceProvider`). Field password di halaman login
  punya tombol mata untuk menampilkan/menyembunyikan. Logout meminta **konfirmasi
  dialog** (desktop & mobile).
- Isolasi komunitas dijaga dua lapis: prefix URL `/fad` & `/genre` (middleware
  `EnsureCommunity`) dan kolom `community` pada setiap query data bisnis.

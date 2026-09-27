# Lafagen

Sistem pelaporan program kerja (proker) dua komunitas di Kabupaten Tanah Laut:
**FAD (Forum Anak Daerah)** dan **GENRE (Generasi Berencana)** — satu aplikasi,
dua tema/area terpisah, data antar komunitas terisolasi.

## Fitur

- Landing pemilihan komunitas dengan statistik tiap komunitas, bergaya
  **neobrutalist**: garis tebal, bayangan blok tanpa blur, sudut 0px, blok warna
  pekat (FAD teal, GENRE peach/navy), tipografi tebal huruf besar. Halaman login
  memakai gaya yang sama (panel identitas berwarna komunitas + panel form).
  Keduanya dihias ornamen geometris pipih (bintang, plus, cincin, coretan,
  setengah cakram, kisi titik) lewat `components/BrutShapes.vue`.
- **Dua gaya tampilan di area aplikasi** (dashboard, laporan, kategori,
  pengguna), dapat ditukar lewat tombol di dashboard: **Biasa** (gaya
  shadcn-vue: sudut membulat, bayangan halus) dan **Brutal** (neobrutalist:
  sudut 0px, garis 3px, bayangan blok). Pilihan disimpan di `localStorage`
  (`lafagen-style`) dan dipasang pada `<html class="brutal">` sebelum render
  pertama sehingga tidak ada kedipan. Gaya ini hanya mengubah **bentuk**;
  warna tetap dari token komunitas dan mode gelap tetap berlaku.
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
- Export Excel mengikuti filter yang aktif di halaman laporan.
- Hak akses: `anggota` mengelola laporannya sendiri; `admin` mengelola seluruh
  laporan, kategori, dan pengguna dalam komunitasnya.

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
php artisan test          # 53 test: auth, isolasi komunitas, laporan, dashboard, streak, kategori, pengguna, export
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

**Pengecualian:** halaman **Landing** dan **Login** memakai gaya neobrutalist
permanen, bukan "Energik Sporty" — jadi bagian §7.1–7.2 spec di atas tidak lagi
menggambarkan keduanya. Gayanya di-scope lokal (variabel `--brut-*`, kelas
`.brut*` di `resources/js/Pages/Landing.vue` dan `Auth/Login.vue`, sedangkan
primitif bersama `.brut`, `.brut-canvas`, `.brut-toggle`, dan `.brut-block--*`
ada di `resources/css/app.css`). Warna kartu komunitas memakai teal FAD dan
peach/navy GENRE dari logo, dengan varian untuk mode gelap. Keduanya sengaja
tidak memakai token tema `public` karena tujuannya justru memamerkan kedua
warna komunitas.

**Ornamen hiasan.** `components/BrutShapes.vue` menggambar bentuk geometris
pipih ala shapes.gallery (bintang, plus, cincin, coretan, setengah cakram, kisi
titik) sebagai SVG inline — tanpa pustaka, tanpa berkas aset, tanpa gradasi.
Prop `variant` memilih kerapatan (`landing` lebih ramai, `login` lebih tenang)
dan `community` memilih aksen warna lewat `--brut-garnish-accent` yang
didefinisikan bersama `.brut-block--*` di `app.css` (teal untuk FAD; navy di
mode terang dan peach di mode gelap untuk GENRE, supaya tetap terbaca di atas
kanvas masing-masing).

Ornamen dikurung dalam wadah `overflow-hidden` dan `aria-hidden` dengan
`pointer-events: none`. Bentuk yang duduk di sisi kiri/kanan memakai kelas
**literal** `hidden xl:block` — bukan kelas yang dirangkai dari variabel, karena
pemindai Tailwind hanya melihat string utuh dan aturan hasil rangkaian akan
dibuang tanpa error apa pun (kesalahan yang sama dengan `brut-block--*` di
bawah).

**Dua gaya area aplikasi.** Halaman di dalam `CommunityLayout` (dashboard,
laporan, kategori, pengguna) punya dua gaya yang dapat ditukar: `classic`
(bawaan) dan `brutal`. Sakelarnya `resources/js/composables/useStyle.js`
(disimpan di `localStorage` sebagai `lafagen-style`, dipasang sebagai kelas
`brutal` pada `<html>`), tombolnya `components/StyleToggle.vue` di hero
dashboard, dan aturannya blok `html.brutal .app-shell …` di akhir
`resources/css/app.css`.

Blok itu ditulis **di luar `@layer`** dengan selektor `html.brutal .app-shell …`:
CSS tak berlapis selalu menang atas CSS berlapis, jadi tidak perlu `!important`
meski utilitas Tailwind ada di layer `utilities`, dan selektornya yang lebih
spesifik (0,3,0) mengalahkan utility (0,1,0) tanpa bergantung urutan berkas.
Semua aturan di-scope ke `.app-shell` (akar `CommunityLayout`) sehingga Landing
dan Login — yang bergaya brutal permanen lewat kelas `.brut` sendiri — tidak
ikut terpengaruh. Yang diubah hanya bentuk (radius, lebar garis, bayangan);
warna tetap dari token komunitas dan mode gelap tetap bekerja.

## Catatan operasional

- Foto laporan tersimpan di `storage/app/public/reports/{komunitas}/{id}/`.
  **Backup folder `storage/app/`** bersama database; `public/storage` hanya symlink.
- Password user hanya bisa dibuat/di-reset oleh admin komunitas (tidak ada
  registrasi publik maupun reset via email).
- Isolasi komunitas dijaga dua lapis: prefix URL `/fad` & `/genre` (middleware
  `EnsureCommunity`) dan kolom `community` pada setiap query data bisnis.

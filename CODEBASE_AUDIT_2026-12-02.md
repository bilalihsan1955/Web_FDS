# Audit Codebase FDS Theme: Kemutakhiran, Clean Code & Arsitektur

**Tanggal:** 2 Desember 2026
**Cakupan:** `app/` (24 modul PHP + `functions.php`, 27.907 baris), `resources/views` (47 Blade, 10.952 baris), `resources/js` dan `resources/css`, serta konfigurasi build dan dependensi.
**Mode:** read-only. Tidak ada kode yang diubah. Berkas ini satu-satunya yang ditulis.
**Metode:**
- Graf kode (codebase-memory): 781 node, 1.715 edge, 0 siklus dependensi.
- Grep pola usang.
- Pengukuran panjang fungsi dengan tokenizer PHP.
- Pengecekan versi terpasang di `vendor/` dan `node_modules/` terhadap rilis resmi.

---

## Ringkasan

**Verdict: Request Changes (bertahap).**

**Yang sudah baik:**
- Kodenya tidak usang: tidak ditemukan fungsi WordPress atau PHP yang deprecated.
- Toolchain frontend (Vite 8, Tailwind 4.3, plugin Roots v2) sudah versi terbaru.
- Handler admin konsisten memakai cek kapabilitas dan nonce.

**Masalah utama ada di bentuk kodenya:**
- Logika bisnis dan query database tersebar di dalam Blade view.
- Ada dua file raksasa (`seo.php` 4.736 baris, `cpt-drones.php` 3.994 baris).
- Ada delapan halaman pengaturan admin yang ditulis manual, berbeda-beda, dan menyimpan sekitar 390 opsi terpisah.
- Logika pembersihan teks diduplikasi puluhan kali.
- Tidak ada lock file Composer, test, maupun lint.

Semua ini belum menimbulkan bug besar. Namun setiap fitur baru akan makin mahal dikerjakan dan makin berisiko merusak bagian lain.

| Area | Status | Catatan singkat |
|---|---|---|
| Toolchain frontend (Vite, Tailwind, plugin) | Mutakhir | Hanya Tailwind tertinggal satu patch (4.3.3 → 4.3.4) |
| Framework backend (Acorn/Laravel) | Tertinggal 1 major | Acorn 5.1.1, sedangkan rilis terbaru Acorn 6.2 (Laravel 13) |
| API WordPress/PHP usang | Bersih | Tidak ada `get_page_by_title`, `utf8_encode`, `strftime`, nullable implisit (PHP 8.4), dsb. |
| Keamanan handler admin | Baik | Semua render/handler admin mengecek `current_user_can` + nonce |
| Pemisahan tanggung jawab (SoC) | Lemah | Query DB dan logika ada di Blade; HTML admin ada di PHP |
| Duplikasi | Tinggi | 36 kemunculan pola decode, 6 fungsi pembersih teks, 148 guard `function_exists` |
| Performa | Cukup | Aman untuk 9 drone; ada beberapa titik yang dihitung ulang tiap request |
| Tooling kualitas (test, lint, CI) | Tidak ada | Tidak ada PHPStan/Pint config/ESLint/test |
| Reproducibility build | Berisiko | `composer.lock` tidak ada + `minimum-stability: dev` |
| Dokumen proyek vs kode | Sedikit melenceng | Jumlah modul berbeda; `PRD.md` vs `prd.md` |

---

## 1. Kemutakhiran Stack vs Rilis Resmi

| Komponen | Terpasang | Terbaru (per Des 2026) | Status |
|---|---|---|---|
| `roots/acorn` | 5.1.1 (Laravel 12.66) | 6.2.0 (Laravel 13, PHP ≥ 8.3) | Tertinggal 1 major |
| Basis Sage | 11.1.0 (`style.css`) | 11.2.1 | Tertinggal minor |
| `vite` | 8.2.1 | 8.x | Mutakhir |
| `@roots/vite-plugin` | 2.2.0 | 2.x (wajib untuk Vite 8) | Mutakhir |
| `laravel-vite-plugin` | 3.2.0 | 3.x | Mutakhir |
| `tailwindcss` / `@tailwindcss/vite` | 4.3.3 | 4.3.4 | Patch |
| `lenis` | 1.3.27 | 1.3.x | Mutakhir |
| `aos` | 2.3.4 | 2.3.4 (rilis terakhir 2018, tidak dirawat) | Usang, dan hanya CSS-nya yang dipakai |
| PHP (lokal) | 8.3.33 | WP merekomendasikan 8.3 | Sesuai |
| WordPress | header tema `Requires at least: 6.6` | 7.1 (min PHP 7.4) | Kompatibel |

Catatan:
- `vite.config.js` sudah mengikuti pola Vite 8 dari Roots: opsi `assets` di `laravel-vite-plugin`, dan `@roots/vite-plugin` v2.
- **Acorn 6** memiliki breaking change. Prefix cache dan separator cookie sesi berubah dari `_` menjadi `-`, sehingga cache lama hangus dan semua sesi logout. Upgrade wajib memakai `composer update -W`. Pastikan dulu PHP di hosting Hostinger minimal 8.3.
- Tidak ditemukan pemakaian API yang deprecated di WordPress 7.x atau PHP 8.3/8.4. Satu-satunya parameter nullable sudah memakai `?object` secara eksplisit.

---

## 2. Temuan Prioritas Tinggi

| # | Area | Lokasi | Masalah | Dampak |
|---|---|---|---|---|
| H1 | Reproducibility | `composer.json:56`, tidak ada `composer.lock` | `minimum-stability: dev` tanpa lock file. `composer install` di mesin lain bisa menarik versi Acorn/Illuminate yang berbeda. `vendor/` di ZIP hanya berasal dari mesin lokal. | Build backend tidak bisa direproduksi. Upgrade bisa terjadi diam-diam. |
| H2 | Logika di view | `front-page.blade.php` (2.030 baris, 28 blok `@php`, 11 pemanggilan query/opsi), `layouts/app.blade.php` (1.430 baris, 22 `@php`, query semua drone untuk mega menu di `:239`), `page-tentang-kami` (11 `@php`), `single-drone` (10 `@php`) | Query `get_posts`, `get_option`, dan transformasi data dilakukan di dalam template. View Composer bawaan Sage (`app/View/Composers`) masih berisi boilerplate. `siteName` di `App.php` tidak dipakai di view mana pun. | Bertentangan dengan pola resmi Sage (data disiapkan di Composer, view hanya menampilkan). Logika sulit dites dan dipakai ulang. Perubahan tampilan berisiko merusak data. |
| H3 | God file | `app/seo.php` (4.736 baris), `app/cpt-drones.php` (3.994), `produk-content-settings.php` (2.356), `layanan-data-sectors.php` (2.080) | Satu file mencampur banyak tanggung jawab. `seo.php` sekaligus memegang meta, JSON-LD, integrasi Rank Math, robots, sitemap, `/llms.txt`, dan purge cache. 43 fungsi lebih dari 100 baris; terpanjang: `fds_render_schema_jsonld` 554, `fds_build_llms_txt_content` 590, `fds_get_drone_detail_data` 472. | Konflik perubahan dan efek samping sulit dilacak. Developer baru butuh waktu lama untuk paham. |
| H4 | Admin settings | `homepage-content-settings.php:440` (render 1.523 baris), `theme-settings.php:521` (1.252), `produk-content-settings.php:1326` (1.028), `about-content-settings.php:325` (953), `layanan-admin.php:981` (935), `footer-settings.php:242` (635), plus `hero-slider`, `brochure` | Delapan halaman admin dibangun manual dengan pola berbeda-beda. Totalnya sekitar 7.400 baris HTML di dalam PHP (±27% dari `app/`). POST diproses di dalam callback render, tanpa pola Post/Redirect/Get dan tanpa Settings API. | Menambah satu field berarti menyentuh 3–4 tempat (default, sanitize, save, render). Refresh halaman bisa mengirim ulang form. |
| H5 | Model penyimpanan | 391 key `get_option('fds_…')` berbeda (contoh `fds_keunggulan_card7_chips`, `fds_footer_email`), berdampingan dengan opsi array berversi (`fds_produk_catalog_content_v1`) | Ada dua pola penyimpanan sekaligus: satu opsi per field (pola lama) dan satu array per halaman (pola baru). Dari 269 `update_option`, hanya 41 yang menyetel autoload secara eksplisit. | Tabel `wp_options` dan `alloptions` membengkak. Migrasi dan backup konten jadi rumit. Rawan key yatim. |
| H6 | Duplikasi pembersih teks | 6 fungsi: `fds_clean_string` (`helpers.php:162`), `fds_deep_decode`, `fds_decode_text` (`seo.php:42`), `fds_produk_clean_text` (`produk-content-settings.php:40`), `fds_admin_unslash_text` (`layanan-admin.php:98`), `fds_clean_rm_output`. Ditambah 36 kemunculan pola `html_entity_decode(wp_specialchars_decode(…))`, sebagian besar berupa fallback inline `function_exists('fds_clean_string') ? … : …` di app dan komponen Blade. | Aturan decode/escape (Rule 16 AGENTS.md) didefinisikan berkali-kali dengan variasi kecil. | Satu perbaikan harus diulang di puluhan tempat. Muncul inkonsistensi (misalnya `&amp;` hanya bocor di sebagian halaman). |

## 3. Temuan Prioritas Sedang

| # | Area | Lokasi | Masalah | Saran |
|---|---|---|---|---|
| M1 | Namespace campur | `helpers.php` global; 23 file lain `namespace App` | Pemanggilan `\fds_clean_string` dan `\App\fds_*` bercampur. Ada 148 guard `function_exists` karena urutan load di `functions.php:55` tidak pasti. | Satu namespace. Helper dimuat lewat `autoload.files` Composer atau kelas statis, lalu hapus guard. |
| M2 | Memo hasil SEO | `seo.php:478` `fds_get_seo_data()` | Tidak ada memo per request, padahal dipanggil dari 5 tempat: `seo.php:798`, `:1077` (JSON-LD), `:2275` (breadcrumb Rank Math), `:2675`, dan komponen `breadcrumbs`. | Tambahkan `static $memo` seperti di `fds_get_drone_detail_data` (`cpt-drones.php:3355`). |
| M3 | Query tak berbatas | 21× `posts_per_page => -1`, termasuk 6 di Blade (mega menu, beranda, kontak, bandingkan, kategori) | Aman untuk 9 drone, tetapi mega menu meng-query semua drone di setiap halaman tanpa cache fragmen. | Satu repository drone dengan memo/transient yang dipurge di `save_post_drone` (mekanisme purge katalog sudah ada). |
| M4 | Konten di dalam kode | `fds_get_default_layanan_sectors` (2.008 baris), `fds_get_default_layanan_categories` (693), `fds_get_default_drone_catalog` (269) | Copy panjang disimpan sebagai array PHP. | Pindahkan ke `resources/data/*.json` (atau `.php` yang hanya me-return array) yang dimuat lazy. Logika tetap di PHP. |
| M5 | Migrasi permanen | `migrations-2026.php:611` (834 baris), `auto-setup.php:205` | Kode sekali-jalan dimuat dan dicek di hook `init` pada setiap request, selamanya. | Satu runner berbasis versi skema (`fds_schema_version`) di `admin_init`. Arsipkan migrasi yang sudah selesai. |
| M6 | Tanpa quality gate | Tidak ada `phpstan.neon`, `pint.json`, ESLint, `tests/`, maupun CI; Pint ada di `require-dev` tetapi tidak dikonfigurasi | Regresi hanya ketahuan lewat cek manual. | PHPStan level 5 + `szepeviktor/phpstan-wordpress`, Pint preset `per`, dan beberapa test Pest untuk resolver inti (drone detail, SEO data, sanitasi lead). |
| M7 | JS & CSS inline | 16 blok `<script>` dan 6 `<style>` di view (front-page 6+3, page-kontak 2) | Kode tidak ikut bundling, minify, maupun lint. Duplikat dengan `app.js` (contoh `cleanText` di `page-bandingkan:1188`, `decodeHtmlEntities` di `page-tentang-kami:621`). | Pindahkan ke modul di `resources/js/` dan teruskan data lewat `wp_json_encode` atau `data-*`. |

## 4. Temuan Prioritas Rendah (Kebersihan)

| # | Lokasi | Masalah | Saran |
|---|---|---|---|
| L1 | `tailwind.config.js` | Config gaya Tailwind v3. Tailwind v4 tidak membacanya tanpa `@config`; warna sebenarnya didefinisikan di `@theme` pada `app.css`. Skalanya juga menyesatkan: `500 = #0f808a`, padahal token proyek `teal-700 = #0f808a`. | Hapus. |
| L2 | `package.json` → `aos` | Hanya `aos/dist/aos.css` (26 KB mentah) yang diimpor di `app.js:1`; JS-nya sudah diganti observer buatan sendiri. Library ini tidak dirawat sejak 2018. | Salin hanya keyframe/selector `[data-aos]` yang dipakai ke `app.css`, lalu hapus dependensinya. |
| L3 | `clear-cache.php` (tracked) | Skrip dev dengan path Linux hardcoded dan `system("rm -rf …")`. Saat ini tidak ada di tema aktif. | Hapus dari repo atau pindahkan ke `scratch/`. |
| L4 | `public/build/assets/app-PTugdkvS.css` | **Koreksi:** bukan aset yatim. Ini chunk CSS dari `aos/dist/aos.css` milik entry `app.js` (tercatat di `manifest.json` → `css`). | Akan hilang dengan sendirinya saat L2 dikerjakan. |
| L5 | `style.css` | Masih tertulis "Sage Starter Theme", Author Roots, Version 11.1.0, text domain `sage` (20 pemanggilan `__('…', 'sage')`). | Ganti ke identitas tema FDS dan versi rilis (v2.6.2); text domain `fds`. |
| L6 | `CONTOH.svg`, `Frame 3716.svg` di root | Aset lepas tanpa referensi. | Hapus atau pindahkan ke `resources/images`. |
| L7 | `app/Providers/ThemeServiceProvider.php`, `View/Composers/App.php` | Boilerplate kosong / tidak dipakai. | Isi saat refactor H2, atau hapus. |
| L8 | Dokumen | AGENTS.md menyebut "21 app/ modules". Faktanya `functions.php` memuat 22, ditambah 2 file data yang di-`require` oleh `layanan-settings.php` (total 24, sesuai PROJECT_MEMORY). AGENTS merujuk `PRD.md` sementara berkasnya `prd.md`, sehingga tautan rusak di filesystem case-sensitive (Linux hosting, GitHub). | Samakan angka dan nama berkas. |

## 5. Yang Sudah Baik

- **Bebas API usang.** Tidak ada fungsi deprecated WordPress maupun PHP. Typed parameter dan return type dipakai di sebagian besar fungsi baru.
- **Keamanan konsisten.** Semua render/handler admin diawali `current_user_can('manage_options')` + `check_admin_referer`/`wp_verify_nonce`. Penyimpanan meta drone mengecek nonce, `DOING_AUTOSAVE`, dan `edit_post` (`cpt-drones.php:1326-1334`). Lead diproteksi nonce, honeypot, dan Turnstile. `.htaccess` memblokir sumber, dokumen, dan direktori dev.
- **Tidak ada dependensi melingkar.** Graf panggilan menunjukkan 0 siklus. Lapisan inti jelas: `helpers` → `cpt-drones` → `seo`.
- **Single source of truth untuk data drone.** `fds_get_drone_detail_data` dan `fds_get_drone_hero_media` dipakai oleh kartu, halaman bandingkan, detail, dan schema, lengkap dengan memo dan generasi cache.
- **Prinsip non-destruktif** (Rule 10) diterapkan: seeder dijaga flag, migrasi idempoten, dan override admin tidak menimpa konten.
- **Toolchain frontend modern.** Vite 8 (Rolldown), Tailwind v4 dengan `@theme`, font self-host, URL aset relatif, observer reveal tanpa reflow, dan Lenis yang menghormati `prefers-reduced-motion`.

---

## 6. ADR-001: Arah Arsitektur Tema FDS

**Status:** Proposed  **Tanggal:** 2026-12-02  **Pemutus:** pemilik proyek / tim web FDS

### Konteks
Tema tumbuh dari starter Sage menjadi aplikasi company profile dengan CPT, 8 panel admin, SEO engine, funnel lead, dan GEO (`/llms.txt`). Semua logika ditulis sebagai fungsi prosedural di 22 file yang dimuat `functions.php`, sementara struktur yang disediakan Sage/Acorn (Service Provider, View Composer, Blade Component class) hampir tidak dipakai. Kendala yang berlaku:
- tidak boleh merusak konten DB (Rule 10);
- deploy dilakukan manual lewat ZIP;
- tim kecil.

### Opsi

**A. Pertahankan prosedural, hanya rapikan** (pecah file, satukan helper, tambah memo)

| Dimensi | Penilaian |
|---|---|
| Kompleksitas | Rendah |
| Risiko regresi | Rendah |
| Skalabilitas | Terbatas: masalah H2, H4, H5 tetap ada |
| Kecocokan tim | Tinggi |

**B. Refactor bertahap ke pola Sage/Acorn** (direkomendasikan)
- `app/Services/` (DroneRepository, SeoGraph, LayananRepository, ContentSanitizer)
- `app/View/Composers/` untuk data per template
- `app/Admin/` dengan satu *settings registry* berbasis skema (field → default → sanitize → render) yang menyimpan satu opsi array per halaman

| Dimensi | Penilaian |
|---|---|
| Kompleksitas | Sedang |
| Risiko regresi | Sedang: dimitigasi dengan pengerjaan per halaman dan test snapshot HTML |
| Skalabilitas | Tinggi: field, halaman, atau drone baru cukup diubah di satu tempat |
| Kecocokan tim | Sedang: perlu sedikit pemahaman OOP/Laravel |

**C. Pindah ke plugin + ACF Pro/Carbon Fields untuk konten, tema hanya presentasi**

| Dimensi | Penilaian |
|---|---|
| Kompleksitas | Tinggi |
| Biaya | Lisensi ACF Pro + migrasi data |
| Skalabilitas | Tinggi |
| Risiko | Tinggi: migrasi ratusan opsi; ketergantungan pihak ketiga |

### Trade-off
- **Opsi A** paling murah, tetapi biaya per fitur tetap tinggi karena akar masalahnya (logika di view, delapan panel admin manual) tidak disentuh.
- **Opsi C** paling "bersih", tetapi memaksa migrasi data besar sekaligus. Ini bertentangan dengan prinsip non-destruktif dan deploy ZIP manual.
- **Opsi B** bisa dikerjakan satu halaman per rilis. Setiap langkah tetap kompatibel ke belakang karena opsi lama dibaca sebagai fallback saat migrasi ke opsi array.

### Konsekuensi (jika B)
- **Lebih mudah:**
  - menambah field admin, model drone, atau sektor layanan;
  - menguji resolver;
  - review perubahan karena file lebih kecil;
  - upgrade Acorn.
- **Lebih sulit (sementara):** dua pola hidup berdampingan selama masa transisi, sehingga perlu disiplin untuk tidak menambah opsi skalar baru.
- **Perlu ditinjau ulang:** apakah konten copy panjang (M4) layak dipindah ke editor blok atau CPT setelah registry admin selesai.

### Rencana Aksi Bertahap

**Fase 0: Fondasi** (selesai 2 Des 2026)
1. [x] `composer.lock` dibuat, `minimum-stability` diubah ke `stable` (H1). Vendor ternyata memuat 5 paket dengan celah keamanan (CVE). Semuanya dinaikkan ke versi patch yang aman (symfony/http-foundation, http-kernel, mime, routing 7.4.x; league/flysystem 3.36), dan `composer audit` kini bersih. Acorn dan Illuminate tetap di versi yang sama.
2. [x] `pint.json` (preset PER), `phpstan.neon` (level 5 + stub WordPress), dan `eslint.config.js` (ESLint 10) ditambahkan (M6):
   - **PHPStan:** 20 temuan ringan masuk baseline. 20 lainnya langsung diperbaiki: 18 parameter `autoload` lama `'no'` → `false`, dan 2 nilai `int` yang dikirim ke `esc_attr`.
   - **ESLint:** 10 temuan di `app.js` diperbaiki (`catch {}` tanpa variabel, dengan komentar alasan).
   - **Pint:** baru dipasang sebagai pemeriksa (`composer lint`). Format massal sengaja belum dijalankan agar diff refactor tetap mudah dibaca.
3. [x] Pembersihan L1, L3–L6, dan L8:
   - `tailwind.config.js` dan `clear-cache.php` dihapus. (L4 batal: `app-PTugdkvS.css` ternyata chunk CSS AOS yang masih dipakai.)
   - SVG referensi desain dipindah ke `docs/design-reference/`.
   - Header `style.css` diperbarui menjadi "Full Drone Solutions" v2.6.3, text domain `fds`.
   - `.htaccess` kini juga memblokir `scripts/`, `docs/`, `pint.json`, dan `eslint.config.js`.
   - **Ditunda:** L2 (hapus `aos`). Animasi reveal masih bergantung pada selector delay/durasi di CSS AOS, jadi perlu uji visual saat situs lokal hidup.

**Fase 1: Quick wins performa & DRY** (selesai 2 Des 2026)
4. [x] Logika pembersih teks disatukan (H6, M1). Implementasinya berbeda dari usulan semula, karena intinya ternyata sudah tunggal: `fds_clean_string`, ditambah turunan yang memang berbeda tujuan (`fds_decode_text` untuk SEO plain-text, `fds_produk_clean_text` untuk KSES). Masalah sebenarnya ada pada 120 *guard* `function_exists()` dan cabang cadangan yang tidak pernah jalan, karena `helpers.php` selalu dimuat lebih dulu.
   - Semua guard dan cabang itu dihapus dari 45 file.
   - 10 blok kode mati setelah `return`/`continue` ikut dibuang.
   - Closure `$decode_deep` diganti panggilan langsung.
   - Kelas `App\Support\Text` ditunda ke Fase 3 agar tidak ada dua gaya sekaligus.
5. [x] `fds_get_seo_data()` kini dimemo per request (M2). Logika lamanya dipindah ke `fds_build_seo_data()`.
6. [x] Helper baru `fds_get_published_drones()` dengan memo per request yang ikut reset saat drone disimpan (M3). Helper ini menggantikan 7 query identik "semua drone publish + sort": mega menu, beranda, bandingkan, kontak, schema katalog, `/llms.txt`, dan sitemap HTML. Hasil urutannya identik karena `fds_sort_drone_posts()` memakai urutan total (tie-break slug).

**Fase 2: Pisahkan logika dari view** (3–5 hari, satu template per PR)
7. [~] View Composer untuk `layouts.app` dan `front-page` selesai (v2.7.0, lihat §7.5). `single-drone`, `page-tentang-kami`, dan view lain menyusul (H2).
8. [~] Script navbar, carousel Solusi/Newsroom, dan filter produk sudah jadi modul (v2.7.0). Script hero, formulir kontak, dan halaman lain menyusul (M7).

**Fase 3: Registry admin & pemecahan god file** (1–2 minggu, satu halaman admin per rilis)
9. [ ] Settings registry berbasis skema + Post/Redirect/Get. Migrasikan halaman mulai dari yang paling kecil (Hero Slider → Footer → … → Beranda). Opsi lama tetap dibaca sebagai fallback, dan baru dihapus setelah verifikasi (H4, H5).
10. [ ] Pecah `seo.php` menjadi `Seo/Meta`, `Seo/JsonLd`, `Seo/RankMath`, `Seo/Llms`, `Seo/Sitemap`. Pecah `cpt-drones.php` menjadi `Drone/PostType`, `Drone/Metabox`, `Drone/Repository`, `Drone/Guide` (H3).
11. [ ] Pindahkan copy default layanan dan drone ke `resources/data/` (M4). Ubah migrasi menjadi runner berbasis versi skema (M5).

**Fase 4: Upgrade framework** (½ hari + uji)
12. [ ] Pastikan PHP hosting ≥ 8.3, lalu `composer require roots/acorn:^6.0 -W`, uji login, cache, dan view. Naikkan basis Sage ke 11.2.x dan Tailwind ke 4.3.4.

---

## 7. Pemisahan Tampilan (UI) vs Logika Data, Organisasi File & Ukuran File

Bagian ini menjawab tiga pertanyaan:
1. Apakah kode tampilan sudah terpisah dari logika pemrosesan data?
2. Apakah file sudah tertata?
3. Apakah setiap file cukup pendek?

Angka diukur dari kode setelah Fase 0–1.

### 7.1 Kondisi Saat Ini

| Indikator | Nilai | Target |
|---|---|---|
| Baris PHP di dalam blok `@php` pada Blade | 2.503 dari 10.888 baris view (23%) | < 5%, hanya alias variabel kecil |
| Pemanggilan data (`get_posts`, `get_option`, `get_post_meta`, `fds_get_*`, …) langsung dari view | 137 | 0, semua lewat View Composer |
| JS/CSS inline di view | ±2.000 baris di 11 view | 0, semua di `resources/js` & `resources/css` |
| HTML di dalam file PHP (`?>…<?php`, `echo '<…'`) | ±4.800 baris (17% dari `app/`), terutama 8 halaman admin | 0, HTML admin pindah ke view Blade admin |
| File PHP > 400 baris | 15 dari 29 | 0 |
| View Blade > 300 baris / komponen > 150 baris | 9 view + 2 komponen | 0 |
| File terpanjang | `seo.php` 4.702, `cpt-drones.php` 3.967, `front-page.blade.php` 2.019 | ≤ 400 / ≤ 300 |

**View dengan logika terberat** (baris dalam `@php` / pemanggilan data):
- `front-page.blade.php`: 403 / 25
- `layouts/app.blade.php`: 357 / 32 (mega menu, footer, brand, kontak)
- `page-bandingkan.blade.php`: 256 baris logika + 651 baris JS inline
- `template-produk.blade.php`: 60% isinya `@php`
- `single.blade.php`: 48%
- `taxonomy-kategori_drone.blade.php`: 48%

**File PHP yang mencampur UI dan logika:**
- `layanan-admin.php` (39% HTML)
- `homepage-content-settings.php` (36%)
- `about-content-settings.php` (38%)
- `footer-settings.php` (40%)
- `theme-settings.php` (34%)
- `produk-content-settings.php` (28%)
- `hero-slider.php` (47%)
- `cpt-mitra.php` (43%)

Di file-file ini, satu fungsi sekaligus membaca opsi, memproses POST, menyanitasi, dan mencetak HTML form.

**Organisasi:**
- Semua modul ada rata di `app/*.php` dan dimuat lewat daftar manual di `functions.php`. Tidak ada pengelompokan berdasarkan domain (drone, layanan, SEO, lead, admin).
- `resources/views/sections/` hanya berisi 2 file kecil. Bagian beranda, mega menu, dan footer tidak dipecah menjadi partial.

### 7.2 Standar yang Diusulkan (Wajib untuk Kode Baru)

1. **View hanya menampilkan.** Blade menerima variabel siap pakai dari View Composer (`app/View/Composers/*`) atau props komponen.
   - Dilarang: `get_posts`, `WP_Query`, `get_option`, `get_post_meta`, atau transformasi data di view.
   - `@php` hanya boleh untuk alias atau format kecil, maksimal ±10 baris.
2. **Logika tidak mencetak HTML.** Fungsi atau kelas di `app/` mengembalikan data (array/objek). HTML admin dirender lewat view Blade `resources/views/admin/*`.
3. **Satu file, satu tanggung jawab.** Pengelompokan per domain:
   - `app/Drone`, `app/Layanan`, `app/Seo`, `app/Lead`
   - `app/Admin`, `app/Support`, `app/View`
4. **Batas baris** (diperiksa otomatis oleh `npm run check:size`):

   | Jenis | Batas |
   |---|---|
   | PHP di `app/` | 400 baris |
   | View Blade | 300 baris |
   | Komponen Blade | 150 baris |
   | JS | 400 baris |
   | CSS | 600 baris |
   | `functions.php` | 150 baris |

   - Fungsi idealnya ≤ 50 baris.
   - File data/konten statis dipecah per entitas (satu sektor = satu file).
5. **Tanpa JS/CSS inline.** Script halaman menjadi modul di `resources/js/modules/`. Data PHP diteruskan lewat atribut `data-*` atau satu `wp_json_encode`.

### 7.3 Struktur Target

```
app/
├── Providers/ThemeServiceProvider.php   # mendaftarkan modul (menggantikan daftar manual di functions.php)
├── Support/                             # helper murni: Text (clean/scrub/decode), Image, Arr
├── Drone/                               # PostType, Metabox, Repository (published, detail, hero), Guide/Faq
├── Layanan/                             # Repository, Context; data/{sektor}.php, data/{kategori}.php
├── Seo/                                 # MetaData, JsonLd/{Organization,ItemPage,Breadcrumb,Faq}, RankMath, Llms, Sitemap
├── Lead/                                # InquiryHandler, BrochureHandler, Tracking (GA4/GTM/Site Kit)
├── Admin/                               # SettingsRegistry (skema field) + Pages/{Beranda,Navbar,Katalog,...}.php
├── View/Composers/                      # Navigation, Footer, FrontPage, SingleDrone, Katalog, Kontak, ...
└── Migrations/                          # Runner + migrasi bertanggal
resources/views/
├── layouts/app.blade.php                # ≤ 150 baris: <head>, @include header & footer
├── partials/header/{navbar,mega-menu}.blade.php, partials/footer/*.blade.php
├── sections/home/{hero,mitra,solusi,bento,produk,layanan,newsroom,kontak}.blade.php
├── admin/*.blade.php                    # form admin yang sebelumnya di-echo dari PHP
└── components/*
resources/js/modules/{reveal,lenis,lead-form,compare,brochure,gallery}.js
resources/css/{app.css, base/*.css, components/*.css}
```

### 7.4 Status & Urutan Pengerjaan

- **Sudah dipasang:**
  - Pemeriksa ukuran file ([`scripts/check-file-size.mjs`](scripts/check-file-size.mjs)) dengan baseline [`scripts/file-size-baseline.json`](scripts/file-size-baseline.json). Saat ini 28 file tercatat sebagai utang ukuran.
  - Aturannya *ratchet*: file baru wajib di bawah batas, file lama tidak boleh bertambah panjang, dan baseline turun setiap kali file dipecah.
- **Urutan pemecahan:** paling sering diubah dan paling berisiko dulu, satu langkah per rilis, masing-masing diverifikasi dengan snapshot HTML sebelum/sesudah.
  1. `layouts/app.blade.php`: Composer Navigation dan Footer, partial navbar, mega menu, footer, serta JS ke modul.
  2. `front-page.blade.php`: Composer FrontPage dan 8 partial `sections/home/*`.
  3. `seo.php` dan `cpt-drones.php`: dipecah per tanggung jawab sesuai §7.3. Fungsi publik `fds_*` dipertahankan sebagai pembungkus supaya view lama tetap jalan.
  4. Delapan halaman admin dipindah ke `Admin/SettingsRegistry` dengan view `resources/views/admin/*`.
  5. Sisa view lebih dari 300 baris (bandingkan, tentang-kami, single-drone, kontak, produk, kategori).
- **Prasyarat:** situs lokal (`fds.local`) harus hidup untuk snapshot HTML. Saat audit ini ditulis, server lokal mati (HTTP 000).

---

### 7.5 Hasil Fase 2 (v2.7.0, 2 Des 2026)

**Hasil utama:**

| Ukuran | Sebelum | Sesudah |
|---|---|---|
| `layouts/app.blade.php` | 1.407 baris, 22 blok `@php` | 57 baris, 0 `@php` |
| `front-page.blade.php` | 2.019 baris, 28 blok `@php` | 25 baris |
| Logika data | di view | `View/Composers/*`, `Drone/MegaMenu`, `Drone/HomepageLineup`, `Layanan/Context` |
| JS inline navbar per halaman | ±190 baris | 0 (modul `navigation.js`) |
| File di atas batas ukuran | 28 | 26 |

**Cara pengecekan (situs lokal `fds.local`):**
- **HTML:** 27 halaman dibandingkan dengan snapshot versi lama (v2.6.2). Semuanya identik, kecuali script inline yang sengaja dipindah ke modul. Meta, JSON-LD, dan breadcrumb ikut identik.
- **Fungsi di browser:**
  - mega menu: klik, hover, Escape;
  - menu seluler dan accordion;
  - carousel Solusi & Newsroom;
  - filter produk;
  - hero slider;
  - menu aktif Layanan;
  - console tanpa error JS.
- **Performa (A/B bergantian, 25 sampel per halaman):**

  | Halaman | Render server lama | Render server baru |
  |---|---|---|
  | Beranda | 94,1 ms | 94,7 ms |
  | Detail drone | 59,5 ms | 59,0 ms |
  | Layanan sektor | 32,1 ms | 31,6 ms |

  - Query DB 183 → 182; memori sedikit turun.
  - LCP di browser setara atau lebih baik; CLS 0.
  - HTML per halaman 8–13 KB lebih kecil.

**Pelajaran:**
- `@include` Blade runtime ternyata menambah ±1,5 ms per partial per request (±20 ms di beranda). Karena itu dibuat directive `@inline` (`App\View\InlinePartials`) yang menyisipkan partial saat kompilasi, dengan rekompilasi otomatis saat partial berubah.
- Cache transient untuk daftar produk beranda sempat dicoba lalu dicabut. Detail drone tetap dihitung oleh JSON-LD di request yang sama, jadi cache itu hanya memindahkan biaya.

**Temuan lama (belum diubah):**
- Tautan footer **Ketentuan Layanan** default menuju `/disclaimer/`, dan halaman itu **404**. Perlu dibuat halamannya atau diisi URL lain di **Kontak & Sosmed**.

**Sisa pekerjaan (urutan berikutnya):**
1. `seo.php` (4.702 baris) dan `cpt-drones.php` (3.967 baris) dipecah per tanggung jawab.
2. Delapan halaman admin dipindah ke registry + view `resources/views/admin/*`.
3. `page-bandingkan` (1.261 baris, JS 650 baris) dan `page-tentang-kami` (1.012 baris).
4. Script hero & formulir kontak dijadikan modul, lalu hapus `aos` (perlu uji visual animasi).
5. `app.css` (1.768 baris) dipecah ke `base/` & `components/`.

---

## Sumber Versi
- [Acorn v6 Released (roots.io)](https://roots.io/acorn-v6-released/)
- [Acorn v6.2.0 released (Roots Discourse)](https://discourse.roots.io/t/acorn-v6-2-0-released/30365)
- [Upgrading Acorn (roots.io docs)](https://roots.io/acorn/docs/upgrading-acorn/)
- [sage v11.2.1 released (Roots Discourse)](https://discourse.roots.io/t/sage-v11-2-1-released/30328.md)
- [Roots Vite Plugin Adds Vite v8 Support](https://roots.io/roots-vite-plugin-adds-vite-v8-support/)
- [Tailwind CSS releases (GitHub)](https://github.com/tailwindlabs/tailwindcss/releases)
- [Tailwind release notes (Releasebot)](https://releasebot.io/updates/tailwind)
- [WordPress 7.1 Server Compatibility](https://make.wordpress.org/hosting/handbook/compatibility/version/7-1/)
- [PHP support clarification, spring 2026](https://make.wordpress.org/core/2026/05/22/php-support-clarification-2026/)

# Ringkasan Ekspor Desain Stitch — Universitas Pendidikan

- **Proyek Stitch:** Universitas Pendidikan
- **Project ID:** `4976945144686691473`
- **Tipe Proyek:** `DESIGN_V2` (`PRIVATE`)
- **Tautan Kanvas:** https://stitch.google.com/projects/4976945144686691473
- **ID Percakapan Stitch:** `12288691087555479723`
- **Waktu Pembaruan Terakhir Proyek (UTC):** `2026-12-26T05:59:38.748577Z`
- **Jumlah File Sumber Stitch:** 16 file (12 file teks/HTML/JS/MD + 4 aset gambar JPEG)
- **Thread Komentar Kanvas:** 0 (aktif maupun selesai)
- **Keamanan Kredensial:** Tidak ada API key, token, header autentikasi, maupun *signed download URL* yang disalin ke file mana pun di folder `design/`.

---

## 1. Daftar File yang Diekspor

### A. Spesifikasi & Token Desain (2 file)

| Path (relatif terhadap `design/`) | Tipe / MIME | Ukuran (byte) | Node Canvas Stitch | Keterangan |
| --- | --- | ---: | --- | --- |
| `DESIGN.md` | `text/markdown` | 6.503 | `node_12957131982511109412` | Spesifikasi desain lengkap (*Editorial Arsip Akademik Modern*), palet warna, tipografi, spacing, shape, motion, strategi konten, daftar komponen |
| `tailwind.config.js` | `text/javascript` | 3.266 | — | Konfigurasi token Tailwind (`colors`, `borderRadius`, `spacing`, `fontFamily`, `fontSize`, `transition*`) |

### B. Komponen Kanonikal / Sticker Sheets (5 file)

| Path (relatif terhadap `design/`) | Tipe / MIME | Ukuran (byte) | Baris | Penanda `<!-- COMPONENT: ... -->` |
| --- | --- | ---: | ---: | --- |
| `components/badge.html` | `text/html` | 2.723 | 55 | `badge-draft`, `badge-success` |
| `components/button.html` | `text/html` | 7.609 | 141 | `button-icon`, `button-icon-danger`, `button-primary`, `button-secondary`, `button-tertiary`, `button-with-icon` |
| `components/card.html` | `text/html` | 7.043 | 125 | `card-action`, `card-elevated`, `card-interactive`, `card-interactive-2` |
| `components/input-field.html` | `text/html` | 4.048 | 66 | `input-field-icon`, `input-field-text` |
| `components/table.html` | `text/html` | 8.149 | 162 | `table-interactive`, `table-selectable`, `table-standard` |

### C. Halaman / Layar (5 file)

| Path (relatif terhadap `design/`) | Ukuran (byte) | Baris | Node Canvas Stitch | Dimensi Kanvas | Status Revisi |
| --- | ---: | ---: | --- | --- | --- |
| `screens/beranda/BerandaPortalUniversitas.html` | 27.638 | 437 | `node_137359030592528965` | 1280 × 2824 | **Termasuk Revisi B** (kontras WCAG AA) |
| `screens/repositori/RepositoriPerangkatAjar.html` | 30.999 | 401 | `node_12001994586350197683` | 1280 × 1247 | **Termasuk Revisi A** (1366px / 360px) |
| `screens/detail-berita/DetailBeritaPengumuman.html` | 10.246 | 158 | `node_3931563872780281986` | 1280 × 1929 | Generasi awal |
| `screens/panel-admin/PanelAdminPerangkatAjar.html` | 21.981 | 334 | `node_4672688680969748255` | 1280 × 1024 | Generasi awal |
| `screens/halaman-error/HalamanError404.html` | 7.848 | 114 | `node_2219522176474268315` | 1280 × 1024 | Generasi awal |

### D. Aset Gambar (4 file)

| Path (relatif terhadap `design/`) | Tipe / MIME | Ukuran (byte) | Dipakai di Halaman / Komponen |
| --- | --- | ---: | --- |
| `images/berita_gedung_kampus.jpg` | `image/jpeg` | 949.661 | `BerandaPortalUniversitas.html` |
| `images/berita_perpustakaan_arsip.jpg` | `image/jpeg` | 883.705 | `BerandaPortalUniversitas.html` |
| `images/berita_seminar_nasional.jpg` | `image/jpeg` | 797.054 | `BerandaPortalUniversitas.html`, `DetailBeritaPengumuman.html`, `components/card.html` |
| `images/rektor_ahmad_syarif.jpg` | `image/jpeg` | 660.581 | `BerandaPortalUniversitas.html` |

### E. File Metadata & Ringkasan Lokal (2 file)

| Path (relatif terhadap `design/`) | Keterangan |
| --- | --- |
| `canvas-metadata.json` | Metadata proyek dan koordinat/ukuran 6 node kanvas dari `StitchMCP` (tanpa rahasia atau *signed URL*) |
| `EXPORT-SUMMARY.md` | Dokumen ringkasan daftar file dan pemetaan Revisi A & B ini |

> **Catatan Referensi:** Seluruh referensi relatif lokal (`src`/`href`) antar HTML, `tailwind.config.js`, dan `images/*.jpg` telah diverifikasi utuh (0 referensi rusak), dan seluruh 4 file JPEG lolos pemeriksaan *magic bytes* `FF D8 FF`.

---

## 2. Ringkasan Token Desain Utama

Sumber kanonikal: `design/DESIGN.md` dan `design/tailwind.config.js`.

- **Warna Netral:** `noir` (`#0F1113`), `charcoal` (`#2E343B`), `slate` (`#5C646E`), `silver` (`#D8DCE2`), `ash` (`#F4F5F6`), `white` (`#FFFFFF`).
- **Warna Aksen:** `accent` (`#243447`), `accent-hover` (`#1A2633`), `accent-light` (`#E8EBF0`).
- **Warna Status:** `success` (`#2E5C3D`), `warning` (`#6B5416`), `danger` (`#6B2121`), `info` (`#1E3A5F`), seluruh teks di atasnya `#FFFFFF`.
- **Tipografi:** `Libre Franklin` (`display`, `headline`), `Inter` (`title`, `body`, `label`), `JetBrains Mono` (`mono`).
- **Bentuk & Elevasi:** Sudut siku `0px` (kartu, tombol, input), sudut halus `2px` (`rounded-sm` untuk foto profil & badge status), batas datar `1px solid silver` / `2px solid charcoal`, tanpa gradien, blur, maupun bayangan besar.
- **Spacing:** Skala kelipatan `4px` (`space-1` = `4px` s.d. `space-24` = `96px`), container maksimum `1280px`.

---

## 3. Pemetaan Revisi A & Revisi B

Berdasarkan riwayat percakapan Stitch (`12288691087555479723`) dan verifikasi langsung isi file HTML hasil ekspor:

### Revisi A — Daftar Perangkat Ajar Ringkas 1366px & Stacked List 360px

- **Waktu Permintaan (UTC):** `2026-12-26T05:51:14Z` (selesai `2026-12-26T05:52:40Z`)
- **Instruksi Asli:** *"Ubah grid kartu perangkat ajar menjadi tabel/baris arsip yang ringkas di 1366px dan stacked list rapat di 360px"*
- **Target Canvas Node:** `node_12001994586350197683`
- **File Hasil Revisi:** `design/screens/repositori/RepositoriPerangkatAjar.html`
- **Pemetaan Implementasi di File:**
  1. **Desktop / 1366px (`hidden md:block`, baris 115–208):**
     - Menggunakan tabel arsip ringkas (`data-component-id="table-interactive"`), *header* `bg-ash border-b-2 border-charcoal` dengan padding `py-space-3 px-space-4`.
     - Baris data (`.repo-row`) dirapatkan menjadi `py-space-2 px-space-4` (6 item: `TIF-101`, `TIF-203`, `SI-105`, `TIF-102`, `MI-304`, `TIF-401`).
     - Aksi unduh menggunakan tombol ikon kompak `w-8 h-8` dengan `aria-label` deskriptif.
  2. **Mobile / 360px (`md:hidden`, baris 211–284):**
     - Grid kartu longgar diganti menjadi *stacked list* rapat satu wadah: `border border-silver divide-y divide-silver bg-white`.
     - Tiap baris (`.repo-mobile-row`, `role="listitem"`) memakai padding ringkas `px-space-3 py-space-3`, menampilkan kode MK (`font-mono text-accent`), metadata jenjang/semester (`tabular-nums`), judul mata kuliah, nama dosen, dan tombol unduh `w-9 h-9 shrink-0`.
  3. **Sinkronisasi Filter Pencarian (baris 372–398):**
     - Skrip inline `#repo-search`, `#filter-jenjang`, `#filter-semester`, dan `#reset-filter` memilih **kedua** tampilan sekaligus lewat `document.querySelectorAll('.repo-row, .repo-mobile-row')`.

### Revisi B — Peningkatan Kontras Link Aktif & Status Download (WCAG AA)

- **Waktu Permintaan (UTC):** `2026-12-26T05:53:02Z` (selesai `2026-12-26T05:54:00Z`)
- **Instruksi Asli:** *"Naikkan kontras link aktif dan status download agar lulus WCAG AA pada latar abu-abu muda."*
- **Target Canvas Node:** `node_137359030592528965`
- **File Hasil Revisi:** `design/screens/beranda/BerandaPortalUniversitas.html`
- **Pemetaan Implementasi di File:**
  1. **Link Aktif Navigasi Masthead (baris 29):** `aria-current="page"` memakai `font-semibold text-accent-hover border-b-2 border-accent-hover`; tautan navigasi lain memakai `text-charcoal hover:text-noir`.
  2. **Tautan "Lihat Semua" (baris 162):** memakai `font-semibold text-accent-hover hover:text-noir underline underline-offset-4`.
  3. **Header Tabel Cuplikan Repositori (baris 179–196):** label kolom memakai `text-noir` di atas `bg-ash` dengan pembatas `border-b-2 border-charcoal`.
  4. **Kolom Status & Tombol Unduh (baris 190–266):**
     - Kolom **Status** ditambahkan dengan badge `TERSEDIA PDF`: `bg-success text-on-success px-space-3 py-space-1 rounded-sm font-label text-label-sm uppercase`.
     - Kolom **Unduh** ditambahkan dengan tombol eksplisit berlabel `Unduh` dan ikon download: `bg-white text-accent-hover border border-charcoal hover:bg-accent hover:text-on-accent`.
- **Verifikasi Rasio Kontras Aktual (WCAG 2.1):**

| Pasangan Warna | Rasio | Status WCAG |
| --- | ---: | --- |
| `accent-hover` (`#1A2633`) di atas `white` (`#FFFFFF`) | 15,34:1 | PASS AAA |
| `accent-hover` (`#1A2633`) di atas `ash` (`#F4F5F6`) | 14,05:1 | PASS AAA |
| `accent-hover` (`#1A2633`) di atas `accent-light` (`#E8EBF0`) | 12,84:1 | PASS AAA |
| `noir` (`#0F1113`) di atas `ash` (`#F4F5F6`) | 17,33:1 | PASS AAA |
| `charcoal` (`#2E343B`) di atas `ash` (`#F4F5F6`) | 11,52:1 | PASS AAA |
| `white` (`#FFFFFF`) di atas `success` (`#2E5C3D`) | 7,74:1 | PASS AAA |
| `white` (`#FFFFFF`) di atas `accent` (`#243447`) | 12,67:1 | PASS AAA |
| `slate` (`#5C646E`) di atas `ash` (`#F4F5F6`) | 5,49:1 | PASS AA |
| `slate` (`#5C646E`) di atas `accent-light` (`#E8EBF0`) | 5,02:1 | PASS AA |
| `silver` (`#D8DCE2`) di atas `charcoal` (`#2E343B`) | 9,13:1 | PASS AAA |

> **Catatan Audit Jujur (Revisi B):** Dalam pesan ringkasan percakapan Stitch, agen sempat menyebut teks jabatan rektor di atas latar abu-abu muda telah diperkuat menjadi `charcoal`, tetapi pada file HTML hasil ekspor aktual (`BerandaPortalUniversitas.html`), baris 153 (*"Rektor Universitas Pendidikan"* di atas `bg-accent-light`) dan baris 49 (subjudul Hero di atas `bg-ash`) masih memakai kelas `text-slate` (`#5C646E`). Secara matematis keduanya tetap **lulus WCAG AA** (masing-masing **5,02:1** dan **5,49:1**), namun jika ingin lebih tegas saat implementasi Blade/Tailwind di Laravel, keduanya dapat dinaikkan ke `text-charcoal` (`10,52:1` dan `11,52:1`).

---

## 4. Cakupan yang Belum Ada di Kanvas Stitch (Untuk Tahap Implementasi)

1. **Layar Error 403 (Akses Ditolak):** Belum dibuat di Stitch; baru tersedia `HalamanError404.html`. Spesifikasi awalnya tersedia di `docs/prompt-desain.md` bagian 10A.
2. **Penyelarasan Revisi B ke Halaman Lain:** Badge status `TERSEDIA PDF` dan gaya tombol unduh berbingkai `border-charcoal` (`text-accent-hover`) saat ini baru diterapkan di `BerandaPortalUniversitas.html`, belum diselaraskan ke `RepositoriPerangkatAjar.html` dan `PanelAdminPerangkatAjar.html`.
3. **Varian Frame Mobile Terpisah di Kanvas:** Semua 5 node layar di kanvas bertipe `DESKTOP` (`1280px`), tetapi `RepositoriPerangkatAjar.html` sudah memuat markup responsif khusus 360px (`md:hidden`) dari Revisi A.

---

## 5. Verifikasi Keamanan

- Pemindaian pola rahasia (kunci API, token bearer, header autentikasi, prefix token umum) di seluruh file teks dalam folder `design/` menghasilkan **0 temuan**.
- Tidak ada file autentikasi atau konfigurasi lokal (`opencode.json`, `.env`, kredensial plugin) yang disalin ke folder `design/`.

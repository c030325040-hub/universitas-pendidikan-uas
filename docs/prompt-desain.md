# Spesifikasi Desain UI/UX Portal Universitas Pendidikan
**Proyek:** UAS Web Programming - Portal Universitas Pendidikan  
**Mahasiswa:** Rifa Zahro (C030325040) - Project 10  
**Gaya Visual:** Editorial Arsip Akademik Modern  
**Framework CSS:** Google Stitch + Custom Variables

---

## 1. Filosofi Desain

Portal ini dirancang dengan pendekatan **editorial arsip akademik modern**, terinspirasi dari publikasi universitas, katalog perpustakaan, dan sistem dokumentasi institusi pendidikan. Hindari estetika SaaS/startup/AI yang terlalu halus atau futuristik.

### Prinsip Utama:
- **Kejelasan informasi** di atas dekorasi visual
- **Hierarki tipografi** yang kuat untuk membedakan konten
- **Layout grid** yang terstruktur dan dapat diprediksi
- **Ruang putih** yang terencana untuk pernapasan konten
- **Fungsionalitas** diutamakan, ornamen diminimalkan

---

## 2. Sistem Warna

### Palet Utama (Skala Abu-Abu)
```css
:root {
  --color-noir: #0F1113;        /* Teks utama, header */
  --color-charcoal: #2E343B;    /* Teks sekunder, border tebal */
  --color-slate: #5C646E;       /* Teks metadata, caption */
  --color-silver: #D8DCE2;      /* Border, divider, disabled state */
  --color-ash: #F4F5F6;         /* Background sekunder, hover state */
  --color-white: #FFFFFF;       /* Background utama */
}
```

### Warna Aksen
```css
:root {
  --color-accent: #243447;      /* Link, tombol primer, state aktif */
  --color-accent-hover: #1A2633; /* Hover state aksen */
  --color-accent-light: #E8EBF0; /* Background subtle untuk highlight */
}
```

### Warna Status (Minimal)
```css
:root {
  --color-success: #2E5C3D;     /* Pesan sukses */
  --color-warning: #6B5416;     /* Pesan peringatan */
  --color-danger: #6B2121;      /* Pesan error */
  --color-info: #1E3A5F;        /* Pesan informasi */
}
```

### Aturan Penggunaan Warna
**DILARANG:**
- ❌ Gradien warna (linear/radial gradient)
- ❌ Glassmorphism (backdrop-filter: blur)
- ❌ Drop shadow besar (> 4px blur)
- ❌ Kartu dengan warna latar belakang seragam tanpa variasi
- ❌ Overlay gelap dengan opacity tinggi
- ❌ Animasi warna yang mencolok

**DIIZINKAN:**
- ✅ Solid colors dengan transisi halus
- ✅ Border 1-2px dengan warna abu-abu
- ✅ Box shadow tipis (0 1px 3px rgba(0,0,0,0.1))
- ✅ Background putih/abu terang untuk pembeda area
- ✅ Hover state dengan perubahan opacity/brightness

---

## 3. Tipografi

### Font Stack
```css
:root {
  --font-primary: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
  --font-heading: 'Libre Franklin', 'Inter', sans-serif;
  --font-mono: 'JetBrains Mono', 'Courier New', monospace;
}
```

### Skala Tipografi
```css
:root {
  --text-xs: 0.75rem;    /* 12px - Caption, metadata kecil */
  --text-sm: 0.875rem;   /* 14px - Body kecil, label */
  --text-base: 1rem;     /* 16px - Body utama */
  --text-lg: 1.125rem;   /* 18px - Lead paragraph */
  --text-xl: 1.25rem;    /* 20px - Subheading */
  --text-2xl: 1.5rem;    /* 24px - Heading 3 */
  --text-3xl: 1.875rem;  /* 30px - Heading 2 */
  --text-4xl: 2.25rem;   /* 36px - Heading 1 */
  --text-5xl: 3rem;      /* 48px - Display heading */
}
```

### Line Height
```css
:root {
  --leading-tight: 1.25;
  --leading-snug: 1.375;
  --leading-normal: 1.5;
  --leading-relaxed: 1.625;
  --leading-loose: 1.75;
}
```

### Font Weight
```css
:root {
  --font-normal: 400;
  --font-medium: 500;
  --font-semibold: 600;
  --font-bold: 700;
}
```

---

## 4. Spacing & Layout

### Spacing Scale (Kelipatan 4px)
```css
:root {
  --space-1: 0.25rem;   /* 4px */
  --space-2: 0.5rem;    /* 8px */
  --space-3: 0.75rem;   /* 12px */
  --space-4: 1rem;      /* 16px */
  --space-5: 1.25rem;   /* 20px */
  --space-6: 1.5rem;    /* 24px */
  --space-8: 2rem;      /* 32px */
  --space-10: 2.5rem;   /* 40px */
  --space-12: 3rem;     /* 48px */
  --space-16: 4rem;     /* 64px */
  --space-20: 5rem;     /* 80px */
  --space-24: 6rem;     /* 96px */
}
```

### Container
```css
.container {
  max-width: 1280px;
  margin-inline: auto;
  padding-inline: var(--space-4); /* Mobile */
}

@media (min-width: 768px) {
  .container {
    padding-inline: var(--space-6);
  }
}

@media (min-width: 1024px) {
  .container {
    padding-inline: var(--space-8);
  }
}
```

### Grid System
```css
/* Grid 12 kolom untuk layout kompleks */
.grid-12 {
  display: grid;
  grid-template-columns: repeat(12, 1fr);
  gap: var(--space-6);
}

/* Grid auto-fit untuk card/item list */
.grid-auto {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: var(--space-6);
}
```

---

## 5. Komponen Dasar

### Tombol (Button)

#### Primary Button
```css
.btn-primary {
  background-color: var(--color-accent);
  color: var(--color-white);
  padding: var(--space-3) var(--space-6);
  border: none;
  font-size: var(--text-base);
  font-weight: var(--font-medium);
  line-height: var(--leading-tight);
  transition: background-color 0.2s ease;
}

.btn-primary:hover {
  background-color: var(--color-accent-hover);
}
```

#### Secondary Button
```css
.btn-secondary {
  background-color: var(--color-white);
  color: var(--color-accent);
  padding: var(--space-3) var(--space-6);
  border: 1px solid var(--color-silver);
  font-size: var(--text-base);
  font-weight: var(--font-medium);
  transition: border-color 0.2s ease, background-color 0.2s ease;
}

.btn-secondary:hover {
  border-color: var(--color-accent);
  background-color: var(--color-accent-light);
}
```

#### Ghost Button
```css
.btn-ghost {
  background-color: transparent;
  color: var(--color-charcoal);
  padding: var(--space-3) var(--space-6);
  border: none;
  font-size: var(--text-base);
  font-weight: var(--font-medium);
  transition: background-color 0.2s ease;
}

.btn-ghost:hover {
  background-color: var(--color-ash);
}
```

### Input & Form

#### Text Input
```css
.form-input {
  width: 100%;
  padding: var(--space-3) var(--space-4);
  font-size: var(--text-base);
  color: var(--color-noir);
  background-color: var(--color-white);
  border: 1px solid var(--color-silver);
  line-height: var(--leading-normal);
  transition: border-color 0.2s ease;
}

.form-input:focus {
  outline: none;
  border-color: var(--color-accent);
}

.form-input::placeholder {
  color: var(--color-slate);
}
```

#### Select Dropdown
```css
.form-select {
  width: 100%;
  padding: var(--space-3) var(--space-4);
  font-size: var(--text-base);
  color: var(--color-noir);
  background-color: var(--color-white);
  border: 1px solid var(--color-silver);
  appearance: none;
  background-image: url("data:image/svg+xml,..."); /* Custom dropdown icon */
  background-repeat: no-repeat;
  background-position: right var(--space-4) center;
  padding-right: var(--space-10);
}
```

#### Label
```css
.form-label {
  display: block;
  font-size: var(--text-sm);
  font-weight: var(--font-medium);
  color: var(--color-charcoal);
  margin-bottom: var(--space-2);
}
```

### Card (Minimal Style)

```css
.card {
  background-color: var(--color-white);
  border: 1px solid var(--color-silver);
  padding: var(--space-6);
}

.card-hover {
  transition: border-color 0.2s ease;
}

.card-hover:hover {
  border-color: var(--color-accent);
}
```

### Divider

```css
.divider {
  height: 1px;
  background-color: var(--color-silver);
  border: none;
}

.divider-thick {
  height: 2px;
  background-color: var(--color-charcoal);
}
```

---

## 6. Desain Halaman Beranda

### A. Masthead (Header)

**Dimensi:**
- Tinggi: 64px (mobile) / 72px (desktop)
- Background: `var(--color-white)`
- Border bawah: 1px solid `var(--color-silver)`

**Struktur:**
```
+----------------------------------------------------------------------+
| [Logo Universitas]              [Beranda] [Repositori] [Berita] [⚙️] |
+----------------------------------------------------------------------+
```

**Konten:**
- **Logo:** Teks "UNIVERSITAS PENDIDIKAN" (font-weight: 700, ukuran 18px, warna: `--color-noir`)
- **Menu navigasi:** Horizontal, spacing 32px antar item
  - Beranda
  - Repositori Perangkat Ajar
  - Berita & Pengumuman
  - Kontak
- **Tombol Login/Profile:** Posisi kanan, ikon gear untuk admin

**Mobile (≤768px):**
- Hamburger menu (ikon 3 garis)
- Logo diperkecil ke 16px
- Menu slide-in dari kiri dengan background `--color-white`

---

### B. Hero Section

**Layout:**
```
+----------------------------------------------------------------------+
|                                                                      |
|   PORTAL AKADEMIK                                                    |
|   UNIVERSITAS PENDIDIKAN                                             |
|                                                                      |
|   Platform terpadu untuk akses materi perkuliahan, berita kampus,   |
|   dan informasi akademik mahasiswa & dosen.                          |
|                                                                      |
|   [Jelajahi Repositori →]                                            |
|                                                                      |
+----------------------------------------------------------------------+
```

**Spesifikasi:**
- Background: `var(--color-ash)` atau `var(--color-white)`
- Padding: 80px (mobile) / 120px (desktop) vertikal
- Heading:
  - Font: `--font-heading`
  - Size: `--text-4xl` (mobile) / `--text-5xl` (desktop)
  - Weight: `--font-bold`
  - Color: `--color-noir`
  - Line-height: `--leading-tight`
- Subheading:
  - Font: `--font-primary`
  - Size: `--text-lg`
  - Weight: `--font-normal`
  - Color: `--color-slate`
  - Max-width: 600px
  - Line-height: `--leading-relaxed`
- CTA Button: `btn-primary`

**Hindari:**
- Gambar hero full-screen
- Overlay gelap
- Animasi parallax
- Video background

---

### C. Ringkasan Program Studi

**Layout Grid:**
```
+-------------------+  +-------------------+  +-------------------+
| Teknik Informatika|  | Sistem Informasi  |  | Manajemen         |
|                   |  |                   |  | Informatika       |
| S1 | 8 Semester   |  | S1 | 8 Semester   |  | S1 | 8 Semester   |
| 42 Mata Kuliah    |  | 40 Mata Kuliah    |  | 38 Mata Kuliah    |
+-------------------+  +-------------------+  +-------------------+
```

**Spesifikasi:**
- Section padding: `--space-16` vertikal
- Section title:
  - "Program Studi"
  - Font: `--font-heading`
  - Size: `--text-3xl`
  - Weight: `--font-bold`
  - Margin-bottom: `--space-8`
- Grid: 1 kolom (mobile) / 3 kolom (desktop)
- Card:
  - Border: 1px solid `--color-silver`
  - Padding: `--space-6`
  - Background: `--color-white`
  - Hover: border menjadi `--color-accent`
- Nama prodi: `--text-xl`, `--font-semibold`
- Metadata: `--text-sm`, `--color-slate`

---

### D. Sambutan Pimpinan Universitas

**Layout:**
```
+----------------------------------------------------------------------+
| SAMBUTAN REKTOR                                                      |
+----------------------------------------------------------------------+
| [Foto Rektor]  | "Selamat datang di Portal Akademik Universitas     |
| (120x120px)    |  Pendidikan. Platform ini dirancang untuk         |
|                |  memudahkan akses informasi..."                    |
|                |                                                    |
|                | Prof. Dr. Ahmad Syarif, M.T.                       |
|                | Rektor Universitas Pendidikan                      |
+----------------------------------------------------------------------+
```

**Spesifikasi:**
- Background: `var(--color-accent-light)` atau putih dengan border
- Layout: Flexbox, foto di kiri, teks di kanan
- Foto:
  - Dimensi: 120x120px (mobile) / 160x160px (desktop)
  - Border-radius: 2px (kotak dengan sudut sedikit membulat)
  - Border: 2px solid `--color-silver`
- Kutipan:
  - Font: `--font-primary`
  - Size: `--text-lg`
  - Style: Italic
  - Color: `--color-charcoal`
  - Max-width: 640px
- Nama & jabatan:
  - Font-weight: `--font-semibold`
  - Size: `--text-base`
  - Color: `--color-noir`

---

### E. Cuplikan Repositori Perangkat Ajar

**Layout:**
```
+----------------------------------------------------------------------+
| REPOSITORI PERANGKAT AJAR                          [Lihat Semua →]  |
+----------------------------------------------------------------------+
| Kode MK  | Nama Mata Kuliah            | Jenjang | Dosen          |
+----------+-----------------------------+---------+-----------------+
| TIF-101  | Pemrograman Web             | S1      | Dr. Budi       |
| TIF-203  | Basis Data Lanjut           | S1      | Siti Nurlaila  |
| SI-105   | Analisis & Desain Sistem    | S1      | Ahmad Fauzi    |
+----------+-----------------------------+---------+-----------------+
```

**Spesifikasi:**
- Section padding: `--space-16` vertikal
- Section header:
  - Flexbox: judul kiri, link "Lihat Semua" kanan
  - Judul: `--text-3xl`, `--font-bold`
  - Link: `--text-base`, `--color-accent`, `--font-medium`
- Tabel:
  - Border: 1px solid `--color-silver`
  - Header background: `--color-ash`
  - Header text: `--text-sm`, `--font-semibold`, uppercase, letter-spacing: 0.05em
  - Row hover: background `--color-accent-light`
  - Cell padding: `--space-4`
  - Font: `--text-base`
- Responsif mobile:
  - Tabel vertikal (card-style per row)
  - Label visible di setiap field

---

### F. Berita & Pengumuman

**Layout:**
```
+----------------------------------------------------------------------+
| BERITA & PENGUMUMAN                                                  |
+----------------------------------------------------------------------+
| +----------------------------------+  +----------------------------+ |
| | [Thumbnail]                      |  | [Thumbnail]                | |
| | Judul Berita Terbaru             |  | Pengumuman Penting         | |
| | 20 Desember 2026                 |  | 18 Desember 2026           | |
| +----------------------------------+  +----------------------------+ |
+----------------------------------------------------------------------+
```

**Spesifikasi:**
- Grid: 1 kolom (mobile) / 2 kolom (tablet) / 3 kolom (desktop)
- Card:
  - Border: 1px solid `--color-silver`
  - Background: `--color-white`
  - Hover: border `--color-accent`
- Thumbnail:
  - Aspect-ratio: 16:9
  - Background: `--color-ash` (jika tidak ada gambar)
  - Object-fit: cover
- Judul:
  - Font: `--text-xl`
  - Weight: `--font-semibold`
  - Color: `--color-noir`
  - Line-clamp: 2 (maksimal 2 baris)
- Tanggal:
  - Font: `--text-sm`
  - Color: `--color-slate`
  - Format: "DD MMMM YYYY"

---

### G. Fasilitas

**Layout:**
```
+----------------------------------------------------------------------+
| FASILITAS                                                            |
+----------------------------------------------------------------------+
| Perpustakaan Digital    | Lab Komputer          | Ruang Seminar     |
| 10,000+ Koleksi Buku    | 200 Unit PC           | Kapasitas 300 Org |
+------------------------+-----------------------+--------------------+
```

**Spesifikasi:**
- Grid: 1 kolom (mobile) / 3 kolom (desktop)
- Card minimal:
  - Padding: `--space-6`
  - Border: 1px solid `--color-silver`
  - Background: `--color-white`
- Nama fasilitas:
  - Font: `--text-xl`
  - Weight: `--font-semibold`
- Deskripsi:
  - Font: `--text-base`
  - Color: `--color-slate`

---

### H. Footer (4 Kolom)

**Layout:**
```
+----------------------------------------------------------------------+
| UNIVERSITAS        | AKADEMIK         | INFORMASI      | KONTAK      |
| PENDIDIKAN         |                  |                |             |
|                    | Program Studi    | Berita         | Email       |
| Platform portal    | Repositori       | Pengumuman     | Telepon     |
| akademik resmi     | Kalender         | Fasilitas      | Alamat      |
+--------------------+------------------+----------------+-------------+
| © 2026 Universitas Pendidikan. Rifa Zahro (C030325040)              |
+----------------------------------------------------------------------+
```

**Spesifikasi:**
- Background: `--color-charcoal`
- Text color: `--color-ash` (body), `--color-white` (heading)
- Padding: `--space-12` vertikal, `--space-8` horizontal
- Grid: 1 kolom (mobile) / 4 kolom (desktop)
- Heading kolom:
  - Font: `--text-sm`
  - Weight: `--font-semibold`
  - Uppercase, letter-spacing: 0.05em
- Link:
  - Font: `--text-sm`
  - Color: `--color-silver`
  - Hover: `--color-white`
  - Line-height: 2
- Copyright:
  - Border-top: 1px solid `--color-slate`
  - Padding-top: `--space-6`
  - Font: `--text-sm`
  - Text-align: center

---

## 7. Halaman Repositori Perangkat Ajar

### A. Page Header

```
+----------------------------------------------------------------------+
| REPOSITORI PERANGKAT AJAR                                            |
|                                                                      |
| Akses materi perkuliahan resmi dari berbagai program studi          |
+----------------------------------------------------------------------+
```

**Spesifikasi:**
- Background: `--color-ash`
- Padding: `--space-12` vertikal
- Heading: `--text-4xl`, `--font-bold`
- Subtitle: `--text-lg`, `--color-slate`

---

### B. Filter & Search Bar

**Layout:**
```
+----------------------------------------------------------------------+
| [🔍 Cari mata kuliah, dosen, atau kode...]                          |
+----------------------------------------------------------------------+
| Jenjang: [Semua ▼]  | Semester: [Semua ▼]  | [Reset Filter]       |
+----------------------------------------------------------------------+
```

**Spesifikasi:**
- Background: `--color-white`
- Border: 1px solid `--color-silver`
- Padding: `--space-6`
- Search input:
  - Width: 100%
  - Padding: `--space-4`
  - Font: `--text-base`
  - Icon search di kiri (padding-left: `--space-10`)
- Filter dropdown:
  - Display: inline-flex
  - Spacing: `--space-4` antar dropdown
  - Width: auto (min 160px)

---

### C. Tabel Metadata Perangkat Ajar

**Layout Desktop:**
```
+----------------------------------------------------------------------+
| Kode MK | Nama Mata Kuliah       | Jenjang | Semester | Dosen      | Aksi |
+---------+------------------------+---------+----------+------------+------+
| TIF-101 | Pemrograman Web        | S1      | 3        | Dr. Budi   | [⬇]  |
| TIF-203 | Basis Data Lanjut      | S1      | 5        | Siti N.    | [⬇]  |
+---------+------------------------+---------+----------+------------+------+
|                                                    [1] [2] [3] ... [10] |
+----------------------------------------------------------------------+
```

**Spesifikasi:**
- Border: 1px solid `--color-silver`
- Header:
  - Background: `--color-ash`
  - Font: `--text-sm`, `--font-semibold`, uppercase
  - Padding: `--space-4`
  - Border-bottom: 2px solid `--color-charcoal`
- Body row:
  - Padding: `--space-4`
  - Border-bottom: 1px solid `--color-silver`
  - Hover: background `--color-accent-light`
- Tombol unduh:
  - Icon download (SVG)
  - Size: 24x24px
  - Color: `--color-accent`
  - Hover: scale 1.1
- Pagination:
  - Text-align: right
  - Font: `--text-sm`
  - Active page: background `--color-accent`, color `--color-white`

**Mobile (Card Style):**
```
+-----------------------------------+
| TIF-101 | Pemrograman Web        |
|---------|------------------------|
| Jenjang: S1 | Semester: 3         |
| Dosen: Dr. Budi                  |
| [⬇ Unduh Materi]                 |
+-----------------------------------+
```

---

## 8. Halaman Detail Berita/Pengumuman

### A. Breadcrumb

```
Beranda > Berita > Judul Berita Lengkap
```

**Spesifikasi:**
- Font: `--text-sm`
- Color: `--color-slate`
- Separator: `/` atau `>`
- Link hover: `--color-accent`

---

### B. Article Layout

```
+----------------------------------------------------------------------+
| JUDUL BERITA LENGKAP                                                 |
|                                                                      |
| Dipublikasikan: 20 Desember 2026 | Kategori: Akademik               |
+----------------------------------------------------------------------+
| [Featured Image - 16:9]                                              |
+----------------------------------------------------------------------+
|                                                                      |
| Konten artikel dalam paragraf panjang dengan line-height 1.75.      |
| Mendukung heading, list, dan formatting standar.                    |
|                                                                      |
+----------------------------------------------------------------------+
```

**Spesifikasi:**
- Max-width: 720px (content area)
- Heading: `--text-4xl`, `--font-bold`, margin-bottom: `--space-6`
- Metadata:
  - Font: `--text-sm`
  - Color: `--color-slate`
  - Margin-bottom: `--space-8`
- Featured image:
  - Width: 100%
  - Aspect-ratio: 16:9
  - Margin-bottom: `--space-8`
- Body text:
  - Font: `--text-lg`
  - Line-height: `--leading-loose`
  - Color: `--color-charcoal`
  - Paragraph spacing: `--space-6`

---

## 9. Panel Admin

### A. Sidebar Navigation

**Layout:**
```
+------------------+--------------------------------------------------+
| ADMIN PANEL      |                                                  |
|                  |                                                  |
| 📊 Dashboard     |                                                  |
| 📄 Perangkat Ajar|            MAIN CONTENT AREA                     |
| 📰 Berita        |                                                  |
| 📢 Pengumuman    |                                                  |
| 👥 Pengguna      |                                                  |
| ⚙️  Pengaturan   |                                                  |
|                  |                                                  |
| [Logout]         |                                                  |
+------------------+--------------------------------------------------+
```

**Spesifikasi Sidebar:**
- Width: 240px (desktop), 100% (mobile collapsed)
- Background: `--color-ash`
- Border-right: 1px solid `--color-silver`
- Padding: `--space-6`
- Menu item:
  - Padding: `--space-3` `--space-4`
  - Font: `--text-base`, `--font-medium`
  - Color: `--color-charcoal`
  - Hover: background `--color-white`, color `--color-accent`
  - Active: background `--color-white`, border-left 3px solid `--color-accent`

---

### B. Tabel CRUD

**Layout:**
```
+----------------------------------------------------------------------+
| KELOLA PERANGKAT AJAR                              [+ Tambah Baru]   |
+----------------------------------------------------------------------+
| [🔍 Cari...]                 | Filter: [Semua ▼]                     |
+----------------------------------------------------------------------+
| ☐ | Judul              | Kode MK | Jenjang | Status     | Aksi       |
+---+--------------------+---------+---------+------------+------------+
| ☐ | Pemrograman Web    | TIF-101 | S1      | Published  | [✏️] [🗑️] |
| ☐ | Basis Data Lanjut  | TIF-203 | S1      | Draft      | [✏️] [🗑️] |
+---+--------------------+---------+---------+------------+------------+
| [Bulk Delete]                                     [1] [2] [3] [Next] |
+----------------------------------------------------------------------+
```

**Spesifikasi:**
- Table header:
  - Background: `--color-ash`
  - Font: `--text-sm`, `--font-semibold`, uppercase
  - Sticky position (top: 0)
- Checkbox:
  - Size: 16x16px
  - Border: 1px solid `--color-silver`
  - Checked: background `--color-accent`
- Status badge:
  - Padding: `--space-1` `--space-3`
  - Border-radius: 2px
  - Font: `--text-xs`, `--font-medium`, uppercase
  - Published: background `--color-success`, color white
  - Draft: background `--color-slate`, color white
- Action buttons:
  - Icon-only (20x20px)
  - Hover: scale 1.15
  - Edit: `--color-accent`
  - Delete: `--color-danger`

---

### C. Form Input (Tambah/Edit)

**Layout:**
```
+----------------------------------------------------------------------+
| TAMBAH PERANGKAT AJAR                                                |
+----------------------------------------------------------------------+
| Judul Mata Kuliah *                                                  |
| [                                                     ]               |
|                                                                      |
| Kode Mata Kuliah *                | Jenjang *                        |
| [               ]                 | [S1 ▼]                           |
|                                                                      |
| Semester *                        | Nama Dosen *                     |
| [1 ▼]                             | [                     ]          |
|                                                                      |
| Unggah File *                                                        |
| [Pilih File...] file.pdf (2.5 MB)                                    |
|                                                                      |
| ☐ Publish langsung                                                   |
|                                                                      |
| [Batal]  [Simpan Draft]  [Publish]                                   |
+----------------------------------------------------------------------+
```

**Spesifikasi:**
- Form container:
  - Max-width: 800px
  - Background: `--color-white`
  - Border: 1px solid `--color-silver`
  - Padding: `--space-8`
- Label:
  - Font: `--text-sm`, `--font-medium`
  - Margin-bottom: `--space-2`
  - Required indicator (*): color `--color-danger`
- Input spacing: margin-bottom `--space-6`
- File upload:
  - Custom button dengan style `btn-secondary`
  - Preview nama file + ukuran
- Checkbox:
  - Font: `--text-base`
  - Margin: `--space-6` vertikal
- Button group:
  - Display: flex
  - Justify: flex-end
  - Gap: `--space-3`

---

## 10. Halaman Error (403 & 404)

### A. Layout Error 403 (Akses Ditolak)

```
+----------------------------------------------------------------------+
|                                                                      |
|                              403                                     |
|                        AKSES DITOLAK                                 |
|                                                                      |
|   Anda tidak memiliki izin untuk mengakses halaman ini.             |
|   Silakan hubungi administrator jika Anda merasa ini adalah         |
|   kesalahan.                                                         |
|                                                                      |
|                   [← Kembali ke Beranda]                             |
|                                                                      |
+----------------------------------------------------------------------+
```

**Spesifikasi:**
- Centered layout
- Error code (403):
  - Font: `--text-5xl` atau lebih besar
  - Weight: `--font-bold`
  - Color: `--color-slate`
  - Letter-spacing: -0.02em
- Error title:
  - Font: `--text-3xl`
  - Weight: `--font-bold`
  - Color: `--color-noir`
- Description:
  - Font: `--text-lg`
  - Color: `--color-slate`
  - Max-width: 480px
  - Text-align: center
- Button: `btn-primary`

---

### B. Layout Error 404 (Halaman Tidak Ditemukan)

```
+----------------------------------------------------------------------+
|                                                                      |
|                              404                                     |
|                   HALAMAN TIDAK DITEMUKAN                            |
|                                                                      |
|   Halaman yang Anda cari tidak ada atau telah dipindahkan.          |
|                                                                      |
|                   [← Kembali ke Beranda]                             |
|                                                                      |
+----------------------------------------------------------------------+
```

**Spesifikasi:** (sama dengan 403, ganti teks sesuai konteks)

---

## 11. Responsivitas

### Breakpoint

```css
:root {
  --breakpoint-sm: 640px;   /* Mobile landscape */
  --breakpoint-md: 768px;   /* Tablet */
  --breakpoint-lg: 1024px;  /* Desktop */
  --breakpoint-xl: 1280px;  /* Large desktop */
}
```

### Mobile-First Approach

**360px (Mobile Portrait):**
- Single column layout
- Stack semua section vertikal
- Hamburger menu untuk navigasi
- Tabel diubah menjadi card-style
- Font size dikurangi 1 step (--text-base menjadi --text-sm)
- Padding section dikurangi menjadi `--space-8`
- Form input full-width

**768px - 1023px (Tablet):**
- 2 kolom untuk grid berita/fasilitas
- Sidebar admin collapse dengan toggle button
- Tabel tampil normal dengan horizontal scroll jika perlu
- Font size normal

**1024px - 1366px (Desktop):**
- 3-4 kolom untuk grid
- Sidebar admin fixed
- Tabel full-width tanpa scroll
- Max-width container: 1280px
- Font size normal, line-height optimal

---

## 12. Interaksi & Microanimation

### Transisi Standar
```css
:root {
  --transition-fast: 0.15s ease;
  --transition-base: 0.2s ease;
  --transition-slow: 0.3s ease;
}
```

**Elemen yang di-animasi:**
- Button hover: background-color, border-color (`--transition-base`)
- Link hover: color (`--transition-fast`)
- Card hover: border-color (`--transition-base`)
- Dropdown open/close: opacity, transform (`--transition-base`)
- Modal/dialog: opacity, scale (`--transition-slow`)

**Hindari:**
- ❌ Animasi loading berlebihan (spinner cukup minimal)
- ❌ Parallax scrolling
- ❌ Animasi entrance/exit yang mengganggu
- ❌ Hover effect 3D transform

---

## 13. Accessibility (A11y)

### Kontras Warna
- Semua teks body minimal WCAG AA (4.5:1)
- Heading dan large text minimal WCAG AA (3:1)
- Interactive element (button, link) harus jelas terlihat

### Focus State
```css
:focus-visible {
  outline: 2px solid var(--color-accent);
  outline-offset: 2px;
}
```

### ARIA Labels
- Tambahkan `aria-label` pada icon-only button
- Gunakan `role="navigation"` pada navbar
- `role="main"` pada content utama
- `role="complementary"` pada sidebar

### Semantic HTML
- Gunakan `<nav>`, `<main>`, `<article>`, `<aside>`, `<footer>`
- Heading hierarchy (`h1` → `h2` → `h3`) tidak boleh skip
- Form label wajib terhubung dengan input (`for` dan `id`)

---

## 14. Catatan Revisi

### Revisi 1: Responsivitas 360px (Mobile Portrait)

**Tanggal:** [TBD setelah implementasi]

**Masalah yang ditemukan:**
- [ ] Tabel Repositori terlalu lebar di 360px
- [ ] Padding section terlalu besar di mobile
- [ ] Font size heading terlalu besar di layar kecil
- [ ] Button terlalu berdekatan di form
- [ ] Grid fasilitas tidak rapi di 360px

**Solusi yang diterapkan:**
- [ ] Ubah tabel menjadi card-style dengan CSS media query
- [ ] Kurangi padding section dari `--space-16` ke `--space-8`
- [ ] Gunakan `--text-3xl` untuk heading utama di mobile
- [ ] Tambahkan spacing `--space-3` antar button di mobile
- [ ] Grid fasilitas menjadi 1 kolom penuh di < 640px

---

### Revisi 2: Responsivitas 1366px (Desktop)

**Tanggal:** [TBD setelah implementasi]

**Masalah yang ditemukan:**
- [ ] Container terlalu sempit di 1366px
- [ ] Sidebar admin terlalu lebar mengambil ruang konten
- [ ] Grid 3 kolom kurang optimal di wide-screen
- [ ] Footer 4 kolom terlalu sempit per kolom

**Solusi yang diterapkan:**
- [ ] Naikkan max-width container menjadi 1280px
- [ ] Kurangi width sidebar dari 260px ke 240px
- [ ] Grid berita/fasilitas menjadi 4 kolom di >= 1280px
- [ ] Footer gunakan grid auto-fit dengan minmax(200px, 1fr)

---

## 15. Checklist Implementasi

### Fase 1: Setup & Sistem Desain
- [ ] Install Google Stitch atau setup CSS custom properties
- [ ] Buat file `variables.css` dengan semua token warna, font, spacing
- [ ] Setup font (Inter, Libre Franklin)
- [ ] Buat komponen dasar (button, input, card) di `components.css`

### Fase 2: Layout Utama
- [ ] Buat masthead (header) dengan navigasi responsif
- [ ] Buat footer 4 kolom
- [ ] Setup container dan grid system
- [ ] Test responsive 360px dan 1366px

### Fase 3: Halaman Beranda
- [ ] Hero section dengan tipografi
- [ ] Section ringkasan program studi
- [ ] Section sambutan pimpinan
- [ ] Section cuplikan repositori (tabel)
- [ ] Section berita & pengumuman (grid card)
- [ ] Section fasilitas

### Fase 4: Halaman Repositori
- [ ] Page header
- [ ] Filter & search bar
- [ ] Tabel metadata dengan pagination
- [ ] Responsive card-style untuk mobile
- [ ] Tombol download dengan tracking

### Fase 5: Halaman Detail & Error
- [ ] Template detail berita/pengumuman
- [ ] Breadcrumb navigation
- [ ] Halaman error 403 (Bahasa Indonesia)
- [ ] Halaman error 404 (Bahasa Indonesia)

### Fase 6: Panel Admin
- [ ] Sidebar navigation dengan role-based menu
- [ ] Dashboard (opsional, bisa placeholder)
- [ ] Tabel CRUD untuk perangkat ajar
- [ ] Form tambah/edit dengan file upload
- [ ] Tabel CRUD untuk berita, pengumuman, dll
- [ ] Bulk action (delete, publish)

### Fase 7: Polish & Testing
- [ ] Uji kontras warna dengan tool (WebAIM, Lighthouse)
- [ ] Uji keyboard navigation
- [ ] Uji responsivitas di 360px, 768px, 1024px, 1366px
- [ ] Uji dark mode (opsional jika diminta)
- [ ] Validasi HTML semantic
- [ ] Performance audit (Lighthouse)

---

## 16. Referensi Visual

### Inspirasi Gaya Editorial Arsip Akademik:
1. **MIT OpenCourseWare** (ocw.mit.edu)
   - Layout bersih, fokus konten
   - Tipografi hierarki kuat
   - Minimal ornamen

2. **Internet Archive** (archive.org)
   - Aesthetic katalog perpustakaan
   - Tabel metadata yang jelas
   - Fungsionalitas di atas estetika

3. **JSTOR** (jstor.org)
   - Skema warna netral
   - Grid terstruktur
   - Focus pada readability

4. **Project Gutenberg** (gutenberg.org)
   - Simplicity ekstrem
   - Typographic-driven design
   - Content-first approach

### Anti-Pattern yang Harus Dihindari:
❌ **Dribbble dashboard designs** (terlalu glossy)  
❌ **Awwwards landing pages** (terlalu eksperimental)  
❌ **SaaS marketing sites** (gradien, glassmorphism)  
❌ **AI tool interfaces** (futuristik, neon accent)

---

## Penutup

Dokumen ini adalah **kontrak desain** yang harus diikuti oleh tim developer dan AI agent. Setiap penyimpangan dari spesifikasi ini harus dikomunikasikan dan disetujui terlebih dahulu.

**Prioritas:**
1. Fungsionalitas dan accessibility
2. Konsistensi visual
3. Responsivitas
4. Estetika

Jika ada konflik antara estetika dan fungsionalitas, **fungsionalitas menang**.

---

**Disusun oleh:** Rifa Zahro (C030325040)  
**Tanggal:** 26 Desember 2026  
**Versi:** 1.0.0

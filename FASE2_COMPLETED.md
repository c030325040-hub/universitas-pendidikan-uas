# Fase 2 (Tugas 8) - Portal Universitas Pendidikan

## Status: ✅ SELESAI

Tanggal: 26 Desember 2026

## Yang Telah Diselesaikan

### 1. Database Migrations
- ✅ `create_home_contents_table` - Konten dinamis halaman beranda
- ✅ `create_news_table` - Berita kampus
- ✅ `create_announcements_table` - Pengumuman resmi
- ✅ `create_study_programs_table` - Program studi
- ✅ `create_teaching_materials_table` - Repositori perangkat ajar
- ✅ `create_facilities_table` - Fasilitas kampus

### 2. Models
- ✅ `HomeContent` - Model untuk konten beranda
- ✅ `News` - Model untuk berita
- ✅ `Announcement` - Model untuk pengumuman
- ✅ `StudyProgram` - Model untuk program studi
- ✅ `TeachingMaterial` - Model untuk perangkat ajar
- ✅ `Facility` - Model untuk fasilitas

### 3. Seeders (Data Bahasa Indonesia, Tanpa Lorem Ipsum)
- ✅ `HomeContentSeeder` - Sambutan rektor, hero section
- ✅ `NewsSeeder` - 3 berita kampus (Simposium, KRS, Hibah Penelitian)
- ✅ `AnnouncementSeeder` - 2 pengumuman
- ✅ `StudyProgramSeeder` - 3 program studi (TIF, SI, MI)
- ✅ `TeachingMaterialSeeder` - 10 mata kuliah dengan metadata lengkap
- ✅ `FacilitySeeder` - 3 fasilitas kampus

### 4. Controllers
- ✅ `HomeController` - Halaman beranda
- ✅ `TeachingMaterialController` - Repositori dengan filter & download
- ✅ `NewsController` - Daftar & detail berita

### 5. Routes
- ✅ `GET /` - Beranda
- ✅ `GET /repositori-perangkat-ajar` - Repositori perangkat ajar
- ✅ `GET /repositori-perangkat-ajar/download/{id}` - Download materi
- ✅ `GET /berita` - Daftar berita
- ✅ `GET /berita/{slug}` - Detail berita

### 6. Blade Views (Estetika Abu-Abu Editorial, WCAG AA)
- ✅ `layouts/app.blade.php` - Layout utama dengan header & footer
- ✅ `home.blade.php` - Halaman beranda lengkap
- ✅ `teaching-materials/index.blade.php` - Repositori dengan filter & pagination
- ✅ `news/index.blade.php` - Daftar berita dengan pagination
- ✅ `news/show.blade.php` - Detail berita dengan breadcrumb

### 7. Design System
- ✅ `tailwind.config.js` - Konfigurasi lengkap sesuai DESIGN.md
- ✅ Palet warna: noir, charcoal, slate, silver, ash, accent
- ✅ Typography: Libre Franklin (headline), Inter (body), JetBrains Mono (code)
- ✅ Spacing system: kelipatan 4px (space-1 hingga space-24)
- ✅ Rounded corners: none/sharp edges (0px)
- ✅ Transition: link-hover (150ms), state-change (200ms)

### 8. Fitur Repositori Perangkat Ajar
- ✅ Filter berdasarkan Jenjang (S1, D3)
- ✅ Filter berdasarkan Semester (1, 3, 5, 7)
- ✅ Pencarian kata kunci (kode MK, nama, dosen)
- ✅ Tombol unduh materi per baris
- ✅ Pagination 10 item per halaman
- ✅ Responsive: tabel desktop, kartu mobile

### 9. Assets & Images
- ✅ Placeholder gambar lokal di `public/images/`
- ✅ Placeholder PDF di `public/files/teaching-materials/`
- ✅ Build assets dengan Vite: `npm run build`
- ✅ Storage link dibuat

## Struktur Database

### teaching_materials
- course_code (unique)
- course_name
- level (S1/D3/S2/S3)
- semester
- lecturer
- file_path
- status (published/draft)
- description

### news
- title
- slug (unique)
- excerpt
- content (longText)
- image_path
- category
- published_date
- status

### study_programs
- name
- level
- total_semesters
- total_courses
- description

### facilities
- name
- location
- description

### home_contents
- key (unique)
- title
- content
- image_path

## Cara Menjalankan

1. Database sudah di-migrate dan seed:
```bash
php artisan migrate:fresh
php artisan db:seed
```

2. Assets sudah di-build:
```bash
npm run build
```

3. Jalankan server:
```bash
php artisan serve
```

4. Akses aplikasi:
- Beranda: http://localhost:8000
- Repositori: http://localhost:8000/repositori-perangkat-ajar
- Berita: http://localhost:8000/berita

## Fitur Utama

1. **Halaman Beranda**
   - Hero section dengan CTA
   - 3 program studi
   - Sambutan rektor dengan foto
   - Cuplikan 3 repositori perangkat ajar
   - 3 berita terbaru
   - 3 fasilitas kampus
   - Footer 4 kolom

2. **Repositori Perangkat Ajar**
   - Filter jenjang & semester
   - Pencarian real-time
   - Tabel desktop responsif
   - Kartu mobile
   - Download PDF per materi
   - Pagination

3. **Berita & Pengumuman**
   - Grid 3 kolom
   - Card interaktif
   - Detail berita dengan breadcrumb
   - Berita terkait
   - Pagination

## Desain Principles

- ✅ **Editorial Arsip Akademik Modern**
- ✅ **Anti-AI Template** (no gradient, no glassmorphism, no drop shadow besar)
- ✅ **WCAG AA Compliant** (kontras warna minimal 4.5:1)
- ✅ **Hierarki Tipografi Kuat**
- ✅ **Grid Terprediksi** (12 kolom, max-width 1280px)
- ✅ **Ruang Putih Terencana**
- ✅ **Border 1-2px** (bukan shadow)
- ✅ **Warna Solid** (abu-abu netral + aksen biru tua)

## Data Seeding Summary

- 3 konten beranda (hero, sambutan rektor)
- 3 program studi
- 10 materi perangkat ajar
- 3 berita kampus
- 2 pengumuman
- 3 fasilitas

Semua data menggunakan **Bahasa Indonesia** yang natural dan kontekstual, **tanpa Lorem ipsum**.

---

**Dikerjakan oleh:** Rifa Zahro (C030325040)  
**Framework:** Laravel 13.49.0 + Vite + TailwindCSS  
**Tanggal Selesai:** 26 Desember 2026

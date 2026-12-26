# Prompt Backend - Portal Universitas Pendidikan

**Proyek:** Portal Universitas Pendidikan  
**Developer:** Rifa Zahro (C030325040)  
**Framework:** Laravel 13.49.0  
**Tanggal:** 26 Desember 2026

---

## Aturan Umum

### Design System (Jangan Diubah)
- ✅ Estetika abu-abu editorial sudah berjalan di Fase 2
- ✅ Tipografi: Libre Franklin (headline), Inter (body), JetBrains Mono (mono)
- ✅ Kontras WCAG AA sudah tercapai
- ⚠️ **JANGAN UBAH** warna, spacing, atau estetika yang sudah ada

### Best Practices
- ✅ Gunakan **FormRequest** untuk validasi (bukan `$request->validate()`)
- ✅ Slug unik otomatis untuk berita/pengumuman menggunakan `Str::slug()`
- ✅ Hapus file lama di storage saat update/delete
- ✅ Upload file tervalidasi (mime type, size, extension)
- ❌ **JANGAN** menulis kredensial/API key di kode atau dokumentasi
- ✅ Gunakan `.env` untuk konfigurasi sensitif

---

## Tahap C: Role-Based Access Control (RBAC)

### 1. Install & Konfigurasi Spatie Permission

```bash
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

### 2. Role & Permission Seeder

**Roles:**
- `admin` - Akses penuh ke semua modul
- `editor` - Akses terbatas (tidak bisa kelola pengguna)

**Permissions:**
- `berita.lihat` - Melihat daftar berita
- `berita.kelola` - Tambah/edit/hapus berita
- `pengumuman.kelola` - CRUD pengumuman
- `perangkatajar.lihat` - Melihat daftar perangkat ajar
- `perangkatajar.tambah` - Tambah perangkat ajar baru
- `perangkatajar.kelola` - Edit/hapus perangkat ajar
- `pengguna.kelola` - CRUD pengguna (admin only)
- `konten.kelola` - CRUD konten beranda

**Assignment:**
- Admin: semua permission
- Editor: semua kecuali `pengguna.kelola`

### 3. Akun Contoh (Seeder)

```
Email: admin@contoh.test
Password: [aman untuk uji lokal]
Role: admin

Email: editor@contoh.test
Password: [aman untuk uji lokal]
Role: editor
```

### 4. Auth System Laravel 13

- Login/Logout standar Laravel
- Middleware: `auth`, `role:admin`, `permission:xxx`
- Proteksi route `/admin/*` dengan middleware `auth`
- Halaman 403 custom berbahasa Indonesia

### 5. Test RBAC

- ✅ Editor bisa akses `/admin/berita`
- ❌ Editor ditolak `403` saat buka `/admin/pengguna`
- ✅ Guest redirect ke login saat akses `/admin`

---

## Tahap D1: CRUD Modul Khusus & Konten Utama

### 1. CRUD Admin - Repositori Perangkat Ajar

**Route:** `/admin/perangkat-ajar`  
**Model:** `TeachingMaterial`  
**Permission:** `perangkatajar.lihat`, `perangkatajar.tambah`, `perangkatajar.kelola`

**Fitur:**
- ✅ Daftar dengan pencarian (kode MK, nama, dosen)
- ✅ Filter jenjang (S1, D3) & semester
- ✅ Pagination 15 item/halaman
- ✅ Upload file PDF tervalidasi (max 10MB)
- ✅ Edit & hapus file lama di storage
- ✅ Soft delete

**Validasi (FormRequest):**
```php
'course_code' => 'required|string|max:20|unique:teaching_materials,course_code',
'course_name' => 'required|string|max:255',
'level' => 'required|in:S1,D3,S2,S3',
'semester' => 'required|integer|min:1|max:8',
'lecturer' => 'required|string|max:255',
'file' => 'required|file|mimes:pdf|max:10240', // 10MB
'status' => 'required|in:published,draft',
```

### 2. CRUD Admin - Berita

**Route:** `/admin/berita`  
**Model:** `News`  
**Permission:** `berita.lihat`, `berita.kelola`

**Fitur:**
- ✅ Daftar dengan pencarian (judul, kategori)
- ✅ Filter status (published, draft)
- ✅ Pagination 15 item/halaman
- ✅ Upload gambar tervalidasi (jpg, png, max 2MB)
- ✅ Slug otomatis dari judul (unik)
- ✅ WYSIWYG editor untuk konten
- ✅ Edit & hapus gambar lama

**Validasi (FormRequest):**
```php
'title' => 'required|string|max:255',
'slug' => 'unique:news,slug',
'excerpt' => 'nullable|string|max:500',
'content' => 'required|string',
'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
'category' => 'required|string|max:100',
'published_date' => 'required|date',
'status' => 'required|in:published,draft',
```

### 3. CRUD Admin - Pengumuman

**Route:** `/admin/pengumuman`  
**Model:** `Announcement`  
**Permission:** `pengumuman.kelola`

**Fitur:**
- ✅ Daftar dengan pencarian (judul)
- ✅ Filter status
- ✅ Pagination 15 item/halaman
- ✅ Upload gambar opsional
- ✅ Slug otomatis (unik)

**Validasi (FormRequest):**
```php
'title' => 'required|string|max:255',
'slug' => 'unique:announcements,slug',
'excerpt' => 'nullable|string|max:500',
'content' => 'required|string',
'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
'published_date' => 'required|date',
'status' => 'required|in:published,draft',
```

---

## Tahap D2: CRUD Pendukung

### 1. Hero Slider

**Route:** `/admin/hero-slider`  
**Permission:** `konten.kelola`

**Fields:**
- title (string)
- subtitle (text)
- image (jpg/png, max 2MB)
- link_url (nullable)
- order (integer untuk sorting)
- is_active (boolean)

### 2. Sambutan Pimpinan

**Route:** `/admin/sambutan-pimpinan`  
**Permission:** `konten.kelola`

**Fields:**
- name (string) - Nama pimpinan
- position (string) - Jabatan
- photo (image)
- greeting_text (text)

### 3. Visi & Misi

**Route:** `/admin/visi-misi`  
**Permission:** `konten.kelola`

**Fields:**
- vision (text)
- mission (text)

### 4. Program Studi

**Route:** `/admin/program-studi`  
**Permission:** `konten.kelola`

**Fields:**
- name (string)
- level (S1, D3, S2, S3)
- total_semesters (integer)
- total_courses (integer)
- description (text)

### 5. Fasilitas

**Route:** `/admin/fasilitas`  
**Permission:** `konten.kelola`

**Fields:**
- name (string)
- location (string)
- description (text)
- image (nullable)

### 6. Pengaturan Situs

**Route:** `/admin/pengaturan`  
**Permission:** `konten.kelola`

**Fields (key-value table):**
- site_name
- site_tagline
- contact_email
- contact_phone
- contact_address
- footer_copyright

---

## Tahap E: Feature Testing

**Path:** `tests/Feature/`

### 1. PublicPagesTest.php

```php
test('halaman beranda dapat diakses publik')
test('halaman repositori dapat diakses publik')
test('halaman berita dapat diakses publik')
test('halaman detail berita dapat diakses publik')
```

### 2. AuthTest.php

```php
test('login berhasil dengan kredensial valid')
test('login gagal dengan kredensial invalid')
test('logout berhasil')
```

### 3. AdminAccessTest.php

```php
test('guest ditolak saat mengakses admin')
test('admin dapat mengakses dashboard')
test('editor dapat mengakses admin berita')
test('editor ditolak 403 saat mengakses admin pengguna')
```

### 4. TeachingMaterialCRUDTest.php

```php
test('admin dapat melihat daftar perangkat ajar')
test('admin dapat menambah perangkat ajar')
test('admin dapat mengedit perangkat ajar')
test('admin dapat menghapus perangkat ajar')
test('filter dan pencarian berfungsi')
```

### 5. FileDownloadTest.php

```php
test('publik dapat mengunduh materi perangkat ajar')
test('unduh file yang tidak ada mengembalikan 404')
```

---

## Implementation Checklist

### Tahap C: RBAC
- [ ] Install spatie/laravel-permission
- [ ] Migrasi & konfigurasi
- [ ] Buat RolePermissionSeeder
- [ ] Buat UserSeeder (admin & editor)
- [ ] Setup auth routes (login, logout)
- [ ] Middleware protection
- [ ] Halaman 403 custom
- [ ] Test RBAC

### Tahap D1: CRUD Utama
- [ ] FormRequest untuk TeachingMaterial
- [ ] CRUD TeachingMaterial + upload PDF
- [ ] FormRequest untuk News
- [ ] CRUD News + upload gambar + slug
- [ ] FormRequest untuk Announcement
- [ ] CRUD Announcement + slug
- [ ] File storage cleanup on delete

### Tahap D2: CRUD Pendukung
- [ ] CRUD Hero Slider
- [ ] CRUD Sambutan Pimpinan
- [ ] CRUD Visi Misi
- [ ] CRUD Program Studi
- [ ] CRUD Fasilitas
- [ ] CRUD Pengaturan Situs

### Tahap E: Testing
- [ ] PublicPagesTest
- [ ] AuthTest
- [ ] AdminAccessTest
- [ ] TeachingMaterialCRUDTest
- [ ] FileDownloadTest
- [ ] Run: `php artisan test`

---

## Notes

- Semua form admin menggunakan estetika abu-abu editorial (sama dengan frontend)
- Validasi error ditampilkan dengan jelas
- Flash message sukses/error menggunakan session
- Soft delete untuk data penting (news, teaching_materials)
- File storage: `storage/app/public/` dengan symlink
- Pagination menggunakan design system yang sudah ada

---

**Status:** Siap implementasi  
**Estimasi:** 3-4 jam (semua tahap)

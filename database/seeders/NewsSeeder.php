<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $news = [
            [
                'title' => 'Simposium Nasional Kurikulum Arsip Digital Perguruan Tinggi 2026',
                'slug' => 'simposium-nasional-kurikulum-arsip-digital-2026',
                'excerpt' => 'Universitas Pendidikan menyelenggarakan simposium nasional tentang standardisasi repositori akademik digital.',
                'content' => '<p>Universitas Pendidikan menyelenggarakan Simposium Nasional Kurikulum Arsip Digital Perguruan Tinggi pada 19–20 Desember 2026 di Auditorium Utama. Kegiatan ini dihadiri oleh para pimpinan fakultas, kepala laboratorium, serta pengelola repositori akademik dari dua belas institusi pendidikan tinggi di Indonesia.</p>

<p>Dalam pidato pembukaannya, Rektor Prof. Dr. Ahmad Syarif, M.T. menekankan pentingnya standar dokumentasi perangkat ajar yang terbuka, terindeks, dan mudah diakses oleh mahasiswa lintas semester. Ketersediaan silabus, modul praktikum, serta bahan ajar terstruktur menjadi fondasi utama kualitas pembelajaran di tingkat sarjana maupun diploma.</p>

<h2>Tiga Rekomendasi Utama Standarisasi Repositori</h2>

<p>Forum diskusi panel menghasilkan tiga rekomendasi teknis yang akan diterapkan mulai Semester Genap Tahun Akademik 2026/2027:</p>

<ul>
<li>Penyeragaman struktur metadata kode mata kuliah, jenjang, dan semester di seluruh program studi.</li>
<li>Penerapan format berkas PDF/A untuk menjamin keterbacaan dokumen perangkat ajar jangka panjang.</li>
<li>Integrasi jadwal pembaruan materi oleh dosen pengampu sebelum masa pengisian Kartu Rencana Studi dimulai.</li>
</ul>

<p>Seluruh hasil prosiding simposium dan panduan implementasi repositori dapat diunduh secara terbuka melalui halaman Repositori Perangkat Ajar di portal resmi universitas.</p>',
                'image_path' => '/images/berita_seminar_nasional.jpg',
                'category' => 'Akademik',
                'published_date' => '2026-12-20',
                'status' => 'published',
            ],
            [
                'title' => 'Jadwal Pengisian Kartu Rencana Studi Semester Genap 2026/2027',
                'slug' => 'jadwal-pengisian-krs-semester-genap-2026-2027',
                'excerpt' => 'Pengisian KRS untuk semester genap tahun akademik 2026/2027 dibuka mulai 5 Januari hingga 15 Januari 2027.',
                'content' => '<p>Biro Akademik mengumumkan jadwal pengisian Kartu Rencana Studi (KRS) untuk Semester Genap Tahun Akademik 2026/2027 akan dibuka mulai 5 Januari hingga 15 Januari 2027 melalui sistem informasi akademik.</p>

<p>Mahasiswa diwajibkan berkonsultasi dengan dosen pembimbing akademik sebelum melakukan pengisian KRS. Pastikan Indeks Prestasi Semester (IPS) dan beban Satuan Kredit Semester (SKS) telah sesuai dengan ketentuan yang berlaku.</p>

<h2>Ketentuan Beban SKS</h2>

<ul>
<li>IPS ≥ 3.00: maksimal 24 SKS</li>
<li>IPS 2.50 - 2.99: maksimal 21 SKS</li>
<li>IPS < 2.50: maksimal 18 SKS</li>
</ul>

<p>Informasi lebih lanjut dapat diakses melalui portal mahasiswa atau menghubungi Biro Akademik pada jam kerja.</p>',
                'image_path' => '/images/berita_perpustakaan_arsip.jpg',
                'category' => 'Akademik',
                'published_date' => '2026-12-18',
                'status' => 'published',
            ],
            [
                'title' => 'Pembukaan Hibah Penelitian Dosen dan Pengabdian Masyarakat',
                'slug' => 'pembukaan-hibah-penelitian-dosen-pengabdian-masyarakat',
                'excerpt' => 'Lembaga Penelitian dan Pengabdian Masyarakat membuka pendaftaran hibah internal untuk dosen tahun 2027.',
                'content' => '<p>Lembaga Penelitian dan Pengabdian Masyarakat (LPPM) Universitas Pendidikan membuka pendaftaran hibah penelitian internal dan program pengabdian kepada masyarakat untuk periode tahun 2027.</p>

<p>Hibah ini ditujukan untuk mendukung riset dosen di bidang teknologi informasi, pendidikan, dan pengembangan masyarakat dengan total dana mencapai 500 juta rupiah.</p>

<h2>Skema Hibah yang Tersedia</h2>

<ul>
<li>Penelitian Dasar: dana maksimal 30 juta per proposal</li>
<li>Penelitian Terapan: dana maksimal 50 juta per proposal</li>
<li>Pengabdian Masyarakat: dana maksimal 20 juta per proposal</li>
</ul>

<p>Pendaftaran proposal dilakukan secara daring melalui portal LPPM mulai 2 Januari hingga 31 Januari 2027. Panduan penyusunan proposal dapat diunduh di situs resmi LPPM.</p>',
                'image_path' => '/images/berita_gedung_kampus.jpg',
                'category' => 'Penelitian',
                'published_date' => '2026-12-15',
                'status' => 'published',
            ],
        ];

        foreach ($news as $item) {
            News::create($item);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Announcement;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $announcements = [
            [
                'title' => 'Jadwal Ujian Akhir Semester Genap 2026/2027',
                'slug' => 'jadwal-ujian-akhir-semester-genap-2026-2027',
                'excerpt' => 'Pelaksanaan UAS akan dilaksanakan mulai tanggal 15 Juni hingga 30 Juni 2027.',
                'content' => '<p>Biro Akademik mengumumkan jadwal Ujian Akhir Semester (UAS) untuk Semester Genap Tahun Akademik 2026/2027 akan dilaksanakan mulai 15 Juni hingga 30 Juni 2027.</p><p>Mahasiswa diwajibkan memeriksa jadwal ujian melalui portal akademik dan mempersiapkan Kartu Tanda Mahasiswa (KTM) sebagai syarat mengikuti ujian.</p>',
                'image_path' => null,
                'published_date' => '2026-12-22',
                'status' => 'published',
            ],
            [
                'title' => 'Libur Akhir Tahun 2026',
                'slug' => 'libur-akhir-tahun-2026',
                'excerpt' => 'Universitas Pendidikan libur pada tanggal 24 Desember 2026 hingga 2 Januari 2027.',
                'content' => '<p>Dalam rangka libur akhir tahun 2026 dan tahun baru 2027, seluruh kegiatan akademik dan administrasi akan diliburkan mulai 24 Desember 2026 hingga 2 Januari 2027.</p><p>Kegiatan akan kembali normal pada tanggal 3 Januari 2027.</p>',
                'image_path' => null,
                'published_date' => '2026-12-20',
                'status' => 'published',
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::create($announcement);
        }
    }
}

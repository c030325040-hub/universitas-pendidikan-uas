<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeachingMaterial;

class TeachingMaterialSeeder extends Seeder
{
    public function run(): void
    {
        $materials = [
            [
                'course_code' => 'TIF-101',
                'course_name' => 'Pemrograman Web',
                'level' => 'S1',
                'semester' => 3,
                'lecturer' => 'Dr. Budi Santoso',
                'file_path' => '/files/teaching-materials/tif-101-pemrograman-web.pdf',
                'status' => 'published',
                'description' => 'Materi dasar pemrograman web mencakup HTML, CSS, JavaScript, dan PHP',
            ],
            [
                'course_code' => 'TIF-203',
                'course_name' => 'Basis Data Lanjut',
                'level' => 'S1',
                'semester' => 5,
                'lecturer' => 'Siti Nurlaila, M.Kom.',
                'file_path' => '/files/teaching-materials/tif-203-basis-data-lanjut.pdf',
                'status' => 'published',
                'description' => 'Studi mendalam tentang desain basis data relasional, normalisasi, dan optimasi query',
            ],
            [
                'course_code' => 'SI-105',
                'course_name' => 'Analisis & Desain Sistem',
                'level' => 'S1',
                'semester' => 3,
                'lecturer' => 'Ahmad Fauzi, M.T.',
                'file_path' => '/files/teaching-materials/si-105-analisis-desain-sistem.pdf',
                'status' => 'published',
                'description' => 'Metodologi analisis kebutuhan sistem dan perancangan aplikasi berbasis UML',
            ],
            [
                'course_code' => 'TIF-102',
                'course_name' => 'Algoritma & Struktur Data',
                'level' => 'S1',
                'semester' => 1,
                'lecturer' => 'Dr. Hendra Wijaya',
                'file_path' => '/files/teaching-materials/tif-102-algoritma-struktur-data.pdf',
                'status' => 'published',
                'description' => 'Konsep dasar algoritma, kompleksitas, array, linked list, stack, queue, tree, dan graph',
            ],
            [
                'course_code' => 'MI-304',
                'course_name' => 'Tata Kelola Teknologi Informasi',
                'level' => 'D3',
                'semester' => 5,
                'lecturer' => 'Ratna Dewi, M.Si.',
                'file_path' => '/files/teaching-materials/mi-304-tata-kelola-ti.pdf',
                'status' => 'published',
                'description' => 'Framework COBIT dan ITIL untuk pengelolaan TI di organisasi',
            ],
            [
                'course_code' => 'TIF-401',
                'course_name' => 'Metodologi Penelitian Informatika',
                'level' => 'S1',
                'semester' => 7,
                'lecturer' => 'Prof. Dr. Ahmad Syarif, M.T.',
                'file_path' => '/files/teaching-materials/tif-401-metodologi-penelitian.pdf',
                'status' => 'published',
                'description' => 'Prinsip penelitian ilmiah, metode kuantitatif dan kualitatif dalam bidang informatika',
            ],
            [
                'course_code' => 'TIF-205',
                'course_name' => 'Pemrograman Berorientasi Objek',
                'level' => 'S1',
                'semester' => 3,
                'lecturer' => 'Dr. Budi Santoso',
                'file_path' => '/files/teaching-materials/tif-205-pbo.pdf',
                'status' => 'published',
                'description' => 'Konsep OOP: enkapsulasi, inheritance, polimorfisme dengan Java dan C++',
            ],
            [
                'course_code' => 'SI-201',
                'course_name' => 'Sistem Informasi Manajemen',
                'level' => 'S1',
                'semester' => 5,
                'lecturer' => 'Ahmad Fauzi, M.T.',
                'file_path' => '/files/teaching-materials/si-201-sim.pdf',
                'status' => 'published',
                'description' => 'Peran sistem informasi dalam pengambilan keputusan manajerial',
            ],
            [
                'course_code' => 'TIF-301',
                'course_name' => 'Jaringan Komputer',
                'level' => 'S1',
                'semester' => 5,
                'lecturer' => 'Siti Nurlaila, M.Kom.',
                'file_path' => '/files/teaching-materials/tif-301-jaringan-komputer.pdf',
                'status' => 'published',
                'description' => 'Arsitektur jaringan, protokol TCP/IP, routing, switching, dan keamanan jaringan',
            ],
            [
                'course_code' => 'TIF-305',
                'course_name' => 'Kecerdasan Buatan',
                'level' => 'S1',
                'semester' => 7,
                'lecturer' => 'Dr. Hendra Wijaya',
                'file_path' => '/files/teaching-materials/tif-305-kecerdasan-buatan.pdf',
                'status' => 'published',
                'description' => 'Algoritma AI: search, machine learning, neural networks, dan aplikasi praktis',
            ],
        ];

        foreach ($materials as $material) {
            TeachingMaterial::create($material);
        }
    }
}

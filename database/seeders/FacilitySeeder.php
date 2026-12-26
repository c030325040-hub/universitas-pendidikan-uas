<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Perpustakaan Digital',
                'location' => 'Gedung Arsip Pusat Lantai 2',
                'description' => '10.000+ Koleksi Buku & Jurnal Terindeks',
            ],
            [
                'name' => 'Lab Komputer',
                'location' => 'Gedung Fakultas Teknik Lantai 3',
                'description' => '200 Unit PC Workstation Terpadu',
            ],
            [
                'name' => 'Ruang Seminar',
                'location' => 'Auditorium Utama',
                'description' => 'Kapasitas 300 Orang dengan Sistem Audio',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::create($facility);
        }
    }
}

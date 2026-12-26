<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomeContent;

class HomeContentSeeder extends Seeder
{
    public function run(): void
    {
        $contents = [
            [
                'key' => 'hero_title',
                'title' => 'PORTAL AKADEMIK UNIVERSITAS PENDIDIKAN',
                'content' => 'Platform terpadu untuk akses materi perkuliahan, berita kampus, dan informasi akademik mahasiswa & dosen.',
                'image_path' => null,
            ],
            [
                'key' => 'rector_greeting',
                'title' => 'SAMBUTAN REKTOR',
                'content' => 'Selamat datang di Portal Akademik Universitas Pendidikan. Platform ini dirancang untuk memudahkan akses informasi perkuliahan, repositori perangkat ajar, serta dokumentasi ilmiah bagi seluruh mahasiswa dan dosen secara transparan dan terstruktur.',
                'image_path' => '/images/rektor_ahmad_syarif.jpg',
            ],
            [
                'key' => 'rector_name',
                'title' => 'Prof. Dr. Ahmad Syarif, M.T.',
                'content' => 'Rektor Universitas Pendidikan',
                'image_path' => null,
            ],
        ];

        foreach ($contents as $content) {
            HomeContent::create($content);
        }
    }
}

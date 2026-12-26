<?php

namespace Tests\Feature;

use App\Models\TeachingMaterial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileDownloadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
    }

    public function test_publik_dapat_mengunduh_materi_perangkat_ajar(): void
    {
        Storage::disk('public')->put('teaching-materials/sample.pdf', '%PDF-1.4 konten uji');

        $material = TeachingMaterial::create([
            'course_code' => 'TIF-101',
            'course_name' => 'Pemrograman Web',
            'level' => 'S1',
            'semester' => 3,
            'lecturer' => 'Dr. Budi Santoso',
            'file_path' => 'teaching-materials/sample.pdf',
            'status' => 'published',
        ]);

        $response = $this->get(route('teaching-materials.download', $material->id));

        $response->assertOk();
        $response->assertDownload();
    }

    public function test_unduh_file_yang_tidak_ada_mengembalikan_404(): void
    {
        $material = TeachingMaterial::create([
            'course_code' => 'TIF-102',
            'course_name' => 'Algoritma',
            'level' => 'S1',
            'semester' => 1,
            'lecturer' => 'Dr. Hendra Wijaya',
            'file_path' => 'teaching-materials/tidak-ada.pdf',
            'status' => 'published',
        ]);

        $this->get(route('teaching-materials.download', $material->id))
            ->assertNotFound();
    }
}

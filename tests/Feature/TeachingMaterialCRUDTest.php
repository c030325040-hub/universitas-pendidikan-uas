<?php

namespace Tests\Feature;

use App\Models\TeachingMaterial;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeachingMaterialCRUDTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
        $this->seed(RolePermissionSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    public function test_admin_dapat_melihat_daftar_perangkat_ajar(): void
    {
        TeachingMaterial::create([
            'course_code' => 'TIF-101',
            'course_name' => 'Pemrograman Web',
            'level' => 'S1',
            'semester' => 3,
            'lecturer' => 'Dr. Budi Santoso',
            'file_path' => 'teaching-materials/tif-101.pdf',
            'status' => 'published',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.teaching-materials.index'))
            ->assertOk()
            ->assertSee('TIF-101')
            ->assertSee('Pemrograman Web');
    }

    public function test_admin_dapat_menambah_perangkat_ajar(): void
    {
        $file = UploadedFile::fake()->create('materi.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->admin)->post(route('admin.teaching-materials.store'), [
            'course_code' => 'TIF-201',
            'course_name' => 'Struktur Data',
            'level' => 'S1',
            'semester' => 3,
            'lecturer' => 'Dr. Hendra Wijaya',
            'file' => $file,
            'status' => 'published',
            'description' => 'Materi struktur data.',
        ]);

        $response->assertRedirect(route('admin.teaching-materials.index'));
        $this->assertDatabaseHas('teaching_materials', [
            'course_code' => 'TIF-201',
            'course_name' => 'Struktur Data',
        ]);

        $material = TeachingMaterial::where('course_code', 'TIF-201')->firstOrFail();
        $this->assertNotNull($material->file_path);
        Storage::disk('public')->assertExists($material->file_path);
    }

    public function test_admin_dapat_mengedit_perangkat_ajar_dan_mengganti_file(): void
    {
        Storage::disk('public')->put('teaching-materials/lama.pdf', 'konten lama');

        $material = TeachingMaterial::create([
            'course_code' => 'TIF-301',
            'course_name' => 'Jaringan Komputer',
            'level' => 'S1',
            'semester' => 5,
            'lecturer' => 'Siti Nurlaila, M.Kom.',
            'file_path' => 'teaching-materials/lama.pdf',
            'status' => 'published',
        ]);

        $newFile = UploadedFile::fake()->create('baru.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->admin)->put(route('admin.teaching-materials.update', $material), [
            'course_code' => 'TIF-301',
            'course_name' => 'Jaringan Komputer Lanjut',
            'level' => 'S1',
            'semester' => 5,
            'lecturer' => 'Siti Nurlaila, M.Kom.',
            'file' => $newFile,
            'status' => 'draft',
        ]);

        $response->assertRedirect(route('admin.teaching-materials.index'));

        $material->refresh();
        $this->assertSame('Jaringan Komputer Lanjut', $material->course_name);
        $this->assertSame('draft', $material->status);
        Storage::disk('public')->assertMissing('teaching-materials/lama.pdf');
        Storage::disk('public')->assertExists($material->file_path);
    }

    public function test_admin_dapat_menghapus_perangkat_ajar_dan_file(): void
    {
        Storage::disk('public')->put('teaching-materials/hapus.pdf', 'konten');

        $material = TeachingMaterial::create([
            'course_code' => 'TIF-401',
            'course_name' => 'Metodologi Penelitian',
            'level' => 'S1',
            'semester' => 7,
            'lecturer' => 'Prof. Dr. Ahmad Syarif, M.T.',
            'file_path' => 'teaching-materials/hapus.pdf',
            'status' => 'published',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.teaching-materials.destroy', $material));

        $response->assertRedirect(route('admin.teaching-materials.index'));
        $this->assertSoftDeleted('teaching_materials', ['id' => $material->id]);
        Storage::disk('public')->assertMissing('teaching-materials/hapus.pdf');
    }

    public function test_filter_dan_pencarian_berfungsi(): void
    {
        TeachingMaterial::create([
            'course_code' => 'TIF-101',
            'course_name' => 'Pemrograman Web',
            'level' => 'S1',
            'semester' => 3,
            'lecturer' => 'Dr. Budi Santoso',
            'file_path' => 'teaching-materials/a.pdf',
            'status' => 'published',
        ]);

        TeachingMaterial::create([
            'course_code' => 'MI-304',
            'course_name' => 'Tata Kelola TI',
            'level' => 'D3',
            'semester' => 5,
            'lecturer' => 'Ratna Dewi, M.Si.',
            'file_path' => 'teaching-materials/b.pdf',
            'status' => 'published',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.teaching-materials.index', ['search' => 'Pemrograman']))
            ->assertOk()
            ->assertSee('Pemrograman Web')
            ->assertDontSee('Tata Kelola TI');

        $this->actingAs($this->admin)
            ->get(route('admin.teaching-materials.index', ['level' => 'D3']))
            ->assertOk()
            ->assertSee('Tata Kelola TI')
            ->assertDontSee('Pemrograman Web');
    }
}

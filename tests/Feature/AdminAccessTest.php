<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_guest_ditolak_saat_mengakses_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/berita')->assertRedirect(route('login'));
        $this->get('/admin/pengguna')->assertRedirect(route('login'));
    }

    public function test_admin_dapat_mengakses_dashboard(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin');
    }

    public function test_editor_dapat_mengakses_admin_berita(): void
    {
        $editor = User::factory()->create();
        $editor->assignRole('editor');

        $this->actingAs($editor)
            ->get(route('admin.news.index'))
            ->assertOk()
            ->assertSee('Manajemen Berita');
    }

    public function test_editor_ditolak_403_saat_mengakses_admin_pengguna(): void
    {
        $editor = User::factory()->create();
        $editor->assignRole('editor');

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden()
            ->assertSee('Akses Ditolak');
    }

    public function test_admin_dapat_mengakses_admin_pengguna(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Manajemen Pengguna');
    }
}

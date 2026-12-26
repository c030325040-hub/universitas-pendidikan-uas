<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_login_berhasil_dengan_kredensial_valid(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@contoh.test',
            'password' => Hash::make('password123'),
        ]);
        $user->assignRole('admin');

        $response = $this->post(route('login.store'), [
            'email' => 'admin@contoh.test',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_gagal_dengan_kredensial_invalid(): void
    {
        User::factory()->create([
            'email' => 'admin@contoh.test',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'admin@contoh.test',
            'password' => 'password-salah',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
    }

    public function test_logout_berhasil(): void
    {
        $user = User::factory()->create();
        $user->assignRole('editor');

        $response = $this->actingAs($user)->post(route('logout'));

        $this->assertGuest();
        $response->assertRedirect(route('home'));
    }
}

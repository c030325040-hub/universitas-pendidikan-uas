<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'berita.lihat',
            'berita.kelola',
            'pengumuman.kelola',
            'perangkatajar.lihat',
            'perangkatajar.tambah',
            'perangkatajar.kelola',
            'pengguna.kelola',
            'konten.kelola',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $editor = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'web']);

        $admin->syncPermissions($permissions);
        $editor->syncPermissions(array_values(array_diff($permissions, ['pengguna.kelola'])));
    }
}

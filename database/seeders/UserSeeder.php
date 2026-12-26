<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Admin Universitas Pendidikan',
                'email' => 'admin@contoh.test',
                'role' => 'admin',
                'password_env' => 'SEED_ADMIN_PASSWORD',
            ],
            [
                'name' => 'Editor Universitas Pendidikan',
                'email' => 'editor@contoh.test',
                'role' => 'editor',
                'password_env' => 'SEED_EDITOR_PASSWORD',
            ],
        ];

        foreach ($accounts as $account) {
            $password = env($account['password_env']);

            if (empty($password)) {
                $password = Str::password(20);
                $this->command?->warn("{$account['password_env']} belum diatur. Gunakan password sementara untuk {$account['email']}: {$password}");
            }

            $user = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($password),
                ]
            );

            $user->syncRoles([$account['role']]);
        }
    }
}

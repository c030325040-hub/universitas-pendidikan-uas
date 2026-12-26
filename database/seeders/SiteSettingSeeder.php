<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'site_name' => 'Universitas Pendidikan',
            'site_tagline' => 'Portal Akademik Universitas Pendidikan',
            'contact_email' => 'akademik@unpend.ac.id',
            'contact_phone' => '(021) 555-0148',
            'contact_address' => 'Jl. Pendidikan Raya No. 10',
            'footer_copyright' => '© 2026 Universitas Pendidikan. Rifa Zahro (C030325040)',
        ];

        foreach ($defaults as $key => $value) {
            SiteSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}

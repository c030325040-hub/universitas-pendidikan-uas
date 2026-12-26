<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'name' => 'Teknik Informatika',
                'level' => 'S1',
                'total_semesters' => 8,
                'total_courses' => 42,
                'description' => 'Program studi yang mempelajari perancangan, pengembangan, dan pengelolaan sistem perangkat lunak',
            ],
            [
                'name' => 'Sistem Informasi',
                'level' => 'S1',
                'total_semesters' => 8,
                'total_courses' => 40,
                'description' => 'Program studi yang fokus pada pengelolaan informasi dan sistem informasi manajemen',
            ],
            [
                'name' => 'Manajemen Informatika',
                'level' => 'D3',
                'total_semesters' => 6,
                'total_courses' => 38,
                'description' => 'Program diploma yang melatih tenaga ahli madya di bidang teknologi informasi',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::create($program);
        }
    }
}

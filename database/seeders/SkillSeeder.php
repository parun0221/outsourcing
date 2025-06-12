<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            ['name' => 'CSS', 'description' => 'tampilan menarik.'],
            ['name' => 'Go', 'description' => 'Backend data luas.'],
            ['name' => 'PHP', 'description' => 'Backend data medium.'],
            ['name' => 'java', 'description' => 'Father of Program.'],
            ['name' => 'C', 'description' => 'Backend dasar.'],
            ['name' => 'C#', 'description' => 'C untuk backend.'],
            ['name' => 'C++', 'description' => 'Lanjutan C.'],
        ];

        DB::table('skills')->insert($skills);
    }
}

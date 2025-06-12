<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder {
    public function run(): void {
        $positions = [
            ['name' => 'Software Engineer', 'description' => 'Mengembangkan perangkat lunak dan aplikasi.'],
            ['name' => 'Data Analyst', 'description' => 'Menganalisis data untuk mendapatkan insight bisnis.'],
            ['name' => 'Cybersecurity Specialist', 'description' => 'Melindungi sistem dan jaringan dari ancaman keamanan.'],
            ['name' => 'UI/UX Designer', 'description' => 'Mendesain pengalaman dan antarmuka pengguna.'],
            ['name' => 'DevOps Engineer', 'description' => 'Mengelola infrastruktur dan deployment aplikasi.'],
            ['name' => 'Cloud Engineer', 'description' => 'Mengelola layanan berbasis cloud dan arsitektur sistem.'],
            ['name' => 'AI/ML Engineer', 'description' => 'Mengembangkan model kecerdasan buatan dan machine learning.'],
        ];

        DB::table('positions')->insert($positions);
    }
}

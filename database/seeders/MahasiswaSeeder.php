<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run()
    {
        DB::table('table_mahasiswa')->insert([
            [
                'NIM' => '202201001',
                'name' => 'Andi Pratama',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2002-05-10',
                'jurusan' => 'Bisnis Digital',
                'angkatan' => 2022,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'NIM' => '202201002',
                'name' => 'Budi Santoso',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2003-01-15',
                'jurusan' => 'Sistem dan Teknologi Informasi',
                'angkatan' => 2022,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'NIM' => '202201003',
                'name' => 'Clara Wijaya',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '2002-12-20',
                'jurusan' => 'Kewirausahaan',
                'angkatan' => 2022,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

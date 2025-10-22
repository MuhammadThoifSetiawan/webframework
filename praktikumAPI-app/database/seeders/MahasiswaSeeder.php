<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run()
    {
        $mahasiswas = [
            [
                'nama' => 'Thiof Setiawan',
                'nim' => '20210001',
                'email' => 'thiof.setiawan@student.ac.id',
                'telepon' => '081111111111',
                'fakultas' => 'Teknik',
                'prodi' => 'Teknik Informatika',
                'angkatan' => 2021,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Siti Aminah',
                'nim' => '20210002',
                'email' => 'siti.aminah@student.ac.id',
                'telepon' => '082222222222',
                'fakultas' => 'Ekonomi',
                'prodi' => 'Manajemen',
                'angkatan' => 2021,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Budi Cahyono',
                'nim' => '20220001',
                'email' => 'budi.cahyono@student.ac.id',
                'telepon' => '083333333333',
                'fakultas' => 'Teknik',
                'prodi' => 'Teknik Sipil',
                'angkatan' => 2022,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dewi Lestari',
                'nim' => '20220002',
                'email' => 'dewi.lestari@student.ac.id',
                'telepon' => '084444444444',
                'fakultas' => 'Ekonomi',
                'prodi' => 'Akuntansi',
                'angkatan' => 2022,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ahmad Fauzi',
                'nim' => '20230001',
                'email' => 'ahmad.fauzi@student.ac.id',
                'telepon' => '085555555555',
                'fakultas' => 'Teknik',
                'prodi' => 'Teknik Informatika',
                'angkatan' => 2023,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        Mahasiswa::insert($mahasiswas);
          $this->command->info('Data mahasiswa berhasil di-seed!');
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Dosen;

class DosenSeeder extends Seeder
{
  public function run()
    {
        $dosens = [
            [
                'nama' => 'Thoif Setiawan S.Teh',
                'nidn' => '1234567890',
                'email' => 'thoif.setiawan@universitas.ac.id',
                'telepon' => '081234567890',
                'fakultas' => 'Teknik',
                'prodi' => 'Teknik Informatika',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        
            [
                'nama' => 'Prof. Siti Nurhaliza, M.Sc',
                'nidn' => '0987654321',
                'email' => 'siti.nurhaliza@universitas.ac.id',
                'telepon' => '082345678901',
                'fakultas' => 'Ekonomi',
                'prodi' => 'Manajemen',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dr. Budi Santoso, M.T',
                'nidn' => '1122334455',
                'email' => 'budi.santoso@universitas.ac.id',
                'telepon' => '083456789012',
                'fakultas' => 'Teknik',
                'prodi' => 'Teknik Sipil',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dr. Dewi Lestari, S.E., M.Si',
                'nidn' => '2233445566',
                'email' => 'dewi.lestari@universitas.ac.id',
                'telepon' => '084567890123',
                'fakultas' => 'Ekonomi',
                'prodi' => 'Akuntansi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dr. Ahmad Fauzi, S.H., M.H',
                'nidn' => '3344556677',
                'email' => 'ahmad.fauzi@universitas.ac.id',
                'telepon' => '085678901234',
                'fakultas' => 'Hukum',
                'prodi' => 'Ilmu Hukum',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        Dosen::insert($dosens);
        $this->command->info('Data dosen berhasil di-seed!');
    }

}

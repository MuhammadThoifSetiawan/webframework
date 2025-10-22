<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FakultasSeeder extends Seeder
{
    public function run()
    {
        // Nonaktifkan constraint sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        $fakultas = [
            [
                'nama_fakultas' => 'Fakultas Teknik',
                'kode_fakultas' => 'FT',
                'dekan' => 'Thiof Setiawan, S.Teh',
                'deskripsi' => 'Fakultas Teknik merupakan salah satu fakultas unggulan di universitas kami.',
            ],
            [
                'nama_fakultas' => 'Fakultas Ilmu Komputer',
                'kode_fakultas' => 'FIK',
                'dekan' => 'Dr. Ahmad Fauzi, M.Kom',
                'deskripsi' => 'Fakultas Ilmu Komputer fokus pada pengembangan teknologi informasi dan komputer.',
            ],
            [
                'nama_fakultas' => 'Fakultas Ekonomi',
                'kode_fakultas' => 'FE',
                'dekan' => 'Dr. Siti Aminah, SE, M.Si',
                'deskripsi' => 'Fakultas Ekonomi menghasilkan lulusan yang berkualitas di bidang ekonomi dan bisnis.',
            ],
            [
                'nama_fakultas' => 'Fakultas Hukum',
                'kode_fakultas' => 'FH',
                'dekan' => 'Dr. Ahmad Fauzi, S.H, M.H',
                'deskripsi' => 'Fakultas Hukum menyiapkan sarjana hukum yang profesional dan berintegritas.',
            ],
        ];

        foreach ($fakultas as $item) {
            // Gunakan firstOrCreate untuk menghindari duplikasi
            Fakultas::firstOrCreate(
                ['kode_fakultas' => $item['kode_fakultas']], // Kunci unik
                [
                    'nama_fakultas' => $item['nama_fakultas'],
                    'dekan' => $item['dekan'],
                    'deskripsi' => $item['deskripsi']
                ]
            );
        }
        
        // Aktifkan kembali constraint
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->command->info('Data fakultas berhasil di-seed!');
    }
}
<?php

namespace Database\Seeders;

use App\Models\Prodi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdiSeeder extends Seeder
{
    public function run()
    {
        // Nonaktifkan constraint sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        $prodis = [
            [
                'nama_prodi' => 'Teknik Informatika',
                'kode_prodi' => 'TI',
                'nama_fakultas' => 'Fakultas Teknik',
                'jenjang' => 'S1',
                'akreditasi' => 'A',
                'kaprodi' => 'Thiof Setiawan, S.Teh',
                'deskripsi' => 'Program studi Teknik Informatika mempelajari tentang teknologi informasi dan komputer.',
            ],
            [
                'nama_prodi' => 'Sistem Informasi',
                'kode_prodi' => 'SI',
                'nama_fakultas' => 'Fakultas Ilmu Komputer',
                'jenjang' => 'S1',
                'akreditasi' => 'A',
                'kaprodi' => 'Dr. Ir. Budi Santoso, M.Kom',
                'deskripsi' => 'Program studi Sistem Informasi mempelajari tentang pengelolaan dan pengembangan sistem informasi.',
            ],
            [
                'nama_prodi' => 'Manajemen',
                'kode_prodi' => 'MJ',
                'nama_fakultas' => 'Fakultas Ekonomi',
                'jenjang' => 'S1',
                'akreditasi' => 'A',
                'kaprodi' => 'Dr. Dewi Lestari, SE, M.Si',
                'deskripsi' => 'Program studi Manajemen mempelajari tentang manajemen bisnis dan organisasi.',
            ],
            [
                'nama_prodi' => 'Ilmu Hukum',
                'kode_prodi' => 'IH',
                'nama_fakultas' => 'Fakultas Hukum',
                'jenjang' => 'S1',
                'akreditasi' => 'B',
                'kaprodi' => 'Dr. Budi Cahyono, S.H, M.H',
                'deskripsi' => 'Program studi Ilmu Hukum mempelajari tentang hukum dan perundang-undangan.',
            ],
        ];

        foreach ($prodis as $item) {
            // Gunakan firstOrCreate untuk menghindari duplikasi
            Prodi::firstOrCreate(
                ['kode_prodi' => $item['kode_prodi']], // Kunci unik
                [
                    'nama_prodi' => $item['nama_prodi'],
                    'nama_fakultas' => $item['nama_fakultas'],
                    'jenjang' => $item['jenjang'],
                    'akreditasi' => $item['akreditasi'],
                    'kaprodi' => $item['kaprodi'],
                    'deskripsi' => $item['deskripsi']
                ]
            );
        }
        
        // Aktifkan kembali constraint
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->command->info('Data prodi berhasil di-seed!');
    }
}
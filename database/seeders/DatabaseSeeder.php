<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peserta;
use App\Models\Nilai;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            SettingSeeder::class,
        ]);

        // Sample Peserta untuk kemudahan testing
        $peserta1 = Peserta::updateOrCreate(
            ['username' => '2026001'],
            [
                'password'      => 'rahasia123',
                'nama'          => 'Ahmad Rifai Saputra',
                'sekolah_asal'  => 'SMP Negeri 1 Sleman',
                'tanggal_lahir' => '2011-04-15',
                'sesi_waktu'    => 'Sesi 1 (08.00 - 10.00 WIB)',
                'link_soal'     => 'https://cbt.smauii.sch.id/exam/demo',
                'nomor_peserta' => 'TKA-2026-001',
                'ruangan'       => 'Lab Komputer 1',
            ]
        );

        Nilai::updateOrCreate(
            ['peserta_id' => $peserta1->id],
            [
                'skor_total'   => 88.50,
                'peringkat'    => 1,
                'rincian_skor' => [
                    'penalaran'         => 90,
                    'literasi_indo'     => 85,
                    'literasi_inggris'  => 92,
                    'numerasi'          => 87,
                ],
                'status'       => 'Sangat Baik',
            ]
        );

        $peserta2 = Peserta::updateOrCreate(
            ['username' => '2026002'],
            [
                'password'      => 'pass456',
                'nama'          => 'Siti Nurhaliza',
                'sekolah_asal'  => 'MTsN 1 Yogyakarta',
                'tanggal_lahir' => '2011-08-20',
                'sesi_waktu'    => 'Sesi 2 (10.30 - 12.30 WIB)',
                'link_soal'     => 'https://cbt.smauii.sch.id/exam/demo',
                'nomor_peserta' => 'TKA-2026-002',
                'ruangan'       => 'Lab Komputer 2',
            ]
        );
        // Peserta 2 sengaja belum diberi nilai untuk menguji kondisi tombol disable
    }
}

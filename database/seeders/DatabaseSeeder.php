<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peserta;
use App\Models\Nilai;
use App\Models\JadwalTo;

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

        // Default Jadwal TO Master
        $jadwal1 = JadwalTo::firstOrCreate(
            ['tahun' => '2026/2027', 'batch' => 'Batch 1'],
            [
                'nama_sesi'              => 'Try Out Akbar SMP/MTs Gelombang 1',
                'link_cbt_asal'          => 'https://cbt.smauiiyk.sch.id/',
                'link_cbt_direct'        => 'https://cbt.smauiiyk.sch.id/login',
                'tanggal_pelaksanaan'    => '2026-10-15',
                'keterangan'             => 'Pelaksanaan serentak sesi pagi & siang',
                'is_active'              => true,
                'is_nilai_active'        => true,
                'is_pembahasan_active'   => true,
            ]
        );

        $jadwal2 = JadwalTo::firstOrCreate(
            ['tahun' => '2026/2027', 'batch' => 'Batch 2'],
            [
                'nama_sesi'              => 'Try Out Susulan & Tambahan SMP/MTs',
                'link_cbt_asal'          => 'https://cbt.smauiiyk.sch.id/',
                'link_cbt_direct'        => 'https://cbt.smauiiyk.sch.id/login',
                'tanggal_pelaksanaan'    => '2026-10-22',
                'keterangan'             => 'Khusus pendaftar gelombang 2',
                'is_active'              => true,
                'is_nilai_active'        => false,
                'is_pembahasan_active'   => false,
            ]
        );

        // Sample Peserta untuk kemudahan testing
        $peserta1 = Peserta::updateOrCreate(
            ['username' => '2026001'],
            [
                'jadwal_to_id'  => $jadwal1->id,
                'password'      => 'rahasia123',
                'nama'          => 'AHMAD RIFAI SAPUTRA',
                'sekolah_asal'  => 'SMP NEGERI 1 SLEMAN',
                'tanggal_lahir' => '2011-04-15',
                'sesi_waktu'    => 'Sesi 1 (08.00 - 10.00 WIB)',
                'link_soal'     => 'https://to-aspdsmp.smauiiyk.sch.id/',
                'nomor_peserta' => 'TKA-2026-001',
            ]
        );

        Nilai::updateOrCreate(
            ['peserta_id' => $peserta1->id],
            [
                'rincian_skor' => [
                    'penalaran'         => 90,
                    'literasi_indo'     => 85,
                    'literasi_inggris'  => 92,
                    'numerasi'          => 87,
                ],
            ]
        );

        $peserta2 = Peserta::updateOrCreate(
            ['username' => '2026002'],
            [
                'jadwal_to_id'  => $jadwal1->id,
                'password'      => 'pass456',
                'nama'          => 'SITI NURHALIZA',
                'sekolah_asal'  => 'MTSN 1 YOGYAKARTA',
                'tanggal_lahir' => '2011-08-20',
                'sesi_waktu'    => 'Sesi 2 (10.30 - 12.30 WIB)',
                'link_soal'     => 'https://to-aspdsmp.smauiiyk.sch.id/',
                'nomor_peserta' => 'TKA-2026-002',
            ]
        );
        // Peserta 2 sengaja belum diberi nilai untuk menguji kondisi tombol disable
    }
}

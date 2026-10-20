<?php

namespace App\Services;

use App\Models\Peserta;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PesertaImportService
{
    /**
     * Import peserta dari file CSV.
     *
     * @param string $filePath
     * @param int|null $jadwalToId
     * @return array [status, created, updated, errors, message]
     */
    public function importCsv(string $filePath, ?int $jadwalToId = null): array
    {
        $created = 0;
        $updated = 0;
        $errors = [];

        if (!file_exists($filePath) || !is_readable($filePath)) {
            return [
                'status'  => false,
                'message' => 'File CSV tidak dapat ditemukan atau dibaca.',
                'created' => 0,
                'updated' => 0,
                'errors'  => ['File tidak dapat diakses'],
            ];
        }

        DB::beginTransaction();
        try {
            $handle = fopen($filePath, 'r');
            $header = null;
            $rowIndex = 1;

            while (($row = fgetcsv($handle, 2000, ',')) !== false) {
                // Bersihkan BOM jika ada
                if ($rowIndex === 1) {
                    $row[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $row[0]);
                    $header = array_map('trim', array_map('strtolower', $row));
                    $rowIndex++;
                    continue;
                }

                if (empty(array_filter($row))) {
                    $rowIndex++;
                    continue; // Skip baris kosong
                }

                $data = array_combine($header, $row);
                if (!$data) {
                    $errors[] = "Baris {$rowIndex}: Jumlah kolom tidak cocok dengan header template.";
                    $rowIndex++;
                    continue;
                }

                $username = trim($data['username'] ?? '');
                if (empty($username)) {
                    $rowIndex++;
                    continue;
                }

                // Normalisasi tanggal lahir (dukung d-m-Y sesuai spesifikasi V3 dan Y-m-d)
                $tanggalLahirRaw = trim($data['tanggal_lahir'] ?? '');
                $tanggalLahir = null;
                if (!empty($tanggalLahirRaw)) {
                    try {
                        if (preg_match('/^\d{1,2}-\d{1,2}-\d{4}$/', $tanggalLahirRaw)) {
                            $tanggalLahir = Carbon::createFromFormat('d-m-Y', $tanggalLahirRaw)->format('Y-m-d');
                        } elseif (preg_match('/^\d{1,2}\/\d{1,2}\/\d{4}$/', $tanggalLahirRaw)) {
                            $tanggalLahir = Carbon::createFromFormat('d/m/Y', $tanggalLahirRaw)->format('Y-m-d');
                        } else {
                            $tanggalLahir = Carbon::parse($tanggalLahirRaw)->format('Y-m-d');
                        }
                    } catch (\Exception $e) {
                        $errors[] = "Baris {$rowIndex} ({$username}): Format tanggal lahir tidak valid '{$tanggalLahirRaw}'. Gunakan format DD-MM-YYYY.";
                        $rowIndex++;
                        continue;
                    }
                }

                // Sanitasi Nama Siswa & Nama Sekolah (strtoupper & trim)
                $rawNama = $data['nama'] ?? ($data['nama_siswa'] ?? 'PESERTA CBT');
                $namaSiswa = strtoupper(trim($rawNama));

                $rawSekolah = $data['sekolah_asal'] ?? ($data['nama_sekolah'] ?? '-');
                $namaSekolah = strtoupper(trim($rawSekolah));

                // Auto-fill link CBT jika kosong / default
                $linkSoal = !empty($data['link_soal']) ? trim($data['link_soal']) : 'https://to-aspdsmp.smauiiyk.sch.id/';

                $nomorPeserta = !empty($data['nomor_peserta']) ? trim($data['nomor_peserta']) : 'TKA-' . $username;

                // Ambil id_jadwal_to dari baris CSV jika ada, atau fallback ke parameter $jadwalToId
                $rowJadwalId = !empty($data['id_jadwal_to']) ? (int)trim($data['id_jadwal_to']) : $jadwalToId;

                $exists = Peserta::where('username', $username)->exists();

                $updateData = [
                    'password'      => trim($data['password'] ?? '123456'),
                    'nama'          => $namaSiswa,
                    'sekolah_asal'  => $namaSekolah,
                    'tanggal_lahir' => $tanggalLahir,
                    'link_soal'     => $linkSoal,
                    'nomor_peserta' => $nomorPeserta,
                ];

                if ($rowJadwalId) {
                    $updateData['jadwal_to_id'] = $rowJadwalId;
                }

                $peserta = Peserta::updateOrCreate(
                    ['username' => $username],
                    $updateData
                );

                if ($rowJadwalId) {
                    $peserta->jadwalTos()->syncWithoutDetaching([$rowJadwalId]);
                }

                if ($exists) {
                    $updated++;
                } else {
                    $created++;
                }

                $rowIndex++;
            }

            fclose($handle);
            DB::commit();

            return [
                'status'  => true,
                'message' => "Proses impor selesai! {$created} data baru berhasil ditambahkan, {$updated} data berhasil diperbarui.",
                'created' => $created,
                'updated' => $updated,
                'errors'  => $errors,
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            return [
                'status'  => false,
                'message' => 'Terjadi kesalahan sistem saat memproses impor CSV: ' . $e->getMessage(),
                'created' => 0,
                'updated' => 0,
                'errors'  => [$e->getMessage()],
            ];
        }
    }
}

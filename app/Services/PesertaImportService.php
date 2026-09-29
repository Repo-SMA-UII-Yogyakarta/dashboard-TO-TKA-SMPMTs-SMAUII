<?php

namespace App\Services;

use App\Models\Peserta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PesertaImportService
{
    /**
     * Import peserta dari file CSV.
     *
     * @param string $filePath
     * @return array [status, created, updated, errors, message]
     */
    public function importCsv(string $filePath): array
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

                // Normalisasi tanggal lahir
                $tanggalLahirRaw = trim($data['tanggal_lahir'] ?? '');
                $tanggalLahir = null;
                try {
                    $tanggalLahir = Carbon::parse($tanggalLahirRaw)->format('Y-m-d');
                } catch (\Exception $e) {
                    $errors[] = "Baris {$rowIndex} ({$username}): Format tanggal lahir tidak valid '{$tanggalLahirRaw}'. Gunakan format YYYY-MM-DD.";
                    $rowIndex++;
                    continue;
                }

                $exists = Peserta::where('username', $username)->exists();

                Peserta::updateOrCreate(
                    ['username' => $username],
                    [
                        'password'      => trim($data['password'] ?? '123456'),
                        'nama'          => trim($data['nama'] ?? 'Peserta CBT'),
                        'sekolah_asal'  => trim($data['sekolah_asal'] ?? '-'),
                        'tanggal_lahir' => $tanggalLahir,
                        'sesi_waktu'    => trim($data['sesi_waktu'] ?? '-'),
                        'link_soal'     => trim($data['link_soal'] ?? '#'),
                        'nomor_peserta' => !empty($data['nomor_peserta']) ? trim($data['nomor_peserta']) : 'TKA-' . $username,
                        'ruangan'       => trim($data['ruangan'] ?? '-'),
                    ]
                );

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
                'created' => $created,
                'updated' => $updated,
                'errors'  => $errors,
                'message' => "Proses import berhasil: {$created} data baru ditambahkan, {$updated} data diperbarui.",
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Import Peserta Exception: ' . $e->getMessage());
            return [
                'status'  => false,
                'message' => 'Terjadi kesalahan sistem saat mengimpor data: ' . $e->getMessage(),
                'created' => $created,
                'updated' => $updated,
                'errors'  => array_merge($errors, [$e->getMessage()]),
            ];
        }
    }
}

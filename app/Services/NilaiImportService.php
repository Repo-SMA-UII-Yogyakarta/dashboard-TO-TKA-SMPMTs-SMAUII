<?php

namespace App\Services;

use App\Models\Peserta;
use App\Models\Nilai;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NilaiImportService
{
    /**
     * Import Nilai peserta dari CSV.
     *
     * @param string $filePath
     * @return array
     */
    public function importCsv(string $filePath): array
    {
        $created = 0;
        $updated = 0;
        $errors = [];

        if (!file_exists($filePath) || !is_readable($filePath)) {
            return [
                'status'  => false,
                'message' => 'File CSV tidak dapat dibaca.',
                'created' => 0,
                'updated' => 0,
                'errors'  => ['File tidak valid'],
            ];
        }

        DB::beginTransaction();
        try {
            $handle = fopen($filePath, 'r');
            $header = null;
            $rowIndex = 1;

            while (($row = fgetcsv($handle, 2000, ',')) !== false) {
                if ($rowIndex === 1) {
                    $row[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $row[0]);
                    $header = array_map('trim', array_map('strtolower', $row));
                    $rowIndex++;
                    continue;
                }

                if (empty(array_filter($row))) {
                    $rowIndex++;
                    continue;
                }

                $data = array_combine($header, $row);
                if (!$data) {
                    $rowIndex++;
                    continue;
                }

                $username = trim($data['username'] ?? '');
                $peserta = Peserta::where('username', $username)->first();

                if (!$peserta) {
                    $errors[] = "Baris {$rowIndex}: Peserta dengan username '{$username}' tidak ditemukan di database.";
                    $rowIndex++;
                    continue;
                }

                $skorTotal = floatval($data['skor_total'] ?? 0);
                $peringkat = !empty($data['peringkat']) ? intval($data['peringkat']) : null;
                $status = trim($data['status'] ?? 'Selesai');

                $rincianSkor = [
                    'penalaran'        => floatval($data['penalaran'] ?? 0),
                    'literasi_indo'    => floatval($data['literasi_indo'] ?? 0),
                    'literasi_inggris' => floatval($data['literasi_inggris'] ?? 0),
                    'numerasi'         => floatval($data['numerasi'] ?? 0),
                ];

                $exists = Nilai::where('peserta_id', $peserta->id)->exists();

                Nilai::updateOrCreate(
                    ['peserta_id' => $peserta->id],
                    [
                        'skor_total'   => $skorTotal,
                        'peringkat'    => $peringkat,
                        'rincian_skor' => $rincianSkor,
                        'status'       => $status,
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
                'message' => "Proses import nilai berhasil: {$created} nilai baru, {$updated} nilai diperbarui.",
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Import Nilai Exception: ' . $e->getMessage());
            return [
                'status'  => false,
                'message' => 'Gagal import nilai: ' . $e->getMessage(),
                'created' => $created,
                'updated' => $updated,
                'errors'  => array_merge($errors, [$e->getMessage()]),
            ];
        }
    }
}

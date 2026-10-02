<?php

namespace App\Services;

use App\Models\Peserta;
use App\Models\Nilai;
use Illuminate\Support\Facades\DB;

class NilaiImportService
{
    /**
     * Import Nilai peserta dari CSV (Toleran terhadap nilai kosong/null).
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

                if (empty(array_filter($row, fn($val) => $val !== null && trim($val) !== ''))) {
                    $rowIndex++;
                    continue;
                }

                $data = array_combine($header, $row);
                if (!$data) {
                    $rowIndex++;
                    continue;
                }

                $username = trim($data['username'] ?? '');
                if (empty($username)) {
                    $rowIndex++;
                    continue;
                }

                $peserta = Peserta::where('username', $username)->first();

                if (!$peserta) {
                    $errors[] = "Baris {$rowIndex}: Peserta dengan username '{$username}' tidak ditemukan di database.";
                    $rowIndex++;
                    continue;
                }

                // Parse nilai subtes yang toleran terhadap nilai kosong (null / numeric)
                // Mendukung format subtes_1..4 atau nama spesifik penalaran/literasi/numerasi
                $parseScore = function ($val) {
                    if ($val === null || trim($val) === '') {
                        return null;
                    }
                    return is_numeric(trim($val)) ? floatval(trim($val)) : null;
                };

                $penalaran = $parseScore($data['subtes_1'] ?? ($data['penalaran'] ?? null));
                $literasiIndo = $parseScore($data['subtes_2'] ?? ($data['literasi_indo'] ?? null));
                $literasiInggris = $parseScore($data['subtes_3'] ?? ($data['literasi_inggris'] ?? null));
                $numerasi = $parseScore($data['subtes_4'] ?? ($data['numerasi'] ?? null));

                $rincianSkor = [
                    'penalaran'        => $penalaran,
                    'literasi_indo'    => $literasiIndo,
                    'literasi_inggris' => $literasiInggris,
                    'numerasi'         => $numerasi,
                ];

                $exists = Nilai::where('peserta_id', $peserta->id)->exists();

                Nilai::updateOrCreate(
                    ['peserta_id' => $peserta->id],
                    [
                        'rincian_skor' => $rincianSkor,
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
                'message' => "Impor nilai berhasil! {$created} data baru disimpan, {$updated} data diperbarui.",
                'created' => $created,
                'updated' => $updated,
                'errors'  => $errors,
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            return [
                'status'  => false,
                'message' => 'Gagal memproses file nilai CSV: ' . $e->getMessage(),
                'created' => 0,
                'updated' => 0,
                'errors'  => [$e->getMessage()],
            ];
        }
    }
}

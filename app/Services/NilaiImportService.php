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
     * @param int|null $targetJadwalId
     * @return array
     */
    public function importCsv(string $filePath, ?int $targetJadwalId = null): array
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

                // Tentukan jadwal_to_id: dari kolom CSV jika ada, atau targetJadwalId, atau jadwal peserta
                $rowJadwalId = !empty($data['id_jadwal_to']) 
                    ? (int)trim($data['id_jadwal_to']) 
                    : ($targetJadwalId ?? $peserta->jadwal_to_id);

                // Parse nilai subtes yang toleran terhadap nilai kosong (null / numeric)
                // Subtes V5:
                // 1. Bahasa Indonesia (subtes_1 / bahasa_indonesia / literasi_indo / b_indonesia)
                // 2. Matematika (subtes_2 / matematika / numerasi)
                // 3. Bahasa Inggris (subtes_3 / bahasa_inggris / literasi_inggris / b_inggris)
                // 4. IPA (subtes_4 / ipa / penalaran / sains)
                $parseScore = function ($val) {
                    if ($val === null || trim($val) === '') {
                        return null;
                    }
                    return is_numeric(trim($val)) ? floatval(trim($val)) : null;
                };

                $bahasaIndonesia = $parseScore(
                    $data['subtes_1'] ?? ($data['bahasa_indonesia'] ?? ($data['b_indonesia'] ?? ($data['literasi_indo'] ?? null)))
                );
                $matematika = $parseScore(
                    $data['subtes_2'] ?? ($data['matematika'] ?? ($data['numerasi'] ?? null))
                );
                $bahasaInggris = $parseScore(
                    $data['subtes_3'] ?? ($data['bahasa_inggris'] ?? ($data['b_inggris'] ?? ($data['literasi_inggris'] ?? null)))
                );
                $ipa = $parseScore(
                    $data['subtes_4'] ?? ($data['ipa'] ?? ($data['penalaran'] ?? null))
                );

                $rincianSkor = [
                    'bahasa_indonesia' => $bahasaIndonesia,
                    'matematika'       => $matematika,
                    'bahasa_inggris'   => $bahasaInggris,
                    'ipa'              => $ipa,
                    // Backward-compatibility keys jika masih ada view lama yang membaca format lama
                    'literasi_indo'    => $bahasaIndonesia,
                    'numerasi'         => $matematika,
                    'literasi_inggris' => $bahasaInggris,
                    'penalaran'        => $ipa,
                ];

                $existsQuery = Nilai::where('peserta_id', $peserta->id);
                if ($rowJadwalId) {
                    $existsQuery->where('jadwal_to_id', $rowJadwalId);
                }
                $exists = $existsQuery->exists();

                Nilai::updateOrCreate(
                    [
                        'peserta_id'   => $peserta->id,
                        'jadwal_to_id' => $rowJadwalId,
                    ],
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

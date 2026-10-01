<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\Peserta;
use App\Models\JadwalTo;
use App\Services\NilaiImportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminNilaiController extends Controller
{
    /**
     * Tampilkan data nilai peserta dengan filter jadwal & pencarian
     */
    public function index(Request $request)
    {
        $query = Nilai::with(['peserta.jadwalTo'])->orderByDesc('skor_total');

        if ($request->filled('jadwal_to_id')) {
            $jadwalId = $request->input('jadwal_to_id');
            $query->whereHas('peserta', function($q) use ($jadwalId) {
                $q->where('jadwal_to_id', $jadwalId);
            });
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('peserta', function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('sekolah_asal', 'like', "%{$search}%");
            });
        }

        $nilais = $query->paginate(20)->withQueryString();
        $jadwalList = JadwalTo::orderBy('tahun', 'desc')->orderBy('batch', 'asc')->get();

        return view('admin.nilai.index', compact('nilais', 'jadwalList'));
    }

    /**
     * Bulk Import Nilai CSV
     */
    public function import(Request $request, NilaiImportService $importService)
    {
        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt|max:10240',
        ], [
            'file_csv.required' => 'Silakan pilih file CSV nilai.',
            'file_csv.mimes'    => 'Format file harus berupa CSV (.csv).',
            'file_csv.max'      => 'Ukuran file maksimal adalah 10MB.',
        ]);

        $file = $request->file('file_csv');
        $result = $importService->importCsv($file->getRealPath());

        if (!$result['status']) {
            return back()->with('error', $result['message'])->with('import_errors', $result['errors']);
        }

        return redirect()->route('admin.nilai.index')->with('success', $result['message'])->with('import_errors', $result['errors']);
    }

    /**
     * Download Template CSV Nilai Dinamis berdasarkan Batch / Jadwal TO
     */
    public function downloadTemplate(Request $request): StreamedResponse
    {
        $request->validate([
            'jadwal_to_id' => 'nullable|exists:jadwal_tos,id',
        ]);

        $jadwalId = $request->input('jadwal_to_id');

        $query = Peserta::query();
        if ($jadwalId) {
            $query->where('jadwal_to_id', $jadwalId);
            $fileName = 'template_nilai_batch_' . $jadwalId . '.csv';
        } else {
            $fileName = 'template_nilai_semua_peserta.csv';
        }

        $peserta = $query->orderBy('username')->get(['username', 'nama', 'sekolah_asal']);

        $headers = [
            'Content-type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        // Format kolom: username, nama, subtes_1, subtes_2, subtes_3, subtes_4, skor_total, status
        $columns = ['username', 'nama', 'subtes_1', 'subtes_2', 'subtes_3', 'subtes_4', 'skor_total', 'status'];

        $callback = function() use ($peserta, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            if ($peserta->isEmpty()) {
                // Contoh dummy jika belum ada peserta
                fputcsv($file, ['2026001', 'AHMAD RIFAI SAPUTRA', '85', '90', '78', '88', '85.25', 'Sangat Baik']);
                fputcsv($file, ['2026002', 'SITI NURHALIZA', '', '', '', '', '', '']);
            } else {
                foreach ($peserta as $p) {
                    $row = [
                        $p->username,
                        $p->nama,
                        '', '', '', '', '', '' // Nilai kosong/null dibiarkan empty
                    ];
                    fputcsv($file, $row);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

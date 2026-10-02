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
        $query = Nilai::with(['peserta.jadwalTo'])->latest();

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
     * Download Template CSV Nilai (Format V3: username, subtes_1, subtes_2, subtes_3, subtes_4)
     */
    public function downloadTemplate(): StreamedResponse
    {
        $headers = [
            'Content-type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_import_nilai_tka.csv"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        // Format kolom V3: username, subtes_1, subtes_2, subtes_3, subtes_4
        $columns = ['username', 'subtes_1', 'subtes_2', 'subtes_3', 'subtes_4'];

        $pesertas = Peserta::orderBy('username')->get(['username']);

        $callback = function() use ($pesertas, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            if ($pesertas->isEmpty()) {
                fputcsv($file, ['2026001', '85', '90', '78', '88']);
                fputcsv($file, ['2026002', '92', '80', '85', '90']);
            } else {
                foreach ($pesertas as $p) {
                    fputcsv($file, [$p->username, '', '', '', '']);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

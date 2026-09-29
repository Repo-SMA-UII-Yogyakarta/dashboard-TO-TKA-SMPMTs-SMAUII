<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\Peserta;
use App\Services\NilaiImportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminNilaiController extends Controller
{
    /**
     * Tampilkan data nilai peserta
     */
    public function index(Request $request)
    {
        $query = Nilai::with('peserta')->orderByDesc('skor_total');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('peserta', function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('sekolah_asal', 'like', "%{$search}%");
            });
        }

        $nilais = $query->paginate(20)->withQueryString();

        return view('admin.nilai.index', compact('nilais'));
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
        ]);

        $file = $request->file('file_csv');
        $result = $importService->importCsv($file->getRealPath());

        if (!$result['status']) {
            return back()->with('error', $result['message'])->with('import_errors', $result['errors']);
        }

        return redirect()->route('admin.nilai.index')->with('success', $result['message'])->with('import_errors', $result['errors']);
    }

    /**
     * Download Template CSV Nilai
     */
    public function downloadTemplate(): StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_import_nilai_tka.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['username', 'skor_total', 'peringkat', 'penalaran', 'literasi_indo', 'literasi_inggris', 'numerasi', 'status']);
            fputcsv($handle, ['2026001', '88.50', '1', '90', '85', '92', '87', 'Sangat Baik']);
            fputcsv($handle, ['2026002', '76.00', '15', '75', '80', '70', '79', 'Baik']);
            fclose($handle);
        }, 200, $headers);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use App\Services\PesertaImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminPesertaController extends Controller
{
    /**
     * Tampilkan daftar seluruh peserta dengan pencarian dan filter
     */
    public function index(Request $request)
    {
        $query = Peserta::with('nilai')->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('sekolah_asal', 'like', "%{$search}%")
                  ->orWhere('nomor_peserta', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sesi')) {
            $query->where('sesi_waktu', $request->input('sesi'));
        }

        $pesertas = $query->paginate(20)->withQueryString();
        $sesiList = Peserta::select('sesi_waktu')->whereNotNull('sesi_waktu')->distinct()->pluck('sesi_waktu');

        return view('admin.peserta.index', compact('pesertas', 'sesiList'));
    }

    /**
     * Form tambah peserta manual (Single Create)
     */
    public function create()
    {
        return view('admin.peserta.create');
    }

    /**
     * Simpan data peserta manual
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username'      => 'required|string|unique:pesertas,username',
            'password'      => 'required|string',
            'nama'          => 'required|string|max:255',
            'sekolah_asal'  => 'nullable|string|max:255',
            'tanggal_lahir' => 'required|date',
            'sesi_waktu'    => 'nullable|string|max:100',
            'link_soal'     => 'nullable|url',
            'nomor_peserta' => 'nullable|string|unique:pesertas,nomor_peserta',
            'ruangan'       => 'nullable|string|max:100',
        ]);

        if (empty($validated['nomor_peserta'])) {
            $validated['nomor_peserta'] = 'TKA-' . $validated['username'];
        }

        Peserta::create($validated);

        return redirect()->route('admin.peserta.index')->with('success', 'Data peserta berhasil ditambahkan.');
    }

    /**
     * Form edit peserta
     */
    public function edit(Peserta $peserta)
    {
        return view('admin.peserta.edit', compact('peserta'));
    }

    /**
     * Update data peserta
     */
    public function update(Request $request, Peserta $peserta)
    {
        $validated = $request->validate([
            'username'      => 'required|string|unique:pesertas,username,' . $peserta->id,
            'password'      => 'required|string',
            'nama'          => 'required|string|max:255',
            'sekolah_asal'  => 'nullable|string|max:255',
            'tanggal_lahir' => 'required|date',
            'sesi_waktu'    => 'nullable|string|max:100',
            'link_soal'     => 'nullable|url',
            'nomor_peserta' => 'nullable|string|unique:pesertas,nomor_peserta,' . $peserta->id,
            'ruangan'       => 'nullable|string|max:100',
        ]);

        $peserta->update($validated);

        return redirect()->route('admin.peserta.index')->with('success', 'Data peserta berhasil diperbarui.');
    }

    /**
     * Hapus single peserta
     */
    public function destroy(Peserta $peserta)
    {
        $peserta->delete();
        return redirect()->route('admin.peserta.index')->with('success', 'Peserta berhasil dihapus.');
    }

    /**
     * Bulk Delete Peserta (Multi-Select Checkbox)
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'exists:pesertas,id',
        ], [
            'ids.required' => 'Pilih minimal satu data peserta untuk dihapus.',
        ]);

        DB::beginTransaction();
        try {
            $count = Peserta::whereIn('id', $validated['ids'])->delete();
            DB::commit();

            return redirect()->route('admin.peserta.index')->with('success', "Berhasil menghapus {$count} data peserta.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->route('admin.peserta.index')->with('error', 'Gagal melakukan bulk delete: ' . $e->getMessage());
        }
    }

    /**
     * Bulk Import CSV / Excel (Upsert Mechanism)
     */
    public function import(Request $request, PesertaImportService $importService)
    {
        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt|max:10240',
        ], [
            'file_csv.required' => 'Silakan pilih file CSV yang ingin diimpor.',
            'file_csv.mimes'    => 'Format file harus berupa CSV (.csv).',
            'file_csv.max'      => 'Ukuran file maksimal adalah 10MB.',
        ]);

        $file = $request->file('file_csv');
        $result = $importService->importCsv($file->getRealPath());

        if (!$result['status']) {
            return back()->with('error', $result['message'])->with('import_errors', $result['errors']);
        }

        $msg = $result['message'];
        if (!empty($result['errors'])) {
            $msg .= ' Namun ada beberapa baris dengan catatan.';
        }

        return redirect()->route('admin.peserta.index')->with('success', $msg)->with('import_errors', $result['errors']);
    }

    /**
     * Download Template CSV untuk Import Peserta
     */
    public function downloadTemplate(): StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_import_peserta_tka.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            // Header baris
            fputcsv($handle, ['username', 'password', 'nama', 'sekolah_asal', 'tanggal_lahir', 'sesi_waktu', 'link_soal', 'nomor_peserta', 'ruangan']);
            
            // Baris Contoh
            fputcsv($handle, ['2026001', 'rahasia123', 'Muhammad Fikri Saputra', 'SMP Negeri 1 Sleman', '2011-04-15', 'Sesi 1 (08.00-10.00)', 'https://cbt.smauii.sch.id/exam/demo', 'TKA-2026-001', 'Lab Komputer 1']);
            fputcsv($handle, ['2026002', 'pass456', 'Aisyah Putri Maharani', 'MTsN 1 Yogyakarta', '2011-08-22', 'Sesi 2 (10.30-12.30)', 'https://cbt.smauii.sch.id/exam/demo', 'TKA-2026-002', 'Lab Komputer 2']);
            
            fclose($handle);
        }, 200, $headers);
    }
}

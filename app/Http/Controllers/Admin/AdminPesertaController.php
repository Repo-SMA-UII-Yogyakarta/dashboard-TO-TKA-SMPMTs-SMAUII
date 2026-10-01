<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use App\Models\JadwalTo;
use App\Services\PesertaImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminPesertaController extends Controller
{
    /**
     * Tampilkan daftar seluruh peserta dengan filter dinamis, pencarian, dan pagination
     */
    public function index(Request $request)
    {
        $query = Peserta::with(['nilai', 'jadwalTo'])->latest();

        // Filter Jadwal TO
        if ($request->filled('jadwal_to_id')) {
            $query->where('jadwal_to_id', $request->input('jadwal_to_id'));
        }

        // Filter Sekolah
        if ($request->filled('sekolah')) {
            $query->where('sekolah_asal', $request->input('sekolah'));
        }

        // Pencarian Search bar
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('sekolah_asal', 'like', "%{$search}%")
                  ->orWhere('nomor_peserta', 'like', "%{$search}%");
            });
        }

        // Filter Sesi Waktu
        if ($request->filled('sesi')) {
            $query->where('sesi_waktu', $request->input('sesi'));
        }

        // Pagination: default 10 per halaman, atau Tampilkan Semua jika 'all'
        $showAll = $request->input('per_page') === 'all';
        if ($showAll) {
            $pesertas = $query->paginate(1000)->withQueryString();
        } else {
            $pesertas = $query->paginate(10)->withQueryString();
        }

        $jadwalList = JadwalTo::orderBy('tahun', 'desc')->orderBy('batch', 'asc')->get();
        $sesiList = Peserta::select('sesi_waktu')->whereNotNull('sesi_waktu')->distinct()->pluck('sesi_waktu');

        // Daftar sekolah untuk dropdown
        $sekolahQuery = Peserta::select('sekolah_asal')->whereNotNull('sekolah_asal')->where('sekolah_asal', '!=', '');
        if ($request->filled('jadwal_to_id')) {
            $sekolahQuery->where('jadwal_to_id', $request->input('jadwal_to_id'));
        }
        $sekolahList = $sekolahQuery->distinct()->orderBy('sekolah_asal')->pluck('sekolah_asal');

        return view('admin.peserta.index', compact('pesertas', 'jadwalList', 'sesiList', 'sekolahList', 'showAll'));
    }

    /**
     * Endpoint API AJAX untuk filter combobox sekolah dinamis berdasarkan jadwal
     */
    public function getSekolahByJadwal(Request $request)
    {
        $jadwalId = $request->get('jadwal_to_id');
        $search = $request->get('q');

        $query = Peserta::select('sekolah_asal')
            ->whereNotNull('sekolah_asal')
            ->where('sekolah_asal', '!=', '');

        if ($jadwalId) {
            $query->where('jadwal_to_id', $jadwalId);
        }

        if ($search) {
            $query->where('sekolah_asal', 'LIKE', '%' . $search . '%');
        }

        $sekolah = $query->distinct()->orderBy('sekolah_asal')->limit(20)->pluck('sekolah_asal');
        return response()->json($sekolah);
    }

    /**
     * Form tambah peserta manual (Single Create)
     */
    public function create()
    {
        $jadwalList = JadwalTo::where('is_active', true)->get();
        return view('admin.peserta.create', compact('jadwalList'));
    }

    /**
     * Simpan data peserta manual
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jadwal_to_id'  => 'nullable|exists:jadwal_tos,id',
            'username'      => 'required|string|unique:pesertas,username',
            'password'      => 'required|string',
            'nama'          => 'required|string|max:255',
            'sekolah_asal'  => 'nullable|string|max:255',
            'tanggal_lahir' => 'required|date',
            'sesi_waktu'    => 'nullable|string|max:100',
            'link_soal'     => 'nullable|url',
            'nomor_peserta' => 'nullable|string|unique:pesertas,nomor_peserta',
        ]);

        // Sanitasi kapital
        $validated['nama'] = strtoupper(trim($validated['nama']));
        if (!empty($validated['sekolah_asal'])) {
            $validated['sekolah_asal'] = strtoupper(trim($validated['sekolah_asal']));
        }

        if (empty($validated['nomor_peserta'])) {
            $validated['nomor_peserta'] = 'TKA-' . $validated['username'];
        }

        if (empty($validated['link_soal'])) {
            $validated['link_soal'] = 'https://to-aspdsmp.smauiiyk.sch.id/';
        }

        Peserta::create($validated);

        return redirect()->route('admin.peserta.index')->with('success', 'Data peserta berhasil ditambahkan.');
    }

    /**
     * Form edit peserta
     */
    public function edit(Peserta $peserta)
    {
        $jadwalList = JadwalTo::all();
        return view('admin.peserta.edit', compact('peserta', 'jadwalList'));
    }

    /**
     * Update data peserta
     */
    public function update(Request $request, Peserta $peserta)
    {
        $validated = $request->validate([
            'jadwal_to_id'  => 'nullable|exists:jadwal_tos,id',
            'username'      => 'required|string|unique:pesertas,username,' . $peserta->id,
            'password'      => 'required|string',
            'nama'          => 'required|string|max:255',
            'sekolah_asal'  => 'nullable|string|max:255',
            'tanggal_lahir' => 'required|date',
            'sesi_waktu'    => 'nullable|string|max:100',
            'link_soal'     => 'nullable|url',
            'nomor_peserta' => 'nullable|string|unique:pesertas,nomor_peserta,' . $peserta->id,
        ]);

        $validated['nama'] = strtoupper(trim($validated['nama']));
        if (!empty($validated['sekolah_asal'])) {
            $validated['sekolah_asal'] = strtoupper(trim($validated['sekolah_asal']));
        }

        if (empty($validated['link_soal'])) {
            $validated['link_soal'] = 'https://to-aspdsmp.smauiiyk.sch.id/';
        }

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
            'file_csv'     => 'required|file|mimes:csv,txt|max:10240',
            'jadwal_to_id' => 'nullable|exists:jadwal_tos,id',
        ], [
            'file_csv.required' => 'Silakan pilih file CSV yang ingin diimpor.',
            'file_csv.mimes'    => 'Format file harus berupa CSV (.csv).',
            'file_csv.max'      => 'Ukuran file maksimal adalah 10MB.',
        ]);

        $file = $request->file('file_csv');
        $jadwalToId = $request->filled('jadwal_to_id') ? (int)$request->input('jadwal_to_id') : null;

        $result = $importService->importCsv($file->getRealPath(), $jadwalToId);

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
            fputcsv($handle, ['username', 'password', 'nama', 'sekolah_asal', 'tanggal_lahir', 'sesi_waktu', 'link_soal', 'nomor_peserta']);
            
            fputcsv($handle, ['2026001', 'rahasia123', 'MUHAMMAD FIKRI SAPUTRA', 'SMP NEGERI 1 SLEMAN', '2011-04-15', 'Sesi 1 (08.00-10.00)', 'https://to-aspdsmp.smauiiyk.sch.id/', 'TKA-2026-001']);
            fputcsv($handle, ['2026002', 'pass456', 'AISYAH PUTRI MAHARANI', 'MTSN 1 YOGYAKARTA', '2011-08-22', 'Sesi 2 (10.30-12.30)', 'https://to-aspdsmp.smauiiyk.sch.id/', 'TKA-2026-002']);
            
            fclose($handle);
        }, 200, $headers);
    }
}

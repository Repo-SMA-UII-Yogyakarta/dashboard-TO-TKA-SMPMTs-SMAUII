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
        // Eager load relasi jadwalTos dan nilais.jadwalTo
        $query = Peserta::with(['jadwalTos', 'jadwalTo', 'nilais.jadwalTo'])->latest();

        // Filter Tahun (Cek di jadwalTo legacy ATAU pivot jadwalTos)
        if ($request->filled('tahun')) {
            $tahun = $request->input('tahun');
            $query->where(function($q) use ($tahun) {
                $q->whereHas('jadwalTo', function($sub) use ($tahun) {
                    $sub->where('tahun', $tahun);
                })->orWhereHas('jadwalTos', function($sub) use ($tahun) {
                    $sub->where('tahun', $tahun);
                });
            });
        }

        // Filter Jadwal TO (Batch) - CEK DI PIVOT DAN KOLOM LEGACY
        if ($request->filled('jadwal_to_id')) {
            $jadwalId = $request->input('jadwal_to_id');
            $query->where(function($q) use ($jadwalId) {
                $q->where('jadwal_to_id', $jadwalId)
                  ->orWhereHas('jadwalTos', function($sub) use ($jadwalId) {
                      $sub->where('jadwal_tos.id', $jadwalId);
                  });
            });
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

        // Pagination: default 10 per halaman, atau Tampilkan Semua jika 'all'
        $showAll = $request->input('per_page') === 'all';
        if ($showAll) {
            $pesertas = $query->paginate(1000)->withQueryString();
        } else {
            $pesertas = $query->paginate(10)->withQueryString();
        }

        $tahunList = JadwalTo::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
        
        $jadwalQuery = JadwalTo::orderBy('tahun', 'desc')->orderBy('batch', 'asc');
        if ($request->filled('tahun')) {
            $jadwalQuery->where('tahun', $request->input('tahun'));
        }
        $jadwalList = $jadwalQuery->get();

        // Daftar sekolah untuk dropdown
        $sekolahQuery = Peserta::select('sekolah_asal')->whereNotNull('sekolah_asal')->where('sekolah_asal', '!=', '');
        if ($request->filled('jadwal_to_id')) {
            $jid = $request->input('jadwal_to_id');
            $sekolahQuery->where(function($q) use ($jid) {
                $q->where('jadwal_to_id', $jid)
                  ->orWhereHas('jadwalTos', function($sub) use ($jid) {
                      $sub->where('jadwal_tos.id', $jid);
                  });
            });
        } elseif ($request->filled('tahun')) {
            $thn = $request->input('tahun');
            $sekolahQuery->where(function($q) use ($thn) {
                $q->whereHas('jadwalTo', fn($sub) => $sub->where('tahun', $thn))
                  ->orWhereHas('jadwalTos', fn($sub) => $sub->where('tahun', $thn));
            });
        }
        $sekolahList = $sekolahQuery->distinct()->orderBy('sekolah_asal')->pluck('sekolah_asal');

        return view('admin.peserta.index', compact('pesertas', 'tahunList', 'jadwalList', 'sekolahList', 'showAll'));
    }

    /**
     * Endpoint API AJAX untuk mengambil batch berdasarkan tahun
     */
    public function getBatchByTahun(Request $request)
    {
        $tahun = $request->get('tahun');
        $query = JadwalTo::orderBy('batch', 'asc');
        if ($tahun) {
            $query->where('tahun', $tahun);
        }
        $batches = $query->get()->map(function($j) {
            return [
                'id' => $j->id,
                'batch' => $j->batch,
                'nama_sesi' => $j->nama_sesi,
                'label' => $j->label,
            ];
        });

        return response()->json($batches);
    }

    /**
     * Endpoint API AJAX untuk filter combobox sekolah dinamis berdasarkan jadwal
     */
    public function getSekolahByJadwal(Request $request)
    {
        $jadwalId = $request->get('jadwal_to_id');
        $search = $request->get('q') ?? $request->get('search');

        $query = Peserta::where('jadwal_to_id', $jadwalId)
            ->whereNotNull('sekolah_asal')
            ->where('sekolah_asal', '!=', '');

        if ($search) {
            $query->where('sekolah_asal', 'like', '%' . $search . '%');
        }

        $sekolah = $query->select('sekolah_asal')
            ->distinct()
            ->orderBy('sekolah_asal')
            ->pluck('sekolah_asal');

        return response()->json($sekolah);
    }

    /**
     * Form tambah peserta manual (Single Create)
     */
    public function create()
    {
        $tahunList = JadwalTo::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
        $jadwalList = JadwalTo::where('is_active', true)->orderBy('batch', 'asc')->get();
        return view('admin.peserta.create', compact('tahunList', 'jadwalList'));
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
        $peserta->load('jadwalTo');
        $tahunList = JadwalTo::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
        $jadwalList = JadwalTo::orderBy('batch', 'asc')->get();
        $selectedTahun = $peserta->jadwalTo ? $peserta->jadwalTo->tahun : null;

        return view('admin.peserta.edit', compact('peserta', 'tahunList', 'jadwalList', 'selectedTahun'));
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
     * Download Template CSV untuk Import Peserta (Format V3)
     */
    public function downloadTemplate(): StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_import_peserta_tka.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['username', 'password', 'nama', 'sekolah_asal', 'tanggal_lahir', 'id_jadwal_to']);
            
            fputcsv($handle, ['2026001', 'rahasia123', 'MUHAMMAD FIKRI SAPUTRA', 'SMP NEGERI 1 SLEMAN', '15-04-2011', '1']);
            fputcsv($handle, ['2026002', 'pass456', 'AISYAH PUTRI MAHARANI', 'MTSN 1 YOGYAKARTA', '22-08-2011', '1']);
            
            fclose($handle);
        }, 200, $headers);
    }
}

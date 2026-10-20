<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\JadwalTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PesertaDashboardController extends Controller
{
    /**
     * Tampilan Dashboard Utama Peserta (Mendukung Multi-TO context & SPMB Brosur)
     */
    public function index(Request $request)
    {
        $peserta = Auth::guard('peserta')->user()->load(['nilais.jadwalTo', 'jadwalTos']);

        // Ambil semua jadwal terdaftar untuk peserta ini
        $daftarJadwal = $peserta->jadwalTos;
        if ($daftarJadwal->isEmpty() && $peserta->jadwal_to_id) {
            $singleJadwal = JadwalTo::find($peserta->jadwal_to_id);
            if ($singleJadwal) {
                $daftarJadwal = collect([$singleJadwal]);
            }
        }

        // Tentukan jadwal aktif (selected_jadwal_id): dari query param -> session -> default terbaru/aktif
        $selectedJadwalId = $request->query('jadwal_id') ?? session('selected_jadwal_id');
        $activeJadwal = null;

        if ($selectedJadwalId) {
            $activeJadwal = $daftarJadwal->firstWhere('id', (int)$selectedJadwalId);
        }

        if (!$activeJadwal) {
            $activeJadwal = $daftarJadwal->where('is_active', true)->first() ?? $daftarJadwal->first();
        }

        if ($activeJadwal) {
            session(['selected_jadwal_id' => $activeJadwal->id]);
        }

        // Ambil nilai untuk jadwal terpilih (Strict Batch Isolation)
        $nilaiAktif = $activeJadwal ? $peserta->nilaiPerJadwal($activeJadwal->id) : null;

        // Evaluasi Ketersediaan File Pembahasan (Prioritas file jadwal batch terkait, fallback setting)
        $batchFile = $activeJadwal ? $activeJadwal->file_pembahasan : null;
        $globalPdfPath = Setting::get('pembahasan_pdf_path', 'pembahasan/soal_pembahasan.pdf');
        $pdfPath = ($batchFile && Storage::disk('public')->exists($batchFile)) ? $batchFile : $globalPdfPath;
        $isFileExists = Storage::disk('public')->exists($pdfPath);

        // Prioritas visibilitas pembahasan dari Jadwal TO yang aktif
        $isPembahasanAvailable = $activeJadwal ? $activeJadwal->isPembahasanAvailable() : false;

        // Cek Sakelar: apakah wajib punya nilai untuk unduh pembahasan
        $requireScore = Setting::get('require_score_for_pembahasan', '1') === '1';
        $hasScore = $nilaiAktif !== null;
        $scoreGatePassed = !$requireScore || $hasScore;

        $canDownloadPembahasan = $isPembahasanAvailable && $isFileExists && $scoreGatePassed;

        // Evaluasi Status Publikasi Nilai per Batch Jadwal TO
        $isNilaiPublished = $activeJadwal ? $activeJadwal->isNilaiAvailable() : false;

        // Data Brosur SPMB untuk banner & modal
        $brosurEnabled = Setting::get('brosur_spmb_enabled', '1') === '1';
        $brosurPath = Setting::get('brosur_spmb_path');
        $brosurType = Setting::get('brosur_spmb_type', 'image');
        $brosurExists = $brosurPath && Storage::disk('public')->exists($brosurPath);

        return view('peserta.dashboard', compact(
            'peserta',
            'daftarJadwal',
            'activeJadwal',
            'nilaiAktif',
            'canDownloadPembahasan',
            'isPembahasanAvailable',
            'isFileExists',
            'isNilaiPublished',
            'requireScore',
            'hasScore',
            'brosurEnabled',
            'brosurPath',
            'brosurType',
            'brosurExists'
        ));
    }

    /**
     * Tampilan Kartu Cetak Polos (Print-friendly view)
     */
    public function printKartu(Request $request)
    {
        $peserta = Auth::guard('peserta')->user()->load(['jadwalTos', 'jadwalTo']);
        
        $selectedJadwalId = $request->query('jadwal_id') ?? session('selected_jadwal_id');
        $activeJadwal = null;
        if ($selectedJadwalId) {
            $activeJadwal = $peserta->jadwalTos->firstWhere('id', (int)$selectedJadwalId);
        }
        if (!$activeJadwal) {
            $activeJadwal = $peserta->jadwalTo;
        }

        return view('peserta.kartu-print', compact('peserta', 'activeJadwal'));
    }

    /**
     * Unduh File Pembahasan
     */
    public function downloadPembahasan(Request $request)
    {
        $peserta = Auth::guard('peserta')->user()->load(['nilais.jadwalTo', 'jadwalTos']);

        $selectedJadwalId = $request->query('jadwal_id') ?? session('selected_jadwal_id');
        $activeJadwal = null;
        if ($selectedJadwalId) {
            $activeJadwal = $peserta->jadwalTos->firstWhere('id', (int)$selectedJadwalId);
        }
        if (!$activeJadwal) {
            $activeJadwal = $peserta->jadwalTo;
        }

        $nilaiAktif = $activeJadwal ? $peserta->nilaiPerJadwal($activeJadwal->id) : $peserta->nilai;

        // Cek sakelar require_score_for_pembahasan
        $requireScore = Setting::get('require_score_for_pembahasan', '1') === '1';
        if ($requireScore && !$nilaiAktif) {
            return redirect()->route('dashboard')->with('error', 'Anda harus memiliki nilai terlebih dahulu untuk dapat mengunduh pembahasan.');
        }

        $isPembahasanAvailable = $activeJadwal ? $activeJadwal->isPembahasanAvailable() : false;
        
        // Prioritas file pembahasan per batch
        $batchFile = $activeJadwal ? $activeJadwal->file_pembahasan : null;
        $globalPdfPath = Setting::get('pembahasan_pdf_path', 'pembahasan/soal_pembahasan.pdf');
        $pdfPath = ($batchFile && Storage::disk('public')->exists($batchFile)) ? $batchFile : $globalPdfPath;
        $isFileExists = Storage::disk('public')->exists($pdfPath);

        if (!$isPembahasanAvailable || !$isFileExists) {
            return redirect()->route('dashboard')->with('error', 'File pembahasan belum tersedia atau akses belum dibuka untuk gelombang/jadwal Anda.');
        }

        $downloadFilename = 'Pembahasan_TO_TKA_SMA_UII' . ($activeJadwal ? '_' . str_replace(' ', '_', $activeJadwal->batch) : '') . '.pdf';
        return Storage::disk('public')->download($pdfPath, $downloadFilename);
    }

    /**
     * Unduh File Brosur SPMB SMA UII
     */
    public function downloadBrosur()
    {
        $brosurPath = Setting::get('brosur_spmb_path');
        if (!$brosurPath || !Storage::disk('public')->exists($brosurPath)) {
            return back()->with('error', 'File Brosur SPMB belum tersedia.');
        }

        $ext = pathinfo($brosurPath, PATHINFO_EXTENSION);
        return Storage::disk('public')->download($brosurPath, 'Brosur_SPMB_SMA_UII.' . $ext);
    }
}

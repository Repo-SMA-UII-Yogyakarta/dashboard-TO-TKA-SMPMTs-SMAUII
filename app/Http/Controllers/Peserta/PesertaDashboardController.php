<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PesertaDashboardController extends Controller
{
    /**
     * Tampilan Dashboard Utama Peserta
     */
    public function index()
    {
        $peserta = Auth::guard('peserta')->user()->load(['nilai', 'jadwalTo']);

        // Evaluasi Ketersediaan File Pembahasan
        $pdfPath = Setting::get('pembahasan_pdf_path', 'pembahasan/soal_pembahasan.pdf');
        $isFileExists = Storage::disk('public')->exists($pdfPath);

        // Prioritas visibilitas pembahasan: dari Jadwal TO peserta
        $isPembahasanAvailable = $peserta->jadwalTo ? $peserta->jadwalTo->isPembahasanAvailable() : false;
        $canDownloadPembahasan = $isPembahasanAvailable && $isFileExists;

        // Evaluasi Status Publikasi Nilai per Batch Jadwal TO
        $isNilaiPublished = $peserta->jadwalTo ? $peserta->jadwalTo->isNilaiAvailable() : false;

        return view('peserta.dashboard', compact('peserta', 'canDownloadPembahasan', 'isPembahasanAvailable', 'isFileExists', 'isNilaiPublished'));
    }

    /**
     * Tampilan Kartu Cetak Polos (Print-friendly view)
     */
    public function printKartu()
    {
        $peserta = Auth::guard('peserta')->user()->load('jadwalTo');
        return view('peserta.kartu-print', compact('peserta'));
    }

    /**
     * Unduh File Pembahasan
     */
    public function downloadPembahasan()
    {
        $peserta = Auth::guard('peserta')->user()->load('jadwalTo');

        $pdfPath = Setting::get('pembahasan_pdf_path', 'pembahasan/soal_pembahasan.pdf');
        $isFileExists = Storage::disk('public')->exists($pdfPath);

        $isPembahasanAvailable = $peserta->jadwalTo ? $peserta->jadwalTo->isPembahasanAvailable() : false;

        // Tambahan: Pastikan punya nilai
        if (!$peserta->nilai) {
            return redirect()->route('dashboard')->with('error', 'Anda harus memiliki nilai terlebih dahulu untuk dapat mengunduh pembahasan.');
        }

        if (!$isPembahasanAvailable || !$isFileExists) {
            return redirect()->route('dashboard')->with('error', 'File pembahasan belum tersedia atau akses belum dibuka untuk gelombang/jadwal Anda.');
        }

        return Storage::disk('public')->download($pdfPath, 'Pembahasan_TO_TKA_SMA_UII.pdf');
    }
}

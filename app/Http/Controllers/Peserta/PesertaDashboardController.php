<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PesertaDashboardController extends Controller
{
    /**
     * Tampilan Dashboard Utama Peserta
     */
    public function index()
    {
        $peserta = Auth::guard('peserta')->user()->load('nilai');

        // Evaluasi Ketersediaan File Pembahasan
        $pembahasanSetting = Setting::get('pembahasan_enabled', '0');
        $isConfigEnabled = ($pembahasanSetting === '1' || $pembahasanSetting === 'true' || config('tka.pembahasan_enabled', false) === true);

        $pdfPath = Setting::get('pembahasan_pdf_path', 'pembahasan/soal_pembahasan.pdf');
        $isFileExists = Storage::disk('public')->exists($pdfPath);

        // Syarat mutlak: Enabled di config/setting DAN file fisik tersedia
        $canDownloadPembahasan = $isConfigEnabled && $isFileExists;

        return view('peserta.dashboard', compact('peserta', 'canDownloadPembahasan', 'isConfigEnabled', 'isFileExists'));
    }

    /**
     * Tampilan Kartu Cetak Polos (Print-friendly view)
     */
    public function printKartu()
    {
        $peserta = Auth::guard('peserta')->user();
        return view('peserta.kartu-print', compact('peserta'));
    }

    /**
     * Unduh File Pembahasan
     */
    public function downloadPembahasan()
    {
        $pembahasanSetting = Setting::get('pembahasan_enabled', '0');
        $isConfigEnabled = ($pembahasanSetting === '1' || $pembahasanSetting === 'true' || config('tka.pembahasan_enabled', false) === true);

        $pdfPath = Setting::get('pembahasan_pdf_path', 'pembahasan/soal_pembahasan.pdf');
        $isFileExists = Storage::disk('public')->exists($pdfPath);

        if (!$isConfigEnabled || !$isFileExists) {
            return redirect()->route('peserta.dashboard')->with('error', 'File pembahasan belum tersedia atau akses belum diaktifkan oleh panitia.');
        }

        return Storage::disk('public')->download($pdfPath, 'Pembahasan_TO_TKA_SMA_UII.pdf');
    }
}

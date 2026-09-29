<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use App\Models\Nilai;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalPeserta = Peserta::count();
        $totalNilai = Nilai::count();
        
        $pembahasanSetting = Setting::get('pembahasan_enabled', '0');
        $isPembahasanActive = ($pembahasanSetting === '1' || $pembahasanSetting === 'true');
        $pdfPath = Setting::get('pembahasan_pdf_path', 'pembahasan/soal_pembahasan.pdf');
        $isPdfUploaded = Storage::disk('public')->exists($pdfPath);

        $recentPeserta = Peserta::with('nilai')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPeserta',
            'totalNilai',
            'isPembahasanActive',
            'isPdfUploaded',
            'recentPeserta'
        ));
    }
}

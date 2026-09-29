<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPembahasanController extends Controller
{
    /**
     * Halaman manajemen file pembahasan & toggle switch
     */
    public function index()
    {
        $pembahasanSetting = Setting::get('pembahasan_enabled', '0');
        $isEnabled = ($pembahasanSetting === '1' || $pembahasanSetting === 'true');

        $pdfPath = Setting::get('pembahasan_pdf_path', 'pembahasan/soal_pembahasan.pdf');
        $fileExists = Storage::disk('public')->exists($pdfPath);

        $fileSize = $fileExists ? round(Storage::disk('public')->size($pdfPath) / 1024, 2) . ' KB' : null;
        $lastModified = $fileExists ? date('d M Y H:i:s', Storage::disk('public')->lastModified($pdfPath)) : null;

        return view('admin.pembahasan.index', compact('isEnabled', 'fileExists', 'fileSize', 'lastModified', 'pdfPath'));
    }

    /**
     * Upload File PDF Pembahasan
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file_pdf' => 'required|file|mimes:pdf|max:25600', // max 25MB
        ], [
            'file_pdf.required' => 'Pilih file PDF pembahasan terlebih dahulu.',
            'file_pdf.mimes'    => 'File harus berformat PDF (.pdf).',
            'file_pdf.max'      => 'Ukuran file maksimal adalah 25MB.',
        ]);

        $file = $request->file('file_pdf');
        $fileName = 'pembahasan_soal_' . time() . '.pdf';
        $path = $file->storeAs('pembahasan', $fileName, 'public');

        // Simpan path ke setting
        Setting::set('pembahasan_pdf_path', $path);

        return redirect()->route('admin.pembahasan.index')->with('success', 'File PDF pembahasan berhasil diunggah!');
    }

    /**
     * Toggle Switch Aktif/Nonaktifkan tombol pembahasan untuk siswa
     */
    public function toggle(Request $request)
    {
        $current = Setting::get('pembahasan_enabled', '0');
        $newState = ($current === '1' || $current === 'true') ? '0' : '1';

        // Validasi: jika ingin menyalakan (state = 1), pastikan file fisik ada di storage
        $pdfPath = Setting::get('pembahasan_pdf_path', 'pembahasan/soal_pembahasan.pdf');
        if ($newState === '1' && !Storage::disk('public')->exists($pdfPath)) {
            return back()->with('error', 'Gagal mengaktifkan! File PDF pembahasan belum diunggah ke server.');
        }

        Setting::set('pembahasan_enabled', $newState);

        $statusText = $newState === '1' ? 'diaktifkan (Peserta dapat mengunduh)' : 'dinonaktifkan (Tombol di dashboard peserta dikunci)';
        return redirect()->route('admin.pembahasan.index')->with('success', "Akses tombol pembahasan berhasil {$statusText}.");
    }

    /**
     * Test unduh oleh admin
     */
    public function downloadTest()
    {
        $pdfPath = Setting::get('pembahasan_pdf_path', 'pembahasan/soal_pembahasan.pdf');

        if (!Storage::disk('public')->exists($pdfPath)) {
            return back()->with('error', 'File PDF belum ada di server.');
        }

        return Storage::disk('public')->download($pdfPath, 'Test_Pembahasan_TO_TKA.pdf');
    }
}

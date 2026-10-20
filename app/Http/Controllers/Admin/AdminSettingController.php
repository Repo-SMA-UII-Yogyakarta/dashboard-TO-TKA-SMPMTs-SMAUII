<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

class AdminSettingController extends Controller
{
    /**
     * Halaman toggle setting global sistem
     */
    public function index()
    {
        $birthdateVerification = Setting::get('birthdate_verification_enabled', '1') === '1';
        $requireScoreForPembahasan = Setting::get('require_score_for_pembahasan', '1') === '1';
        $brosurSpmbEnabled = Setting::get('brosur_spmb_enabled', '1') === '1';
        $brosurSpmbPath = Setting::get('brosur_spmb_path', null);
        $brosurSpmbType = Setting::get('brosur_spmb_type', 'image');

        $brosurExists = $brosurSpmbPath && Storage::disk('public')->exists($brosurSpmbPath);

        return view('admin.settings.index', compact(
            'birthdateVerification',
            'requireScoreForPembahasan',
            'brosurSpmbEnabled',
            'brosurSpmbPath',
            'brosurSpmbType',
            'brosurExists'
        ));
    }

    /**
     * Toggle verifikasi tanggal lahir peserta
     */
    public function toggleBirthdate(Request $request)
    {
        $current = Setting::get('birthdate_verification_enabled', '1');
        $newState = ($current === '1' || $current === 'true') ? '0' : '1';
        Setting::set('birthdate_verification_enabled', $newState);

        $statusText = $newState === '1' ? 'diaktifkan (Peserta wajib verifikasi tanggal lahir)' : 'dinonaktifkan (Peserta langsung masuk ke dashboard hanya dengan username/nomor pendaftaran)';
        return back()->with('success', "Verifikasi tanggal lahir berhasil {$statusText}.");
    }

    /**
     * Toggle syarat wajib punya nilai untuk unduh pembahasan
     */
    public function togglePembahasanScore(Request $request)
    {
        $current = Setting::get('require_score_for_pembahasan', '1');
        $newState = ($current === '1' || $current === 'true') ? '0' : '1';
        Setting::set('require_score_for_pembahasan', $newState);

        $statusText = $newState === '1' ? 'diaktifkan (Hanya peserta yang sudah memiliki nilai yang dapat mengunduh pembahasan)' : 'dinonaktifkan (Seluruh peserta terdaftar dapat langsung mengunduh pembahasan)';
        return back()->with('success', "Syarat nilai untuk akses pembahasan berhasil {$statusText}.");
    }

    /**
     * Toggle status aktif pop-up brosur SPMB
     */
    public function toggleBrosurSpmb(Request $request)
    {
        $current = Setting::get('brosur_spmb_enabled', '1');
        $newState = ($current === '1' || $current === 'true') ? '0' : '1';
        Setting::set('brosur_spmb_enabled', $newState);

        $statusText = $newState === '1' ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Tampilan modal Brosur SPMB berhasil {$statusText}.");
    }

    /**
     * Upload file Brosur SPMB (Gambar / PDF)
     */
    public function uploadBrosurSpmb(Request $request)
    {
        $request->validate([
            'brosur_file' => 'required|file|mimes:pdf,jpg,jpeg,jpe,png,webp|max:10240',
        ], [
            'brosur_file.required' => 'Silakan pilih berkas brosur SPMB.',
            'brosur_file.mimes'    => 'Format brosur harus berupa PDF, JPG, JPEG, JPE, PNG, atau WEBP.',
            'brosur_file.max'      => 'Ukuran file brosur maksimal 10MB.',
        ]);

        $file = $request->file('brosur_file');
        $extension = strtolower($file->getClientOriginalExtension());
        $imageExtensions = ['jpg', 'jpeg', 'jpe', 'png', 'webp'];
        $type = in_array($extension, $imageExtensions) ? 'image' : 'pdf';

        // Hapus file lama jika ada
        $oldPath = Setting::get('brosur_spmb_path');
        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        $fileName = 'brosur_spmb_' . time() . '.' . $extension;
        $path = $file->storeAs('brosur', $fileName, 'public');

        Setting::set('brosur_spmb_path', $path);
        Setting::set('brosur_spmb_type', $type);
        Setting::set('brosur_spmb_enabled', '1');

        return back()->with('success', "Berkas Brosur SPMB ({$extension}) berhasil diunggah dan diaktifkan!");
    }
}

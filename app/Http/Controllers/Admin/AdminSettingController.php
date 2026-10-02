<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    /**
     * Halaman toggle setting global sistem
     */
    public function index()
    {
        $birthdateVerification = Setting::get('birthdate_verification_enabled', '1') === '1';

        return view('admin.settings.index', compact('birthdateVerification'));
    }

    /**
     * Toggle verifikasi tanggal lahir peserta
     */
    public function toggleBirthdate(Request $request)
    {
        $current = Setting::get('birthdate_verification_enabled', '1');
        $newState = ($current === '1' || $current === 'true') ? '0' : '1';
        Setting::set('birthdate_verification_enabled', $newState);

        $statusText = $newState === '1' ? 'diaktifkan (Peserta wajib verifikasi tanggal lahir)' : 'dinonaktifkan (Peserta langsung masuk ke dashboard hanya dengan username)';
        return back()->with('success', "Verifikasi tanggal lahir berhasil {$statusText}.");
    }
}

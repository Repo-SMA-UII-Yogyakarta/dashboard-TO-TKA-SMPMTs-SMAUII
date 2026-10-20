<?php

namespace App\Http\Controllers\Peserta\Auth;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PesertaAuthController extends Controller
{
    /**
     * Tampilan Login Step 1: Input Username
     */
    public function showLogin()
    {
        if (Auth::guard('peserta')->check()) {
            return redirect()->route('dashboard');
        }

        return view('peserta.auth.login-step1');
    }

    /**
     * Proses Step 1: Cek Username (Mendukung Toggle Verifikasi Tanggal Lahir)
     */
    public function checkUsername(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
        ], [
            'username.required' => 'Silakan masukkan Nomor Pendaftaran atau Username akun CBT Anda.',
        ]);

        $input = trim($request->input('username'));
        $peserta = Peserta::where('username', $input)
            ->orWhere('nomor_peserta', $input)
            ->first();

        if (!$peserta) {
            return back()->withInput()->with('error', 'Nomor Pendaftaran tidak ditemukan dalam server, silakan hubungi admin yang bertugas.');
        }

        // Cek Sakelar Toggle Verifikasi Tanggal Lahir
        $birthVerificationSetting = Setting::get('birthdate_verification_enabled', '1');
        $isBirthdateRequired = ($birthVerificationSetting === '1' || $birthVerificationSetting === 'true');

        if (!$isBirthdateRequired) {
            // Langsung login tanpa Step 2
            Auth::guard('peserta')->login($peserta);
            $request->session()->regenerate();
            return redirect()->route('dashboard')->with('success', "Selamat datang, {$peserta->nama}!");
        }

        // Simpan username di session sementara untuk konfirmasi step 2
        session(['pre_auth_username' => $peserta->username]);

        return redirect()->route('login.confirm');
    }

    /**
     * Tampilan Login Step 2: Konfirmasi Tanggal Lahir
     */
    public function showConfirm()
    {
        if (Auth::guard('peserta')->check()) {
            return redirect()->route('dashboard');
        }

        $username = session('pre_auth_username');
        if (!$username) {
            return redirect()->route('login');
        }

        $peserta = Peserta::where('username', $username)->first();
        if (!$peserta) {
            return redirect()->route('login');
        }

        // Sensor nama untuk privasi (contoh: "Ahmad Rifai" -> "Ahmad R****")
        $namaParts = explode(' ', $peserta->nama);
        $maskedNama = $namaParts[0] . (count($namaParts) > 1 ? ' ' . substr($namaParts[1], 0, 1) . '****' : '');

        return view('peserta.auth.login-step2', compact('peserta', 'maskedNama'));
    }

    /**
     * Proses Step 2: Verifikasi Tanggal Lahir
     */
    public function verifyBirthDate(Request $request)
    {
        $request->validate([
            'tanggal_lahir' => 'required|date',
        ], [
            'tanggal_lahir.required' => 'Silakan masukkan tanggal lahir Anda.',
            'tanggal_lahir.date'     => 'Format tanggal lahir tidak valid.',
        ]);

        $username = session('pre_auth_username');
        if (!$username) {
            return redirect()->route('login')->with('error', 'Sesi verifikasi kadaluarsa. Silakan ulangi dari awal.');
        }

        $peserta = Peserta::where('username', $username)->first();
        if (!$peserta) {
            return redirect()->route('login')->with('error', 'Data peserta tidak valid.');
        }

        $inputDate = Carbon::parse($request->input('tanggal_lahir'))->format('Y-m-d');
        $dbDate = $peserta->tanggal_lahir ? Carbon::parse($peserta->tanggal_lahir)->format('Y-m-d') : null;

        if ($inputDate !== $dbDate) {
            return back()->with('error', 'Tanggal lahir verifikasi salah. Pastikan tanggal, bulan, dan tahun sudah sesuai.');
        }

        // Login ke Guard Peserta
        Auth::guard('peserta')->login($peserta);
        session()->forget('pre_auth_username');
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', "Selamat datang, {$peserta->nama}!");
    }

    /**
     * Logout Peserta
     */
    public function logout(Request $request)
    {
        Auth::guard('peserta')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}

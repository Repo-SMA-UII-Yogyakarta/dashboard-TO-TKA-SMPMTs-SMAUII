<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePesertaAuthenticated
{
    /**
     * Handle an incoming request with strict session checking & anti-caching headers.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('peserta')->check() || !Auth::guard('peserta')->user()) {
            Auth::guard('peserta')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('peserta.login')
                ->with('error', 'Sesi login Anda telah berakhir. Silakan login kembali dengan Nomor Pendaftaran Anda.');
        }

        $response = $next($request);

        // Cegah browser menyimpan cache dashboard (menjamin auto-logout saat refresh)
        return $response->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
                        ->header('Pragma', 'no-cache')
                        ->header('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
    }
}

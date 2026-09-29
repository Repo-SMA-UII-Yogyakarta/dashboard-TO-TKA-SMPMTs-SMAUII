<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePesertaAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('peserta')->check()) {
            return redirect()->route('peserta.login')->with('error', 'Sesi Anda telah berakhir atau Anda belum login.');
        }

        return $next($request);
    }
}

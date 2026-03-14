<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PenerimaMiddleware
{
    /**
     * Izinkan akses ke area penerima jika:
     * - role = penerima, ATAU
     * - is_verified = true (OPSI 1: donatur tetap donatur tapi bisa jadi penerima)
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (($user->role ?? null) === 'penerima' || (bool) ($user->is_verified ?? false) === true) {
            return $next($request);
        }

        abort(403, 'Anda belum terverifikasi sebagai penerima.');
    }
}

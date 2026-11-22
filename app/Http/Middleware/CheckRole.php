<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    // ==========================================
    // MEMERIKSA HAK AKSES BERDASARKAN ROLE
    // ==========================================
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response {

        // Mengambil role pengguna dari session
        $idrole = (int) $request->session()->get('idrole');

        // Admin memiliki idrole = 1
        if ($role === 'admin' && $idrole !== 1) {
            abort(403, 'Akses khusus Administrator.');
        }

        // Kasir memiliki idrole = 2
        if ($role === 'kasir' && $idrole !== 2) {
            abort(403, 'Akses khusus Kasir.');
        }

        // Menolak role yang tidak dikenali
        if (!in_array($role, ['admin', 'kasir'], true)) {
            abort(403, 'Role tidak dikenali.');
        }

        return $next($request);
    }
}

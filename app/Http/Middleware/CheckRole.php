<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    // memeriksa hak akses berdasarkan role
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response {

        // mengambil id role dari session
        $idrole = (int) $request->session()->get('idrole');

        // daftar role yang diizinkan
        $roles = [
            'admin' => 1,
            'kasir' => 2,
            'manajer' => 5
        ];

        // memeriksa apakah role dikenali
        if (!array_key_exists($role, $roles)) {
            abort(403, 'Role tidak dikenali.');
        }

        // memeriksa hak akses pengguna
        if ($idrole !== $roles[$role]) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}

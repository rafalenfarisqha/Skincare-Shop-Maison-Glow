<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckLogin
{
    // memeriksa session login pengguna
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        // memeriksa apakah pengguna sudah login
        if (!$request->session()->has('iduser')) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Silakan login terlebih dahulu.'
                ]);
        }

        // mengambil akun dan role terbaru dari database
        $hasil = DB::select("
            SELECT
                u.iduser,
                u.username,
                u.idrole,
                r.nama_role
            FROM `user` u
            JOIN role r
                ON u.idrole = r.idrole
            WHERE u.iduser = ?
            LIMIT 1
        ", [$request->session()->get('iduser')]);

        $user = $hasil[0] ?? null;

        // memeriksa apakah akun masih ada
        if (!$user) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Akun tidak ditemukan. Silakan login kembali.'
                ]);
        }

        // memeriksa apakah role masih diizinkan
        if (!in_array((int) $user->idrole, [1, 2, 5], true)) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Role pengguna tidak memiliki akses.'
                ]);
        }

        // memperbarui data session dari database
        $request->session()->put([
            'iduser' => (int) $user->iduser,
            'username' => $user->username,
            'idrole' => (int) $user->idrole,
            'nama_role' => $user->nama_role
        ]);

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckLogin
{
    // ==========================================
    // MEMERIKSA SESSION LOGIN
    // ==========================================
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        // Jika belum login, arahkan ke halaman login
        if (!$request->session()->has('iduser')) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Silakan login terlebih dahulu.'
                ]);
        }

        // Memastikan akun masih ada di database
        $hasil = DB::select("
            SELECT iduser, username, idrole
            FROM `user`
            WHERE iduser = ?
        ", [$request->session()->get('iduser')]);

        $user = $hasil[0] ?? null;

        if (!$user) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        // Memperbarui informasi session
        $request->session()->put([
            'username' => $user->username,
            'idrole' => (int) $user->idrole
        ]);

        return $next($request);
    }
}

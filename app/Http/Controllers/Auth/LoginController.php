<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // menampilkan halaman login
    public function index(Request $request)
    {
        // memeriksa session pengguna yang sudah login
        if ($request->session()->has('iduser')) {

            $idrole = (int) $request->session()->get('idrole');

            // menghapus session jika role tidak memiliki akses
            if (!in_array($idrole, [1, 2, 5], true)) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login');
            }

            // mengarahkan pengguna berdasarkan role
            return match ($idrole) {
                1 => redirect()->route('admin.dashboard'),
                2 => redirect()->route('kasir.dashboard'),
                5 => redirect()->route('manajer.dashboard')
            };
        }

        return view('auth.login');
    }

    // memproses login pengguna
    public function login(Request $request)
    {
        // validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        // mengambil akun dan role dari database
        $hasil = DB::select("
            SELECT
                u.iduser,
                u.username,
                u.password,
                u.idrole,
                r.nama_role
            FROM `user` u
            JOIN role r
                ON u.idrole = r.idrole
            WHERE u.username = ?
            LIMIT 1
        ", [$request->username]);

        $user = $hasil[0] ?? null;

        // memeriksa username dan password
        if (
            !$user ||
            !Hash::check($request->password, $user->password)
        ) {
            return back()
                ->withErrors([
                    'login' => 'Username atau password salah.'
                ])
                ->onlyInput('username');
        }

        // memeriksa role yang diizinkan
        if (!in_array((int) $user->idrole, [1, 2, 5], true)) {
            return back()
                ->withErrors([
                    'login' => 'Role pengguna tidak memiliki akses.'
                ])
                ->onlyInput('username');
        }

        // memperbarui session untuk keamanan
        $request->session()->regenerate();

        // menyimpan identitas pengguna
        $request->session()->put([
            'iduser' => (int) $user->iduser,
            'username' => $user->username,
            'idrole' => (int) $user->idrole,
            'nama_role' => $user->nama_role
        ]);

        // mengarahkan pengguna sesuai role
        return match ((int) $user->idrole) {
            1 => redirect()->route('admin.dashboard'),
            2 => redirect()->route('kasir.dashboard'),
            5 => redirect()->route('manajer.dashboard'),
            default => abort(403, 'Role tidak memiliki akses.')
        };
    }

    // memproses logout
    public function logout(Request $request)
    {
        // menghapus session pengguna
        $request->session()->invalidate();

        // membuat token csrf baru
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Berhasil logout dari Maison Glow.');
    }
}

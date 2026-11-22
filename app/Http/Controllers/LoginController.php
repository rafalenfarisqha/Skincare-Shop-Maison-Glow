<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // menampilkan halaman login
    public function index(Request $request)
    {
        // Pengguna yang sudah login langsung
        // diarahkan sesuai role masing-masing
        if ($request->session()->has('iduser')) {

            if ($request->session()->get('idrole') == 1) {
                return redirect()->route('admin.dashboard');
            }

            if ($request->session()->get('idrole') == 2) {
                return redirect()->route('kasir.dashboard');
            }
        }

        return view('auth.login');
    }

    // prosesss login pengguna
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        // Mengambil akun dan role dari database
        $hasil = DB::select("
            SELECT
                u.iduser,
                u.username,
                u.password,
                u.idrole,
                r.nama_role
            FROM `user` u
            JOIN `role` r
                ON u.idrole = r.idrole
            WHERE u.username = ?
            LIMIT 1
        ", [$request->username]);

        $user = $hasil[0] ?? null;

        // Memeriksa apakah akun ditemukan
        // dan password cocok dengan hash database
        if (!$user || !Hash::check(
            $request->password,
            $user->password
        )) {
            return back()
                ->withErrors([
                    'login' => 'Username atau password salah.'
                ])
                ->onlyInput('username');
        }

        // Sistem saat ini menyediakan halaman
        // khusus untuk Admin dan Kasir
        if (!in_array((int) $user->idrole, [1, 2], true)) {
            return back()
                ->withErrors([
                    'login' => 'Role pengguna belum memiliki akses.'
                ])
                ->onlyInput('username');
        }

        // Memperbarui ID session setelah login
        // untuk mencegah session fixation
        $request->session()->regenerate();

        // Menyimpan identitas pengguna ke session
        $request->session()->put([
            'iduser' => (int) $user->iduser,
            'username' => $user->username,
            'idrole' => (int) $user->idrole,
            'nama_role' => $user->nama_role
        ]);

        // Mengarahkan pengguna sesuai role
        if ((int) $user->idrole === 1) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('kasir.dashboard');
    }

    // logout pengguna
    public function logout(Request $request)
    {
        // Menghapus seluruh session login
        $request->session()->invalidate();

        // Membuat token CSRF baru
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Berhasil logout dari Maison Glow.');
    }
}

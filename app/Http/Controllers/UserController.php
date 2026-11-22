<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Menampilkan data user
    public function index()
    {
        // Mengambil data dari VIEW v_user
        $user = DB::select("
            SELECT *
            FROM v_user
            ORDER BY `Nomor User` ASC
        ");

        return view('admin.user.index', [
            'user' => $user
        ]);
    }

    // Menampilkan form tambah user
    public function create()
    {
        // Mengambil data role dari VIEW v_role
        $role = DB::select("
            SELECT *
            FROM v_role
        ");

        return view('admin.user.create', [
            'role' => $role
        ]);
    }

    // Menyimpan user baru
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:45|unique:user,username',
            'password' => 'required|string|min:8|max:100',
            'idrole' => 'required|integer|exists:role,idrole'
        ]);

        // Hash password sebelum disimpan
        $password = Hash::make($request->password);

        // Memanggil Stored Procedure tambah user
        DB::statement(
            'CALL sp_tambah_user(?, ?, ?)',
            [
                $request->username,
                $password,
                $request->idrole
            ]
        );

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    // Menampilkan form edit pengguna
    public function edit(int $id)
    {
        // Mengambil data langsung dari tabel user
        $user = DB::table('user')
            ->where('iduser', $id)
            ->first();

        // Mengambil daftar role
        $role = DB::table('v_role')->get();

        if (!$user) {
            return redirect()
                ->route('admin.user.index')
                ->with('error', 'Data pengguna tidak ditemukan.');
        }

        return view('admin.user.edit', compact('user', 'role'));
    }

    // Memperbarui data pengguna
    public function update(Request $request, int $id)
    {
        $request->validate([
            'username' => 'required|max:45',
            'idrole' => 'required|exists:role,idrole',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Data yang akan diperbarui
        $data = [
            'username' => $request->username,
            'idrole' => $request->idrole,
        ];

        // Jika password baru diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        DB::table('user')
            ->where('iduser', $id)
            ->update($data);

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Menghapus data user
    public function destroy(int $id)
    {
        // Memanggil Stored Procedure hapus user
        DB::statement(
            'CALL sp_hapus_user(?)',
            [$id]
        );

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Data user berhasil dihapus.');
    }
}

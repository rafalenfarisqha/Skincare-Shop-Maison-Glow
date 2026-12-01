<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class UserController extends Controller
{
    // menampilkan daftar user
    public function index()
    {
        $user = DB::select("
            SELECT *
            FROM v_user
            ORDER BY `Nomor User` ASC
        ");

        return view('admin.user.index', [
            'user' => $user
        ]);
    }

    // menampilkan form tambah user
    public function create()
    {
        $role = DB::select("
            SELECT *
            FROM v_role
            WHERE `Nomor Role` IN (1, 2, 5)
            ORDER BY `Nomor Role` ASC
        ");

        return view('admin.user.create', [
            'role' => $role
        ]);
    }

    // menyimpan user baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:45|unique:user,username',
            'password' => 'required|string|min:8|max:100',
            'idrole' => 'required|integer|in:1,2,5'
        ]);

        // hash password sebelum disimpan
        $password = Hash::make($data['password']);

        // menambahkan user melalui stored procedure
        DB::statement(
            'CALL sp_tambah_user(?, ?, ?)',
            [
                $data['username'],
                $password,
                $data['idrole']
            ]
        );

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    // menampilkan form edit user
    public function edit(int $id)
    {
        $user = DB::selectOne("
            SELECT *
            FROM v_user
            WHERE `Nomor User` = ?
        ", [$id]);

        if (!$user) {
            abort(404, 'User tidak ditemukan.');
        }

        $role = DB::select("
            SELECT *
            FROM v_role
            WHERE `Nomor Role` IN (1, 2, 5)
            ORDER BY `Nomor Role` ASC
        ");

        return view('admin.user.edit', [
            'user' => $user,
            'role' => $role
        ]);
    }

    // memperbarui data user
    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'username' => 'required|string|max:45',
            'idrole' => 'required|integer|in:1,2,5',
            'password' => 'nullable|string|min:8|max:100|confirmed'
        ]);

        // memastikan user tersedia
        $user = DB::selectOne("
            SELECT *
            FROM v_user
            WHERE `Nomor User` = ?
        ", [$id]);

        if (!$user) {
            abort(404, 'User tidak ditemukan.');
        }

        // mencegah admin mengubah role akun sendiri
        if (
            $id === (int) session('iduser') &&
            (int) $data['idrole'] !== (int) $user->{'Nomor Role'}
        ) {
            throw ValidationException::withMessages([
                'idrole' => 'Role akun yang sedang digunakan tidak dapat diubah.'
            ]);
        }

        // memeriksa username yang digunakan user lain
        $username = DB::selectOne("
            SELECT `Nomor User`
            FROM v_user
            WHERE `Username` = ?
              AND `Nomor User` <> ?
        ", [$data['username'], $id]);

        if ($username) {
            throw ValidationException::withMessages([
                'username' => 'Username sudah digunakan.'
            ]);
        }

        // password null jika tidak diganti
        $password = null;

        if ($request->filled('password')) {
            $password = Hash::make($data['password']);
        }

        // memperbarui user melalui stored procedure
        DB::statement(
            'CALL sp_update_user(?, ?, ?, ?)',
            [
                $id,
                $data['username'],
                $password,
                $data['idrole']
            ]
        );

        // memperbarui session jika username sendiri diubah
        if ($id === (int) session('iduser')) {
            session([
                'username' => $data['username']
            ]);
        }

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    // menghapus user
    public function destroy(int $id)
    {
        // memastikan user tersedia
        $user = DB::selectOne("
            SELECT `Nomor User`
            FROM v_user
            WHERE `Nomor User` = ?
        ", [$id]);

        if (!$user) {
            abort(404, 'User tidak ditemukan.');
        }

        // mencegah penghapusan akun sendiri
        if ($id === (int) session('iduser')) {
            return redirect()
                ->route('admin.user.index')
                ->with(
                    'error',
                    'Akun yang sedang digunakan tidak dapat dihapus.'
                );
        }

        // memeriksa riwayat transaksi user
        $riwayat = DB::selectOne("
            SELECT
                (
                    (SELECT COUNT(*) FROM pengadaan WHERE iduser = ?)
                    +
                    (SELECT COUNT(*) FROM penerimaan WHERE iduser = ?)
                    +
                    (SELECT COUNT(*) FROM penjualan WHERE iduser = ?)
                    +
                    (SELECT COUNT(*) FROM retur WHERE iduser = ?)
                    +
                    (SELECT COUNT(*) FROM margin_penjualan WHERE iduser = ?)
                ) AS total
        ", [$id, $id, $id, $id, $id]);

        if ($riwayat->total > 0) {
            return redirect()
                ->route('admin.user.index')
                ->with(
                    'error',
                    'User tidak dapat dihapus karena memiliki riwayat transaksi. Data transaksi harus tetap dipertahankan.'
                );
        }

        try {
            // menghapus user melalui stored procedure
            DB::statement(
                'CALL sp_hapus_user(?)',
                [$id]
            );

            return redirect()
                ->route('admin.user.index')
                ->with('success', 'User berhasil dihapus.');

        } catch (QueryException $e) {
            // menangani penolakan dari stored procedure
            if (
                str_contains($e->getMessage(), 'USER_DIGUNAKAN')
            ) {
                return redirect()
                    ->route('admin.user.index')
                    ->with(
                        'error',
                        'User tidak dapat dihapus karena memiliki riwayat transaksi.'
                    );
            }

            throw $e;
        }
    }
}

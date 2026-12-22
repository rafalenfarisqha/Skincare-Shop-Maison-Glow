<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class UserController extends Controller
{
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

    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:45|unique:user,username',
            'password' => 'required|string|min:8|max:100',
            'idrole' => 'required|integer|in:1,2,5|exists:role,idrole'
        ]);

        $password = Hash::make($data['password']);

        DB::insert("
            INSERT INTO `user` (
                username,
                password,
                idrole
            )
            VALUES (?, ?, ?)
        ", [
            $data['username'],
            $password,
            $data['idrole']
        ]);

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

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

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'username' => 'required|string|max:45',
            'idrole' => 'required|integer|in:1,2,5|exists:role,idrole',
            'password' => 'nullable|string|min:8|max:100|confirmed'
        ]);

        $user = DB::selectOne("
            SELECT iduser, username, idrole
            FROM `user`
            WHERE iduser = ?
        ", [$id]);

        if (!$user) {
            abort(404, 'User tidak ditemukan.');
        }

        if (
            $id === (int) session('iduser') &&
            (int) $data['idrole'] !== (int) $user->idrole
        ) {
            throw ValidationException::withMessages([
                'idrole' =>
                    'Role akun yang sedang digunakan tidak dapat diubah.'
            ]);
        }

        $username = DB::selectOne("
            SELECT iduser
            FROM `user`
            WHERE username = ?
              AND iduser <> ?
        ", [$data['username'], $id]);

        if ($username) {
            throw ValidationException::withMessages([
                'username' => 'Username sudah digunakan.'
            ]);
        }

        if ($request->filled('password')) {

            $password = Hash::make($data['password']);

            DB::update("
                UPDATE `user`
                SET username = ?,
                    password = ?,
                    idrole = ?
                WHERE iduser = ?
            ", [
                $data['username'],
                $password,
                $data['idrole'],
                $id
            ]);

        } else {

            DB::update("
                UPDATE `user`
                SET username = ?,
                    idrole = ?
                WHERE iduser = ?
            ", [
                $data['username'],
                $data['idrole'],
                $id
            ]);
        }

        if ($id === (int) session('iduser')) {
            session([
                'username' => $data['username']
            ]);
        }

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $user = DB::selectOne("
            SELECT iduser
            FROM `user`
            WHERE iduser = ?
        ", [$id]);

        if (!$user) {
            abort(404, 'User tidak ditemukan.');
        }

        if ($id === (int) session('iduser')) {
            return redirect()
                ->route('admin.user.index')
                ->with(
                    'error',
                    'Akun yang sedang digunakan tidak dapat dihapus.'
                );
        }

        $riwayat = DB::selectOne("
            SELECT
                (SELECT COUNT(*) FROM pengadaan WHERE iduser = ?) +
                (SELECT COUNT(*) FROM penerimaan WHERE iduser = ?) +
                (SELECT COUNT(*) FROM penjualan WHERE iduser = ?) +
                (SELECT COUNT(*) FROM retur WHERE iduser = ?) +
                (SELECT COUNT(*) FROM margin_penjualan WHERE iduser = ?)
                AS total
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
            $deleted = DB::delete("
                DELETE FROM `user`
                WHERE iduser = ?
            ", [$id]);

            if ($deleted === 0) {
                return redirect()
                    ->route('admin.user.index')
                    ->with('error', 'User tidak ditemukan.');
            }

        } catch (QueryException $e) {

            if ((string) $e->getCode() === '23000') {
                return redirect()
                    ->route('admin.user.index')
                    ->with(
                        'error',
                        'User tidak dapat dihapus karena masih digunakan oleh data lain.'
                    );
            }

            throw $e;
        }

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
